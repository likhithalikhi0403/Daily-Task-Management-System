<?php

require_once __DIR__ . '/../config/database.php';

class DatabaseFactory
{
    public static function create()
    {
        return new Database();
    }
}
