<?php

    namespace b2db\Tests;

    use b2db\Annotation;

    class AnnotationTest extends TestCase
    {

        public function testParsesTypedPropertiesAndEmptyValues(): void
        {
            $annotation = new Annotation('Table', ' name="demo", class=DemoClass, primary=true, count=42, empty=, label=Hello=World');

            $this->assertSame('demo', $annotation->getProperty('name'));
            $this->assertSame('DemoClass', $annotation->getProperty('class'));
            $this->assertTrue($annotation->getProperty('primary'));
            $this->assertSame(42, $annotation->getProperty('count'));
            $this->assertSame('', $annotation->getProperty('empty'));
            $this->assertSame('Hello=World', $annotation->getProperty('label'));
            $this->assertSame('fallback', $annotation->getProperty('missing', 'fallback'));
            $this->assertTrue($annotation->hasProperty('name'));
            $this->assertFalse($annotation->hasProperty('missing'));
        }

        public function testUnquotedBooleanIsFalse(): void
        {
            $annotation = new Annotation('Column', 'not_null=false, collection=false');

            $this->assertFalse($annotation->getProperty('not_null'));
            $this->assertFalse($annotation->getProperty('collection'));
        }

    }
