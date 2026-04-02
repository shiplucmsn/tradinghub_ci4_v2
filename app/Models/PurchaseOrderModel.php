<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getpurchasenewcount()
    {
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 1);
        $builder->orderBy('id', 'DESC');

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
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 1);
        $builder->orderBy('id', 'DESC');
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

    public function ALLpurchaseordercount()
    {
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->orderBy('id', 'DESC');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date >=', $from_date);
            $builder->where('date <=', $to_date);
        }
        if (!empty($keyword)) {
            $builder->where('id', $keyword);
        }

        return $builder->get()->getResult();
    }

    public function ALLpurchaseorder($limit = null, $start = null)
    {
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->orderBy('id', 'DESC');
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
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 2);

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
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 2);
        $builder->orderBy('id', 'DESC');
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

    public function getDeliverpurchaseorder($limit = null, $start = null)
    {
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keyword = $request->getGet('keyword');

        $builder = $this->db->table('purchase_invoice');
        $builder->where('status', 4);
        $builder->orderBy('id', 'DESC');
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

    public function getpurchaseorderproduct($id)
    {
        return $this->db->table('purchase_invoice_details')
                        ->select('purchase_invoice_details.*, product.pro_code, product.product_short_name')
                        ->join('product', 'product.product_id = purchase_invoice_details.product_id')
                        ->where('inv_id', $id)
                        ->get()
                        ->getResult();
    }

    public function backpurchaseorder()
    {
        return $this->db->query("SELECT *, SUM(order_qty) AS Torderqty, SUM(send_qty) AS Tsend_qty, SUM(resendqty) AS Tresendqty, SUM((resendqty + send_qty) * pro_unit_price) AS subtotal FROM purchase_invoice_details WHERE send_qty >= 1 GROUP BY inv_id")
                        ->getResult();
    }

    public function recievepurchasedata()
    {
        return $this->db->table('recievepurchaseorder')
                        ->select('recievepurchaseorder.*, purchase_invoice.supplier_id')
                        ->join('purchase_invoice', 'purchase_invoice.id = recievepurchaseorder.purchase_id')
                        ->orderBy('recievepurchaseorder.id', 'DESC')
                        ->get()
                        ->getResult();
    }
}
