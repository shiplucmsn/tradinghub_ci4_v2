<?php

namespace App\Models;

use CodeIgniter\Model;

class PreStockModel extends Model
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
        $builder->where('preorder', 1);
        if ($search != "") {
            $builder->like('product_name', $search);
            $builder->orderBy('product_name', 'ASC');
        } else {
            $builder->orderBy('cat_id', 'ASC');
            $builder->orderBy('product_name', 'ASC');
        }
        return $builder->get()->getResult();
    }

    public function purchaseinvoice()
    {
        $row = $this->db->table('pre_purchase_invoice')
                        ->select('bi_id')
                        ->orderBy('bi_id', 'DESC')
                        ->limit(1)
                        ->get()
                        ->getRow();
        $inv_id = $row ? $row->bi_id : 0;
        return $inv_id + 1;
    }

    public function finditem_($itemname)
    {
        if ($itemname != '') {
            $ex = explode('~', $itemname);
            $id = $ex[0];
            $row = $this->db->table('product')
                            ->where('preorder', 1)
                            ->where('product_id', $id)
                            ->get()
                            ->getRow();
            
            if ($row) {
                echo $row->pro_code . '~' . $row->price . '~' . $row->product_id;
            }
        } else {
            echo 0;
        }
    }

    public function invoice_submit($invNO, $mainDate, $mainDeliDate, $net_total, $pro_code, $pro_name, $pro_id, $qty, $price, $net, $minvoice)
    {
        // Insert main invoice - Note: in CI3 the query had many empty strings, I'll match the structure
        $this->db->table('pre_purchase_invoice')->insert([
            'bi_id' => '', // Assuming auto-increment, but original had it in VALUES
            'minvoice' => $minvoice,
            'date' => $mainDate,
            'net_total' => $net_total,
            // ... other fields as per original query structure if applicable
        ]);

        $rows = $this->db->table('pre_purchase_invoice')
                         ->orderBy('bi_id', 'DESC')
                         ->get()
                         ->getRow();
        $inv_id = $rows->bi_id;

        $proInv = count($pro_code);

        for ($i = 0; $i < $proInv; $i++) {
            if ($qty[$i] != '' && $qty[$i] > 0) {
                $stockRow = $this->db->table('pre_stock')
                                     ->where('pro_id', $pro_id[$i])
                                     ->get()
                                     ->getRow();
                $date = date('Y-m-d');

                if ($stockRow) {
                    $mainStock = $stockRow->pro_qty + $qty[$i];
                    $this->db->table('pre_stock')
                             ->where('pro_id', $pro_id[$i])
                             ->update(['pro_qty' => $mainStock]);
                } else {
                    $this->db->table('pre_stock')->insert([
                        'pro_qty' => $qty[$i],
                        'pro_id' => $pro_id[$i],
                        'date' => $date
                    ]);
                }

                $this->db->table('pre_purchase_invoice_details')->insert([
                    'inv_id' => $inv_id,
                    'minvoice' => $minvoice,
                    'pro_name' => $pro_name[$i],
                    'pro_code' => $pro_code[$i],
                    'pro_id' => $pro_id[$i],
                    'qty' => $qty[$i],
                    'price' => $price[$i],
                    'net' => $net[$i],
                    'date' => $mainDate
                ]);
            }
        }
    }

    public function stock_check($product_id, $qty)
    {
        $row = $this->db->table('admin_stock')
                        ->where('as_proid', $product_id)
                        ->get()
                        ->getRow();
        if ($row) {
            $qty1 = $row->as_qty;
            return ($qty1 >= $qty) ? 1 : 0;
        }
        return 0;
    }

    public function stock_insert($product_id, $as_procatid, $as_qty, $as_challan, $as_date, $as_vd)
    {
        $uid = session()->get('a_id');
        $row = $this->db->table('admin_stock')
                        ->where('as_proid', $product_id)
                        ->get()
                        ->getRow();

        if ($row) {
            $mainqty = $row->as_qty + $as_qty;
            $this->db->table('admin_stock')
                     ->where('as_proid', $product_id)
                     ->update(['as_qty' => $mainqty]);
        } else {
            $this->db->table('admin_stock')->insert([
                'as_proid' => $product_id,
                'as_qty' => $as_qty,
                'as_date' => $as_date,
                'as_vd' => $as_vd
            ]);
        }

        $this->db->table('admin_stock_history')->insert([
            'as_proid' => $product_id,
            'uid' => $uid,
            'as_procatid' => $as_procatid,
            'as_qty' => $as_qty,
            'as_challan' => $as_challan,
            'status' => 'Plus',
            'as_date' => $as_date,
            'as_vd' => $as_vd
        ]);
    }

    public function stock_update($product_id, $as_procatid, $as_qty, $as_challan, $as_date, $as_vd)
    {
        $uid = session()->get('a_id');
        $row = $this->db->table('admin_stock')
                        ->where('as_proid', $product_id)
                        ->get()
                        ->getRow();

        if ($row) {
            $mainqty = $row->as_qty - $as_qty;
            $this->db->table('admin_stock')
                     ->where('as_proid', $product_id)
                     ->update(['as_qty' => $mainqty]);

            $this->db->table('admin_stock_history')->insert([
                'as_proid' => $product_id,
                'uid' => $uid,
                'as_procatid' => $as_procatid,
                'as_qty' => $as_qty,
                'as_challan' => $as_challan,
                'status' => 'Minus',
                'as_date' => $as_date,
                'as_vd' => $as_vd
            ]);
        }
    }

    public function view_data()
    {
        return $this->db->table('product')
                        ->select('product.*, category.c_id, category.c_name, admin_stock.as_proid, admin_stock.as_qty')
                        ->join('category', 'product.p_category = category.c_id', 'left')
                        ->join('admin_stock', 'product.p_id = admin_stock.as_proid', 'left')
                        ->where('product.preorder', 1)
                        ->orderBy('category.c_id', 'ASC')
                        ->orderBy('product.p_name', 'ASC')
                        ->get()
                        ->getResult();
    }
}
