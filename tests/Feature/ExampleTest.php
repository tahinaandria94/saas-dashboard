<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_sublytic_landing_page_displays_the_product_and_primary_actions(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Sublytic')
            ->assertSee('Vos abonnements.')
            ->assertSee('Fonctionnalités')
            ->assertSee(route('register'))
            ->assertSee('Aperçu de démonstration');
    }
}
