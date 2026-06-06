<?php
require_once __DIR__ . '/../core/Database.php';
abstract class BaseModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function execute(string $sql, string $types = '', array $params = [])
    {
        $result = $this->db->query($sql, $types, $params);

        if ($result instanceof mysqli_result) {
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            $result->free();
            return $rows;
        }

        return $result;
    }
}
