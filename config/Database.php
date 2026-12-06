<?php

class Database
{
    private $db;

    public function __construct()
    {
        $host = self::environment('DB_HOST', 'localhost');
        $port = self::environment('DB_PORT', '3306');
        $database = self::environment('DB_DATABASE', 'perfume_ecommerce');
        $username = self::environment('DB_USERNAME', 'root');
        $password = self::environment('DB_PASSWORD', '');

        if (filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false) {
            throw new InvalidArgumentException('DB_PORT must be an integer between 1 and 65535.');
        }

        $this->db = new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    private static function environment(string $name, string $default): string
    {
        $value = getenv($name);

        return $value === false ? $default : $value;
    }

    public function connect(): PDO
    {
        return $this->db;
    }

    public function run_query(string $query, array $param = [])
    {
        $stmt = $this->db->prepare($query);
        $stmt->execute($param);
        return $stmt;
    }

    public function beginTransaction()
    {
        return $this->db->beginTransaction();
    }

    public function commit()
    {
        return $this->db->commit();
    }

    public function rollBack()
    {
        if ($this->db->inTransaction()) {
            return $this->db->rollBack();
        }

        return false;
    }
}
