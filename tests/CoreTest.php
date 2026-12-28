<?php

    namespace b2db\Tests;

    use b2db\Core;
    use b2db\Exception;

    class CoreTest extends TestCase
    {

        public function testDriverSupport(): void
        {
            $this->assertTrue(Core::isDriverSupported(Core::DRIVER_MYSQL));
            $this->assertTrue(Core::isDriverSupported(Core::DRIVER_POSTGRES));
            $this->assertFalse(Core::isDriverSupported('unsupported'));

            Core::setDriver(Core::DRIVER_POSTGRES);
            $this->assertSame(Core::DRIVER_POSTGRES, Core::getDriver());
            $this->assertTrue(Core::hasDriver());
        }

        public function testUnsupportedDriverThrows(): void
        {
            $this->expectException(Exception::class);
            Core::setDriver('unsupported');
        }

        public function testGeneratedDsn(): void
        {
            Core::setDriver(Core::DRIVER_MYSQL);
            Core::setHostname('localhost');
            Core::setPort(3307);
            Core::setUsername('user');
            Core::setPassword('secret');
            Core::setDatabaseName('b2db_test');

            $this->assertSame('mysql:host=localhost;port=3307;dbname=b2db_test', Core::getDSN());
            $this->assertSame('mysql', Core::getDriver());
            $this->assertSame('localhost', Core::getHostname());
            $this->assertSame(3307, Core::getPort());
            $this->assertSame('user', Core::getUsername());
            $this->assertSame('secret', Core::getPassword());
            $this->assertSame('b2db_test', Core::getDatabaseName());
            $this->assertTrue(Core::isInitialized());
        }

        public function testDebugTimeUsesMilliseconds(): void
        {
            $start = Core::getDebugTime();

            $this->assertGreaterThan(1_000_000_000_000, $start);
        }

    }
