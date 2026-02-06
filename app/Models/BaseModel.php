<?php

namespace App\Models;

use Core\Database;

/**
 * Base Model for API
 */
abstract class BaseModel
{
    protected Database $db;
    protected string $table;
    protected array $fillable = [];
    protected array $hidden = [];

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    // TODO: Implement common CRUD operations (paginate, all, find, create, update, delete, etc.)
    // TODO: Implement query builders and custom finder methods
}
