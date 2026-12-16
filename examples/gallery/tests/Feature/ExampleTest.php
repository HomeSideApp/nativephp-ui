<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_health_route_answers(): void
    {
        $this->get('/health')->assertStatus(200)->assertSee('ok');
    }
}
