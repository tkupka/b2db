<?php

    namespace b2db\Tests;

    use b2db\Cache;
    use b2db\Core;
    use PHPUnit\Framework\TestCase as BaseTestCase;

    abstract class TestCase extends BaseTestCase
    {

        protected function setUp(): void
        {
            parent::setUp();

            Core::initialize([], new Cache(Cache::TYPE_DUMMY));
            Core::setDebugMode(false);
            Core::setDriver(Core::DRIVER_MYSQL);
            Core::setTablePrefix('');
        }

    }
