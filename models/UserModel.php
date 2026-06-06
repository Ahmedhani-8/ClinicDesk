<?php
require_once __DIR__ . '/BaseModel.php';

class UserModel extends BaseModel
{
    private function buildListQuery(string $search, string $role): array
    {
        $sql = 'SELECT * FROM users WHERE 1=1';
        $types = '';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (name LIKE ? OR email LIKE ?)';
            $types .= 'ss';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if ($role !== '') {
            $sql .= ' AND role = ?';
            $types .= 's';
            $params[] = $role;
        }
        return [$sql, $types, $params];
    }

    public function findByEmail(string $email)
    {
        $rows = $this->execute('SELECT * FROM users WHERE email = ?', 's', [$email]);
        return $rows[0] ?? null;
    }

    public function findById(int $id)
    {
        $rows = $this->execute('SELECT * FROM users WHERE id = ?', 'i', [$id]);
        return $rows[0] ?? null;
    }

    public function getAll(string $search = '', string $role = ''): array
    {
        [$sql, $types, $params] = $this->buildListQuery($search, $role);
        $sql .= ' ORDER BY id DESC';
        return $this->execute($sql, $types, $params);
    }

    public function getAllPaginated(int $page, string $search = '', string $role = ''): array
    {
        [$sql, $types, $params] = $this->buildListQuery($search, $role);
        $sql .= ' ORDER BY id DESC LIMIT ? OFFSET ?';
        $params[] = ITEMS_PER_PAGE;
        $params[] = max(0, ($page - 1) * ITEMS_PER_PAGE);
        $types .= 'ii';
        return $this->execute($sql, $types, $params);
    }

    public function countAll(string $search = '', string $role = ''): int
    {
        [$sql, $types, $params] = $this->buildListQuery($search, $role);
        $sql = str_replace('SELECT *', 'SELECT COUNT(*) as total', $sql);
        $rows = $this->execute($sql, $types, $params);
        return (int) ($rows[0]['total'] ?? 0);
    }

    public function create(array $data): int
    {
        $this->execute('INSERT INTO users (name, email, password, role, phone, avatar, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)', 'ssssssi', [$data['name'], $data['email'], $data['password'], $data['role'], $data['phone'] ?? null, $data['avatar'] ?? null, $data['is_active'] ?? 1]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return (bool) $this->execute('UPDATE users SET name = ?, email = ?, role = ?, phone = ?, avatar = ?, is_active = ? WHERE id = ?', 'ssssiii', [$data['name'], $data['email'], $data['role'], $data['phone'] ?? null, $data['avatar'] ?? null, $data['is_active'] ?? 1, $id]);
    }

    public function updatePassword(int $id, string $passwordHash): bool
    {
        return (bool) $this->execute('UPDATE users SET password = ? WHERE id = ?', 'si', [$passwordHash, $id]);
    }

    public function updateAvatar(int $id, ?string $avatar): bool
    {
        return (bool) $this->execute('UPDATE users SET avatar = ? WHERE id = ?', 'si', [$avatar, $id]);
    }

    public function toggleActive(int $id): bool
    {
        return (bool) $this->execute('UPDATE users SET is_active = 1 - is_active WHERE id = ?', 'i', [$id]);
    }
}
