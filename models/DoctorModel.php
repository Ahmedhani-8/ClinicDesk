<?php
require_once __DIR__ . '/BaseModel.php';

class DoctorModel extends BaseModel
{
    public function findByUserId(int $userId)
    {
        $rows = $this->execute('SELECT d.*, u.name, u.email FROM doctors d JOIN users u ON u.id = d.user_id WHERE d.user_id = ?', 'i', [$userId]);
        return $rows[0] ?? null;
    }

    public function getAll(): array
    {
        return $this->execute('SELECT d.*, u.name as user_name, u.email as user_email, u.avatar as user_avatar, s.name as specialization FROM doctors d JOIN users u ON u.id = d.user_id JOIN specializations s ON s.id = d.specialization_id');
    }

    public function getDropdown(): array
    {
        return $this->execute("SELECT d.id, u.name, s.name AS specialization FROM doctors d JOIN users u ON u.id = d.user_id JOIN specializations s ON s.id = d.specialization_id ORDER BY u.name");
    }

    public function findById(int $id)
    {
        $rows = $this->execute('SELECT d.*, u.name as user_name, u.email as user_email, u.avatar as user_avatar FROM doctors d JOIN users u ON u.id = d.user_id WHERE d.id = ?', 'i', [$id]);
        return $rows[0] ?? null;
    }

    public function create(array $data): int
    {
        $this->execute('INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days) VALUES (?, ?, ?, ?, ?)', 'iisss', [$data['user_id'], $data['specialization_id'], $data['bio'] ?? null, (string) ($data['consultation_fee'] ?? '0.00'), $data['available_days'] ?? '']);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return (bool) $this->execute('UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ? WHERE id = ?', 'isssi', [$data['specialization_id'], $data['bio'] ?? null, (string) ($data['consultation_fee'] ?? '0.00'), $data['available_days'] ?? '', $id]);
    }

    public function findByUserIdRaw(int $userId)
    {
        $rows = $this->execute('SELECT * FROM doctors WHERE user_id = ?', 'i', [$userId]);
        return $rows[0] ?? null;
    }

    public function getAvailableDays(int $doctorId): array
    {
        $rows = $this->execute('SELECT available_days FROM doctors WHERE id = ?', 'i', [$doctorId]);
        $val = $rows[0]['available_days'] ?? '';
        return $val === '' ? [] : explode(',', $val);
    }
}
