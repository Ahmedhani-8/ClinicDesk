<?php
class Database
{
    private static $instance = null;
    private $conn;

    private function __construct()
    {
        $configPath = __DIR__ . '/../config/database.php';
        if (file_exists($configPath)) {
            $cfg = include $configPath;
        } else {
            $cfg = include __DIR__ . '/../config/database.example.php';
        }
        $this->conn = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['db'], $cfg['port']);
        if ($this->conn->connect_error) {
            throw new RuntimeException('Database connection failed');
        }
        $this->conn->set_charset($cfg['charset']);
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    public function query(string $sql, string $types = '', array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            throw new RuntimeException('Database operation failed');
        }
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $stmt->close();
            return $result;
        }
        $success = $stmt->affected_rows >= 0;
        $stmt->close();
        return $success;
    }

    public function lastInsertId(): int
    {
        return (int) $this->conn->insert_id;
    }
}
