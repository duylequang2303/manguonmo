<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    public function allActive(): array
    {
        $stmt = $this->db->query('SELECT * FROM categories WHERE status = 1 ORDER BY name ASC');
        return $stmt->fetchAll();
    }
}
