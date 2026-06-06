<?php
require_once __DIR__ . '/BaseModel.php';

class AppointmentModel extends BaseModel
{
    private function buildFilterParts(array $filters): array
    {
        $conditions = [];
        $types = '';
        $params = [];

        if (!empty($filters['doctor_id'])) {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['doctor_id'];
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'a.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }

        if (!empty($filters['start_date'])) {
            $conditions[] = 'a.appt_date >= ?';
            $types .= 's';
            $params[] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $conditions[] = 'a.appt_date <= ?';
            $types .= 's';
            $params[] = $filters['end_date'];
        }

        if (!empty($filters['patient_name'])) {
            $conditions[] = '(u.name LIKE ? OR u.email LIKE ?)';
            $types .= 'ss';
            $like = '%' . $filters['patient_name'] . '%';
            $params[] = $like;
            $params[] = $like;
        }

        return [$conditions, $types, $params];
    }

    public function book(array $data): bool
    {
        try {
            return (bool) $this->execute('INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, status, reason) VALUES (?, ?, ?, ?, ?, ?)', 'iissss', [$data['patient_id'], $data['doctor_id'], $data['appt_date'], $data['appt_time'], $data['status'] ?? 'pending', $data['reason'] ?? null]);
        } catch (RuntimeException $e) {
            return false;
        }
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool
    {
        $rows = $this->execute('SELECT id FROM appointments WHERE doctor_id = ? AND appt_date = ? AND appt_time = ?', 'iss', [$doctorId, $date, $time]);
        return !empty($rows);
    }

    public function getByPatient(int $patientId, int $page = 1, array $filters = []): array
    {
        [$conditions, $types, $params] = $this->buildFilterParts($filters);
        $conditions = array_merge(['a.patient_id = ?'], $conditions);
        array_unshift($params, $patientId);
        $types = 'i' . $types;
        $sql = 'SELECT a.*, d.id as doctor_id, u.name as doctor_name, s.name as specialization, pr.id as prescription_id FROM appointments a JOIN doctors d ON d.id = a.doctor_id JOIN users u ON u.id = d.user_id JOIN specializations s ON s.id = d.specialization_id LEFT JOIN prescriptions pr ON pr.appointment_id = a.id WHERE ' . implode(' AND ', $conditions) . ' ORDER BY a.appt_date DESC, a.appt_time DESC';
        $sql .= ' LIMIT ? OFFSET ?';
        $params[] = ITEMS_PER_PAGE;
        $params[] = max(0, ($page - 1) * ITEMS_PER_PAGE);
        $types .= 'ii';
        return $this->execute($sql, $types, $params);
    }

    public function getByDoctor(int $doctorId, int $page = 1, array $filters = []): array
    {
        [$conditions, $types, $params] = $this->buildFilterParts($filters);
        $conditions = array_merge(['a.doctor_id = ?'], $conditions);
        array_unshift($params, $doctorId);
        $types = 'i' . $types;
        $sql = 'SELECT a.*, u.name as patient_name, pr.id as prescription_id FROM appointments a JOIN users u ON u.id = a.patient_id LEFT JOIN prescriptions pr ON pr.appointment_id = a.id WHERE ' . implode(' AND ', $conditions) . ' ORDER BY a.appt_date DESC, a.appt_time DESC';
        $sql .= ' LIMIT ? OFFSET ?';
        $params[] = ITEMS_PER_PAGE;
        $params[] = max(0, ($page - 1) * ITEMS_PER_PAGE);
        $types .= 'ii';
        return $this->execute($sql, $types, $params);
    }

    public function getAll(int $page = 1, array $filters = []): array
    {
        [$conditions, $types, $params] = $this->buildFilterParts($filters);
        $sql = 'SELECT a.*, pu.name as patient_name, du.name as doctor_name, s.name as specialization, pr.id as prescription_id FROM appointments a JOIN users pu ON pu.id = a.patient_id JOIN doctors d ON d.id = a.doctor_id JOIN users du ON du.id = d.user_id JOIN specializations s ON s.id = d.specialization_id LEFT JOIN prescriptions pr ON pr.appointment_id = a.id';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY a.appt_date DESC, a.appt_time DESC LIMIT ? OFFSET ?';
        $params[] = ITEMS_PER_PAGE;
        $params[] = max(0, ($page - 1) * ITEMS_PER_PAGE);
        $types .= 'ii';
        return $this->execute($sql, $types, $params);
    }

    public function findByDoctorAndDateRange(?int $doctorId, ?string $from, ?string $to, ?string $status): array
    {
        $sql = 'SELECT a.*, pu.name as patient_name, du.name as doctor_name, s.name as specialization FROM appointments a JOIN users pu ON pu.id = a.patient_id JOIN doctors d ON d.id = a.doctor_id JOIN users du ON du.id = d.user_id JOIN specializations s ON s.id = d.specialization_id WHERE 1=1';
        $types = '';
        $params = [];
        if ($doctorId) {
            $sql .= ' AND a.doctor_id = ?';
            $types .= 'i';
            $params[] = $doctorId;
        }
        if ($from) {
            $sql .= ' AND a.appt_date >= ?';
            $types .= 's';
            $params[] = $from;
        }
        if ($to) {
            $sql .= ' AND a.appt_date <= ?';
            $types .= 's';
            $params[] = $to;
        }
        if ($status) {
            $sql .= ' AND a.status = ?';
            $types .= 's';
            $params[] = $status;
        }
        $sql .= ' ORDER BY a.appt_date DESC, a.appt_time DESC';
        return $this->execute($sql, $types, $params);
    }

    public function countByStatusForWeek(): array
    {
        return $this->execute('SELECT status, COUNT(*) as total FROM appointments WHERE WEEK(appt_date) = WEEK(NOW()) GROUP BY status');
    }

    public function recentFive(): array
    {
        return $this->execute('SELECT a.*, pu.name as patient_name, du.name as doctor_name FROM appointments a JOIN users pu ON pu.id = a.patient_id JOIN doctors d ON d.id = a.doctor_id JOIN users du ON du.id = d.user_id ORDER BY a.created_at DESC LIMIT 5');
    }

    public function countFiltered(string $scope, ?int $scopeId, array $filters = []): int
    {
        [$conditions, $types, $params] = $this->buildFilterParts($filters);
        if ($scope === 'patient' && $scopeId !== null) {
            array_unshift($params, $scopeId);
            array_unshift($conditions, 'a.patient_id = ?');
            $types = 'i' . $types;
        } elseif ($scope === 'doctor' && $scopeId !== null) {
            array_unshift($params, $scopeId);
            array_unshift($conditions, 'a.doctor_id = ?');
            $types = 'i' . $types;
        }

        $sql = 'SELECT COUNT(*) as total FROM appointments a JOIN users u ON u.id = a.patient_id';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $rows = $this->execute($sql, $types, $params);
        return (int) ($rows[0]['total'] ?? 0);
    }

    public function countAll(array $filters = []): int
    {
        return $this->countFiltered('admin', null, $filters);
    }

    public function findById(int $id)
    {
        $rows = $this->execute(
            'SELECT a.*, pu.name as patient_name, du.name as doctor_name, s.name as specialization, pr.id as prescription_id
             FROM appointments a
             JOIN users pu ON pu.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users du ON du.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             LEFT JOIN prescriptions pr ON pr.appointment_id = a.id
             WHERE a.id = ?',
            'i',
            [$id]
        );
        return $rows[0] ?? null;
    }

    public function getCompletedWithoutPrescription(int $doctorId): array
    {
        return $this->execute(
            'SELECT a.*, u.name as patient_name FROM appointments a JOIN users u ON u.id = a.patient_id LEFT JOIN prescriptions pr ON pr.appointment_id = a.id WHERE a.doctor_id = ? AND a.status = "completed" AND pr.id IS NULL ORDER BY a.appt_date DESC',
            'i',
            [$doctorId]
        );
    }

    public function getTodayByDoctor(int $doctorId): array
    {
        return $this->execute(
            'SELECT a.*, u.name as patient_name FROM appointments a JOIN users u ON u.id = a.patient_id WHERE a.doctor_id = ? AND a.appt_date = CURDATE() ORDER BY a.appt_time ASC',
            'i',
            [$doctorId]
        );
    }

    public function getUpcomingByDoctor(int $doctorId, int $limit = 5): array
    {
        return $this->execute(
            'SELECT a.*, u.name as patient_name FROM appointments a JOIN users u ON u.id = a.patient_id WHERE a.doctor_id = ? AND (a.appt_date > CURDATE() OR (a.appt_date = CURDATE() AND a.appt_time >= CURTIME())) AND a.status IN ("pending","confirmed") ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT ?',
            'ii',
            [$doctorId, $limit]
        );
    }

    public function countDoctorMonthByStatus(int $doctorId, ?string $status = null): int
    {
        $sql = 'SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND MONTH(appt_date) = MONTH(CURDATE()) AND YEAR(appt_date) = YEAR(CURDATE())';
        $types = 'i';
        $params = [$doctorId];
        if ($status !== null) {
            $sql .= ' AND status = ?';
            $types .= 's';
            $params[] = $status;
        }
        $rows = $this->execute($sql, $types, $params);
        return (int) ($rows[0]['total'] ?? 0);
    }

    public function countActiveByPatient(int $patientId): int
    {
        $rows = $this->execute('SELECT COUNT(*) as total FROM appointments WHERE patient_id = ? AND status IN ("pending","confirmed")', 'i', [$patientId]);
        return (int) ($rows[0]['total'] ?? 0);
    }

    public function countCompletedByPatient(int $patientId): int
    {
        $rows = $this->execute('SELECT COUNT(*) as total FROM appointments WHERE patient_id = ? AND status = "completed"', 'i', [$patientId]);
        return (int) ($rows[0]['total'] ?? 0);
    }

    public function getNextForPatient(int $patientId)
    {
        $rows = $this->execute(
            'SELECT a.*, du.name as doctor_name, s.name as specialization FROM appointments a JOIN doctors d ON d.id = a.doctor_id JOIN users du ON du.id = d.user_id JOIN specializations s ON s.id = d.specialization_id WHERE a.patient_id = ? AND a.status IN ("pending","confirmed") AND (a.appt_date > CURDATE() OR (a.appt_date = CURDATE() AND a.appt_time >= CURTIME())) ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT 1',
            'i',
            [$patientId]
        );
        return $rows[0] ?? null;
    }

    public function updateStatus(int $id, string $status, string $notes = null): bool
    {
        return (bool) $this->execute('UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?', 'ssi', [$status, $notes, $id]);
    }

    public function cancel(int $id): bool
    {
        return (bool) $this->execute('UPDATE appointments SET status = ? WHERE id = ?', 'si', ['cancelled', $id]);
    }
}
