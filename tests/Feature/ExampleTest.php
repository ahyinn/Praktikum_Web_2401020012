<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_tamu_diarahkan_ke_login(): void
    {
        $response = $this->get('/buku');

        $response->assertRedirect(route('login'));
    }
}