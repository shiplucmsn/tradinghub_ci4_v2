<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getpurchaseorderinvoice_count()
    {
        return $this->db->table('purchase_invoice')
                        ->where('status', 0)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getpurchaseorderinvoice($limit = null, $start = null)
    {
        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 0);
        $builder->orderBy('id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function getreceiveorderlist_count()
    {
        return $this->db->table('purchase_invoice')
                        ->where('status', 1)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getreceiveorderlist($limit = null, $start = null)
    {
        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 1);
        $builder->orderBy('id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function getcancelorderlist_count()
    {
        return $this->db->table('purchase_invoice')
                        ->where('status', 2)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getcancelorderlist($limit = null, $start = null)
    {
        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 2);
        $builder->orderBy('id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function getpurchaseorderdetails_count($id)
    {
        $builder = $this->db->table('purchase_invoice_details');
        $builder->orderBy('id', 'DESC');
        if (!empty($id)) {
            $builder->where('p_in_id', $id);
        }
        return $builder->get()->getResult();
    }

    public function getpurchaseorderdetails($limit = null, $start = null, $id)
    {
        $builder = $this->db->table('purchase_invoice_details');
        $builder->orderBy('id', 'DESC');
        if (!empty($id)) {
            $builder->where('p_in_id', $id);
        }
        return $builder->get()->getResult();
    }

    public function allsupplierproduct()
    {
        $request = request();
        $supplierid = $request->getGet('supplier_id');
        $categories = $request->getGet('getCatid');
        $SubCategories = $request->getGet('SubCatid');

        $builder = $this->db->table('product');
        $builder->orderBy('product_id', 'DESC');
        
        if (!empty($categories)) {
            $builder->where('product.cat_id', $categories);
        }
        if (!empty($SubCategories)) {
            $builder->where('product.scat_id', $SubCategories);
        }
        if (!empty($supplierid)) {
            $builder->where('supplier', $supplierid);
        }
        return $builder->get()->getResult();
    }

    public function categorycount()
    {
        return $this->db->table('category')->countAllResults();
    }

    public function suppliercount()
    {
        return $this->db->table('supplier')->countAllResults();
    }

    public function stockZero()
    {
        return $this->db->table('product')
                        ->select('product.*, supplier.contact_Name')
                        ->join('supplier', 'supplier.id = product.supplier', 'left')
                        ->where('qty', 0)
                        ->get()
                        ->getResult();
    }

    public function purchaseorderinvoice()
    {
        return $this->db->table('purchase_invoice')
                        ->select('purchase_invoice.*, SUM(purchase_invoice_details.pro_unit_price) as totalOrderQty, SUM(purchase_invoice_details.pro_unit_price) as totalAmount')
                        ->join('purchase_invoice_details', 'purchase_invoice_details.inv_id = purchase_invoice.id', 'left')
                        ->groupBy('purchase_invoice.id')
                        ->orderBy('purchase_invoice.id', 'DESC')
                        ->get()
                        ->getResult();
    }
}
