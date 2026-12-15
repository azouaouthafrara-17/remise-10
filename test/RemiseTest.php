<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalcul100(): void
    {
        $remise = new Remise();
        $this->assertEquals(10, $remise->calcul(100));
    }

    public function testCalcul200(): void
    {
        $remise = new Remise();
        $this->assertEquals(20, $remise->calcul(200));
    }

    public function testCalculZero(): void
    {
        $remise = new Remise();
        $this->assertEquals(0, $remise->calcul(0));
    }

    public function testCalculDecimal(): void
    {
        $remise = new Remise();
        $this->assertEqualsWithDelta(4.99, $remise->calcul(49.90), 0.000001);
    }
}