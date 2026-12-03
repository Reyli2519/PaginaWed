<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        Http::fake([
            've.dolarapi.com/*' => Http::response(['promedio' => 932.09], 200),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Planes para PyMEs y Empresas');
    }
}
