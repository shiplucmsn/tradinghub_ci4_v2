<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'setting';

    public function getSettings(): object|null
    {
        return $this->first();
    }
}
