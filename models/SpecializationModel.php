<?php
require_once __DIR__ . '/BaseModel.php';

class SpecializationModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->execute('SELECT * FROM specializations ORDER BY name');
    }

    public function findById(int $id)
    {
        $rows = $this->execute('SELECT * FROM specializations WHERE id = ?', 'i', [$id]);
        return $rows[0] ?? null;
    }

    public function create(string $name): int
    {
        $this->execute('INSERT INTO specializations (name) VALUES (?)', 's', [$name]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, string $name): bool
    {
        return (bool) $this->execute('UPDATE specializations SET name = ? WHERE id = ?', 'si', [$name, $id]);
    }

    public function delete(int $id): bool
    {
        return (bool) $this->execute('DELETE FROM specializations WHERE id = ?', 'i', [$id]);
    }

    public function isSafeToDelete(int $id): bool
    {
        $rows = $this->execute('SELECT COUNT(*) as cnt FROM doctors WHERE specialization_id = ?', 'i', [$id]);
        return ($rows[0]['cnt'] ?? 0) == 0;
    }
}
