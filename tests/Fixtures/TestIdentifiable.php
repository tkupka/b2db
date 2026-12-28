<?php

    namespace b2db\Tests\Fixtures;

    use b2db\Saveable;

    abstract class TestIdentifiable extends Saveable
    {

        /**
         * @Id
         * @Column(type="integer", not_null=true, auto_increment=1, length=10, unsigned=true)
         */
        protected ?int $_id = null;

    }
