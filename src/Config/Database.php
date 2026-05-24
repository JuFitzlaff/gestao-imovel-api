<?php

namespace App\Config;

class Database
{
    private static ?Database $instance = null;
    private ?\PDO $connection = null;

    private string $host;
    private string $port;
    private string $dbname;
    private string $username;
    private string $password;

    private function __construct()
    {
        $this->host     = getenv('DB_HOST')     ?: '127.0.0.1';
        $this->port     = getenv('DB_PORT')     ?: '5432';
        $this->dbname   = getenv('DB_DATABASE') ?: 'gestaoimovel';
        $this->username = getenv('DB_USERNAME') ?: 'postgres';
        $this->password = getenv('DB_PASSWORD') ?: '';
    }

    public static function getInstance(): static
    {
        if (self::$instance === null) {
            self::$instance = new static();
        }

        return self::$instance;
    }

    public function getConnection(): \PDO
    {
        if ($this->connection === null) {
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";

            $this->connection = new \PDO($dsn, $this->username, $this->password, [
                \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return $this->connection;
    }
}
