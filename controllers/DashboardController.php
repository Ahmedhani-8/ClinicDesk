<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class DashboardController
{
    public function get($action)
    {
        if (!Auth::check()) {
            redirect('index.php?page=auth&action=login');
        }
        $user = Auth::currentUser();
        $role = Auth::role();
        $appointmentModel = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();
        $doctorModel = new DoctorModel();

        $data = [
            'role' => $role,
            'user' => $user,
            'todayCount' => 0,
            'monthCount' => 0,
            'pendingCount' => 0,
            'completedCount' => 0,
            'upcoming' => [],
            'recent' => [],
            'prescriptionCount' => 0,
            'weekStats' => [],
            'nextAppointment' => null,
        ];

        $db = Database::getInstance();

        if ($role === 'admin') {
            $rows = $db->query('SELECT role, COUNT(*) as total FROM users GROUP BY role');
            $data['userCounts'] = $rows instanceof mysqli_result ? $rows->fetch_all(MYSQLI_ASSOC) : [];
            if ($rows instanceof mysqli_result) {
                $rows->free();
            }
            $todayRows = $db->query('SELECT COUNT(*) as c FROM appointments WHERE appt_date = CURDATE()');
            $todayRow = $todayRows instanceof mysqli_result ? $todayRows->fetch_assoc() : [];
            if ($todayRows instanceof mysqli_result) {
                $todayRows->free();
            }
            $data['todayCount'] = (int) ($todayRow['c'] ?? 0);
            $data['recent'] = $appointmentModel->recentFive();
            $data['weekStats'] = $appointmentModel->countByStatusForWeek();
        } elseif ($role === 'doctor') {
            $doctor = $doctorModel->findByUserIdRaw((int) $user['id']);
            if ($doctor) {
                $doctorId = (int) $doctor['id'];
                $data['todayAppointments'] = $appointmentModel->getTodayByDoctor($doctorId);
                $data['todayCount'] = count($data['todayAppointments']);
                $data['monthCount'] = $appointmentModel->countDoctorMonthByStatus($doctorId);
                $data['pendingCount'] = $appointmentModel->countDoctorMonthByStatus($doctorId, 'pending');
                $data['completedCount'] = $appointmentModel->countDoctorMonthByStatus($doctorId, 'completed');
                $data['upcoming'] = $appointmentModel->getUpcomingByDoctor($doctorId, 5);
            }
        } else {
            $patientId = (int) $user['id'];
            $data['activeCount'] = $appointmentModel->countActiveByPatient($patientId);
            $data['completedCount'] = $appointmentModel->countCompletedByPatient($patientId);
            $data['prescriptionCount'] = count($prescriptionModel->getByPatient($patientId));
            $data['nextAppointment'] = $appointmentModel->getNextForPatient($patientId);
            $data['upcoming'] = $appointmentModel->getByPatient($patientId, 1, ['status' => '']);
        }

        $pageTitle = 'Dashboard';
        require __DIR__ . '/../views/dashboard.php';
    }
}
