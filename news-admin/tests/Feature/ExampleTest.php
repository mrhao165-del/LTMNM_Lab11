<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_public_home_page_is_available()
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lab 11');
    }

    public function test_login_page_is_available()
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Đăng nhập quản trị');
    }

    public function test_guest_is_redirected_from_admin()
    {
        $this->get('/admin')
            ->assertRedirect('/login');
    }
}
