<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function countryall()
    {
        return $this->db->table('countryall')
                        ->where('parent_id', 0)
                        ->get()
                        ->getResult();
    }

    public function getstates($id = null)
    {
        return $this->db->table('countryall')
                        ->where('parent_id', $id)
                        ->get()
                        ->getResult();
    }

    public function saveSupplierRegistration()
    {
        $request = request();
        $data = [
            'date'               => $request->getPost('date'),
            'time'               => $request->getPost('time'),
            'compnayname'        => $request->getPost('compnayname'),
            'c_email'            => $request->getPost('c_email'),
            'country'            => $request->getPost('country'),
            'states'             => $request->getPost('states'),
            'address_1'          => $request->getPost('address_1'),
            'address_2'          => $request->getPost('address_2'),
            'c_p_number'         => $request->getPost('c_p_number'),
            'zip_code'           => $request->getPost('zip_code'),
            'industry'           => $request->getPost('industry'),
            'serviceDescription' => $request->getPost('serviceDescription'),
            'contact_Name'       => $request->getPost('contact_Name'),
            'c_position'         => $request->getPost('c_position'),
            'contact_email'      => $request->getPost('contact_email'),
            'contact_number'     => $request->getPost('contact_number'),
            'username'           => $request->getPost('contact_email'),
            'password'           => sha1($request->getPost('password')),
            'password_hints'     => $request->getPost('password'),
            'status'             => 1
        ];

        return $this->db->table('supplier')->insert($data);
    }

    public function getRecord($rowno, $rowperpage)
    {
        return $this->db->table('supplier')
                        ->orderBy('id', 'DESC')
                        ->limit($rowperpage, $rowno)
                        ->get()
                        ->getResultArray();
    }

    public function getRecordCount()
    {
        $row = $this->db->table('supplier')
                        ->selectCount('*', 'allcount')
                        ->get()
                        ->getRowArray();
        return $row ? $row['allcount'] : 0;
    }

    public function getSubcatData($cid = null)
    {
        return $this->db->table('sub_category')
                        ->where('cat_id', $cid)
                        ->get()
                        ->getResult();
    }

    public function getlastcatData($sid = null)
    {
        return $this->db->table('last_category')
                        ->where('subcat_id', $sid)
                        ->get()
                        ->getResult();
    }

    public function colorall()
    {
        return $this->db->table('color')->get()->getResult();
    }

    public function sizeall()
    {
        return $this->db->table('size')->get()->getResult();
    }

    public function discounttypeall()
    {
        return $this->db->table('discount_type')->get()->getResultArray();
    }

    public function allsupplier()
    {
        return $this->db->table('supplier')->get()->getResult();
    }

    public function allcustomer()
    {
        return $this->db->table('poscustomer')
                        ->select('poscustomer.*, clark.username as clUsername')
                        ->join('clark', 'clark.id = poscustomer.employee_id', 'left')
                        ->orderBy('poscustomer.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function getdiscountdata()
    {
        return $this->db->table('discount_type')->get()->getResult();
    }

    public function allsupplierproductsCount()
    {
        $row = $this->db->table('product')
                        ->selectCount('*', 'allcount')
                        ->join('supplier', 'supplier.id = product.supplier')
                        ->get()
                        ->getRowArray();
        return $row ? $row['allcount'] : 0;
    }

    public function allsupplierproducts($rowno, $rowperpage)
    {
        return $this->db->table('product')
                        ->select('product.*, supplier.contact_Name')
                        ->join('supplier', 'supplier.id = product.supplier')
                        ->orderBy('product_id', 'DESC')
                        ->limit($rowperpage, $rowno)
                        ->get()
                        ->getResultArray();
    }

    public function supplierselectData($id)
    {
        return $this->db->table('product')
                        ->where('product_id', $id)
                        ->get()
                        ->getRow();
    }

    public function appointmentData($limit = null, $start = null, $employeeId = null, $customerid = null)
    {
        $today = date("Y-m-d");
        $request = request();
        $search = $request->getGet('search');
        $statusSearch = $request->getGet('value');
        $timeValue = $request->getGet('timeValue');

        $builder = $this->db->table('appointment');
        $builder->select('appointment.*, poscustomer.customername, poscustomer.customeraddress, poscustomer.customermobile, clark.username');
        $builder->join('poscustomer', 'poscustomer.id = appointment.customerId', 'left');
        $builder->join('clark', 'clark.id = appointment.employeeId', 'left');
        
        if ($limit) $builder->limit($limit, $start);

        if ($customerid != '') {
            $builder->where("appointment.customerId", $customerid);
        }
        if ($employeeId != '') {
            $builder->where("appointment.employeeId", $employeeId);
        }
        if ($statusSearch != '') {
            if ($statusSearch == 3) {
                $builder->where("appointment.req_status", 0);
            } else {
                $builder->where("appointment.req_status", 1);
                $builder->where("appointment.status", $statusSearch);
            }
        }
        if ($search) {
            $builder->like('appointment.comments', $search, 'after');
        }
        if ($timeValue != '') {
            if ($timeValue == 0) {
                $builder->where('appointment.appointDate', $today);
            } elseif ($timeValue == 1) {
                $builder->where('appointment.appointDate >=', date('Y-m-d', strtotime('-1 week')));
            } elseif ($timeValue == 2) {
                $builder->where('appointment.appointDate >=', date('Y-m-d', strtotime('-1 month')));
            }
        }

        $builder->orderBy('appointment.id', 'DESC');
        $builder->orderBy('appointment.appointDate', 'DESC');
        return $builder->get()->getResult();
    }

    public function appointmentDataCount($employeeId = null)
    {
        $today = date("Y-m-d");
        $request = request();
        $search = $request->getGet('search');
        $statusSearch = $request->getGet('value');
        $timeValue = $request->getGet('timeValue');

        $builder = $this->db->table('appointment');
        $builder->selectCount('*', 'count');
        $builder->join('poscustomer', 'poscustomer.id = appointment.customerId', 'left');
        $builder->join('clark', 'clark.id = appointment.employeeId', 'left');

        if ($employeeId != '') {
            $builder->where("appointment.employeeId", $employeeId);
        }
        if ($statusSearch != '') {
            if ($statusSearch == 3) {
                $builder->where("appointment.req_status", 0);
            } else {
                $builder->where("appointment.req_status", 1);
                $builder->where("appointment.status", $statusSearch);
            }
        }
        if ($search) {
            $builder->like('appointment.comments', $search, 'after');
        }
        if ($timeValue != '') {
            if ($timeValue == 0) {
                $builder->where('appointment.appointDate', $today);
            } elseif ($timeValue == 1) {
                $builder->where('appointment.appointDate >=', date('Y-m-d', strtotime('-1 week')));
            } elseif ($timeValue == 2) {
                $builder->where('appointment.appointDate >=', date('Y-m-d', strtotime('-1 month')));
            }
        }

        return $builder->get()->getResult(); // Maintaining original return type though result() on count might be odd, but keeping compatibility.
    }

    public function dynamicSelectFirst($table, $where)
    {
        return $this->db->query("SELECT * FROM {$table} WHERE {$where}")->getFirstRow();
    }

    public function dynamicSelectAll($table, $where)
    {
        return $this->db->query("SELECT * FROM {$table} WHERE {$where}")->getResult();
    }

    public function customerUpdateInfo($where)
    {
        return $this->db->table('poscustomer')
                        ->select('poscustomer.*, customer_type.typeName, clark.username as clUsername')
                        ->join('customer_type', 'customer_type.id = poscustomer.customerType', 'left')
                        ->join('clark', 'clark.id = poscustomer.employee_id', 'left')
                        ->where($where)
                        ->get()
                        ->getFirstRow();
    }

    public function dynamicSelect($table, $where)
    {
        return $this->db->query("SELECT * FROM {$table} WHERE {$where}")->getResult();
    }

    public function getCustomerLogin($usr, $pwd)
    {
        $builder = $this->db->table('poscustomer');
        $builder->groupStart()
                ->where('username', $usr)
                ->orWhere('customeremail', $usr)
                ->groupEnd()
                ->where('password', sha1($pwd))
                ->where('status', 1);
        return $builder->get();
    }

    public function getLastInsertedId($table, $orderId)
    {
        return $this->db->table($table)
                        ->orderBy($orderId, 'desc')
                        ->limit(1)
                        ->get()
                        ->getRowArray();
    }

    public function supplier_delete($sid)
    {
        return $this->db->table('supplier')->where('id', $sid)->delete();
    }

    public function supplierdata($id)
    {
        return $this->db->table('supplier')->where('id', $id)->get()->getRowArray();
    }

    public function town()
    {
        return $this->db->table('countryall')->where('parent_id', 22)->get()->getResult();
    }

    public function claimlistData($customerid)
    {
        return $this->db->table('claim')->where('customer_id', $customerid)->get()->getResult();
    }

    public function customeredit($customerid)
    {
        return $this->db->table('poscustomer')->where('id', $customerid)->get()->getRow();
    }

    public function orderinfonew($customerid)
    {
        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 1)
                        ->where('sell.customer_id', $customerid)
                        ->where('sell.order_type', 'ecommerce')
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfprocessing($customerid)
    {
        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 2)
                        ->where('sell.customer_id', $customerid)
                        ->where('sell.order_type', 'ecommerce')
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfshipping($customerid)
    {
        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 3)
                        ->where('sell.customer_id', $customerid)
                        ->where('sell.order_type', 'ecommerce')
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfdelivered($customerid)
    {
        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 4)
                        ->where('sell.customer_id', $customerid)
                        ->where('sell.order_type', 'ecommerce')
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfoall($customerid)
    {
        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.customer_id', $customerid)
                        ->where('sell.order_type', 'ecommerce')
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function orderinfcancel($customerid)
    {
        return $this->db->table('sell')
                        ->select('sell.*, poscustomer.customername')
                        ->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left')
                        ->where('sell.status', 5)
                        ->where('sell.customer_id', $customerid)
                        ->where('sell.order_type', 'ecommerce')
                        ->orderBy('sell.id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function customerwisereport($limit = null, $start = null, $claintid = null, $customerid)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id_search = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->where('sell.customer_id', $customerid);
        $builder->where('sell.order_type', 'ecommerce');
        $builder->where('sell.due_amount IS NOT NULL');
        $builder->where('sell.due_amount >', 0);

        if ($limit) $builder->limit($limit, $start);

        if (!empty($invoice_id)) {
            $builder->like('sell.id', $invoice_id, 'after');
        }
        if (!empty($customer_id_search)) {
            $builder->like('sell.customer_id', $customer_id_search, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }
        if ($claintid) {
            $builder->where('sell.customer_id', $claintid);
        }

        $builder->orderBy('sell.id', 'desc');
        return $builder->get()->getResult();
    }

    public function customerwisereportcount($customerid)
    {
        $request = request();
        $invoice_id = $request->getGet('invoice_id');
        $customer_id_search = $request->getGet('customer_id');
        $customer_name = $request->getGet('customer_name');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, poscustomer.customername');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->where('sell.customer_id', $customerid);
        $builder->where('sell.order_type', 'ecommerce');
        $builder->where('sell.due_amount IS NOT NULL');
        $builder->where('sell.due_amount !=', 0);

        if (!empty($invoice_id)) {
            $builder->like('sell.id', $invoice_id, 'after');
        }
        if (!empty($customer_id_search)) {
            $builder->like('sell.customer_id', $customer_id_search, 'after');
        }
        if (!empty($customer_name)) {
            $builder->like('poscustomer.customername', $customer_name, 'after');
        }

        $builder->orderBy('sell.id', 'desc');
        return $builder->get()->getResult();
    }
}
