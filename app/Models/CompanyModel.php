<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company';

    public function getCompany(): object|null
    {
        return $this->first();
    }
}
