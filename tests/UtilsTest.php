<?php

namespace FuzzyWuzzy\Tests;

use FuzzyWuzzy\Utils;
use FuzzyWuzzy\StringProcessor;
use PHPUnit\Framework\TestCase;

class UtilsTest extends TestCase
{
    public function testIntr(): void
    {
        $this->assertEquals(5, Utils::intr(5.4));
        $this->assertEquals(5, Utils::intr(5.6));
    }

    public function testFullProcess(): void
    {
        $this->assertEquals('hello  world', Utils::fullProcess(' Hello, World! '));
        $this->assertEquals('', Utils::fullProcess(null));
        $this->assertEquals('', Utils::fullProcess(''));
        $this->assertEquals('0', Utils::fullProcess('0'));
    }

    public function testValidateString(): void
    {
        $this->assertTrue(Utils::validateString('test'));
        $this->assertFalse(Utils::validateString(''));
        $this->assertFalse(Utils::validateString(null));
        $this->assertFalse(Utils::validateString(123));
    }

    public function testStringProcessorJoinAndSplit(): void
    {
        $joined = StringProcessor::join(['foo', 'bar'], '-');
        $this->assertEquals('foo-bar', $joined);

        $split = StringProcessor::split('foo-bar', '-');
        $this->assertEquals(['foo', 'bar'], $split->toArray());
    }

    public function testStringProcessorUpcaseDowncase(): void
    {
        $this->assertEquals('FOO', StringProcessor::upcase('foo'));
        $this->assertEquals('foo', StringProcessor::downcase('FOO'));
    }
}
