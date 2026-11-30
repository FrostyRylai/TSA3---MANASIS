<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_about_page_identifies_the_developer_and_laravel(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSeeText('Ramcel Manasis')
            ->assertSeeText('Laravel 12')
            ->assertSeeText('MariaDB (XAMPP)');
    }
}
