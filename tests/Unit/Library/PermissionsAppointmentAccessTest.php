<?php

namespace Tests\Unit\Library;

use Permissions;
use Tests\DatabaseTestCase;

/**
 * LNU: Who may see an appointment, and so download its attached files (README.md #26).
 */
class PermissionsAppointmentAccessTest extends DatabaseTestCase
{
    private Permissions $permissions;

    private int $provider_id;

    private array $appointment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->CI->load->library('permissions');

        $this->permissions = $this->CI->permissions;
        $this->provider_id = $this->insert_user(DB_SLUG_PROVIDER, 'Own');
        $this->appointment = ['id_users_provider' => $this->provider_id];

        $this->set_setting('provider_extended_backend_permissions', '0');
    }

    public function testAdminHasAccess(): void
    {
        $admin_id = $this->first_user_id(DB_SLUG_ADMIN);

        $this->assertTrue($this->permissions->has_appointment_access($admin_id, $this->appointment));
    }

    public function testProviderHasAccessToOwnAppointment(): void
    {
        $this->assertTrue($this->permissions->has_appointment_access($this->provider_id, $this->appointment));
    }

    public function testOtherProviderHasNoAccess(): void
    {
        $other_id = $this->insert_user(DB_SLUG_PROVIDER, 'Other');

        $this->assertFalse($this->permissions->has_appointment_access($other_id, $this->appointment));
    }

    public function testOtherProviderHasAccessWithExtendedBackendPermissions(): void
    {
        $other_id = $this->insert_user(DB_SLUG_PROVIDER, 'Other');
        $this->set_setting('provider_extended_backend_permissions', '1');

        $this->assertTrue($this->permissions->has_appointment_access($other_id, $this->appointment));
    }

    public function testSecretaryHasAccessOnlyForTheirProviders(): void
    {
        $secretary_id = $this->insert_user(DB_SLUG_SECRETARY);

        $this->assertFalse($this->permissions->has_appointment_access($secretary_id, $this->appointment));

        $this->CI->db->insert('secretaries_providers', [
            'id_users_secretary' => $secretary_id,
            'id_users_provider' => $this->provider_id,
        ]);

        $this->assertTrue($this->permissions->has_appointment_access($secretary_id, $this->appointment));
    }

    public function testCustomerAndAnonymousHaveNoAccess(): void
    {
        $customer_id = $this->insert_user(DB_SLUG_CUSTOMER);

        $this->assertFalse($this->permissions->has_appointment_access($customer_id, $this->appointment));
        $this->assertFalse($this->permissions->has_appointment_access(0, $this->appointment));
    }
}
