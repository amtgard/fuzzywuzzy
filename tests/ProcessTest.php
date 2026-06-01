<?php

namespace FuzzyWuzzy\Tests;

use FuzzyWuzzy\Process;
use FuzzyWuzzy\Fuzz;
use FuzzyWuzzy\Collection;
use PHPUnit\Framework\TestCase;

class ProcessTest extends TestCase
{
    private Process $process;
    private array $choices;

    protected function setUp(): void
    {
        $this->process = new Process();
        $this->choices = ['Atlanta Falcons', 'New York Jets', 'New York Giants', 'Dallas Cowboys'];
    }

    public function testExtract(): void
    {
        $matches = $this->process->extract('new york jets', $this->choices, null, null, 2);
        $this->assertInstanceOf(Collection::class, $matches);
        $this->assertCount(2, $matches);
        
        $arr = $matches->toArray();
        $this->assertEquals('New York Jets', $arr[0][0]);
        $this->assertEquals(100, $arr[0][1]);
        $this->assertEquals('New York Giants', $arr[1][0]);
    }

    public function testExtractBests(): void
    {
        $bests = $this->process->extractBests('new york jets', $this->choices, null, null, 80, 2);
        $this->assertCount(1, $bests);
        $this->assertEquals('New York Jets', $bests[0][0]);
    }

    public function testExtractOne(): void
    {
        $best = $this->process->extractOne('cowboys', $this->choices);
        $this->assertEquals('Dallas Cowboys', $best[0]);
        $this->assertEquals(90, $best[1]);

        $none = $this->process->extractOne('cowboys', $this->choices, null, null, 95);
        $this->assertNull($none);
    }

    public function testDedupe(): void
    {
        $dupes = ['Atlanta Falcons', 'Atlanta Falcon', 'New York Jets', 'New York Jet', 'Dallas Cowboys'];
        $deduped = $this->process->dedupe($dupes, 70);
        $this->assertContains('Atlanta Falcons', $deduped);
        $this->assertContains('New York Jets', $deduped);
        $this->assertContains('Dallas Cowboys', $deduped);
    }
}
