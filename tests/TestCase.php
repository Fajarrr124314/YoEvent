<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Email admin khusus test (login satu pintu: admin = email di daftar ADMIN_GOOGLE_EMAILS). */
    protected const TEST_ADMIN_EMAIL = 'admin-test@example.com';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.google.admin_emails' => [self::TEST_ADMIN_EMAIL]]);
    }

    /**
     * Session admin yang sah, sama seperti hasil login Google dengan email admin.
     */
    protected function adminSession(): array
    {
        return ['admin_authenticated' => true, 'admin_email' => self::TEST_ADMIN_EMAIL];
    }
}
