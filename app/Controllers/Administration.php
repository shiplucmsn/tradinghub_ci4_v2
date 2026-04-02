<?php

namespace App\Controllers;

use App\Models\IndexModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Administration extends BaseController
{
    protected $indexModel;
    protected $cname, $cmob, $cem, $cadd, $clogo;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->indexModel = new IndexModel();
        date_default_timezone_set('Asia/Dhaka');

        $userTable = company_information();
        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getRow();
            $this->cname = $user->company_name;
            $this->cmob = $user->fcontact;
            $this->cem = $user->email;
            $this->cadd = $user->address;
            $this->clogo = $user->logo;
        }
    }

    public function index()
    {
        if (session()->get('AdminAccessMail')) {
            return redirect()->to(base_url("administration/dashboard"));
        }

        $data = [
            'cname' => $this->cname,
            'cmob'  => $this->cmob,
            'cem'   => $this->cem,
            'cadd'  => $this->cadd,
            'clogo' => $this->clogo,
            'title' => $this->cname,
        ];

        return view('admin/login', $data);
    }

    public function dashboard()
    {
        $sunday = date("Y-m-d", strtotime("last sunday"));
        $monday = date("Y-m-d", strtotime("last monday"));
        $tuesday = date("Y-m-d", strtotime("last tuesday"));
        $wednesday = date("Y-m-d", strtotime("last wednesday"));
        $thursday = date("Y-m-d", strtotime("last thursday"));
        $friday = date("Y-m-d", strtotime("last friday"));
        $saturday = date("Y-m-d", strtotime("last saturday"));

        if (!session()->get('AdminAccessMail')) {
            return redirect()->to(base_url("administration"));
        }

        $data = [
            'cname' => $this->cname,
            'cmob'  => $this->cmob,
            'cem'   => $this->cem,
            'cadd'  => $this->cadd,
            'clogo' => $this->clogo,
        ];

        $month = date('m');
        $year = date('Y');
        $day = date('d');
        $today = date("{$year}-{$month}-{$day}");
        $fromdate = date("{$year}-{$month}-01");
        $todate = date("{$year}-{$month}-31");

        $data['countselltodaypos'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal),0) as totalpaytotal", "`date` BETWEEN '{$today}' AND '{$today}'");
        $data['countsellposmonth'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal),0) as totalpaytotalmonth", "`date` BETWEEN '{$fromdate}' AND '{$todate}'");
        $data['countorderecomtoday'] = $this->indexModel->dynamicselectqueryfirst('orders', "COALESCE(SUM(paid_amount),0) as totalpaytotal", "`payment_date` BETWEEN '{$today}' AND '{$today}'");
        $data['countorderecommonth'] = $this->indexModel->dynamicselectqueryfirst('orders', "COALESCE(SUM(paid_amount),0) as totalpaytotalmonth", "`payment_date` BETWEEN '{$fromdate}' AND '{$todate}'");
        $data['totalcategory'] = $this->indexModel->dynamicselectqueryfirst('category', "count(cid) as totoalcat", "1");
        $data['totalsubcategory'] = $this->indexModel->dynamicselectqueryfirst('sub_category', "count(scid) as totoalsubcat", "1");
        $data['totalcustomer'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "1");
        $data['totalproduct'] = $this->indexModel->dynamicselectqueryfirst('product', "count(product_id) as totalproduct, COALESCE(SUM(qty),0) as totalqty", "1");
        $data['toproductsales'] = $this->indexModel->dynamicselectqueryget('sellproduct', "COALESCE(SUM(sellproduct.qty),0) as totalqty, COALESCE(SUM(sellproduct.total),0) as totalprice", "sellproduct.date between date_sub(now(),INTERVAL 1 WEEK) and now() GROUP BY sellproduct.productname ORDER BY totalqty DESC LIMIT 5");
        $data['toproductsalescategory'] = $this->indexModel->dynamicselectqueryget('sellproduct', "SUM(qty) as totalqty, SUM(sellproduct.total) as totalprice", "sellproduct.date between date_sub(now(),INTERVAL 1 WEEK) and now() GROUP BY sellproduct.cat_id ORDER BY totalqty DESC LIMIT 5");

        /* for Sales */
        $data['grap_sunday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$sunday}' AND '{$sunday}'");
        $data['grap_monday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$monday}' AND '{$monday}'");
        $data['grap_tuesday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$tuesday}' AND '{$tuesday}'");
        $data['grap_wednesday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$wednesday}' AND '{$wednesday}'");
        $data['grap_thursday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$thursday}' AND '{$thursday}'");
        $data['grap_friday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$friday}' AND '{$friday}'");
        $data['grap_saturday'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$saturday}' AND '{$saturday}'");

        /* for Customer */
        $data['grapcustomer_sunday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$sunday}' AND '{$sunday}'");
        $data['grapcustomer_monday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$monday}' AND '{$monday}'");
        $data['grapcustomer_tuesday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$tuesday}' AND '{$tuesday}'");
        $data['grapcustomer_wednesday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$wednesday}' AND '{$wednesday}'");
        $data['grapcustomer_thursday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$thursday}' AND '{$thursday}'");
        $data['grapcustomer_friday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$friday}' AND '{$friday}'");
        $data['grapcustomer_saturday'] = $this->indexModel->dynamicselectqueryfirst('customer', "count(user_id) as totalcustomer", "`date` BETWEEN '{$saturday}' AND '{$saturday}'");

        /* PIE GRAPH */
        $data['piegraphtotal'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal),0) as totalpay", "`date` BETWEEN DATE_SUB( CURDATE( ) ,INTERVAL 6 DAY ) AND CURDATE( )");

        /* Weeklysales Sales */
        $day1 = date("Y-m-d");
        $day2 = date('Y-m-d', strtotime("-1 days"));
        $day3 = date('Y-m-d', strtotime("-2 days"));
        $day4 = date('Y-m-d', strtotime("-3 days"));
        $day5 = date('Y-m-d', strtotime("-4 days"));
        $day6 = date('Y-m-d', strtotime("-5 days"));
        $day7 = date('Y-m-d', strtotime("-6 days"));
        $data['grap_day_1'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day1}' AND '{$day1}'");
        $data['grap_day_2'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day2}' AND '{$day2}'");
        $data['grap_day_3'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day3}' AND '{$day3}'");
        $data['grap_day_4'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day4}' AND '{$day4}'");
        $data['grap_day_5'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day5}' AND '{$day5}'");
        $data['grap_day_6'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day6}' AND '{$day6}'");
        $data['grap_day_7'] = $this->indexModel->dynamicselectqueryfirst('sell', "COALESCE(SUM(paytotal), 0) as totalpay, COALESCE(SUM(discount_amount), 0) as totaldiscount", "`date` BETWEEN '{$day7}' AND '{$day7}'");

        $data['title'] = $this->cname;
        $data['main_content'] = "admin/dashboard";
        return view('admin_template', $data);
    }

    public function userLogin()
    {
        $rules = [
            'username' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('msg', '<div class="alert alert-danger text-center" style="padding:7px; margin-bottom:5px">Validation failed! Please check your input.</div>');
            return redirect()->to(base_url('administration'));
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $usr_result = $this->indexModel->get_AdminLogin($username, $password);

        if ($usr_result) {
            $sessiondata = [
                'AdminAccessMail'       => $username,
                'AdminAccessName'       => $usr_result['username'],
                'AdminType'             => $usr_result['admin_type'],
                'AdminAccessPermission' => $usr_result['admin_access'],
                'AdminAccessId'         => $usr_result['id'],
                'password'              => true
            ];
            session()->set($sessiondata);
            return redirect()->to(base_url("administration/dashboard"));
        } else {
            session()->setFlashdata('msg', '<div class="alert alert-danger text-center" style="padding:7px; margin-bottom:5px">Invalid Email and password!</div>');
            return redirect()->to(base_url('administration'));
        }
    }

    public function logout()
    {
        $sessiondata = [
            'AdminAccessMail',
            'AdminAccessName',
            'AdminType',
            'AdminAccessPermission',
            'AdminAccessId',
            'password'
        ];
        session()->remove($sessiondata);
        session()->destroy();
        return redirect()->to(base_url('administration'));
    }
}
