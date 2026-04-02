<?php

namespace App\Models;

use CodeIgniter\Model;

class PayrollModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function get_data($search)
    {
        $builder = $this->db->table('product');
        if ($search != "") {
            $builder->like('product_name', $search);
            $builder->orderBy('product_name', 'ASC');
            return $builder->get()->getResult();
        } else {
            $builder->orderBy('cat_id', 'ASC');
            $builder->orderBy('product_name', 'ASC');
            return $builder->get()->getResult();
        }
    }

    public function dynamicInsert($table, $data)
    {
        $this->db->table($table)->insert($data);
        return $this->db->insertID() ?: 0;
    }

    public function dynamicselectqueryfirst($table = null, $field = null, $where = null)
    {
        return $this->db->query("SELECT {$field} FROM {$table} WHERE {$where}")
                        ->getFirstRow();
    }

    public function dynamicselectqueryget($table = null, $field = null, $where = null, $limit = null, $start = null)
    {
        $sql = "SELECT {$field} FROM {$table} WHERE {$where}";
        if ($limit) {
            $sql .= " LIMIT " . (int)$start . "," . (int)$limit;
        }
        return $this->db->query($sql)->getResult();
    }

    public function payrollData()
    {
        return $this->db->query("SELECT SUM(net_salary) as totalNet, SUM(paidAmount) as totalPaid FROM emp_payroll")
                        ->getFirstRow();
    }
}
