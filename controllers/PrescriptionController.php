<?php

require_once __DIR__ . '/../core/Auth.php';

require_once __DIR__ . '/../core/CSRF.php';

require_once __DIR__ . '/../models/DoctorModel.php';

require_once __DIR__ . '/../models/AppointmentModel.php';

require_once __DIR__ . '/../models/PrescriptionModel.php';



class PrescriptionController

{

    private function getDoctorOrRedirect(): array

    {

        Auth::requireRole('doctor');

        $user = Auth::currentUser();

        $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);

        if (!$doctor) {

            flash('error', 'Doctor profile not found');

            redirect('index.php?page=dashboard&action=index');

        }



        return $doctor;

    }



    private function findEligibleAppointment(int $doctorId, int $appointmentId): ?array

    {

        if ($appointmentId <= 0) {

            return null;

        }



        $appt = (new AppointmentModel())->findById($appointmentId);

        if (!$appt || (int) $appt['doctor_id'] !== $doctorId) {

            return null;

        }

        if (($appt['status'] ?? '') !== 'completed') {

            return null;

        }

        if (!empty($appt['prescription_id'])) {

            return null;

        }



        return $appt;

    }



    private function createRedirectUrl(int $appointmentId = 0): string

    {

        $url = 'index.php?page=prescriptions&action=create';

        if ($appointmentId > 0) {

            $url .= '&appointment_id=' . $appointmentId;

        }



        return $url;

    }



    private function handlePrescriptionUpload(int $appointmentId): ?string

    {

        if (empty($_FILES['prescription_file']['tmp_name'])) {

            return null;

        }



        $f = $_FILES['prescription_file'];

        if (($f['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {

            flash('error', 'File upload failed');

            redirect($this->createRedirectUrl($appointmentId));

        }

        if (($f['size'] ?? 0) > MAX_PRESCRIPTION_BYTES) {

            flash('error', 'File too large (max 3MB)');

            redirect($this->createRedirectUrl($appointmentId));

        }



        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->file($f['tmp_name']);

        if ($mime !== 'application/pdf') {

            flash('error', 'Only PDF allowed');

            redirect($this->createRedirectUrl($appointmentId));

        }



        $destDir = __DIR__ . '/../public/uploads/prescriptions';

        if (!is_dir($destDir)) {

            mkdir($destDir, 0755, true);

        }



        $filename = 'prescription_' . $appointmentId . '_' . time() . '.pdf';

        $dest = $destDir . '/' . $filename;

        if (!move_uploaded_file($f['tmp_name'], $dest)) {

            flash('error', 'Upload failed');

            redirect($this->createRedirectUrl($appointmentId));

        }



        return 'public/uploads/prescriptions/' . $filename;

    }



    public function index()

    {

        Auth::requireRole('admin', 'doctor', 'patient');

        $user = Auth::currentUser();

        $model = new PrescriptionModel();

        $canAddPrescription = false;



        if (Auth::role() === 'admin') {

            $prescriptions = $model->getAll();

        } elseif (Auth::role() === 'doctor') {

            $doctor = (new DoctorModel())->findByUserIdRaw((int) $user['id']);

            $prescriptions = $doctor ? $model->getByDoctor((int) $doctor['id']) : [];

            $canAddPrescription = $doctor && !empty((new AppointmentModel())->getCompletedWithoutPrescription((int) $doctor['id']));

        } else {

            $prescriptions = $model->getByPatient((int) $user['id']);

        }



        $pageTitle = 'Prescriptions';

        $useDataTables = true;

        require __DIR__ . '/../views/prescriptions/index.php';

    }



    public function create()

    {

        $doctor = $this->getDoctorOrRedirect();

        $doctorId = (int) $doctor['id'];

        $appointmentModel = new AppointmentModel();

        $appointments = $appointmentModel->getCompletedWithoutPrescription($doctorId);

        $selectedAppointmentId = (int) ($_GET['appointment_id'] ?? ($_POST['appointment_id'] ?? 0));

        $lockedAppointment = $this->findEligibleAppointment($doctorId, $selectedAppointmentId);



        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {

                flash('error', 'Invalid CSRF token');

                redirect($this->createRedirectUrl($selectedAppointmentId));

            }



            $appointment_id = (int) ($_POST['appointment_id'] ?? 0);

            $appt = $this->findEligibleAppointment($doctorId, $appointment_id);

            if (!$appt) {

                flash('error', 'Prescription is allowed only for completed appointments that belong to you and have no prescription yet');

                redirect($this->createRedirectUrl($selectedAppointmentId));

            }



            $diagnosis = trim($_POST['diagnosis'] ?? '');

            $medications = trim($_POST['medications'] ?? '');

            $notes = trim($_POST['notes'] ?? '');

            if ($diagnosis === '' || $medications === '') {

                flash('error', 'Missing required fields');

                redirect($this->createRedirectUrl($appointment_id));

            }



            $file_path = $this->handlePrescriptionUpload($appointment_id);

            $id = (new PrescriptionModel())->create([

                'appointment_id' => $appointment_id,

                'diagnosis' => $diagnosis,

                'medications' => $medications,

                'notes' => $notes !== '' ? $notes : null,

                'file_path' => $file_path,

            ]);



            if (!$id) {

                flash('error', 'Could not add prescription');

                redirect($this->createRedirectUrl($appointment_id));

            }



            flash('success', 'Prescription added');

            redirect('index.php?page=prescriptions&action=index');

        }



        if ($selectedAppointmentId > 0 && !$lockedAppointment) {

            flash('error', 'You cannot add a prescription for this appointment');

            redirect('index.php?page=appointments&action=index');

        }



        $pageTitle = 'Add Prescription';

        $noEligibleAppointments = empty($appointments);

        require __DIR__ . '/../views/prescriptions/form.php';

    }



    public function add()

    {

        $this->create();

    }

}

