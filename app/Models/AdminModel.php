<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function MeasurementList()
    {
        return $this->db->table('measurement_type')->get()->getResult();
    }

    public function measurementDelete($id)
    {
        return $this->db->table('measurement_type')->where('id', $id)->delete();
    }

    public function gettablealldata($table)
    {
        return $this->db->table($table)->get();
    }

    public function get_clarkLogin($clarknumber, $password)
    {
        return $this->db->table('clark')
                        ->where([
                            'clark_number' => $clarknumber,
                            'password' => sha1($password),
                            'active' => 1
                        ])
                        ->get()
                        ->getRowArray();
    }

    public function getcustomerLogin($accountno, $pwd, $useraccess)
    {
        return $this->db->table('clark')
                        ->where('clark_number', $accountno)
                        ->where('customers', $useraccess)
                        ->where('password', sha1($pwd))
                        ->where('active', 1)
                        ->get();
    }

    public function getInvoiceLogin($accountno, $pwd, $useraccess)
    {
        return $this->db->table('clark')
                        ->where('clark_number', $accountno)
                        ->where('invoicing', $useraccess)
                        ->where('password', sha1($pwd))
                        ->where('active', 1)
                        ->get();
    }

    public function getEcommerceLogin($accountno, $pwd, $useraccess)
    {
        $builder = $this->db->table('clark');
        $builder->groupStart()
                ->where('clark_number', $accountno)
                ->orWhere('username', $accountno)
                ->groupEnd();
        $builder->groupStart()
                ->where('data_entry_type', $useraccess)
                ->orWhere('employee', $useraccess)
                ->groupEnd();
        $builder->where('password', sha1($pwd));
        $builder->where('active', 1);
        return $builder->get();
    }

    public function getwebsiteLogin($accountno, $pwd)
    {
        $builder = $this->db->table('cld_businesses');
        $builder->groupStart()
                ->where('username', $accountno)
                ->orWhere('cemail', $accountno)
                ->groupEnd();
        $builder->where('password', sha1($pwd));
        $builder->where('status', 1);
        return $builder->get();
    }

    public function allcustomer($access_id)
    {
        $builder = $this->db->table('poscustomer');
        $builder->select('poscustomer.*,clark.username as clUsername');
        $builder->join('clark', 'clark.id = poscustomer.access_id', 'left');
        $builder->orderBy('poscustomer.id', 'desc');
        return $builder->get()->getResult();
    }

    public function customer_type($access_id)
    {
        return $this->db->table('customer_type')
                        ->where('access_id', $access_id)
                        ->orderBy('id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function posCustomer()
    {
        return $this->db->table('poscustomer')
                        ->orderBy('id', 'desc')
                        ->get()
                        ->getResult();
    }

    public function getAdminCompanyReport($e_id, $from_date, $to_date)
    {
        $builder = $this->db->table('cld_company');
        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('created_at >=', $from_date);
            $builder->where('created_at <=', $to_date);
            $builder->where('log_id', $e_id);
        } else {
            $builder->where('created_at', date('Y-m-d'));
        }
        $builder->orderBy('id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getAdminCompanyReportDaily($e_id)
    {
        $builder = $this->db->table('cld_company');
        if (!empty($e_id)) {
            $builder->where('created_at >=', date('Y-m-d'));
            $builder->where('log_id', $e_id);
        }
        $builder->orderBy('id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getAdminBusinessReport($e_id, $from_date = null, $to_date = null)
    {
        $builder = $this->db->table('cld_businesses');
        $builder->where('created_at >=', $from_date);
        $builder->where('created_at <=', $to_date);
        $builder->where('log_id', $e_id);
        return $builder->get()->getResult();
    }

    public function getAdminBusinessReportDaily($e_id)
    {
        $builder = $this->db->table('cld_businesses');
        if (!empty($e_id)) {
            $builder->where('created_at >=', date('Y-m-d'));
            $builder->where('log_id', $e_id);
        }
        $builder->orderBy('id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getAdminserviceReport($e_id, $from_date, $to_date)
    {
        $builder = $this->db->table('web_service');
        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('date>=', $from_date);
            $builder->where('date<=', $to_date);
            $builder->where('log_id', $e_id);
        } else {
            $builder->where('date', date('Y-m-d'));
        }
        $builder->orderBy('id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getAdminServiceReportDaily($e_id)
    {
        $builder = $this->db->table('web_service');
        if (!empty($e_id)) {
            $builder->where('date>=', date('Y-m-d'));
            $builder->where('log_id', $e_id);
        }
        $builder->orderBy('id', 'DESC');
        return $builder->get()->getResult();
    }

    public function TotalCompanyToday()
    {
        return $this->db->table('cld_company')
                        ->where('created_at>=', date('Y-m-d'))
                        ->get()
                        ->getResult();
    }

    public function TotalCompanyLastDay()
    {
        return $this->db->query("SELECT * FROM cld_company WHERE created_at BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()")->getResult();
    }

    public function TotalCompanyWeekly()
    {
        return $this->db->query("SELECT * FROM cld_company WHERE created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()")->getResult();
    }

    public function TotalCompanyMonthly()
    {
        return $this->db->query("SELECT * FROM cld_company WHERE created_at BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()")->getResult();
    }

    public function PerEmployeeCompanyToday($emp_id)
    {
        return $this->db->table('cld_company')
                        ->where('created_at>=', date('Y-m-d'))
                        ->where('log_id', $emp_id)
                        ->get()
                        ->getResult();
    }

    public function PerEmployeeCompanyLastDay($emp_id)
    {
        return $this->db->query("SELECT * FROM cld_company WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function PerEmployeeCompanyweekly($emp_id)
    {
        return $this->db->query("SELECT * FROM cld_company WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function PerEmployeeCompanyMonthly($emp_id)
    {
        return $this->db->query("SELECT * FROM cld_company WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function TotalBusinessToday()
    {
        return $this->db->table('cld_businesses')
                        ->where('created_at>=', date('Y-m-d'))
                        ->get()
                        ->getResult();
    }

    public function TotalBusinessLastDay()
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE created_at BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()")->getResult();
    }

    public function TotalBusinessWeekly()
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()")->getResult();
    }

    public function TotalBusinessMonthly()
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE created_at BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()")->getResult();
    }

    public function PerEmployeeBusinessToday($emp_id)
    {
        return $this->db->table('cld_businesses')
                        ->where('created_at>=', date('Y-m-d'))
                        ->where('log_id', $emp_id)
                        ->get()
                        ->getResult();
    }

    public function PerEmployeeBusinessLastDay($emp_id)
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function PerEmployeeBusinessweekly($emp_id)
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function PerEmployeeBusinessMonthly($emp_id)
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function TotalServiceToday()
    {
        return $this->db->table('web_service')
                        ->where('date>=', date('Y-m-d'))
                        ->get()
                        ->getResult();
    }

    public function TotalServiceLastDay()
    {
        return $this->db->query("SELECT * FROM web_service WHERE date BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()")->getResult();
    }

    public function TotalServiceWeekly()
    {
        return $this->db->query("SELECT * FROM web_service WHERE date BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()")->getResult();
    }

    public function TotalServiceMonthly()
    {
        return $this->db->query("SELECT * FROM web_service WHERE date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()")->getResult();
    }

    public function PerEmployeeServiceToday($emp_id)
    {
        return $this->db->table('web_service')
                        ->where('date>=', date('Y-m-d'))
                        ->where('log_id', $emp_id)
                        ->get()
                        ->getResult();
    }

    public function PerEmployeeServiceLastDay($emp_id)
    {
        return $this->db->query("SELECT * FROM web_service WHERE log_id = ? AND date BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function PerEmployeeServiceweekly($emp_id)
    {
        return $this->db->query("SELECT * FROM web_service WHERE log_id = ? AND date BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$emp_id])->getResult();
    }

    public function PerEmployeeServiceMonthly($emp_id)
    {
        return $this->db->query("SELECT * FROM web_service WHERE log_id = ? AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()", [$emp_id])->getResult();
    }
}
