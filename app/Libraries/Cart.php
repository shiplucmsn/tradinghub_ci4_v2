<?php

namespace App\Libraries;

/**
 * A simple CI4 replacement for the CI3 Cart library.
 */
class Cart
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
        if (!$this->session->has('cart_contents')) {
            $this->session->set('cart_contents', []);
        }
    }

    public function insert($items = [])
    {
        if (empty($items) || !is_array($items)) return false;

        $cart = $this->session->get('cart_contents');
        
        // Single item
        if (isset($items['id'])) {
            $this->_insert($items, $cart);
        } else {
            // Multi-item
            foreach ($items as $item) {
                $this->_insert($item, $cart);
            }
        }

        $this->session->set('cart_contents', $cart);
        return true;
    }

    protected function _insert($item, &$cart)
    {
        $rowid = md5($item['id'] . (isset($item['options']) ? serialize($item['options']) : ''));
        if (isset($cart[$rowid])) {
            $cart[$rowid]['qty'] += $item['qty'];
        } else {
            $item['rowid'] = $rowid;
            $cart[$rowid] = $item;
        }
    }

    public function update($items = [])
    {
        if (empty($items) || !is_array($items)) return false;

        $cart = $this->session->get('cart_contents');

        if (isset($items['rowid'])) {
            $this->_update($items, $cart);
        } else {
            foreach ($items as $item) {
                $this->_update($item, $cart);
            }
        }

        $this->session->set('cart_contents', $cart);
        return true;
    }

    protected function _update($item, &$cart)
    {
        if (!isset($item['rowid']) || !isset($cart[$item['rowid']])) return;

        if (isset($item['qty']) && $item['qty'] <= 0) {
            unset($cart[$item['rowid']]);
        } else {
            foreach ($item as $key => $val) {
                if ($key !== 'rowid') {
                    $cart[$item['rowid']][$key] = $val;
                }
            }
        }
    }

    public function contents()
    {
        return $this->session->get('cart_contents');
    }

    public function total_items()
    {
        $total = 0;
        foreach ($this->contents() as $item) {
            $total += $item['qty'];
        }
        return $total;
    }

    public function total()
    {
        $total = 0;
        foreach ($this->contents() as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }

    public function destroy()
    {
        $this->session->set('cart_contents', []);
    }
}
