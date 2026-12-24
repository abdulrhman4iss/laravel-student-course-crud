<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Pages are protected by Authentication; CRUD tests run as Admin.
        // Auth/Authorization tests log out or switch roles explicitly.
        if (Schema::hasTable('users')) {
            $this->actingAs(User::factory()->admin()->create());
        }
    }
}
