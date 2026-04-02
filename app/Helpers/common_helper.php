<?php

if (!function_exists('company_information')) {
    function company_information() {
        $db = \Config\Database::connect();
        return $db->table('company_info')->get();
    }
}

if (!function_exists('website_information')) {
    function website_information() {
        $db = \Config\Database::connect();
        return $db->table('web_about')->get();
    }
}

if (!function_exists('website_contact')) {
    function website_contact() {
        $db = \Config\Database::connect();
        return $db->table('web_contact')->get();
    }
}

if (!function_exists('commonsetting')) {
    function commonsetting() {
        $db = \Config\Database::connect();
        return $db->table('company_info')->get()->getFirstRow();
    }
}

if (!function_exists('Companydata')) {
    function Companydata() {
        $db = \Config\Database::connect();
        return $db->table('company_info')->get()->getFirstRow();
    }
}

if (!function_exists('querycatdata')) {
    function querycatdata() {
        $db = \Config\Database::connect();
        return $db->table('category')->where('status', 1)->orderBy('cat_name', 'asc')->get()->getResult();
    }
}

if (!function_exists('bannersliderFooter')) {
    function bannersliderFooter() {
        $db = \Config\Database::connect();
        return $db->table('banner')->limit(1)->get()->getResult();
    }
}

if (!function_exists('cart_contents')) {
    function cart_contents() {
        $cart = new \App\Libraries\Cart();
        return $cart->contents();
    }
}
