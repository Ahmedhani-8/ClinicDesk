<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

class DoctorController
{
    private function saveDoctorPhoto(array $file): string|false|null
    {
        $destDir = __DIR__ . '/../public/uploads/doctor_photos';
        $saved = saveUploadedImage($file, $destDir, 'doctor');
        if ($saved === false) {
            flash('error', 'Only JPEG/PNG images up to 1MB are allowed');
            return false;
        }
        if ($saved === null) {
            return null;
        }
        return uploadPublicPath($saved);
    }

    public function list()
    {
        Auth::requireRole('admin');
        $doctors = (new DoctorModel())->getAll();
        $pageTitle = 'Doctors';
        $useDataTables = true;
        require __DIR__ . '/../views/doctors/index.php';
    }

    public function create()
    {
        Auth::requireRole('admin');
        $specializations = (new SpecializationModel())->getAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=doctors&action=create');
            }

            $name = trim($_POST['name'] ?? '');
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = trim($_POST['password'] ?? '');
            if ($name === '' || $email === '' || $password === '' || (int) ($_POST['specialization_id'] ?? 0) <= 0) {
                flash('error', 'Name, email, password and specialization are required');
                redirect('index.php?page=doctors&action=create');
            }

            $photoPath = $this->saveDoctorPhoto($_FILES['photo'] ?? []);
            if ($photoPath === false) {
                redirect('index.php?page=doctors&action=create');
            }

            $userId = (new UserModel())->create([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => 'doctor',
                'phone' => trim($_POST['phone'] ?? ''),
                'avatar' => $photoPath,
                'is_active' => 1,
            ]);
            if (!$userId) {
                flash('error', 'Could not create doctor user');
                redirect('index.php?page=doctors&action=create');
            }

            $id = (new DoctorModel())->create([
                'user_id' => $userId,
                'specialization_id' => (int) $_POST['specialization_id'],
                'bio' => trim($_POST['bio'] ?? ''),
                'consultation_fee' => (float) ($_POST['consultation_fee'] ?? 0),
                'available_days' => implode(',', array_filter($_POST['available_days'] ?? [])),
            ]);
            flash($id ? 'success' : 'error', $id ? 'Doctor created' : 'Could not create doctor');
            redirect('index.php?page=doctors&action=list');
        }
        $doctor = null;
        $formAction = 'create';
        $pageTitle = 'Create Doctor';
        require __DIR__ . '/../views/doctors/form.php';
    }

    public function edit()
    {
        Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $model = new DoctorModel();
        $doctor = $model->findById($id);
        $specializations = (new SpecializationModel())->getAll();
        if (!$doctor) {
            flash('error', 'Doctor not found');
            redirect('index.php?page=doctors&action=list');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=doctors&action=edit&id=' . $id);
            }
            if ((int) ($_POST['specialization_id'] ?? 0) <= 0) {
                flash('error', 'Specialization is required');
                redirect('index.php?page=doctors&action=edit&id=' . $id);
            }
            $photoPath = $this->saveDoctorPhoto($_FILES['photo'] ?? []);
            if ($photoPath === false) {
                redirect('index.php?page=doctors&action=edit&id=' . $id);
            }
            if ($photoPath !== null) {
                (new UserModel())->updateAvatar((int) $doctor['user_id'], $photoPath);
            }
            $model->update($id, [
                'specialization_id' => (int) $_POST['specialization_id'],
                'bio' => trim($_POST['bio'] ?? ''),
                'consultation_fee' => (float) ($_POST['consultation_fee'] ?? 0),
                'available_days' => implode(',', array_filter($_POST['available_days'] ?? [])),
            ]);
            flash('success', 'Doctor updated');
            redirect('index.php?page=doctors&action=list');
        }
        $formAction = 'edit&id=' . $id;
        $pageTitle = 'Edit Doctor';
        require __DIR__ . '/../views/doctors/form.php';
    }

    public function dashboardSchedule()
    {
        Auth::requireRole('doctor');
        $user = Auth::currentUser();
        $doctor = (new DoctorModel())->findByUserId((int) $user['id']);
        $appointments = $doctor ? (new AppointmentModel())->getByDoctor((int) $doctor['id']) : [];
        $pageTitle = 'My Schedule';
        $useDataTables = true;
        require __DIR__ . '/../views/doctors/schedule.php';
    }

    public function updateStatus()
    {
        Auth::requireRole('doctor');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token');
            redirect('index.php?page=doctors&action=dashboardSchedule');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        $notes = trim($_POST['doctor_notes'] ?? '');
        $user = Auth::currentUser();
        $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);
        $appointment = (new AppointmentModel())->findById($id);
        if (!$doctor || !$appointment || (int) $appointment['doctor_id'] !== (int) $doctor['id']) {
            header('HTTP/1.1 403 Forbidden');
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
        (new AppointmentModel())->updateStatus($id, $status, $notes);
        flash('success', 'Appointment updated');
        redirect('index.php?page=doctors&action=dashboardSchedule');
    }
}
