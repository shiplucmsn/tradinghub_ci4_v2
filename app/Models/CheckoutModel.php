<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckoutModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function login($email, $password)
    {
        return $this->db->table('checkout')
                        ->where('email', $email)
                        ->where('password', $password)
                        ->limit(1)
                        ->get()
                        ->getResult();
    }

    public function get_logo_update($id)
    {
        return $this->db->table('logo')
                        ->where('logo_id', $id)
                        ->limit(1)
                        ->get()
                        ->getRowArray();
    }

    public function product_insert($productId, $size, $shipment, $check_id, $product_id, $qty, $unit_price, $total_price, $date)
    {
        $array = explode(',', $productId);
        $count = count($array);
        for ($i = 1; $i <= $count; $i++) {
            if (isset($product_id[$i])) {
                $this->db->table('check_product_info')->insert([
                    'check_id' => $check_id,
                    'product_id' => $product_id[$i],
                    'qty' => $qty[$i],
                    'size' => $size[$i],
                    'shipment' => $shipment[$i],
                    'unit_price' => $unit_price[$i],
                    'total_price' => $total_price[$i],
                    'date' => $date
                ]);
            }
        }
    }

    public function saveOrder($orderId, $productId, $color, $size, $check_id, $product_id, $qty, $unit_price, $total_price, $pro_name, $custom_order_text, $custom_order_images, $date, $bonus_id = null)
    {
        $array = explode(',', $productId);
        $count = count($array);

        for ($i = 1; $i <= $count; $i++) {
            if (isset($product_id[$i]) && ($product_id[$i] != '' || $product_id[$i] != 0)) {
                $this->db->table('sellproduct')->insert([
                    'product_id' => $product_id[$i],
                    'sell_id'    => $orderId,
                    'price'      => $unit_price[$i],
                    'qty'        => $qty[$i],
                    'total'      => $total_price[$i],
                    'productname' => $pro_name[$i],
                    'size'       => $size[$i],
                    'date'       => $date
                ]);

                // Update Stock
                $queryInv = $this->db->table('stock')->where('pro_id', $product_id[$i])->get();
                if ($queryInv->getNumRows() > 0) {
                    $invData = $queryInv->getRow();
                    $invPro = $invData->pro_id;
                    $invQty = $invData->pro_qty;
                    
                    $updateQty = ($invQty > 1) ? ($invQty - $qty[$i]) : 0;
                    
                    $this->db->table('stock')
                             ->where('pro_id', $invPro)
                             ->update(['pro_qty' => $updateQty]);
                }
            }
        }
    }
}
