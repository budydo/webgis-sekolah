<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Setup the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Migrate the database
        $this->artisan('migrate:fresh');
        
        // Seed the database
        $this->artisan('db:seed', ['--class' => 'DatabaseSeeder']);
    }
}
