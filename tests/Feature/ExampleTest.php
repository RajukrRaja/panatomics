<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Client feedback is published only after verification and permission.')
            ->assertDontSee('title="Google"', false)
            ->assertDontSee('Business Client')
            ->assertSee(route('how-we-work'))
            ->assertSee(route('contact'));
    }
}
