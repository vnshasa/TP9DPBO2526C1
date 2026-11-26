<?php

/**
 * Class DB dari starter Modul 10.
 * Menangani koneksi PDO dan eksekusi prepared statement.
 */
class DB
{
    private string $host = 'localhost';
    private string $db_name = 'mvp_kandidat_db';
    private string $username = 'root';
    private string $password = '';
    private ?PDO $conn = null;
    private ?PDOStatement $result = null;

    public function __construct(
        string $host = 'localhost',
        string $db_name = 'mvp_kandidat_db',
        string $username = 'root',
        string $password = ''
    ) {
        $this->host = $host;
        $this->db_name = $db_name;
        $this->username = $username;
        $this->password = $password;
        $this->conn = $this->connect();
    }

    public function connect(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            return new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $error) {
            throw new RuntimeException('Koneksi database gagal. Periksa konfigurasi MySQL.', 0, $error);
        }
    }

    public function executeQuery(string $query, array $params = []): PDOStatement
    {
        if ($this->conn === null) {
            throw new RuntimeException('Tidak ada koneksi database aktif.');
        }

        try {
            $statement = $this->conn->prepare($query);
            $statement->execute($params);
            $this->result = $statement;
            return $statement;
        } catch (PDOException $error) {
            throw new RuntimeException('Query database gagal. Periksa struktur tabel dan data yang dikirim.', 0, $error);
        }
    }

    public function getAllResult(): array
    {
        if ($this->result === null) {
            return [];
        }

        return $this->result->fetchAll(PDO::FETCH_ASSOC);
    }

    public function close(): void
    {
        $this->result = null;
        $this->conn = null;
    }
}
