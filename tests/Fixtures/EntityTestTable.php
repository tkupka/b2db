<?php

    namespace b2db\Tests\Fixtures;

    use b2db\Table;

    /**
     * @Table(name="b2db_entity_test")
     * @Entity(class="\b2db\Tests\Fixtures\TestEntity")
     */
    class EntityTestTable extends Table
    {

        protected function initialize(): void
        {
            $this->setup('b2db_entity_test', 'b2db_entity_test.id');
            $this->addVarchar('b2db_entity_test.name', 100, null, true);
            $this->addInteger('b2db_entity_test.status', 10, 0, true);
            $this->addBoolean('b2db_entity_test.enabled', false, true);
        }

    }
