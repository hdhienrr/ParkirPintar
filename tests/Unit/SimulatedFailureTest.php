<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SimulatedFailureTest extends TestCase
{
    public function test_simulated_failure(): void
    {
        if (getenv('SIMULATE_FAIL') === 'true') {
            $this->fail('Simulasi kegagalan test untuk demo Jenkins');
        }

        $this->assertTrue(true);
    }
}
