<?php

    namespace b2db\Tests;

    use b2db\AnnotationSet;

    class AnnotationSetTest extends TestCase
    {

        public function testParsesAnnotationsAndIgnoresPhpDocTags(): void
        {
            $set = new AnnotationSet(<<<'DOC'
/**
 * @var string
 * @Table(name="b2db_test", class="\b2db\Tests\Fixtures\TestTable")
 * @Column(type="integer", not_null=true)
 * @Relates(class=RelatedEntity, collection=false, manytomany=false)
 * @Id
 */
DOC);

            $this->assertTrue($set->hasAnnotations());
            $this->assertFalse($set->hasAnnotation('var'));
            $this->assertSame('b2db_test', $set->getAnnotation('Table')->getProperty('name'));
            $this->assertSame('\\b2db\\Tests\\Fixtures\\TestTable', $set->getAnnotation('Table')->getProperty('class'));
            $this->assertSame('integer', $set->getAnnotation('Column')->getProperty('type'));
            $this->assertTrue($set->getAnnotation('Column')->getProperty('not_null'));
            $this->assertFalse($set->getAnnotation('Relates')->getProperty('collection'));
            $this->assertNotNull($set->getAnnotation('Id'));
        }

        public function testParsesAnnotationAtEndOfDocblock(): void
        {
            $set = new AnnotationSet('/** @Id');

            $this->assertTrue($set->hasAnnotation('Id'));
        }

        public function testEmptyDocblockHasNoAnnotations(): void
        {
            $set = new AnnotationSet('/** */');

            $this->assertFalse($set->hasAnnotations());
            $this->assertSame([], $set->getAnnotations());
            $this->assertNull($set->getAnnotation('Table'));
        }

    }
