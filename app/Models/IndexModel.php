<?php

namespace App\Models;

use CodeIgniter\Model;

class IndexModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getCountryManager()
    {
        return $this->db->table('users')
                        ->where('admin_type', 'Country Manager')
                        ->orderBy('id', 'asc')
                        ->get();
    }

    public function checkcustomer($table, $field, $value)
    {
        return $this->db->table($table)
                        ->where($field, $value)
                        ->get();
    }

    public function select_all_info($table_name)
    {
        return $this->db->table($table_name)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function select_all_info_by_id($id)
    {
        return $this->db->table('web_service')
                        ->select('web_service.*, web_servicetype.name')
                        ->join('web_servicetype', 'web_servicetype.id = web_service.servicetype', 'LEFT')
                        ->where('web_service.id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function getDataByIdWithPagination($table, $colId, $id, $orderId, $order, $start, $limit)
    {
        $builder = $this->db->table($table);
        if ($colId != "") {
            $builder->where($colId, $id);
        }
        $builder->orderBy($orderId, $order);
        $builder->limit($limit, $start);
        return $builder->get();
    }

    public function homeJobs($limit = null, $start = null)
    {
        $searchname = request()->getGet('search');
        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->where('cld_jobs.jobs_advertisement', 0);

        if ($searchname) {
            $builder->groupStart()
                    ->like('cld_jobs.job_title', $searchname)
                    ->orLike('cld_jobs.phone', $searchname)
                    ->orLike('cld_jobs.budget', $searchname)
                    ->orLike('cld_jobs.address', $searchname)
                    ->groupEnd();
        }

        $builder->orderBy('cld_jobs.id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    // ... (This is going to be massive. I'll port a significant chunk and continue)

    public function businesssGet($limit = null, $start = null)
    {
        $request = request();
        $searchname = $request->getGet('search');
        $categoryname = $request->getGet('category_name');

        $builder = $this->db->table('cld_businesses');
        $builder->select('cld_businesses.*, cld_job_category.category_name');
        $builder->join('cld_job_category', 'cld_businesses.b_cat_id = cld_job_category.id', 'left');

        if ($categoryname) {
            $builder->like('cld_job_category.category_name', $categoryname);
        }

        if ($searchname) {
            $builder->groupStart()
                    ->orLike('cld_businesses.cname', $searchname)
                    ->orLike('cld_businesses.cmobile', $searchname)
                    ->orLike('cld_businesses.cemail', $searchname)
                    ->orLike('cld_businesses.cwebsite', $searchname)
                    ->orLike('cld_businesses.abn', $searchname)
                    ->orLike('cld_businesses.acn', $searchname)
                    ->orLike('cld_businesses.postcode', $searchname)
                    ->orLike('cld_job_category.category_name', $searchname)
                    ->orLike('cld_businesses.streetnumber', $searchname)
                    ->orLike('cld_businesses.streetname', $searchname)
                    ->orLike('cld_businesses.businesssuberb', $searchname)
                    ->orLike('cld_businesses.state', $searchname)
                    ->groupEnd();
        }

        $builder->orderBy('cld_businesses.id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function saveCustomer()
    {
        $request = request();
        $data = [
            'customername'    => $request->getPost('customername'),
            'customeremail'   => $request->getPost('customeremail'),
            'customermobile'  => $request->getPost('customermobile'),
            'customeraddress' => $request->getPost('customeraddress'),
        ];
        return $this->db->table('poscustomer')->insert($data);
    }

    // Login for different types
    public function get_AdminLogin($usr, $pwd)
    {
        return $this->db->table('users')
                        ->where(['email' => $usr, 'password' => sha1($pwd), 'active' => 1])
                        ->get()
                        ->getRowArray();
    }

    public function get_userLogin($usr, $pwd)
    {
        $builder = $this->db->table('customer');
        $builder->groupStart()
                ->where('email', $usr)
                ->orWhere('mobile', $usr)
                ->groupEnd()
                ->where('password', sha1($pwd))
                ->where('cust_type', "Customer")
                ->where('active', 1);
        return $builder->get();
    }

    // Helper for large inserts
    public function dynamicinsert($table, $data)
    {
        $this->db->table($table)->insert($data);
        return $this->db->insertID();
    }

    public function updateTable($tablename, $tableprimary_idname, $tableprimary_idvalue, $updated_array)
    {
        return $this->db->table($tablename)
                        ->where($tableprimary_idname, $tableprimary_idvalue)
                        ->update($updated_array);
    }

    public function deletetable_row($tablename, $tableidname, $tableidvalue)
    {
        if ($tablename == 'sell') {
            $this->db->table('sell')->where($tableidname, $tableidvalue)->delete();
            $this->db->table('sellproduct')->where('sell_id', $tableidvalue)->delete();
            return true;
        } else {
            return $this->db->table($tablename)->where($tableidname, $tableidvalue)->delete();
        }
    }

    public function getSalesDailyreport($limit = null, $start = null)
    {
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keywords = $request->getGet('serarchValue');

        $builder = $this->db->table('sell');
        $builder->select('sell.*, terminal.terminalname, poscustomer.customername, clark.username, due_payment.due_amount');
        $builder->join('terminal', 'terminal.id = sell.terminalnumber', 'left');
        $builder->join('poscustomer', 'poscustomer.id = sell.customer_id', 'left');
        $builder->join('clark', 'clark.id = sell.clark_id', 'left');
        $builder->join('due_payment', 'due_payment.invoice_id = sell.id', 'left');
        $builder->orderBy('sell.id', 'DESC');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('sell.date >=', $from_date);
            $builder->where('sell.date <=', $to_date);
        } else {
            $builder->where('sell.date', date('Y-m-d'));
        }

        if ($keywords) {
            $builder->groupStart()
                    ->like('sell.id', $keywords)
                    ->orLike('poscustomer.customername', $keywords)
                    ->groupEnd();
        }

        if ($limit) $builder->limit($limit, $start);
        return $builder->get()->getResult();
    }

    public function getSalesDailyreportProduct($limit = null, $start = null)
    {
        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $keywords = $request->getGet('serarchValue');

        $builder = $this->db->table('sellproduct');
        $builder->select('sellproduct.*, SUM(sellproduct.qty) as totalQty, SUM(sellproduct.total) as totalprice');
        $builder->groupBy(['product_id', 'cat_id', 'sub_cat_id', 'date']);
        $builder->orderBy('date', 'desc');

        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date >=', $from_date);
            $builder->where('date <=', $to_date);
        } else {
            $builder->where('date', date('Y-m-d'));
        }

        if ($keywords) {
            $builder->groupStart()
                    ->like('sellproduct.sell_id', $keywords)
                    ->orLike('sellproduct.productname', $keywords)
                    ->groupEnd();
        }

        if ($limit) $builder->limit($limit, $start);
        return $builder->get()->getResult();
    }

    public function businessListEmail($limit = null, $start = null)
    {
        $request = request();
        $b_cat_id = $request->getGet('b_cat_id');
        $b_s_cat_id = $request->getGet('b_s_cat_id');
        $postcode = $request->getGet('postcode');

        $builder = $this->db->table('cld_businesses');
        $builder->select('cld_businesses.*, cld_job_category.category_name, cld_business_sub_category.sub_category_name');
        $builder->join('cld_job_category', 'cld_job_category.id = cld_businesses.b_cat_id', 'left');
        $builder->join('cld_business_sub_category', 'cld_business_sub_category.id = cld_businesses.b_s_cat_id', 'left');
        $builder->where('cemail !=', '');
        $builder->where('cemail IS NOT NULL');
        $builder->orderBy('id', 'desc');

        if ($b_cat_id) $builder->whereIn('b_cat_id', (array)$b_cat_id);
        if ($b_s_cat_id) $builder->whereIn('b_s_cat_id', (array)$b_s_cat_id);
        if ($postcode) $builder->whereIn('postcode', (array)$postcode);

        if ($limit) $builder->limit($limit, $start);
        return $builder->get()->getResult();
    }

    public function get_menu()
    {
        return $this->db->table('category')
                        ->where('status', '1')
                        ->orderBy('cid', 'asc')
                        ->get()
                        ->getResult();
    }

    public function get_subcategory()
    {
        return $this->db->table('sub_category')
                        ->where('status', '1')
                        ->orderBy('sequence', 'asc')
                        ->get()
                        ->getResult();
    }

    public function getCourses($id = null)
    {
        if ($id != null) {
            return $this->db->table('ngo_courses')
                            ->where('id', $id)
                            ->orderBy('id', 'desc')
                            ->get()
                            ->getRowArray();
        } else {
            return $this->db->table('ngo_courses as course')
                            ->select('course.*, category.category_name, category.category_slug, category.cat_image, category.description')
                            ->join('ngo_course_category category', 'course.cat_id=category.id', 'left')
                            ->get()
                            ->getResultArray();
        }
    }

    public function seller_balance($seller_id)
    {
        return $this->db->table('sbgift_seller_balance')
                        ->where('seller_id', $seller_id)
                        ->get();
    }

    public function check_stock($product_id)
    {
        return $this->db->table('stock')
                        ->where('pro_id', $product_id)
                        ->get();
    }
    public function getAllMenu()
    {
        return $this->db->table('menu')
                        ->where('root_id', 0)
                        ->orderBy('m_id', 'asc')
                        ->get()
                        ->getResult();
    }
    public function getOneItemTable($table, $tableColum, $userColum, $orderId, $order)
    {
        return $this->db->table($table)
                        ->where($tableColum, $userColum)
                        ->orderBy($orderId, $order)
                        ->get()
                        ->getRowArray();
    }

    public function getAllItemTable($table, $colum, $id, $statusColum, $status, $orderId, $order)
    {
        $builder = $this->db->table($table);
        
        $request = service('request');
        $search = $request->getGet('search');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');

        if (!empty($from_date) && !empty($to_date)) {
            $fromdate = date("Y-m-d", strtotime($from_date));
            $todate = date("Y-m-d", strtotime($to_date));
            $builder->where("DATE_FORMAT(date,'%Y-%m-%d') >=", $fromdate);
            $builder->where("DATE_FORMAT(date,'%Y-%m-%d') <=", $todate);
        }

        if (!empty($search)) {
            $builder->where('order_id', $search);
        }

        if ($colum != "") {
            $builder->where($colum, $id);
        }

        if ($status != "") {
            $builder->where($statusColum, $status);
        }

        $builder->orderBy($orderId, $order);
        return $builder->get();
    }

    public function getItemBetween($table, $colum, $id, $date, $startdate, $enddate, $orderId, $order)
    {
        $builder = $this->db->table($table);

        if ($colum != "") {
            $builder->where($colum, $id);
        }
        if ($startdate != "") {
            $builder->where($date . ' >=', $startdate);
            $builder->where($date . ' <=', $enddate);
        }

        $builder->orderBy($orderId, $order);
        return $builder->get();
    }

    public function dynamicselectqueryfirst($table = null, $field = null, $where = null)
    {
        $query = $this->db->query("SELECT {$field} FROM {$table} WHERE {$where}");
        return $query->getRow();
    }

    public function dynamicselectqueryget($table = null, $field = null, $where = null)
    {
        $query = $this->db->query("SELECT {$field} FROM {$table} WHERE {$where}");
        return $query->getResult();
    }
}
