<?php
require_once __DIR__ . '/BaseModel.php';

class PrescriptionModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->execute('SELECT pr.*, a.appt_date, d.user_id as doctor_user_id, u.name as doctor_name FROM prescriptions pr JOIN appointments a ON a.id = pr.appointment_id JOIN doctors d ON d.id = a.doctor_id JOIN users u ON u.id = d.user_id ORDER BY pr.created_at DESC');
    }

    public function getByDoctor(int $doctorId): array
    {
        return $this->execute('SELECT pr.*, a.appt_date, pu.name as patient_name, d.user_id as doctor_user_id, u.name as doctor_name FROM prescriptions pr JOIN appointments a ON a.id = pr.appointment_id JOIN users pu ON pu.id = a.patient_id JOIN doctors d ON d.id = a.doctor_id JOIN users u ON u.id = d.user_id WHERE a.doctor_id = ? ORDER BY pr.created_at DESC', 'i', [$doctorId]);
    }

    public function findByAppointmentId(int $apptId)
    {
        $rows = $this->execute('SELECT * FROM prescriptions WHERE appointment_id = ?', 'i', [$apptId]);
        return $rows[0] ?? null;
    }

    public function create(array $data): int
    {
        $this->execute('INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path) VALUES (?, ?, ?, ?, ?)', 'issss', [$data['appointment_id'], $data['diagnosis'], $data['medications'], $data['notes'] ?? null, $data['file_path'] ?? null]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return (bool) $this->execute('UPDATE prescriptions SET diagnosis = ?, medications = ?, notes = ?, file_path = ? WHERE id = ?', 'ssssi', [$data['diagnosis'], $data['medications'], $data['notes'] ?? null, $data['file_path'] ?? null, $id]);
    }

    public function getByPatient(int $patientId): array
    {
        return $this->execute('SELECT pr.*, a.appt_date, d.user_id as doctor_user_id, u.name as doctor_name FROM prescriptions pr JOIN appointments a ON a.id = pr.appointment_id JOIN doctors d ON d.id = a.doctor_id JOIN users u ON u.id = d.user_id WHERE a.patient_id = ?', 'i', [$patientId]);
    }
}
