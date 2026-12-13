<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_sends_guests_to_login(): void
    {
        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->get('/')->assertRedirect('http://localhost/login');
    }
}
