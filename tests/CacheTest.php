<?php

    namespace b2db\Tests;

    use b2db\Cache;

    class CacheTest extends TestCase
    {

        private string $cache_dir;

        protected function setUp(): void
        {
            parent::setUp();

            $this->cache_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'b2db_cache_test_' . bin2hex(random_bytes(6));
            mkdir($this->cache_dir);
        }

        protected function tearDown(): void
        {
            if (is_dir($this->cache_dir)) {
                foreach (glob($this->cache_dir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
                rmdir($this->cache_dir);
            }

            parent::tearDown();
        }

        public function testFileCacheRoundTrip(): void
        {
            $cache = new Cache(Cache::TYPE_FILE, ['path' => $this->cache_dir]);
            $payload = ['id' => 7, 'name' => 'Alice'];

            $this->assertFalse($cache->has('user'));
            $this->assertSame('default', $cache->get('user', 'default'));
            $this->assertTrue($cache->set('user', $payload));
            $this->assertTrue($cache->has('user'));
            $this->assertSame($payload, $cache->get('user'));
            $this->assertTrue($cache->delete('user'));
            $this->assertFalse($cache->has('user'));
        }

        public function testFileCacheFlush(): void
        {
            $cache = new Cache(Cache::TYPE_FILE, ['path' => $this->cache_dir]);
            $cache->set('one', 1);
            $cache->set('two', 2);

            $this->assertTrue($cache->flush());
            $this->assertFalse($cache->has('one'));
            $this->assertFalse($cache->has('two'));
        }

        public function testDisabledAndDummyCache(): void
        {
            $dummy = new Cache(Cache::TYPE_DUMMY);
            $this->assertSame('fallback', $dummy->get('key', 'fallback'));
            $this->assertFalse($dummy->has('key'));
            $this->assertTrue($dummy->set('key', 'value'));
            $this->assertSame('fallback', $dummy->get('key', 'fallback'));

            $disabled = new Cache(Cache::TYPE_FILE, ['path' => $this->cache_dir, 'enabled' => false]);
            $this->assertTrue($disabled->set('key', 'value'));
            $this->assertFalse($disabled->has('key'));
            $this->assertSame('fallback', $disabled->get('key', 'fallback'));
        }

    }
