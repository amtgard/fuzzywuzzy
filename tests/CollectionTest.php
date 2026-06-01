<?php

namespace FuzzyWuzzy\Tests;

use FuzzyWuzzy\Collection;
use PHPUnit\Framework\TestCase;

class CollectionTest extends TestCase
{
    public function testConstructAndToArray(): void
    {
        $collection = new Collection(['a', 'b']);
        $this->assertEquals(['a', 'b'], $collection->toArray());
    }

    public function testAddAndContains(): void
    {
        $collection = new Collection();
        $this->assertTrue($collection->isEmpty());
        $collection->add('foo');
        $this->assertFalse($collection->isEmpty());
        $this->assertTrue($collection->contains('foo'));
        $this->assertFalse($collection->contains('bar'));
        $this->assertCount(1, $collection);
    }

    public function testDifference(): void
    {
        $c1 = new Collection(['a', 'b', 'c']);
        $diff = $c1->difference(['b', 'c', 'd']);
        $this->assertEquals(['a'], array_values($diff->toArray()));
    }

    public function testIntersection(): void
    {
        $c1 = new Collection(['a', 'b', 'c']);
        $intersect = $c1->intersection(['b', 'c', 'd']);
        $this->assertEquals(['b', 'c'], array_values($intersect->toArray()));
    }

    public function testFilter(): void
    {
        $c = new Collection([1, 2, 3, 4]);
        $filtered = $c->filter(fn($x) => $x % 2 === 0);
        $this->assertEquals([2, 4], array_values($filtered->toArray()));
    }

    public function testMap(): void
    {
        $c = new Collection([1, 2]);
        $mapped = $c->map(fn($x) => $x * 2);
        $this->assertEquals([2, 4], $mapped->toArray());
    }

    public function testJoin(): void
    {
        $c = new Collection(['foo', 'bar']);
        $this->assertEquals('foo-bar', $c->join('-'));
    }

    public function testArrayAccess(): void
    {
        $c = new Collection(['a', 'b']);
        $this->assertTrue(isset($c[0]));
        $this->assertEquals('a', $c[0]);
        $c[1] = 'z';
        $this->assertEquals('z', $c[1]);
        $c[] = 'new';
        $this->assertEquals('new', $c[2]);
        unset($c[0]);
        $this->assertFalse(isset($c[0]));
    }

    public function testReverseSortAndSlice(): void
    {
        $c = new Collection([3, 1, 2]);
        $sorted = $c->sort();
        $this->assertEquals([1, 2, 3], $sorted->toArray());

        $reversed = $sorted->reverse();
        $this->assertEquals([3, 2, 1], $reversed->toArray());

        $sliced = $reversed->slice(1, 2);
        $this->assertEquals([2, 1], array_values($sliced->toArray()));
    }

    public function testCoerceThrowsOnInvalidType(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Collection::coerce('invalid');
    }
}
