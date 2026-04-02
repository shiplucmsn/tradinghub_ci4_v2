<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Libraries\Cart;

abstract class BaseController extends Controller
{
    protected array $viewData = [];
    protected Cart  $cart;
    protected $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        $this->helpers = ['url', 'form', 'html', 'date', 'email', 'common', 'text'];
        parent::initController($request, $response, $logger);

        $this->db = \Config\Database::connect();
        $this->cart = new Cart();

        $cartItems  = $this->cart->contents();

        $grandTotal = 0;
        foreach ($cartItems as $item) {
            $grandTotal += $item['subtotal'];
        }

        $this->viewData = [
            'cartItems'     => $cartItems,
            'cartTotal'     => $grandTotal,
            'cartItemCount' => count($cartItems),
        ];
    }
}
