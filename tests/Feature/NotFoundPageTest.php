<?php

namespace Tests\Feature;

use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    public function test_missing_page_has_branded_navigation_and_retains_404_status(): void
    {
        $this->get('/non-existent-page-qa-check')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('Back to Home')
            ->assertSee('Explore Packages')
            ->assertSee('href="' . route('home') . '"', false)
            ->assertSee('href="' . route('packages.index') . '"', false)
            ->assertSee('noindex, follow');
    }

    public function test_json_missing_page_retains_404_status(): void
    {
        $this->getJson('/non-existent-page-qa-check')->assertNotFound();
    }
}
