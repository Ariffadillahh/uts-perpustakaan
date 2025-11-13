<?php

class BaseModel
{
    protected static $conn;

    protected static function getConnection()
    {
        if (self::$conn === null) {
            self::$conn = require_once __DIR__ . '/../../config/database.php';
        }
        return self::$conn;
    }
}
