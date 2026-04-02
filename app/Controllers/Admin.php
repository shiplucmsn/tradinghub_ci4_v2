<?php

namespace App\Controllers;

use App\Models\IndexModel;
use App\Models\StockModel;
use App\Models\ReportsModel;
use App\Models\CustomerModel;
use App\Models\SupplierModel;
use App\Models\EcommerceModel;
use App\Models\PosModel;
use App\Models\SmsModel;
use App\Models\PreStockModel;
use App\Models\AdminModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Admin extends BaseController
{
    protected $indexModel;
    protected $stockModel;
    protected $reportsModel;
    protected $customerModel;
    protected $supplierModel;
    protected $ecommerceModel;
    protected $posModel;
    protected $smsModel;
    protected $preStockModel;
    protected $adminModel;

    protected $cname, $cmob, $cem, $cadd, $clogo, $cabn, $currency, $gstorvatname, $gstorvatvalue, $fevicon;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->indexModel = new IndexModel();
        $this->stockModel = new StockModel();
        $this->reportsModel = new ReportsModel();
        $this->customerModel = new CustomerModel();
        $this->supplierModel = new SupplierModel();
        $this->ecommerceModel = new EcommerceModel();
        $this->posModel = new PosModel();
        $this->smsModel = new SmsModel();
        $this->preStockModel = new PreStockModel();
        $this->adminModel = new AdminModel();

        date_default_timezone_set('Asia/Dhaka');

        $userTable = company_information();
        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getRow();
            $this->cname = $user->company_name;
            $this->cmob = $user->fcontact;
            $this->cem = $user->email;
            $this->cadd = $user->address;
            $this->clogo = $user->logo;
            $this->cabn = $user->abn;
            $this->currency = $user->currency;
            $this->gstorvatname = $user->gstorvatname;
            $this->gstorvatvalue = $user->gstorvatvalue;
            $this->fevicon = $user->fevicon;
        }
    }

    public function index()
    {
        if (session()->get('AdminAccessMail')) {
            return redirect()->to("administration/dashboard");
        }

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
        ];

        return view('admin/admin_landingpage', $data);
    }

    public function nevigationlogin()
    {
        $rules = [
            'accountno' => 'required',
            'password'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('admin');
        }

        $accountno = $this->request->getPost('accountno');
        $password = $this->request->getPost('password');

        $usr_result = $this->indexModel->get_storeLogin($accountno, $password);

        if ($usr_result) {
            $sessionData = [
                'storename' => $usr_result['storename'],
                'storeid'   => $usr_result['id'],
                'password'  => true
            ];
            session()->set($sessionData);
            return redirect()->to("admin/nevigation/");
        } else {
            session()->setFlashdata('msg', '<div class="alert alert-danger text-center" style="padding:7px; margin-bottom:5px">Invalid Email and password!</div>');
            return redirect()->to('admin');
        }
    }

    public function loginModule()
    {
        $rules = [
            'accountno' => 'required',
            'password'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('admin/nevigation/');
        }

        $modulelogin = $this->request->getPost('modulelogin');
        $accountno = $this->request->getPost('accountno');
        $password = $this->request->getPost('password');

        if ($modulelogin === 'pos') {
            $usr_result = $this->adminModel->get_clarkLogin($accountno, $password);
            if ($usr_result) {
                $sessionData = [
                    'ClarkAccessMail' => $usr_result['username'],
                    'ClarkAccessName' => $usr_result['username'],
                    'ClarkType'       => $usr_result['clark_type'],
                    'ClarkAccessId'   => $usr_result['id'],
                    'password'        => true
                ];
                session()->set($sessionData);
                return redirect()->to("poslogin/clarkLogin/");
            }
        } elseif ($modulelogin === 'customers') {
            $useraccess = 1;
            $query = $this->adminModel->getcustomerLogin($accountno, $password, $useraccess);
            $usr_result = $query->getFirstRow();

            if ($usr_result) {
                $sessionData = [
                    'CustomerAccessMail' => $usr_result->email ?: $usr_result->username,
                    'AdminAccessName'    => $usr_result->username,
                    'AdminType'           => 'customers',
                    'access_id'          => $usr_result->id,
                    'password'           => true
                ];
                session()->set($sessionData);
                return redirect()->to("Admin/Customerdashboard/");
            }
        } elseif ($modulelogin === 'invoice') {
            $useraccess = 1;
            $query = $this->adminModel->getInvoiceLogin($accountno, $password, $useraccess);
            $usr_result = $query->getFirstRow();

            if ($usr_result) {
                $sessionData = [
                    'CustomerAccessMail' => $usr_result->email ?: $usr_result->username,
                    'AdminAccessName'    => $usr_result->username,
                    'AdminType'           => 'customers',
                    'access_id'          => $usr_result->id,
                    'password'           => true
                ];
                session()->set($sessionData);
                return redirect()->to("Admin/invoicedashboard/");
            }
        } elseif ($modulelogin === 'ecommerce') {
            $useraccess = 1;
            $query = $this->adminModel->getEcommerceLogin($accountno, $password, $useraccess);
            $usr_result = $query->getFirstRow();

            if ($usr_result) {
                $sessionData = [
                    'CustomerAccessMail' => $usr_result->email ?: $usr_result->username,
                    'AdminAccessName'    => $usr_result->cname,
                    'AdminType'           => 'ecommerce',
                    'logType'             => 0,
                    'access_id'          => $usr_result->id,
                    'password'           => true
                ];
                session()->set($sessionData);
                return redirect()->to("Admin/ecommercedashboard/");
            }
        }

        session()->setFlashdata('successMsg', '<div class="alert alert-danger alertDismissible text-center" style="padding:7px; margin-bottom:5px">Invalid Email and password!</div>');
        return redirect()->to('admin/nevigation');
    }

    public function ecommerceLogin($username = null, $pass = null, $bus_id = null, $userid = null, $comid = null)
    {
        if (!empty($username) && !empty($pass)) {
            $useraccess = 1;
            $query = $this->adminModel->getEcommerceLogin($username, $pass, $useraccess);
            $usr_result = $query->getFirstRow();

            if ($usr_result) {
                $sessionData = [
                    'CustomerAccessMail' => $usr_result->email ?: $usr_result->username,
                    'AdminAccessName'    => $usr_result->cname,
                    'access_id'          => $userid,
                    'businessId'         => $bus_id,
                    'companyId'          => $comid,
                    'logType'             => 1,
                    'password'           => true
                ];
                session()->set($sessionData);
                return redirect()->to("Admin/ecommercedashboard/");
            }
        }

        $rules = [
            'accountno' => 'required',
            'password'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('admin/login');
        }

        $accountno = $this->request->getPost('accountno');
        $password = $this->request->getPost('password');
        $useraccess = 1;

        $query = $this->adminModel->getEcommerceLogin($accountno, $password, $useraccess);
        $usr_result = $query->getFirstRow();

        if ($usr_result) {
            $sessionData = [
                'CustomerAccessMail' => $usr_result->email ?: $usr_result->username,
                'AdminAccessName'    => $usr_result->username,
                'AdminType'           => 'ecommerce',
                'access_id'          => $usr_result->id,
                'logType'             => 1,
                'companyId'          => 1,
                'businessId'         => 1,
                'password'           => true
            ];
            session()->set($sessionData);
            return redirect()->to("Admin/ecommercedashboard/");
        } else {
            session()->setFlashdata('successMsg', '<div class="alert alert-danger alertDismissible text-center" style="padding:7px; margin-bottom:5px">Invalid Account Number & password!</div>');
            return redirect()->to('admin/login');
        }
    }

    public function companydashboard()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
            'employeeData' => $this->db->table('clark')->where('employee', 1)->get()->getResult(),
            'main_content' => "employee/admin/companydashboard"
        ];

        return view('admin_template', $data);
    }

    public function businessdashboard()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
            'employeeData' => $this->db->table('clark')->where('employee', 1)->get()->getResult(),
            'TotalBusinessToday'   => count($this->adminModel->TotalBusinessToday()),
            'TotalBusinessLastDay' => count($this->adminModel->TotalBusinessLastDay()),
            'TotalBusinessWeekly'  => count($this->adminModel->TotalBusinessWeekly()),
            'TotalBusinessMonthly' => count($this->adminModel->TotalBusinessMonthly()),
            'main_content' => "employee/admin/businessdashboard"
        ];

        return view('admin_template', $data);
    }

    public function servicesdashboard()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
            'employeeData' => $this->db->table('clark')->where('employee', 1)->get()->getResult(),
            'TotalServiceToday'   => count($this->adminModel->TotalServiceToday()),
            'TotalServiceLastDay' => count($this->adminModel->TotalServiceLastDay()),
            'TotalServiceWeekly'  => count($this->adminModel->TotalServiceWeekly()),
            'TotalServiceMonthly' => count($this->adminModel->TotalServiceMonthly()),
            'main_content' => "employee/admin/servicesdashboard"
        ];

        return view('admin_template', $data);
    }

    public function adminCompanyReports($emp_id = null)
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $employeeData = $this->db->table('clark')->where('id', $emp_id)->get()->getFirstRow();
        
        $from_date = $this->request->getPost('from_date');
        $to_date = $this->request->getPost('to_date');

        $data = [
            'emp_id'       => $emp_id,
            'cname'        => $this->cname,
            'cmob'         => $this->cmob,
            'cem'          => $this->cem,
            'cadd'         => $this->cadd,
            'clogo'        => $this->clogo,
            'title'        => $this->cname,
            'employeename' => $employeeData->username ?? '',
            'getCompanyReport'      => $this->adminModel->getAdminCompanyReport($emp_id, $from_date, $to_date),
            'getCompanyReportDaily' => $this->adminModel->getAdminCompanyReportDaily($emp_id),
            'main_content' => "employee/admin/adminCompanyReports"
        ];

        return view('admin_template', $data);
    }

    public function adminBusinessReports($emp_id = null)
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $employeeData = $this->db->table('clark')->where('id', $emp_id)->get()->getFirstRow();
        
        $pager = \Config\Services::pager();
        $perPage = 50;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->indexModel->getTableExcelCountEmployeeBussines($emp_id));

        $data = [
            'cname'        => $this->cname,
            'cmob'         => $this->cmob,
            'cem'          => $this->cem,
            'cadd'         => $this->cadd,
            'clogo'        => $this->clogo,
            'emp_id'       => $emp_id,
            'title'        => "all business list | " . $this->cname,
            'employeename' => $employeeData->username ?? '',
            'allbusinesslist' => $this->indexModel->getTableExcelEmployeeBussines($perPage, ($page - 1) * $perPage, $emp_id),
            'pager'           => $pager->makeLinks($page, $perPage, $totalRows, 'default_full'),
            'cld_job_category' => $this->db->table('cld_job_category')->get()->getResult(),
            'b_s_categoryData' => $this->db->table('cld_business_sub_category')->get()->getResult(),
            'main_content'     => "employee/admin/adminBusinessReports"
        ];

        return view('admin_template', $data);
    }

    public function adminServiceReports($emp_id = null)
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $employeeData = $this->db->table('clark')->where('id', $emp_id)->get()->getFirstRow();
        
        $from_date = $this->request->getPost('from_date');
        $to_date = $this->request->getPost('to_date');

        $data = [
            'emp_id'       => $emp_id,
            'cname'        => $this->cname,
            'cmob'         => $this->cmob,
            'cem'          => $this->cem,
            'cadd'         => $this->cadd,
            'clogo'        => $this->clogo,
            'title'        => $this->cname,
            'employeename' => $employeeData->username ?? '',
            'getserviceReport'       => $this->adminModel->getAdminserviceReport($emp_id, $from_date, $to_date),
            'getServiceReportDaily'  => $this->adminModel->getAdminServiceReportDaily($emp_id),
            'main_content' => "employee/admin/adminServiceReports"
        ];

        return view('admin_template', $data);
    }

    public function invoicedashboard()
    {
        if (!session()->get('CustomerAccessMail')) return redirect()->to("admin/nevigation");

        $pager = \Config\Services::pager();
        $perPage = 30;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->posModel->customerwisereportcount());

        $data = [
            'currency'       => $this->currency,
            'gstorvatname'   => $this->gstorvatname,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'cname'          => $this->cname,
            'cmob'           => $this->cmob,
            'cem'            => $this->cem,
            'cadd'           => $this->cadd,
            'clogo'          => $this->clogo,
            'title'          => $this->cname,
            'customerwisereport' => $this->posModel->allInvoice($perPage, ($page - 1) * $perPage),
            'pager'              => $pager->makeLinks($page, $perPage, $totalRows, 'default_full'),
            'totalcustomer'      => count($this->posModel->duecustomercount()),
            'totalpaiddue'       => $this->posModel->totalcustomerCount(),
            'main_content'       => "module/invoice/invoiceDashboard.php"
        ];

        return view('module_invoice_template', $data);
    }

    public function Customerdashboard()
    {
        if (!session()->get('CustomerAccessMail')) return redirect()->to("admin/nevigation");

        $access_id = session()->get('access_id');
        $queryINvoice = $this->db->table('sell')
                                 ->select('sum(paytotal) as totalamount, sum(paidvalue) as totalpaidAmount, sum(due_amount) as totalDueamount')
                                 ->get()
                                 ->getFirstRow();

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => "Customer Dashboard",
            'invoiceinfo'      => $queryINvoice,
            'customertypedata' => $this->customerModel->dynamicSelect('customer_type', '1'),
            'employees'        => $this->customerModel->dynamicSelect('clark', '1'),
            'discounttypelist' => $this->customerModel->getdiscountdata(),
            'allcustomer'      => $this->adminModel->allcustomer($access_id),
            'companyinfo'      => $this->customerModel->dynamicSelectFirst("company_info", "1"),
            'allcountry'       => $this->indexModel->allcountry(),
            'allcity'          => $this->indexModel->allcity(),
            'main_content'     => "module/customer/customerDashboard.php"
        ];

        return view('module_customer_template', $data);
    }

    public function websiteAdminDashboard()
    {
        $data = [
            'currency'       => $this->currency,
            'gstorvatname'   => $this->gstorvatname,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'cname'          => $this->cname,
            'cmob'           => $this->cmob,
            'cem'            => $this->cem,
            'cadd'           => $this->cadd,
            'clogo'          => $this->clogo,
            'title'          => $this->cname,
            'main_content'   => "admin/website/admin/dashboard"
        ];

        return view('websiteAdminTemplate', $data);
    }

    public function customerDetailsReport($id = null)
    {
        if (!session()->get('CustomerAccessMail')) return redirect()->to("admin/nevigation");

        $customerdata = $this->customerModel->dynamicSelectFirst("poscustomer", "id={$id}");
        $queryINvoice = $this->db->table('sell')
                                 ->select('sum(paytotal) as totalamount, sum(paidvalue) as totalpaidAmount, sum(due_amount) as totalDueamount')
                                 ->where('customer_id', $id)
                                 ->get()
                                 ->getFirstRow();

        // Simplified service provider queries for migration
        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
            'invoiceinfo'      => $queryINvoice,
            'customertypedata' => $this->customerModel->dynamicSelect('customer_type', '1'),
            'discounttypelist' => $this->customerModel->getdiscountdata(),
            'allcustomer'      => $this->customerModel->allcustomer(),
            'companyinfo'      => $this->customerModel->dynamicSelectFirst("company_info", "1"),
            'customerinfo'     => $customerdata,
            'id'               => $id,
            'customerinvoice'  => $this->customerModel->dynamicSelect("sell", "customer_id={$id}"),
            'main_content'     => "admin/customer_query_module/customer_details_report"
        ];

        return view('module_customer_template', $data);
    }

    public function createCustomerInsert()
    {
        $data = $this->request->getPost();
        $response = 'empty';

        if ($data) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $existing = $this->db->table('poscustomer')->where('username', $username)->get()->getFirstRow();
            if ($existing) {
                $response = 'exists';
            } else {
                $file = $this->request->getFile('file');
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = time() . '_' . $file->getName();
                    $file->move('./uploads/customers/', $newName);
                    $data['picture'] = $newName;
                }

                $data['password'] = sha1($password);
                $data['passwordhint'] = $password;
                $data['status'] = 1;
                $data['create_at'] = date("Y-m-d H:i:s");

                $this->db->table('poscustomer')->insert($data);
                $response = 'success';
            }
        }

        return $response;
    }

    public function createCustomerUpdate()
    {
        $data = $this->request->getPost();
        $response = 'empty';

        if ($data) {
            $customerId = $this->request->getPost('customerId');
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $existing = $this->db->table('poscustomer')
                                 ->where('username', $username)
                                 ->where('id !=', $customerId)
                                 ->get()
                                 ->getFirstRow();
            if ($existing) {
                $response = 'exists';
            } else {
                $file = $this->request->getFile('file');
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = time() . '_' . $file->getName();
                    $file->move('./uploads/customers/', $newName);
                    $data['picture'] = $newName;
                }

                $data['password'] = sha1($password);
                $data['passwordhint'] = $password;
                $data['updated_at'] = date("Y-m-d H:i:s");

                $this->db->table('poscustomer')->where('id', $customerId)->update($data);
                $response = 'success';
            }
        }

        return $response;
    }

    public function allInvoice()
    {
        if (!session()->get('CustomerAccessMail')) return redirect()->to("admin/nevigation");

        $pager = \Config\Services::pager();
        $perPage = 30;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->posModel->customerwisereportcount());

        $data = [
            'currency'       => $this->currency,
            'gstorvatname'   => $this->gstorvatname,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'cname'          => $this->cname,
            'cmob'           => $this->cmob,
            'cem'            => $this->cem,
            'cadd'           => $this->cadd,
            'clogo'          => $this->clogo,
            'title'          => $this->cname,
            'customerwisereport' => $this->posModel->allInvoice($perPage, ($page - 1) * $perPage),
            'pager'              => $pager->makeLinks($page, $perPage, $totalRows, 'default_full'),
            'totalcustomer'      => count($this->posModel->duecustomercount()),
            'totalpaiddue'       => $this->posModel->totalcustomerCount(),
            'main_content'       => "sell/salesreport/all_invoice_customer_module"
        ];

        return view('module_customer_template', $data);
    }

    public function dueInvoice()
    {
        if (!session()->get('CustomerAccessMail')) return redirect()->to("admin/nevigation");

        $pager = \Config\Services::pager();
        $perPage = 30;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->posModel->dueIncoiceCount());

        $data = [
            'currency'       => $this->currency,
            'gstorvatname'   => $this->gstorvatname,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'cname'          => $this->cname,
            'cmob'           => $this->cmob,
            'cem'            => $this->cem,
            'cadd'           => $this->cadd,
            'clogo'          => $this->clogo,
            'title'          => $this->cname,
            'customerwisereport' => $this->posModel->dueInvoice($perPage, ($page - 1) * $perPage),
            'pager'              => $pager->makeLinks($page, $perPage, $totalRows, 'default_full'),
            'totalcustomer'      => count($this->posModel->duecustomercount()),
            'totalpaiddue'       => $this->posModel->totalcustomerCount(),
            'main_content'       => "sell/salesreport/due_invoice_customer_module"
        ];

        return view('module_customer_template', $data);
    }

    public function invoicedetails($invoiceid = null, $claintid = null)
    {
        if (!session()->get('CustomerAccessMail')) return redirect()->to("admin/nevigation");

        $customerdata = $this->posModel->getCustomerdetils($claintid);
        
        $data = [
            'currency'       => $this->currency,
            'gstorvatname'   => $this->gstorvatname,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'cname'          => $this->cname,
            'cmob'           => $this->cmob,
            'cem'            => $this->cem,
            'cadd'           => $this->cadd,
            'clogo'          => $this->clogo,
            'title'          => $this->cname,
            'totalpaiddue'   => $this->posModel->totalcustomerReport($claintid),
            'invoicedata'    => $this->posModel->getSellDataInvoice($invoiceid),
            'invoicedataproduct' => $this->posModel->getSellDataInvoiceProduct($invoiceid),
            'customerdata'       => $customerdata,
            'duepaymentvalue'    => $this->posModel->getSellProductData($invoiceid),
            'installmentinvoice' => $this->posModel->dynamicSelect("sell_installment_invoice", "invoice_sell_id", $invoiceid),
            'companyinfo'        => $this->db->table('company_info')->get()->getFirstRow(),
            'main_content'       => "sell/salesreport/invoicedetails_customer_module"
        ];

        return view('module_customer_template', $data);
    }

    public function nevigation()
    {
        if (session()->get('AdminAccessMail')) return redirect()->to("administration/dashboard");

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
        ];
        return view('admin/admin_nevigation', $data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('admin/login');
    }

    public function MeasurementList()
    {
        $data = $this->adminModel->MeasurementList();
        return $this->response->setJSON($data);
    }

    public function saveMeasurement()
    {
        $data = [
            'measurement_name' => $this->request->getPost('measurement_name'),
            'date'             => date('Y-m-d'),
        ];
        $this->db->table('measurement_type')->insert($data);
        return true;
    }

    public function measurementDelete($id)
    {
        $data = $this->adminModel->measurementDelete($id);
        return $this->response->setJSON($data);
    }

    public function branchList()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $e_id = session()->get('AdminAccessId') ?: 0;
        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
            'business_list' => $this->db->table('cld_branch')->where('log_id', $e_id)->orderBy('id', 'DESC')->get(),
            'main_content'  => "admin/company/branchList"
        ];
        return view('admin_template', $data);
    }

    public function adminbusinesscreate($artiId = null)
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $emp_id = session()->get('AdminAccessId');
        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'fevicon'  => $this->fevicon,
            'title'    => "Business List | " . $this->cname,
            'cld_businessesUpdate' => $this->indexModel->getAllItemTable('cld_businesses', 'id', $artiId, '', '', 'id', 'desc'),
            'cld_job_category'     => $this->db->table('cld_job_category')->get()->getResult(),
            'b_s_categoryData'     => $this->db->table('cld_business_sub_category')->get()->getResult(),
            'cld_cld_company'      => $this->db->table('cld_company')->where('log_id', $emp_id)->orderBy('id', 'DESC')->get()->getResult()
        ];

        if ($this->request->getPost('registration')) {
            $rules = ['cname' => 'required'];
            if ($this->validate($rules)) {
                $save = $this->request->getPost();
                unset($save['registration'], $save['id'], $save['still_cthumbnail'], $save['still_cbackgroundimage']);

                $save['log_id'] = $emp_id;
                $save['com_id'] = $emp_id;
                $save['password'] = sha1($this->request->getPost('password'));
                $save['pass_hints'] = $this->request->getPost('password');
                $save['created_at'] = date("Y-m-d H:i:s");
                $save['status'] = 1;

                // Handle Uploads
                $cthumbnail = $this->request->getFile('cthumbnail');
                if ($cthumbnail && $cthumbnail->isValid() && !$cthumbnail->hasMoved()) {
                    $newName = "business_" . time() . "_" . $cthumbnail->getRandomName();
                    $cthumbnail->move('./uploads/images/business/', $newName);
                    $save['cthumbnail'] = $newName;
                } else {
                    $save['cthumbnail'] = $this->request->getPost('still_cthumbnail');
                }

                $cbg = $this->request->getFile('cbackgroundimage');
                if ($cbg && $cbg->isValid() && !$cbg->hasMoved()) {
                    $newName = "background_business_" . time() . "_" . $cbg->getRandomName();
                    $cbg->move('./uploads/images/business/', $newName);
                    $save['cbackgroundimage'] = $newName;
                } else {
                    $save['cbackgroundimage'] = $this->request->getPost('still_cbackgroundimage');
                }

                $id = $this->request->getPost('id');
                if ($id) {
                    $this->indexModel->update_table('cld_businesses', 'id', $id, $save);
                    $s = 'Updated';
                } else {
                    $save['updated_at'] = date("Y-m-d H:i:s");
                    $this->indexModel->inertTable('cld_businesses', $save);
                    $s = 'Inserted';
                }

                // Clark Table sync
                $clark_data = [
                    'username' => $this->request->getPost('username'),
                    'password' => sha1($this->request->getPost('password')),
                    'pass_hints' => $this->request->getPost('password'),
                    'data_entry_type' => 1,
                    'active' => 1
                ];
                $this->db->table('clark')->insert($clark_data);

                session()->setFlashdata('successMsg', '<h2 class="alert alert-success">Successfully ' . $s . '</h2>');
                return redirect()->to('admin/adminbusinesslist');
            }
        }

        $data['main_content'] = "admin/company/businesscreate";
        return view('admin_template', $data);
    }

    public function adminbusinesslist()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $e_id = session()->get('AdminAccessId');
        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => $this->cname,
            'business_list' => $this->db->table('cld_businesses')->where('com_id', $e_id)->orderBy('id', 'DESC')->get(),
            'main_content'  => "admin/company/businesslist"
        ];
        return view('admin_template', $data);
    }

    public function businesscategorylist()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => "Business Category List | " . $this->cname,
            'businesscategorylist' => $this->indexModel->getTable('cld_job_category', 'id', 'desc'),
            'main_content'         => "admin/product_category/businesscategorylist"
        ];
        return view('admin_template', $data);
    }

    public function departmentlist()
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'title'    => "Department List | " . $this->cname,
            'departmentlist' => $this->indexModel->getTable('department', 'id', 'desc'),
            'main_content'   => "admin/department/departmentlist"
        ];
        return view('admin_template', $data);
    }

    public function branchcreate($artiId = null)
    {
        if (!session()->get('AdminAccessMail')) return redirect()->to("administration");

        $emp_id = session()->get('AdminAccessId') ?: 0;
        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'fevicon'  => $this->fevicon,
            'title'    => "branchcreate | " . $this->cname,
            'cld_branch_update' => $this->indexModel->getAllItemTable('cld_branch', 'id', $artiId, '', '', 'id', 'desc'),
            'cld_job_category'  => $this->db->table('cld_job_category')->get()->getResult(),
            'b_s_categoryData'  => $this->db->table('cld_business_sub_category')->get()->getResult(),
            'cld_businessData'  => $this->db->table('cld_businesses')->where('com_id', $emp_id)->orderBy('id', 'DESC')->get()->getResult(),
            'main_content'      => "admin/company/branchcreate"
        ];

        if ($this->request->getPost('registration')) {
            $rules = ['cname' => 'required'];
            if ($this->validate($rules)) {
                $save = $this->request->getPost();
                unset($save['registration'], $save['id'], $save['still_cthumbnail'], $save['still_cbackgroundimage']);

                $save['log_id'] = $emp_id;
                $save['com_id'] = $emp_id;
                $save['password'] = sha1($this->request->getPost('password'));
                $save['pass_hints'] = $this->request->getPost('password');
                $save['created_at'] = date("Y-m-d H:i:s");
                $save['status'] = 1;

                // Upload logic... (standardized)
                $cthumbnail = $this->request->getFile('cthumbnail');
                if ($cthumbnail && $cthumbnail->isValid() && !$cthumbnail->hasMoved()) {
                    $newName = "branch_" . time() . "_" . $cthumbnail->getRandomName();
                    $cthumbnail->move('./uploads/images/branch/', $newName);
                    $save['cthumbnail'] = $newName;
                }

                $id = $this->request->getPost('id');
                if ($id) {
                    $this->indexModel->update_table('cld_branch', 'id', $id, $save);
                    $s = 'Updated';
                } else {
                    $save['updated_at'] = date("Y-m-d H:i:s");
                    $this->indexModel->inertTable('cld_branch', $save);
                    $s = 'Inserted';
                }

                session()->setFlashdata('successMsg', '<h2 class="alert alert-success">Successfully ' . $s . '</h2>');
                return redirect()->to('Admin/branchList');
            }
        }

        return view('admin_template', $data);
    }
}
