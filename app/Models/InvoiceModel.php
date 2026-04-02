<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function totalcustomerReport($id = null)
    {
        return $this->db->table('quatation')
                        ->select('SUM(quatation.paytotal) as totalpay, SUM(quatation.paidvalue) as totalpaid, SUM(quatation.due_amount) as totalduevalue')
                        ->where('quatation.due_amount IS NOT NULL')
                        ->where('quatation.due_amount !=', 0)
                        ->where('quatation.customer_id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function getSellDataInvoice($InvoiceId)
    {
        return $this->db->table('quatation')
                        ->where('id', $InvoiceId)
                        ->get()
                        ->getFirstRow();
    }

    public function getSellDataInvoiceProduct($InvoiceId)
    {
        return $this->db->table('quatation_product')
                        ->where('sell_id', $InvoiceId)
                        ->get()
                        ->getResult();
    }

    public function getCustomerdetils($customerid)
    {
        return $this->db->table('poscustomer')
                        ->where('id', $customerid)
                        ->get()
                        ->getFirstRow();
    }

    public function getSellProductData($InvoiceId = null)
    {
        return $this->db->table('due_payment')
                        ->select('due_payment.*')
                        ->where('invoice_id', $InvoiceId)
                        ->orderBy('id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function dynamicSelect($table, $field, $InvoiceId)
    {
        return $this->db->query("SELECT * FROM {$table} WHERE {$field} = ?", [$InvoiceId])
                        ->getResult();
    }

    public function customerwisereportcount()
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('quatation');
        $builder->select('quatation.*, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = quatation.customer_id', 'left');
        $builder->orderBy('quatation.id', 'desc');

        if (!empty($invoice_id)) {
            $builder->like('quatation.id', $invoice_id, 'after');
        }
        if (!empty($customer_id)) {
            $builder->like('quatation.customer_id', $customer_id, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }

        $builder->where('quatation.due_amount IS NOT NULL');
        $builder->where('quatation.due_amount !=', 0);

        return $builder->get()->getResult();
    }

    public function duecustomercount($id = null)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('quatation');
        $builder->select('quatation.customer_id, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = quatation.customer_id', 'left');

        if (!empty($invoice_id)) {
            $builder->like('quatation.id', $invoice_id, 'after');
        }
        if (!empty($customer_id)) {
            $builder->like('quatation.customer_id', $customer_id, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }

        $builder->where('quatation.due_amount IS NOT NULL');
        $builder->where('quatation.due_amount !=', 0);
        $builder->where('quatation.customer_id !=', 0);

        if ($id) {
            $builder->where('quatation.customer_id', $id);
        }

        $builder->groupBy('customer_id');
        return $builder->get()->getResultArray();
    }

    public function allInvoice($limit = null, $start = null)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');

        $builder = $this->db->table('quatation');
        $builder->select('quatation.*, poscustomer.customername, clark.username as clarkname');
        $builder->join('poscustomer', 'poscustomer.id = quatation.customer_id', 'left');
        $builder->join('clark', 'clark.id = quatation.clark_id', 'left');
        $builder->orderBy('quatation.id', 'desc');

        if ($limit) {
            $builder->limit($limit, $start);
        }

        if ($invoice_id) {
            $builder->groupStart()
                    ->like('quatation.id', $invoice_id)
                    ->orLike('poscustomer.customername', $invoice_id)
                    ->groupEnd();
        }

        return $builder->get()->getResult();
    }

    public function totalcustomerCount($id = null)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('quatation');
        $builder->select('SUM(quatation.paytotal) as totalpay, SUM(quatation.due_amount) as totalduevalue, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = quatation.customer_id', 'left');

        if (!empty($invoice_id)) {
            $builder->like('quatation.id', $invoice_id, 'after');
        }
        if (!empty($customer_id)) {
            $builder->like('quatation.customer_id', $customer_id, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }

        $builder->where('quatation.due_amount IS NOT NULL');
        $builder->where('quatation.due_amount !=', 0);

        if ($id) {
            $builder->where('quatation.customer_id', $id);
        }

        return $builder->get()->getFirstRow();
    }
}
