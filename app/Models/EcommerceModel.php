<?php

namespace App\Models;

use CodeIgniter\Model;

class EcommerceModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function claimlistData()
    {
        return $this->db->table('claim')
                        ->orderBy('id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfonew()
    {
        $comId = session()->get('companyId');
        $busiId = session()->get('businessId');

        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 1)
                        ->where('sell.order_type', 'ecommerce')
                        ->where('sell.com_id', $comId)
                        ->where('sell.busi_id', $busiId)
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfprocessing()
    {
        $comId = session()->get('companyId');
        $busiId = session()->get('businessId');

        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 2)
                        ->where('sell.order_type', 'ecommerce')
                        ->where('sell.com_id', $comId)
                        ->where('sell.busi_id', $busiId)
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfshipping()
    {
        $comId = session()->get('companyId');
        $busiId = session()->get('businessId');

        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 3)
                        ->where('sell.order_type', 'ecommerce')
                        ->where('sell.com_id', $comId)
                        ->where('sell.busi_id', $busiId)
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfdelivered()
    {
        $comId = session()->get('companyId');
        $busiId = session()->get('businessId');

        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 4)
                        ->where('sell.order_type', 'ecommerce')
                        ->where('sell.com_id', $comId)
                        ->where('sell.busi_id', $busiId)
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfoall()
    {
        $comId = session()->get('companyId');
        $busiId = session()->get('businessId');

        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.order_type', 'ecommerce')
                        ->where('sell.com_id', $comId)
                        ->where('sell.busi_id', $busiId)
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfcancel()
    {
        $comId = session()->get('companyId');
        $busiId = session()->get('businessId');

        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 5)
                        ->where('sell.order_type', 'ecommerce')
                        ->where('sell.com_id', $comId)
                        ->where('sell.busi_id', $busiId)
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function customerwisereport($limit = null, $start = null, $claintid = null)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id_search = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->where('sell.order_type', 'ecommerce');
        $builder->where('sell.due_amount IS NOT NULL');
        $builder->where('sell.due_amount >', 0);

        if ($limit) $builder->limit($limit, $start);

        if (!empty($invoice_id)) {
            $builder->like('sell.id', $invoice_id, 'after');
        }
        if (!empty($customer_id_search)) {
            $builder->like('sell.customer_id', $customer_id_search, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }
        if ($claintid) {
            $builder->where('sell.customer_id', $claintid);
        }

        $builder->orderBy('sell.id', 'desc');
        return $builder->get()->getResult();
    }

    public function customerwisereportcount()
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id_search = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->where('sell.order_type', 'ecommerce');
        $builder->where('sell.due_amount IS NOT NULL');
        $builder->where('sell.due_amount !=', 0);

        if (!empty($invoice_id)) {
            $builder->like('sell.id', $invoice_id, 'after');
        }
        if (!empty($customer_id_search)) {
            $builder->like('sell.customer_id', $customer_id_search, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }

        $builder->orderBy('sell.id', 'desc');
        return $builder->get()->getResult();
    }
}
