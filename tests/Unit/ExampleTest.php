<?php

namespace Trainner\Tests\Unit;

use Trainner\Tests\TestCase;

class ExampleTest extends TestCase
{
    /** @test */
    public function true_is_true(): void
    {
        $this->assertTrue(true);
    }

    /** @test */
    public function service_provider_is_loaded(): void
    {
        $this->assertArrayHasKey('trainner', $this->app);
    }
}
