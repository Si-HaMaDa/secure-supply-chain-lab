<?php

namespace Tests;

use App\Calculator;
use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase
{
    public function test_it_adds_two_numbers()
    {
        $calculator = new Calculator();
        $result = $calculator->add(10, 5);
        $this->assertSame(15, $result);
    }

    public function test_it_subtracts_two_numbers()
    {
        $calculator = new Calculator();
        $result = $calculator->subtract(10, 5);
        $this->assertSame(5, $result);
    }
}
