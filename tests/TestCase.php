<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // PHP 8.6 deprecates spl_object_hash() and the legacy session-handler
        // interface used by this Laravel release. Do not turn those notices
        // into test failures; production error reporting remains unchanged.
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }
}
