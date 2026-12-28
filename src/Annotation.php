<?php

    namespace b2db;

    /**
     * Annotation class
     *
     * @package b2db
     */
    class Annotation
    {

        /**
         * @var string
         */
        protected string $_key;

        /**
         * @var array<string, string>
         */
        protected array $_data;

        /**
         * Annotation constructor.
         * @param string $key
         * @param string $annotation_data_string
         */
        public function __construct(string $key, string $annotation_data_string)
        {
            $this->_key = $key;
            $this->_data = [];

            $annotation_data = explode(',', str_replace("\n", "", $annotation_data_string));
            foreach ($annotation_data as $annotation_item) {
                $annotation_info = explode('=', trim($annotation_item), 2);
                $annotation_info[0] = trim($annotation_info[0], "* \t\r\n\0\x0B");

                if (array_key_exists(1, $annotation_info)) {
                    $raw_value = trim($annotation_info[1]);
                    switch (true) {
                        case ($raw_value !== '' && in_array($raw_value[0], ['"', "'"], true) && in_array($raw_value[strlen($raw_value) - 1], ['"', "'"], true)):
                            $value = trim(str_replace(['"', "'"], ['', ''], $raw_value));
                            break;
                        case (in_array($raw_value, ['true', 'false'], true)):
                            $value = $raw_value === 'true';
                            break;
                        case (is_numeric($raw_value)):
                            $value = (int) $raw_value;
                            break;
                        case ($raw_value !== '' && defined($raw_value)):
                            $value = ['type' => 'constant', 'value' => $raw_value];
                            break;
                        default:
                            $value = $raw_value;
                    }
                    $this->_data[trim($annotation_info[0])] = $value;
                }
            }
        }

        /**
         * @param string $property
         * @return bool
         */
        public function hasProperty(string $property): bool
        {
            return array_key_exists($property, $this->_data);
        }

        /**
         * @param string $property
         * @param mixed|null $default_value
         * @return string|int
         */
        public function getProperty(string $property, $default_value = null)
        {
            return ($this->hasProperty($property)) ? $this->_data[$property] : $default_value;
        }

        /**
         * @return array<string, string>
         */
        public function getProperties(): array
        {
            return $this->_data;
        }

    }
