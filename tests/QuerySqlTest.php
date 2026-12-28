<?php

    namespace b2db\Tests;

    use b2db\Core;
    use b2db\Insertion;
    use b2db\Join;
    use b2db\Query;
    use b2db\QueryColumnSort;
    use b2db\Tests\Fixtures\RelatedTable;
    use b2db\Tests\Fixtures\TestTable;
    use b2db\Update;

    class QuerySqlTest extends TestCase
    {

        public function testSelectSqlOnMysql(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            $table = new TestTable();
            $alias = $table->getB2dbAlias();
            $query = new Query($table);
            $query->where('b2db_test.status', 7);
            $query->addOrderBy('b2db_test.name', QueryColumnSort::SORT_DESC);
            $query->setLimit(10);
            $query->setOffset(5);

            $sql = $query->generateSelectSQL();

            $this->assertStringContainsString('FROM `b2db_test` `' . $alias . '`', $sql);
            $this->assertStringContainsString('WHERE `' . $alias . '`.`status` = ?', $sql);
            $this->assertStringContainsString('ORDER BY `' . $alias . '`.`name` desc', $sql);
            $this->assertStringContainsString('LIMIT 10 OFFSET 5', $sql);
            $this->assertSame([7], $query->getValues());
        }

        public function testSelectSqlOnPostgresQuotesIdentifiers(): void
        {
            Core::setDriver(Core::DRIVER_POSTGRES);
            $table = new TestTable();
            $alias = $table->getB2dbAlias();
            $query = new Query($table);
            $query->where('b2db_test.status', 7);

            $sql = $query->generateSelectSQL();

            $this->assertStringContainsString('FROM "b2db_test" "' . $alias . '"', $sql);
            $this->assertStringContainsString('WHERE "' . $alias . '"."status" = ?', $sql);
        }

        public function testDatabaseValueConversionPerDriver(): void
        {
            $query = new Query(new TestTable());

            Core::setDriver(Core::DRIVER_MYSQL);
            $this->assertSame(1, $query->getDatabaseValue(true));
            $this->assertSame(0, $query->getDatabaseValue(false));

            Core::setDriver(Core::DRIVER_POSTGRES);
            $this->assertSame('true', $query->getDatabaseValue(true));
            $this->assertSame('false', $query->getDatabaseValue(false));
            $this->assertSame('unchanged', $query->getDatabaseValue('unchanged'));
        }

        public function testInsertSql(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            $query = new Query(new TestTable());
            $insertion = new Insertion();
            $insertion->add('b2db_test.name', 'Alice');
            $insertion->add('b2db_test.status', 3);

            $sql = $query->generateInsertSQL($insertion);

            $this->assertSame('INSERT INTO `b2db_test` (`name`, `status`) VALUES (?, ?)', $sql);
            $this->assertSame(['Alice', 3], $query->getValues());
        }

        public function testUpdateSqlAndValues(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            $table = new TestTable();
            $alias = $table->getB2dbAlias();
            $query = new Query($table);
            $query->where('b2db_test.id', 5);
            $update = new Update();
            $update->update('b2db_test.name', 'Bob');

            $sql = $query->generateUpdateSQL($update);

            $this->assertSame('UPDATE `b2db_test` SET `name`=? WHERE `id` = ?', $sql);
            $this->assertSame(['Bob', 5], $query->getValues());
        }

        public function testDeleteAndCountSql(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            $table = new TestTable();
            $alias = $table->getB2dbAlias();

            $delete_query = new Query($table);
            $delete_query->where('b2db_test.id', 9);
            $this->assertSame('DELETE FROM `b2db_test` WHERE `id` = ?', $delete_query->generateDeleteSQL());

            $count_query = new Query($table);
            $count_query->where('b2db_test.status', 1);
            $this->assertSame('SELECT COUNT(`' . $alias . '`.`id`) as num_col FROM `b2db_test` `' . $alias . '` WHERE `' . $alias . '`.`status` = ?', $count_query->generateCountSQL());
        }

        public function testJoinWithAdditionalCriteria(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            $table = new TestTable();
            $related = new RelatedTable();
            $query = new Query($table);
            $joined = $query->join(
                $related,
                'b2db_test_related.id',
                'b2db_test.id',
                [['b2db_test_related.label', 'active']],
                Join::LEFT
            );
            $query->where('b2db_test.status', 1);

            $sql = $query->generateSelectSQL();
            $related_alias = $joined->getB2dbAlias();
            $table_alias = $table->getB2dbAlias();

            $this->assertStringContainsString('LEFT JOIN `b2db_test_related` `' . $related_alias . '`', $sql);
            $this->assertStringContainsString('ON (`' . $related_alias . '`.`id`=`' . $table_alias . '`.`id` AND `' . $related_alias . '`.`label` = ?)', $sql);
            $this->assertContains('active', $query->getValues());
            $this->assertContains(1, $query->getValues());
        }

        public function testInCriterionExpandsPlaceholdersAndValues(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            $table = new TestTable();
            $alias = $table->getB2dbAlias();
            $query = new Query($table);
            $query->where('b2db_test.status', [1, 2, 3]);

            $sql = $query->generateSelectSQL();

            $this->assertStringContainsString('WHERE `' . $alias . '`.`status` IN (?, ?, ?)', $sql);
            $this->assertSame([1, 2, 3], $query->getValues());
        }

    }
