<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function blogcount()
    {
        return $this->db->table('web_blog')
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function blogall()
    {
        return $this->db->table('web_blog')
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function blogdetails($id)
    {
        return $this->db->table('web_blog')
                        ->where('id', $id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getFirstRow();
    }

    public function servicesdetails($id)
    {
        return $this->db->table('web_service')
                        ->where('id', $id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getFirstRow();
    }

    public function servicesall()
    {
        return $this->db->table('web_service')
                        ->orderBy('id', 'DESC')
                        ->limit(10)
                        ->get()
                        ->getResult();
    }

    public function workprocessdetails($id)
    {
        return $this->db->table('web_workprocess')
                        ->where('id', $id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getFirstRow();
    }

    public function workprocessall()
    {
        return $this->db->table('web_workprocess')
                        ->orderBy('id', 'DESC')
                        ->limit(10)
                        ->get()
                        ->getResult();
    }
}
