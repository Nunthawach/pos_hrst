<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;

abstract class BaseController
{
    protected Database $db;

    public function __construct()
    {
        $this->db = new Database(config('database'));
    }
}
