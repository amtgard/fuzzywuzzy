<?php

namespace FuzzyWuzzy\Tests;

use FuzzyWuzzy\Fuzz;
use PHPUnit\Framework\TestCase;

class FuzzTest extends TestCase
{
    private Fuzz $fuzz;

    protected function setUp(): void
    {
        $this->fuzz = new Fuzz();
    }

    public function testRatio(): void
    {
        $this->assertEquals(100, $this->fuzz->ratio('mysister', 'mysister'));
        $this->assertEquals(0, $this->fuzz->ratio('mysister', ''));
        $this->assertEquals(0, $this->fuzz->ratio('', 'mysister'));
        $this->assertEquals(94, $this->fuzz->ratio('mysister', 'my sister'));
    }

    public function testRatioWithNullThrowsException(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $this->fuzz->ratio(null, 'test');
    }

    public function testPartialRatio(): void
    {
        $this->assertEquals(100, $this->fuzz->partialRatio('sister', 'my sister'));
        $this->assertEquals(100, $this->fuzz->partialRatio('my sister', 'sister'));
        $this->assertEquals(0, $this->fuzz->partialRatio('sister', ''));
    }

    public function testWeightedRatio(): void
    {
        $this->assertEquals(95, $this->fuzz->weightedRatio('The quick brown fox', 'quick brown fox'));
    }

    public function testTokenSortRatio(): void
    {
        $this->assertEquals(100, $this->fuzz->tokenSortRatio('marry me', 'me marry'));
    }

    public function testTokenSortPartialRatio(): void
    {
        $this->assertEquals(100, $this->fuzz->tokenSortPartialRatio('marry me', 'me marry yes'));
    }

    public function testTokenSetRatio(): void
    {
        $this->assertEquals(100, $this->fuzz->tokenSetRatio('marry me', 'me marry marry'));
    }

    public function testTokenSetPartialRatio(): void
    {
        $this->assertEquals(100, $this->fuzz->tokenSetPartialRatio('marry me', 'me marry marry yes'));
    }

    public function testRatioWithZeroString(): void
    {
        $this->assertEquals(100, $this->fuzz->ratio('0', '0'));
        $this->assertEquals(0, $this->fuzz->ratio('0', '1'));
    }
}
