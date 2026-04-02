<?php

namespace App\Models;

use CodeIgniter\Model;

class OtherTableModel extends Model
{
    protected $db;
    protected $otherDb;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->otherDb = \Config\Database::connect('otherdb');
    }

    public function getdataOthertable($table, $col_b_cat_id, $b_cat_id, $col_b_s_cat_id, $b_s_cat_id)
    {
        return $this->otherDb->table($table)
                             ->where($col_b_cat_id, $b_cat_id)
                             ->where($col_b_s_cat_id, $b_s_cat_id)
                             ->orderBy('id', 'DESC')
                             ->get()
                             ->getResultArray();
    }
}
