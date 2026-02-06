<?php

namespace Core;

use PDO;
use PDOException;

/**
 * Database Connection Handler for API
 */
class Database
{
    protected PDO $pdo;
    protected $lastQuery;
    protected $lastError;

    public function __construct(array $config)
    {
        // TODO: Initialize PDO connection
    }

    // TODO: Implement query, fetch, fetchAll, insert, update, delete methods
}

