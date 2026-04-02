<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getSupplierLogin($usr, $pwd)
    {
        return $this->db->table('supplier')
                        ->where('username', $usr)
                        ->where('password', sha1($pwd))
                        ->where('status', 1)
                        ->get();
    }

    public function getProductListCount()
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $keywords = $request->getGet('keywords');
        $categories = $request->getGet('category');
        $SubCatid = $request->getGet('SubCatid');

        $builder = $this->db->table('product');
        if (!empty($keywords)) {
            $builder->like('product_name', $keywords, 'after');
        }
        if (!empty($categories)) {
            $builder->where('cat_id', $categories);
        }
        if (!empty($SubCatid)) {
            $builder->where('scat_id', $SubCatid);
        }
        $builder->where('status', 1);
        $builder->where('supplier', $supplierid);
        $builder->orderBy('product_id', 'desc');
        
        return $builder->get()->getResult();
    }

    public function getProductList($limit = null, $start = null)
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $keywords = $request->getGet('keywords');
        $categories = $request->getGet('category');
        $SubCatid = $request->getGet('SubCatid');

        $builder = $this->db->table('product');
        if (!empty($keywords)) {
            $builder->like('product_name', $keywords, 'after');
        }
        if (!empty($categories)) {
            $builder->where('cat_id', $categories);
        }
        if (!empty($SubCatid)) {
            $builder->where('scat_id', $SubCatid);
        }
        $builder->where('status', 1);
        $builder->where('supplier', $supplierid);
        $builder->orderBy('product_id', 'desc');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        return $builder->get()->getResult();
    }

    public function getpurchasenewcount()
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 1);
        $builder->where('supplier_id', $supplierid);
        $builder->orderBy('id', 'desc');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date >=', $from_date);
            $builder->where('date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function getpurchasorderenew($limit = null, $start = null)
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 1);
        $builder->where('supplier_id', $supplierid);
        $builder->orderBy('id', 'desc');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date >=', $from_date);
            $builder->where('date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function getProcessingpurchaseordercount()
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 2);
        $builder->where('supplier_id', $supplierid);

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('procession_date >=', $from_date);
            $builder->where('procession_date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function getprocessingpurchaseorder($limit = null, $start = null)
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 2);
        $builder->where('supplier_id', $supplierid);
        $builder->orderBy('id', 'desc');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('procession_date >=', $from_date);
            $builder->where('procession_date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function DeliveredPurchaseorderCount()
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 4);
        $builder->where('supplier_id', $supplierid);
        $builder->orderBy('id', 'desc');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('delivery_date >=', $from_date);
            $builder->where('delivery_date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function getDeliverpurchaseorder($limit = null, $start = null)
    {
        $session = session();
        $request = request();
        $supplierid = $session->get('posSupplierId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 4);
        $builder->where('supplier_id', $supplierid);
        $builder->orderBy('id', 'desc');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('delivery_date >=', $from_date);
            $builder->where('delivery_date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function backpurchaseorder()
    {
        $session = session();
        $supplierid = $session->get('posSupplierId');
        return $this->db->query("SELECT *, SUM(order_qty) AS Torderqty, SUM(send_qty) AS Tsend_qty, SUM(resendqty) AS Tresendqty, SUM((resendqty + send_qty) * pro_unit_price) AS subtotal FROM purchase_invoice_details WHERE send_qty >= 1 AND supplier_id = ? GROUP BY inv_id", [$supplierid])
                        ->getResult();
    }

    public function purchase_order_delete($poid)
    {
        return $this->db->table('purchase_invoice')->where('id', $poid)->delete();
    }
}
