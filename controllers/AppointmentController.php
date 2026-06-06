<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/Paginator.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

class AppointmentController
{
    private function filtersFromRequest(): array
    {
        return array_filter([
            'doctor_id' => !empty($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : null,
            'status' => $_GET['status'] ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? '',
            'patient_name' => trim($_GET['patient_name'] ?? ''),
        ], fn($v) => $v !== null && $v !== '');
    }

    public function index()
    {
        Auth::requireRole('admin', 'doctor', 'patient');
        $user = Auth::currentUser();
        $role = Auth::role();
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $filters = $this->filtersFromRequest();
        $appointmentModel = new AppointmentModel();
        $doctors = (new DoctorModel())->getDropdown();

        if ($role === 'admin') {
            $total = $appointmentModel->countFiltered('admin', null, $filters);
            $appointments = $appointmentModel->getAll($page, $filters);
        } elseif ($role === 'doctor') {
            $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);
            $doctorId = (int) ($doctor['id'] ?? 0);
            $total = $doctorId ? $appointmentModel->countFiltered('doctor', $doctorId, $filters) : 0;
            $appointments = $doctorId ? $appointmentModel->getByDoctor($doctorId, $page, $filters) : [];
            $todayAppointments = $doctorId ? $appointmentModel->getTodayByDoctor($doctorId) : [];
        } else {
            $total = $appointmentModel->countFiltered('patient', (int) $user['id'], $filters);
            $appointments = $appointmentModel->getByPatient((int) $user['id'], $page, $filters);
        }

        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $pageTitle = 'Appointments';
        $useDataTables = true;
        require __DIR__ . '/../views/appointments/index.php';
    }

    public function show()
    {
        Auth::requireRole('admin', 'doctor', 'patient');
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            flash('error', 'Appointment not found');
            redirect('index.php?page=appointments&action=index');
        }

        $appointment = (new AppointmentModel())->findById($id);
        if (!$appointment) {
            flash('error', 'Appointment not found');
            redirect('index.php?page=appointments&action=index');
        }

        $user = Auth::currentUser();
        $role = Auth::role();
        if ($role === 'patient' && (int) $appointment['patient_id'] !== (int) $user['id']) {
            header('HTTP/1.1 403 Forbidden');
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
        if ($role === 'doctor') {
            $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);
            if (!$doctor || (int) $doctor['id'] !== (int) $appointment['doctor_id']) {
                header('HTTP/1.1 403 Forbidden');
                require __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        $prescription = (new PrescriptionModel())->findByAppointmentId($id);
        $pageTitle = 'Appointment Details';
        require __DIR__ . '/../views/appointments/show.php';
    }

    public function create()
    {
        Auth::requireRole('patient');
        $user = Auth::currentUser();
        $doctors = (new DoctorModel())->getDropdown();
        $selectedDoctorId = (int) ($_GET['doctor_id'] ?? ($_POST['doctor_id'] ?? 0));
        $availableDays = $selectedDoctorId ? (new DoctorModel())->getAvailableDays($selectedDoctorId) : [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=appointments&action=create');
            }
            $doctor_id = (int) ($_POST['doctor_id'] ?? 0);
            $appt_date = $_POST['appt_date'] ?? '';
            $appt_time = $_POST['appt_time'] ?? '';
            $reason = trim($_POST['reason'] ?? '');
            $doctor = (new DoctorModel())->findById($doctor_id);
            if (!$doctor || !$appt_date || !$appt_time) {
                flash('error', 'Missing fields');
                redirect('index.php?page=appointments&action=create');
            }
            if ($appt_date < date('Y-m-d')) {
                flash('error', 'Appointment date cannot be in the past');
                redirect('index.php?page=appointments&action=create');
            }
            $dow = date('D', strtotime($appt_date));
            $days = (new DoctorModel())->getAvailableDays($doctor_id);
            if (!in_array($dow, $days, true)) {
                flash('error', 'Selected day is not available for this doctor');
                redirect('index.php?page=appointments&action=create');
            }
            if (!in_array($appt_time, appointmentTimeSlots(), true)) {
                flash('error', 'Invalid time slot');
                redirect('index.php?page=appointments&action=create');
            }
            if ((new AppointmentModel())->hasConflict($doctor_id, $appt_date, $appt_time)) {
                flash('error', 'This slot is already booked, please choose another time.');
                redirect('index.php?page=appointments&action=create');
            }
            $ok = (new AppointmentModel())->book([
                'patient_id' => $user['id'],
                'doctor_id' => $doctor_id,
                'appt_date' => $appt_date,
                'appt_time' => $appt_time,
                'reason' => $reason,
            ]);
            flash($ok ? 'success' : 'error', $ok ? 'Appointment booked' : 'Could not book appointment');
            redirect('index.php?page=appointments&action=index');
        }

        $pageTitle = 'Book Appointment';
        require __DIR__ . '/../views/appointments/form.php';
    }

    public function book()
    {
        $this->create();
    }

    public function updateStatus()
    {
        Auth::requireRole('admin', 'doctor');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token');
            redirect('index.php?page=appointments&action=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $notes = trim($_POST['doctor_notes'] ?? '');
        $allowed = ['confirmed', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Invalid status');
            redirect('index.php?page=appointments&action=index');
        }

        $appointmentModel = new AppointmentModel();
        $appt = $appointmentModel->findById($id);
        if (!$appt) {
            flash('error', 'Appointment not found');
            redirect('index.php?page=appointments&action=index');
        }

        $user = Auth::currentUser();
        if (Auth::role() === 'doctor') {
            $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);
            if (!$doctor || (int) $doctor['id'] !== (int) $appt['doctor_id']) {
                header('HTTP/1.1 403 Forbidden');
                require __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        $appointmentModel->updateStatus($id, $status, $notes);
        flash('success', 'Appointment updated');
        redirect('index.php?page=appointments&action=index');
    }

    public function cancel()
    {
        Auth::requireRole('admin', 'doctor', 'patient');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token');
            redirect('index.php?page=appointments&action=index');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $appointmentModel = new AppointmentModel();
        $appt = $appointmentModel->findById($id);
        if (!$appt) {
            flash('error', 'Appointment not found');
            redirect('index.php?page=appointments&action=index');
        }
        $user = Auth::currentUser();
        if (Auth::role() === 'patient') {
            if ((int) $appt['patient_id'] !== (int) $user['id'] || $appt['status'] !== 'pending') {
                header('HTTP/1.1 403 Forbidden');
                require __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }
        if (Auth::role() === 'doctor') {
            $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);
            if (!$doctor || (int) $doctor['id'] !== (int) $appt['doctor_id']) {
                header('HTTP/1.1 403 Forbidden');
                require __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }
        $appointmentModel->cancel($id);
        flash('success', 'Appointment cancelled');
        redirect('index.php?page=appointments&action=index');
    }
}
