<?php

    namespace b2db\Tests;

    use b2db\Row;
    use b2db\Statement;
    use b2db\Tests\Fixtures\TestTable;
    use b2db\interfaces\QueryInterface;

    class RowTest extends TestCase
    {

        /**
         * @param array<string, mixed> $fields
         */
        private function createRow(array $fields, TestTable $table): Row
        {
            $alias = $table->getB2dbAlias();
            $query = $this->createStub(QueryInterface::class);
            $query->method('getTable')->willReturn($table);
            $query->method('getJoins')->willReturn([]);
            $query->method('getSelectionColumn')->willReturnCallback(
                static function (string $column) use ($alias): string {
                    $column_name = str_contains($column, '.') ? substr($column, strpos($column, '.') + 1) : $column;
                    return $alias . '.' . $column_name;
                }
            );
            $query->method('getSelectionAlias')->willReturnCallback(
                static fn(string $column): string => str_replace('.', '_', $column)
            );

            $statement = $this->createStub(Statement::class);
            $statement->method('getQuery')->willReturn($query);

            return new Row($fields, $statement);
        }

        public function testGetAndArrayAccess(): void
        {
            $table = new TestTable();
            $alias = $table->getB2dbAlias();
            $row = $this->createRow([
                $alias . '_id' => 7,
                $alias . '_name' => 'Alice',
                $alias . '_status' => 3
            ], $table);

            $this->assertSame(7, $row->getID());
            $this->assertSame('Alice', $row->get('name'));
            $this->assertSame('Alice', $row->get('b2db_test.name'));
            $this->assertSame('Alice', $row['name']);
            $this->assertSame(7, $row['b2db_test.id']);
            $this->assertTrue(isset($row[$alias . '_name']));
            $this->assertTrue(isset($row['b2db_test.name']));
            $this->assertFalse(isset($row['missing']));
            $this->assertSame($table, $row->getQuery()->getTable());
        }

        public function testOffsetSetIsNotSupported(): void
        {
            $table = new TestTable();
            $row = $this->createRow([], $table);

            $this->expectException(\Exception::class);
            $row['name'] = 'Bob';
        }

    }
