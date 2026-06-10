<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

class FileController
{
    public function avatar()
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $path = str_replace('\\', '/', (string) ($_GET['path'] ?? ''));
        if ($path === '' || str_contains($path, '..')) {
            header('HTTP/1.1 404 Not Found');
            exit;
        }

        $allowedPrefixes = ['public/uploads/doctor_photos/', 'public/uploads/avatars/'];
        $allowed = false;
        foreach ($allowedPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $allowed = true;
                break;
            }
        }
        if (!$allowed) {
            header('HTTP/1.1 403 Forbidden');
            exit;
        }

        $full = __DIR__ . '/../' . $path;
        if (!is_file($full)) {
            header('HTTP/1.1 404 Not Found');
            exit;
        }

        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => null,
        };
        if ($mime === null) {
            header('HTTP/1.1 403 Forbidden');
            exit;
        }

        header('Content-Type: ' . $mime);
        header('Cache-Control: private, max-age=86400');
        readfile($full);
        exit;
    }

    public function prescription()
    {
        Auth::requireRole('doctor', 'patient');
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('HTTP/1.1 404 Not Found');
            echo 'Not found';
            exit;
        }
        $pm = new PrescriptionModel();
        $pres = $pm->findByAppointmentId($id);
        if (!$pres) {
            header('HTTP/1.1 404 Not Found');
            echo 'Not found';
            exit;
        }
        $user = Auth::currentUser();
        $role = Auth::role();

        $rows = Database::getInstance()->query('SELECT a.patient_id, d.user_id as doctor_user_id FROM appointments a JOIN doctors d ON d.id = a.doctor_id WHERE a.id = ?', 'i', [$id]);
        $res = $rows instanceof mysqli_result ? $rows->fetch_assoc() : null;
        if ($rows instanceof mysqli_result) {
            $rows->free();
        }
        if (!$res) {
            header('HTTP/1.1 404 Not Found');
            echo 'Not found';
            exit;
        }

        $allowed = false;
        if ($role === 'patient' && (int) $res['patient_id'] === (int) $user['id']) {
            $allowed = true;
        }
        if ($role === 'doctor' && (int) $res['doctor_user_id'] === (int) $user['id']) {
            $allowed = true;
        }
        if (!$allowed) {
            header('HTTP/1.1 403 Forbidden');
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }

        if (empty($pres['file_path']) || !file_exists(__DIR__ . '/../' . $pres['file_path'])) {
            flash('error', 'Prescription file is missing');
            redirect('index.php?page=prescriptions&action=index');
        }

        $full = __DIR__ . '/../' . $pres['file_path'];
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');
        readfile($full);
        exit;
    }
}
