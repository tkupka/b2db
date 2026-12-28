<?php

    namespace b2db\Tests\Fixtures;

    use b2db\Table;

    /**
     * @Table(name="b2db_test")
     */
    class TestTable extends Table
    {

        protected function initialize(): void
        {
            $this->setup('b2db_test', 'b2db_test.id');
            $this->addVarchar('b2db_test.name', 100, null, true);
            $this->addInteger('b2db_test.status', 10, 0, true);
            $this->addBoolean('b2db_test.enabled', false, true);
        }

    }
