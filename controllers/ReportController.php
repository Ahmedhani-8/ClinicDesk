<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class ReportController
{
    public function index()
    {
        Auth::requireRole('admin');
        $from = $_GET['start_date'] ?? date('Y-m-d', strtotime('-14 days'));
        $to = $_GET['end_date'] ?? date('Y-m-d');
        $doctorId = !empty($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : null;
        $status = $_GET['status'] ?? null;

        if ($from > $to) {
            flash('error', 'Start date must be before or equal to end date');
            redirect('index.php?page=reports&action=index');
        }

        $appointments = (new AppointmentModel())->findByDoctorAndDateRange($doctorId, $from, $to, $status);
        $summary = [];
        foreach ($appointments as $a) {
            $summary[$a['status']] = ($summary[$a['status']] ?? 0) + 1;
        }
        $doctors = (new DoctorModel())->getDropdown();
        $pageTitle = 'Reports';
        $useDataTables = true;
        require __DIR__ . '/../views/reports/index.php';
    }

    public function export()
    {
        Auth::requireRole('admin');
        $doctorId = !empty($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : null;
        $from = $_GET['start_date'] ?? null;
        $to = $_GET['end_date'] ?? null;
        $status = $_GET['status'] ?? null;

        if (!$from || !$to || $from > $to) {
            flash('error', 'Valid date range is required');
            redirect('index.php?page=reports&action=index');
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Patient', 'Doctor', 'Specialization', 'Date', 'Time', 'Status', 'Reason']);
        $rows = (new AppointmentModel())->findByDoctorAndDateRange($doctorId, $from, $to, $status);
        foreach ($rows as $r) {
            fputcsv($out, [$r['patient_name'], $r['doctor_name'], $r['specialization'], $r['appt_date'], $r['appt_time'], $r['status'], $r['reason']]);
        }
        fclose($out);
        exit;
    }
}
