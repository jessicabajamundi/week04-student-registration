<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test that root renders the welcome landing page with Log In and Sign Up choices.
     */
    public function test_the_application_renders_welcome_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Welcome to the');
        $response->assertSee('University Portal');
        $response->assertSee('Log In');
        $response->assertSee('Sign Up');
    }
}
