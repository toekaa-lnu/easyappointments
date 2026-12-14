<?php

namespace Tests\Unit\Model;

use Appointments_model;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\DatabaseTestCase;

/**
 * LNU: Attached Files Retention and Protected Download (README.md #26).
 *
 * The model is pointed at a temporary uploads folder, so no real files are touched.
 */
class AppointmentsModelAttachedFilesTest extends DatabaseTestCase
{
    private Appointments_model $model;

    private string $original_dir;

    private string $root;

    private string $uploads;

    protected function setUp(): void
    {
        parent::setUp();

        $this->CI->load->model('appointments_model');
        $this->CI->load->model('customers_model');
        $this->CI->load->model('services_model');

        $this->model = $this->CI->appointments_model;
        $this->original_dir = $this->model->attached_files_dir;

        $this->root = sys_get_temp_dir() . '/ea-test-' . uniqid();
        $this->uploads = $this->root . '/uploads';
        mkdir($this->uploads, 0777, true);

        $this->model->attached_files_dir = $this->uploads;
    }

    protected function tearDown(): void
    {
        $this->model->attached_files_dir = $this->original_dir;

        $entries = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($entries as $entry) {
            $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        }

        rmdir($this->root);

        parent::tearDown();
    }

    /**
     * Create an attached file for an appointment (or a loose file in the uploads folder when $appointment_id is
     * null), with the given age.
     */
    private function file(?int $appointment_id, string $name, string $age = 'now'): string
    {
        $directory = $appointment_id === null ? $this->uploads : $this->uploads . '/' . $appointment_id;

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $path = $directory . '/' . $name;
        file_put_contents($path, 'content');
        touch($path, strtotime($age));
        touch($directory, strtotime($age));

        return $path;
    }

    private function day(string $relative, string $time): string
    {
        return date('Y-m-d', strtotime($relative)) . ' ' . $time;
    }

    private function appointment_on(string $relative_day, string $start = '10:00', string $end = '11:00'): int
    {
        return $this->insert_appointment([
            'start_datetime' => $this->day($relative_day, $start),
            'end_datetime' => $this->day($relative_day, $end),
        ]);
    }

    private function missing_appointment_id(): int
    {
        return (int) $this->CI->db->select_max('id')->get('appointments')->row()->id + 1000;
    }

    public function testGetAttachedFilePathOnlyReturnsFilesOfTheAppointment(): void
    {
        $id = $this->insert_appointment();
        $other_id = $this->insert_appointment();
        $path = $this->file($id, 'text åäö.docx');
        $this->file($other_id, 'other.docx');

        $this->assertSame($path, $this->model->get_attached_file_path($id, 'text åäö.docx'));
        $this->assertNull($this->model->get_attached_file_path($id, 'missing.docx'));
        $this->assertNull($this->model->get_attached_file_path($id, '../' . $other_id . '/other.docx'));
        $this->assertNull($this->model->get_attached_file_path($id, '..'));
        $this->assertNull($this->model->get_attached_file_path($id, ''));
    }

    public function testDeleteRemovesTheFilesOfTheAppointment(): void
    {
        $id = $this->insert_appointment();
        $other_id = $this->insert_appointment();
        $this->file($id, 'mine.docx');
        $kept = $this->file($other_id, 'other.docx');

        $this->model->delete($id);

        $this->assertDirectoryDoesNotExist($this->uploads . '/' . $id);
        $this->assertFileExists($kept);
    }

    public function testPurgeWithZeroDaysRemovesFilesOfAppointmentsBeforeToday(): void
    {
        $yesterday = $this->appointment_on('yesterday', '10:00', '23:00');
        $today = $this->appointment_on('today', '00:00', '00:30');
        $tomorrow = $this->appointment_on('tomorrow');
        $this->file($yesterday, 'a.docx');
        $this->file($today, 'b.docx');
        $this->file($tomorrow, 'c.docx');

        $result = $this->model->purge_attached_files(0);

        $this->assertDirectoryDoesNotExist($this->uploads . '/' . $yesterday);
        $this->assertDirectoryExists($this->uploads . '/' . $today);
        $this->assertDirectoryExists($this->uploads . '/' . $tomorrow);
        $this->assertSame(1, $result['appointments']);
    }

    public function testPurgeKeepsFilesForTheRetentionDays(): void
    {
        $old = $this->appointment_on('-10 days');
        $recent = $this->appointment_on('-3 days');
        $this->file($old, 'a.docx');
        $this->file($recent, 'b.docx');

        $this->model->purge_attached_files(7);

        $this->assertDirectoryDoesNotExist($this->uploads . '/' . $old);
        $this->assertDirectoryExists($this->uploads . '/' . $recent);
    }

    public function testPurgeWithoutRetentionKeepsFilesOfEndedAppointments(): void
    {
        $old = $this->appointment_on('-10 days');
        $this->file($old, 'a.docx');

        $result = $this->model->purge_attached_files(null);

        $this->assertDirectoryExists($this->uploads . '/' . $old);
        $this->assertSame(0, $result['appointments']);
    }

    public function testPurgeRemovesOrphansOnlyWhenOldEnough(): void
    {
        $missing = $this->missing_appointment_id();
        $this->file($missing, 'a.docx', '-2 hours');
        $this->file($missing + 1, 'b.docx');
        $legacy = $this->file(null, '12345-legacy.docx', '-2 hours');
        $index = $this->file(null, 'index.html', '-2 hours');
        $htaccess = $this->file(null, '.htaccess', '-2 hours');

        $result = $this->model->purge_attached_files(null, 3600);

        $this->assertDirectoryDoesNotExist($this->uploads . '/' . $missing);
        $this->assertDirectoryExists($this->uploads . '/' . ($missing + 1));
        $this->assertFileDoesNotExist($legacy);
        $this->assertFileExists($index);
        $this->assertFileExists($htaccess);
        $this->assertSame(2, $result['orphans']);
    }

    public function testDeletingCustomerRemovesFilesOfTheirAppointments(): void
    {
        $customer_id = $this->insert_user(DB_SLUG_CUSTOMER);
        $id = $this->insert_appointment(['id_users_customer' => $customer_id]);
        $this->file($id, 'a.docx');

        $this->CI->customers_model->delete($customer_id);

        $this->assertDirectoryDoesNotExist($this->uploads . '/' . $id);
    }
}
