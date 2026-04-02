<?php

namespace App\Models;

use CodeIgniter\Model;

class BusinessModel extends Model
{
    protected $table      = 'cld_businesses';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'status', 'cemail', 'cname', 'com_id', 'pass_hints'];

    public function getLoginData($usr, $pwd)
    {
        $builder = $this->db->table($this->table);
        $builder->select('*');
        $builder->where('username', $usr);
        $builder->where('password', sha1($pwd));
        $builder->where('status', 1);
        
        return $builder->get();
    }
}
