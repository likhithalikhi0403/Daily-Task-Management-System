<?php

class Database
{
    private $connection;

    public function __construct()
    {
        $this->connection = new PDO(
            "sqlite:" . __DIR__ . "/../tasks.db"
        );

        $this->connection->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                status TEXT DEFAULT 'Pending',
                created_at TEXT
            )
        ");
    }

    public function getConnection()
    {
        return $this->connection;
    }
}
