<?php

    namespace b2db\Tests\Integration;

    use b2db\Cache;
    use b2db\Core;
    use b2db\Exception;
    use b2db\Insertion;
    use b2db\Query;
    use b2db\QueryColumnSort;
    use b2db\Statement;
    use b2db\Tests\Fixtures\TestEntity;
    use b2db\Tests\Fixtures\TestTable;
    use b2db\Tests\Fixtures\EntityTestTable;
    use b2db\Tests\TestCase;
    use b2db\Transaction;
    use b2db\Update;

    class DatabaseTest extends TestCase
    {

        private TestTable $table;

        private \b2db\Table $entity_table;

        protected function setUp(): void
        {
            if (getenv('B2DB_TEST_DRIVER') === false) {
                $this->markTestSkipped('Set B2DB_TEST_DRIVER and connection variables to run database integration tests.');
            }

            parent::setUp();

            Core::initialize([
                'driver' => (string) getenv('B2DB_TEST_DRIVER'),
                'hostname' => (string) (getenv('B2DB_TEST_HOST') ?: '127.0.0.1'),
                'port' => (int) (getenv('B2DB_TEST_PORT') ?: 0),
                'username' => (string) getenv('B2DB_TEST_USERNAME'),
                'password' => (string) getenv('B2DB_TEST_PASSWORD'),
                'database' => (string) getenv('B2DB_TEST_DATABASE'),
                'tableprefix' => '',
                'debug' => false,
                'caching' => false
            ], new Cache(Cache::TYPE_DUMMY));
            Core::setTablePrefix('');
            Core::doConnect();

            $this->table = new TestTable();
            $this->table->create();
            $this->entity_table = EntityTestTable::getTable();
            $this->entity_table->create();
        }

        protected function tearDown(): void
        {
            if (isset($this->entity_table)) {
                $this->entity_table->drop();
            }
            if (isset($this->table)) {
                $this->table->drop();
            }

            parent::tearDown();
        }

        public function testRawCrudThroughQueryAndStatement(): void
        {
            $insertion = new Insertion();
            $insertion->add('b2db_test.name', 'Alice');
            $insertion->add('b2db_test.status', 3);
            $insertion->add('b2db_test.enabled', true);

            $insert_result = $this->table->rawInsert($insertion);
            $this->assertNotNull($insert_result);
            $id = $insert_result->getInsertID();
            $this->assertGreaterThan(0, $id);

            $row = $this->table->rawSelectById($id);
            $this->assertNotNull($row);
            $this->assertSame('Alice', $row->get('b2db_test.name'));
            $this->assertSame(3, (int) $row->get('b2db_test.status'));
            $this->assertEquals(1, $row->get('b2db_test.enabled'));

            $update = new Update();
            $update->update('b2db_test.name', 'Bob');
            $update->update('b2db_test.status', 4);
            $this->table->rawUpdateById($update, $id);

            $row = $this->table->rawSelectById($id);
            $this->assertSame('Bob', $row->get('b2db_test.name'));
            $this->assertSame(4, (int) $row->get('b2db_test.status'));

            $this->table->rawDeleteById($id);
            $this->assertNull($this->table->rawSelectById($id));
        }

        public function testSelectCriteriaOrderingLimitAndCount(): void
        {
            foreach ([['Alice', 1], ['Bob', 2], ['Charlie', 2]] as [$name, $status]) {
                $insertion = new Insertion();
                $insertion->add('b2db_test.name', $name);
                $insertion->add('b2db_test.status', $status);
                $insertion->add('b2db_test.enabled', true);
                $this->table->rawInsert($insertion);
            }

            $query = new Query($this->table);
            $query->where('b2db_test.status', 2);
            $query->addOrderBy('b2db_test.name', QueryColumnSort::SORT_ASC);
            $query->setLimit(1);
            $result = $this->table->rawSelect($query);
            $this->assertNotNull($result);
            $this->assertSame(1, $result->count());
            $row = $result->getNextRow();
            $this->assertNotFalse($row);
            $this->assertSame('Bob', $row->get('b2db_test.name'));

            $all_query = new Query($this->table);
            $all_query->where('b2db_test.status', [1, 2]);
            $all_result = $this->table->rawSelect($all_query);
            $this->assertNotNull($all_result);
            $this->assertSame(3, $all_result->count());

            $count_query = new Query($this->table);
            $count_query->where('b2db_test.status', 2);
            $this->assertSame(2, $this->table->count($count_query));
        }

        public function testSaveableEntityCrudAndHydration(): void
        {
            $entity = new TestEntity();
            $entity->setName('Alice');
            $entity->setStatus(5);
            $entity->setEnabled(true);
            $entity->save();
            $id = $entity->getID();
            $this->assertGreaterThan(0, $id);

            $loaded = new TestEntity($id);
            $this->assertSame($id, $loaded->getID());
            $this->assertSame('Alice', $loaded->getName());
            $this->assertSame(5, $loaded->getStatus());
            $this->assertTrue($loaded->isEnabled());

            $loaded->setName('Bob');
            $loaded->setEnabled(false);
            $loaded->save();

            $updated = new TestEntity($id);
            $this->assertSame('Bob', $updated->getName());
            $this->assertFalse($updated->isEnabled());

            $updated->delete();
            $this->expectException(\Exception::class);
            new TestEntity($id);
        }

        public function testTransactionRollbackAndCommit(): void
        {
            $transaction = new Transaction();
            $entity = new TestEntity();
            $entity->setName('Rolled back');
            $entity->setStatus(1);
            $entity->save();
            $rolled_back_id = $entity->getID();
            $transaction->rollback();

            $query = new Query(EntityTestTable::getTable());
            $query->where('b2db_entity_test.id', $rolled_back_id);
            $this->assertNull(EntityTestTable::getTable()->rawSelectOne($query));

            $transaction = new Transaction();
            $entity = new TestEntity();
            $entity->setName('Committed');
            $entity->setStatus(2);
            $entity->save();
            $committed_id = $entity->getID();
            $transaction->commitAndEnd();

            $loaded = new TestEntity($committed_id);
            $this->assertSame('Committed', $loaded->getName());
        }

        public function testInvalidQueryIsWrappedInB2dbException(): void
        {
            $insertion = new Insertion();
            $insertion->add('b2db_test.status', 1);
            $insertion->add('b2db_test.enabled', true);

            $query = new Query($this->table);
            $query->generateInsertSQL($insertion);

            $this->expectException(Exception::class);
            try {
                Statement::getPreparedStatement($query)->execute();
            } catch (Exception $e) {
                $this->assertNotSame('', $e->getSQL());
                throw $e;
            }
        }

    }
