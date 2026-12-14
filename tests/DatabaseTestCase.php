<?php

namespace Tests;

use CI_Controller;
use EA_Controller;

/**
 * Parent test case for tests that use the database.
 *
 * Every test runs inside a transaction that is rolled back afterwards, so the database is left as it was. The tests
 * need an installed database (php index.php console install), which also provides the sample provider, customer and
 * service they build on.
 */
abstract class DatabaseTestCase extends TestCase
{
    protected EA_Controller|CI_Controller $CI;

    protected function setUp(): void
    {
        parent::setUp();

        $this->CI = &get_instance();

        $this->CI->db->trans_begin();
    }

    protected function tearDown(): void
    {
        $this->CI->db->trans_rollback();

        parent::tearDown();
    }

    /**
     * Get the ID of a role by its slug.
     */
    protected function role_id(string $slug): int
    {
        return (int) $this->CI->db->get_where('roles', ['slug' => $slug])->row()->id;
    }

    /**
     * Insert a minimal user with the given role and return its ID.
     */
    protected function insert_user(string $role_slug, string $first_name = 'Test'): int
    {
        $this->CI->db->insert('users', [
            'first_name' => $first_name,
            'last_name' => 'User',
            'email' => uniqid('test-', true) . '@example.org',
            'timezone' => 'UTC',
            'language' => 'english',
            'id_roles' => $this->role_id($role_slug),
        ]);

        $user_id = (int) $this->CI->db->insert_id();

        if ($role_slug !== DB_SLUG_CUSTOMER) {
            $this->CI->db->insert('user_settings', ['id_users' => $user_id, 'username' => 'test' . $user_id]);
        }

        return $user_id;
    }

    /**
     * Get the ID of the first user with the given role, created by the installation.
     */
    protected function first_user_id(string $role_slug): int
    {
        $user = $this->CI->db->get_where('users', ['id_roles' => $this->role_id($role_slug)], 1)->row();

        if (!$user) {
            $this->markTestSkipped('The database has no ' . $role_slug . ': run "php index.php console install".');
        }

        return (int) $user->id;
    }

    /**
     * Set a setting value (rolled back with the transaction).
     */
    protected function set_setting(string $name, string $value): void
    {
        setting([$name => $value]);
    }

    /**
     * Insert an appointment and return its ID.
     */
    protected function insert_appointment(array $values = []): int
    {
        $service = $this->CI->db->get('services', 1)->row();

        if (!$service) {
            $this->markTestSkipped('The database has no service: run "php index.php console install".');
        }

        $this->CI->db->insert(
            'appointments',
            array_merge(
                [
                    'book_datetime' => date('Y-m-d H:i:s'),
                    'start_datetime' => date('Y-m-d H:i:s', strtotime('+1 day')),
                    'end_datetime' => date('Y-m-d H:i:s', strtotime('+1 day +1 hour')),
                    'id_users_provider' => $this->first_user_id(DB_SLUG_PROVIDER),
                    'id_users_customer' => $this->first_user_id(DB_SLUG_CUSTOMER),
                    'id_services' => (int) $service->id,
                    'hash' => md5(uniqid('', true)),
                    'is_unavailability' => 0,
                ],
                $values,
            ),
        );

        return (int) $this->CI->db->insert_id();
    }
}
