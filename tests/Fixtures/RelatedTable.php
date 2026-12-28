<?php

    namespace b2db\Tests\Fixtures;

    use b2db\Table;

    /**
     * @Table(name="b2db_test_related")
     */
    class RelatedTable extends Table
    {

        protected function initialize(): void
        {
            $this->setup('b2db_test_related', 'b2db_test_related.id');
            $this->addVarchar('b2db_test_related.label', 100, null, true);
        }

    }
