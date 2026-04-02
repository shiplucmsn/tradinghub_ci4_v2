<?php

namespace App\Models;

use CodeIgniter\Model;

class StockReportModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    private function parseDate($dateStr)
    {
        // CI3 was expecting MM/DD/YYYY based on the explode order
        if (empty($dateStr)) return date('Y-m-d');
        $parts = explode('/', $dateStr);
        if (count($parts) === 3) {
            return $parts[2] . '-' . $parts[0] . '-' . $parts[1];
        }
        return date('Y-m-d', strtotime($dateStr));
    }

    public function stock_data($from_date, $to_date, $item, $type)
    {
        $fdate = $this->parseDate($from_date);
        $tdate = $this->parseDate($to_date);

        $builder = $this->db->table('admin_stock_history');
        $builder->where('as_date >=', $fdate);
        $builder->where('as_date <=', $tdate);

        if ($item != '') {
            $builder->where('as_proid', $item);
        }

        if ($type != '') {
            $builder->where('as_type', $type);
        }

        $builder->orderBy('as_date', 'DESC');
        return $builder->get()->getResult();
    }

    public function stock_plus($from_date, $to_date)
    {
        $fdate = $this->parseDate($from_date);
        $tdate = $this->parseDate($to_date);

        return $this->db->table('admin_stock_history')
                        ->where('as_type', 'Plus')
                        ->where('as_date >=', $fdate)
                        ->where('as_date <=', $tdate)
                        ->get()
                        ->getResult();
    }

    public function stock_minus($from_date, $to_date)
    {
        $fdate = $this->parseDate($from_date);
        $tdate = $this->parseDate($to_date);

        return $this->db->table('admin_stock_history')
                        ->where('as_type', 'Minus')
                        ->where('as_date >=', $fdate)
                        ->where('as_date <=', $tdate)
                        ->get()
                        ->getResult();
    }

    public function stock_outdata($from_date, $to_date, $branch, $masudrana)
    {
        $fdate = $this->parseDate($from_date);
        $tdate = $this->parseDate($to_date);

        $builder = $this->db->table('bh_invoice');
        $builder->where('inv_deli_date >=', $fdate);
        $builder->where('inv_deli_date <=', $tdate);

        if ($branch == '1') {
            $builder->where('inv_salesman_id', '0');
            $builder->where('inv_hub_id', $masudrana);
        } else {
            $builder->where('inv_hub_id', '0');
            $builder->where('inv_salesman_id', $masudrana);
        }

        $builder->orderBy('inv_hub_id', 'ASC');
        $builder->orderBy('inv_id', 'ASC');
        return $builder->get()->getResult();
    }

    public function stock_outitem($from_date, $to_date, $branch, $masudrana, $itemid)
    {
        $fdate = $this->parseDate($from_date);
        $tdate = $this->parseDate($to_date);

        return $this->db->table('bh_invoice_details')
                        ->select('bh_invoice_details.*, product.p_prize, product.p_brandname, product.p_code')
                        ->join('product', 'bh_invoice_details.id_procode = product.p_code', 'left')
                        ->where('bh_invoice_details.id_deli_date >=', $fdate)
                        ->where('bh_invoice_details.id_deli_date <=', $tdate)
                        ->where('inv_salesm_id', $masudrana)
                        ->where('bh_invoice_details.id_procode', $itemid)
                        ->orderBy('bh_invoice_details.id_procode', 'ASC')
                        ->orderBy('bh_invoice_details.inv_id', 'ASC')
                        ->get()
                        ->getResult();
    }

    public function stock_invoice($invid)
    {
        return $this->db->table('bh_invoice')
                        ->where('inv_id', $invid)
                        ->get()
                        ->getResult();
    }

    public function stock_details($invid)
    {
        return $this->db->table('bh_invoice_details')
                        ->where('inv_id', $invid)
                        ->get()
                        ->getResult();
    }
}
