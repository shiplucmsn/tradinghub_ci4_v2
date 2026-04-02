<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Libraries\Cart;

class CartModel extends Model
{
    protected $cart;

    public function __construct()
    {
        parent::__construct();
        $this->cart = new Cart();
    }

    public function update_cart($rowid, $qty, $price, $amount)
    {
        $data = [
            'rowid'  => $rowid,
            'qty'    => $qty,
            'price'  => $price,
            'amount' => $amount
        ];

        $this->cart->update($data);
    }
}
