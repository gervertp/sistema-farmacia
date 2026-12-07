<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_root_redirects_to_home_and_login_page_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('home'));

        $this->get('/login')->assertStatus(200);
    }
}
