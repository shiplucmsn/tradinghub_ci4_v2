<?php

namespace App\Models;

use CodeIgniter\Model;

class PosModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function get_PosCompanyLogin($posUsername, $password)
    {
        return $this->db->table('cld_company')
                        ->where(['username' => $posUsername, 'password' => sha1($password)])
                        ->get()
                        ->getRowArray();
    }

    public function posClarkLoginData($clarkemail, $password)
    {
        return $this->db->table('clark')
                        ->where(['email' => $clarkemail, 'password' => sha1($password)])
                        ->get()
                        ->getRowArray();
    }

    public function todayssalescount()
    {
        return $this->db->table('sell')
                        ->where('date', date('Y-m-d'))
                        ->get()
                        ->getResult();
    }

    public function productcount()
    {
        return $this->db->table('product')
                        ->get()
                        ->getResult();
    }

    public function Expiredproduct()
    {
        return $this->db->table('product')
                        ->select('expired')
                        ->where('expired <', date('Y-m-d'))
                        ->get()
                        ->getResult();
    }

    public function Expiredsoon()
    {
        $date = date('Y-m-d');
        $expiredsoon = date('Y-m-d', strtotime($date . ' + 15 days'));

        return $this->db->table('product')
                        ->select('expired')
                        ->where('expired >=', $date)
                        ->where('expired <=', $expiredsoon)
                        ->get()
                        ->getResult();
    }

    public function dynamicSelect($table, $field, $InvoiceId)
    {
        return $this->db->query("SELECT * FROM {$table} WHERE {$field} = ?", [$InvoiceId])
                        ->getResult();
    }

    public function getSellDataInvoice($InvoiceId)
    {
        return $this->db->table('sell')
                        ->where('id', $InvoiceId)
                        ->get()
                        ->getFirstRow();
    }

    public function getCustomerdetils($customerid)
    {
        return $this->db->table('poscustomer')
                        ->where('id', $customerid)
                        ->get()
                        ->getFirstRow();
    }

    public function getSellDataInvoiceProduct($InvoiceId)
    {
        return $this->db->table('sellproduct')
                        ->where('sell_id', $InvoiceId)
                        ->get()
                        ->getResult();
    }

    public function getInstallment($InvoiceId)
    {
        return $this->db->table('sell_installment_invoice')
                        ->where('invoice_sell_id', $InvoiceId)
                        ->get()
                        ->getResult();
    }

    public function getSellDataduereport($InvoiceId)
    {
        return $this->db->table('due_payment')
                        ->select('due_payment.*')
                        ->where('invoice_id', $InvoiceId)
                        ->orderBy('id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function countcash_report_count()
    {
        $request = request();
        $from_date = $request->getPost('from_date');
        $to_date = $request->getPost('to_date');

        $builder = $this->db->table('countcash');
        $builder->select('countcash.*, terminal.terminalname, clark.username');
        $builder->join('terminal', 'terminal.id = countcash.terminalid');
        $builder->join('clark', 'clark.id = countcash.clarkid');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date >=', $from_date);
            $builder->where('date <=', $to_date);
        }

        return $builder->get()->getResult();
    }

    public function getcountcashreport($limit = null, $start = null)
    {
        $request = request();
        $from_date = $request->getPost('from_date');
        $to_date = $request->getPost('to_date');

        $builder = $this->db->table('countcash');
        $builder->select('countcash.*, terminal.terminalname, clark.username');
        $builder->join('terminal', 'terminal.id = countcash.terminalid');
        $builder->join('clark', 'clark.id = countcash.clarkid');
        
        if ($limit) {
            $builder->limit($limit, $start);
        }
        $builder->orderBy('id', 'desc');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date >=', $from_date);
            $builder->where('date <=', $to_date);
        }

        return $builder->get()->getResultArray();
    }

    public function productlistreport($limit = null, $start = null)
    {
        $request = request();
        $categories = $request->getGet('getCatid');
        $SubCategories = $request->getGet('SubCatid');
        $keywords = $request->getGet('keywords');

        $builder = $this->db->table('product');
        $builder->select('product.*, category.cat_name, sub_category.sub_cat_name');
        $builder->join('category', 'category.caegory_title = product.cat_id', 'left');
        $builder->join('sub_category', 'sub_category.sub_cat_title = product.scat_id', 'left');

        if (!empty($categories)) {
            $builder->where('product.cat_id', $categories);
        }
        if (!empty($SubCategories)) {
            $builder->where('product.scat_id', $SubCategories);
        }
        if (!empty($keywords)) {
            $builder->like('product.product_name', $keywords, 'after');
        }

        $builder->where('qty >', 0);
        $builder->orderBy('product_id', 'desc');
        
        if ($limit) {
            $builder->limit($limit, $start);
        }

        return $builder->get()->getResult();
    }

    public function customerwisereport($limit = null, $start = null, $claintid = null)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->orderBy('sell.id', 'desc');

        if ($limit) {
            $builder->limit($limit, $start);
        }

        if (!empty($invoice_id)) {
            $builder->like('sell.id', $invoice_id, 'after');
        }
        if (!empty($customer_id)) {
            $builder->like('sell.customer_id', $customer_id, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }

        $builder->where('sell.due_amount IS NOT NULL');
        $builder->where('sell.due_amount >', 0);

        if ($claintid) {
            $builder->where('sell.customer_id', $claintid);
        }

        return $builder->get()->getResult();
    }

    public function allInvoice($limit = null, $start = null)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, poscustomer.customername, clark.username as clarkname');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->join('clark', 'clark.id = sell.clark_id', 'left');
        $builder->orderBy('sell.id', 'desc');

        if ($limit) {
            $builder->limit($limit, $start);
        }

        if ($invoice_id) {
            $builder->groupStart()
                    ->like('sell.id', $invoice_id)
                    ->orLike('poscustomer.customername', $invoice_id)
                    ->groupEnd();
        }

        return $builder->get()->getResult();
    }
}
