<?php defined('BASEPATH') or exit('No direct script access allowed');

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.6.0
 * ---------------------------------------------------------------------------- */

/**
 * LNU: Attached Files Retention and Protected Download (README.md #26).
 *
 * Serves files attached to appointments. The uploads folder (storage/uploads) must not be reachable directly
 * through the web server, so every download goes through this controller, which checks that the requester may see
 * the appointment.
 *
 * Usage:
 *
 * attached_files/download?appointment_id=1&file=text.docx (logged-in backend users)
 *
 * attached_files/download?hash=abc123&file=text.docx (customers, with the appointment hash from their email)
 */
class Attached_files extends EA_Controller
{
    /**
     * Attached_files constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->model('appointments_model');

        $this->load->library('permissions');
    }

    /**
     * Send an attached file to the browser.
     */
    public function download(): void
    {
        $file_name = (string) $this->input->get('file');
        $hash = (string) $this->input->get('hash');
        $appointment_id = (string) $this->input->get('appointment_id');

        $appointment = null;

        if ($hash !== '') {
            $appointment = $this->find_appointment(['hash' => $hash]);
        } elseif (ctype_digit($appointment_id)) {
            $appointment = $this->find_appointment(['id' => (int) $appointment_id]);

            if ($appointment && !$this->permissions->has_appointment_access((int) session('user_id'), $appointment)) {
                abort(403, 'Forbidden');
                return;
            }
        }

        $file_path =
            $appointment && $file_name !== ''
                ? $this->appointments_model->get_attached_file_path((int) $appointment['id'], $file_name)
                : null;

        if (!$file_path || !is_file($file_path)) {
            abort(404, 'Not Found');
            return;
        }

        $this->send_file($file_path, basename($file_path));
    }

    /**
     * Find a customer appointment (not an unavailability).
     *
     * @param array $where
     *
     * @return array|null
     */
    protected function find_appointment(array $where): ?array
    {
        $appointment = $this->appointments_model
            ->query()
            ->where($where)
            ->where('is_unavailability', false)
            ->get()
            ->row_array();

        return $appointment ?: null;
    }

    /**
     * Stream the file as a download.
     *
     * The file is always sent as an attachment with a generic content type, so that the browser never renders an
     * uploaded file (e.g. HTML or SVG) as a page of this site.
     *
     * @param string $file_path
     * @param string $download_name
     */
    protected function send_file(string $file_path, string $download_name): void
    {
        $ascii_name = preg_replace('/[^A-Za-z0-9._ ()-]/u', '_', $download_name);

        // Discard anything already buffered so that only the file is sent.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/octet-stream');
        header(
            sprintf(
                'Content-Disposition: attachment; filename="%s"; filename*=UTF-8\'\'%s',
                $ascii_name,
                rawurlencode($download_name),
            ),
        );
        header('Content-Length: ' . filesize($file_path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');

        readfile($file_path);

        exit();
    }
}
