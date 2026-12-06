<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_welcome_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('start'));
        $this->get(route('start'))->assertOk()->assertSee('DuLeVibeCord');
    }
}
