<?php

    namespace b2db\Tests\Fixtures;

    /**
     * @Table(name="\b2db\Tests\Fixtures\EntityTestTable")
     */
    class TestEntity extends TestIdentifiable
    {

        /**
         * @Column(type="string", length=100)
         */
        protected ?string $_name = null;

        /**
         * @Column(type="integer", length=10)
         */
        protected int $_status = 0;

        /**
         * @Column(type="boolean")
         */
        protected bool $_enabled = false;

        public function getID(): int
        {
            return (int) $this->getB2dbID();
        }

        public function getName(): ?string
        {
            return $this->_name;
        }

        public function setName(string $name): void
        {
            $this->_name = $name;
        }

        public function getStatus(): int
        {
            return (int) $this->_status;
        }

        public function setStatus(int $status): void
        {
            $this->_status = $status;
        }

        public function isEnabled(): bool
        {
            return (bool) $this->_enabled;
        }

        public function setEnabled(bool $enabled): void
        {
            $this->_enabled = $enabled;
        }

    }
