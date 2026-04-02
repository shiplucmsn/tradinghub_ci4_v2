<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function Add_User($data_user)
    {
        return $this->db->table('product')->insert($data_user);
    }

    public function productFiltering($cat_id)
    {
        $builder = $this->db->table('product');
        if ($cat_id != "") {
            $builder->where('cat_id', $cat_id);
        }
        $builder->orderBy('product_id', 'asc');
        return $builder->get();
    }

    public function ordersFiltering($cat_id)
    {
        $builder = $this->db->table('orders');
        if ($cat_id != "") {
            $builder->where('cat_id', $cat_id);
        }
        $builder->orderBy('order_id', 'asc');
        return $builder->get();
    }

    public function customerFiltering($name, $email, $mobile)
    {
        $builder = $this->db->table('customer');
        if ($name != "") {
            $builder->groupStart()
                    ->like('firstname', $name)
                    ->orLike('lastname', $name)
                    ->groupEnd();
        }
        if ($email != "") {
            $builder->like('email', $email);
        }
        if ($mobile != "") {
            $builder->like('mobile', $mobile);
        }
        $builder->orderBy('user_id', 'asc');
        return $builder->get();
    }

    public function stockFiltering($from_date, $to_date)
    {
        $builder = $this->db->table('product');
        if ($from_date != "" && $to_date != "") {
            $builder->where('entry_date >=', $from_date);
            $builder->where('entry_date <=', $to_date);
        } elseif ($from_date != "" && $to_date == "") {
            $builder->where('entry_date', $from_date);
        } elseif ($from_date == "" && $to_date != "") {
            $builder->where('entry_date', $to_date);
        }
        $builder->orderBy('product_id', 'asc');
        return $builder->get();
    }
}
