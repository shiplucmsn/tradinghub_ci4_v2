<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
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

    public function employeeCompanyTodays($claintid)
    {
        return $this->db->table('cld_company')
                        ->like('created_at', date('Y-m-d'))
                        ->where('log_id', $claintid)
                        ->get()
                        ->getResult();
    }

    public function employeeCompanyWeekly($claintid)
    {
        return $this->db->query("SELECT * FROM cld_company WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$claintid])->getResult();
    }

    public function employeeCompanymonthly($claintid)
    {
        return $this->db->query("SELECT * FROM cld_company WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 31 DAY AND CURDATE()", [$claintid])->getResult();
    }

    public function TotalBusinessTodaybyemployee()
    {
        $e_id = session()->get('posEmployeeId');
        return $this->db->table('cld_businesses')
                        ->where('created_at>=', date('Y-m-d'))
                        ->where('log_id', $e_id)
                        ->get()
                        ->getResult();
    }

    public function TotalBusinessLastDaybyemployee()
    {
        $e_id = session()->get('posEmployeeId');
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 1 DAY AND CURDATE()", [$e_id])->getResult();
    }

    public function TotalBusinessWeeklybyemployee()
    {
        $e_id = session()->get('posEmployeeId');
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$e_id])->getResult();
    }

    public function TotalBusinessMonthlybyemployee()
    {
        $e_id = session()->get('posEmployeeId');
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()", [$e_id])->getResult();
    }

    public function employeeBusinessTodays($claintid)
    {
        return $this->db->table('cld_businesses')
                        ->like('created_at', date('Y-m-d'))
                        ->where('log_id', $claintid)
                        ->get()
                        ->getResult();
    }

    public function employeeBusinessWeekly($claintid)
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$claintid])->getResult();
    }

    public function employeeBusinessMonthly($claintid)
    {
        return $this->db->query("SELECT * FROM cld_businesses WHERE log_id = ? AND created_at BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()", [$claintid])->getResult();
    }

    public function employeeServiceTodays($claintid)
    {
        return $this->db->table('web_service')
                        ->like('date', date('Y-m-d'))
                        ->where('log_id', $claintid)
                        ->get()
                        ->getResult();
    }

    public function employeeServiceWeekly($claintid)
    {
        return $this->db->query("SELECT * FROM web_service WHERE log_id = ? AND date BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()", [$claintid])->getResult();
    }

    public function employeeServiceMonthly($claintid)
    {
        return $this->db->query("SELECT * FROM web_service WHERE log_id = ? AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()", [$claintid])->getResult();
    }

    public function getCompanyReport($e_id, $from_date, $to_date)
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

    public function dailyCompanyreport($e_id)
    {
        return $this->db->table('cld_company')
                        ->where('created_at >=', date('Y-m-d'))
                        ->where('log_id', $e_id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getBusinessReport($e_id, $from_date, $to_date)
    {
        $builder = $this->db->table('cld_businesses');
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

    public function dailyBusinessreport($e_id)
    {
        return $this->db->table('cld_businesses')
                        ->where('created_at >=', date('Y-m-d'))
                        ->where('log_id', $e_id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getserviceReport($e_id, $from_date, $to_date)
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

    public function dailyServicereport($e_id)
    {
        return $this->db->table('web_service')
                        ->where('date >=', date('Y-m-d'))
                        ->where('log_id', $e_id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getCompnaybyEmployee($limit = null, $start = null)
    {
        $e_id = session()->get('posEmployeeId');
        $builder = $this->db->table('cld_company');
        $builder->where('log_id', $e_id);
        if ($limit) $builder->limit($limit, $start);
        $builder->orderBy('id', 'desc');
        return $builder->get()->getResult();
    }

    public function allbusinesslistbyEmployeeCount($table)
    {
        $request = request();
        $b_cat_id = $request->getGet('b_cat_id');
        $b_s_cat_id = $request->getGet('b_s_cat_id');
        $postcode = $request->getGet('postcode');
        $emp_id = session()->get('posEmployeeId');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');

        $builder = $this->db->table($table);
        if (!empty($from_date) && !empty($to_date)) {
            $builder->where("CAST(created_at AS DATE) BETWEEN '" . date('Y-m-d', strtotime($from_date)) . "' AND '" . date('Y-m-d', strtotime($to_date)) . "'");
        }
        if ($b_cat_id != "") $builder->whereIn('b_cat_id', (array)$b_cat_id);
        if ($b_s_cat_id != "") $builder->whereIn('b_s_cat_id', (array)$b_s_cat_id);
        if ($postcode != "") $builder->whereIn('postcode', (array)$postcode);
        $builder->where('log_id', $emp_id);
        return $builder->get()->getResultArray();
    }

    public function allbusinesslistbyEmployee($limit = null, $start = null)
    {
        $request = request();
        $b_cat_id = $request->getGet('b_cat_id');
        $b_s_cat_id = $request->getGet('b_s_cat_id');
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');
        $postcode = $request->getGet('postcode');
        $emp_id = session()->get('posEmployeeId');

        $builder = $this->db->table('cld_businesses');
        if (!empty($from_date) && !empty($to_date)) {
            $builder->where("CAST(created_at AS DATE) BETWEEN '" . date('Y-m-d', strtotime($from_date)) . "' AND '" . date('Y-m-d', strtotime($to_date)) . "'");
        }
        if ($b_cat_id != "") $builder->whereIn('b_cat_id', (array)$b_cat_id);
        if ($b_s_cat_id != "") $builder->whereIn('b_s_cat_id', (array)$b_s_cat_id);
        if ($postcode != "") $builder->whereIn('postcode', (array)$postcode);
        $builder->where('log_id', $emp_id);
        if ($limit) $builder->limit($limit, $start);
        $builder->orderBy('id', 'desc');
        return $builder->get();
    }

    public function supplierselectData($id)
    {
        return $this->db->table('product')->where('product_id', $id)->get()->getRow();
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
        if ($customerid != '') $builder->where("appointment.customerId", $customerid);
        if ($employeeId != '') $builder->where("appointment.employeeId", $employeeId);
        
        if ($statusSearch != '') {
            if ($statusSearch == 3) {
                $builder->where("appointment.req_status", 0);
            } else {
                $builder->where("appointment.req_status", 1);
                $builder->where("appointment.status", $statusSearch);
            }
        }
        if ($search) $builder->like('appointment.comments', $search, 'after');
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

    public function dynamicSelectFirst($table, $where)
    {
        return $this->db->query("SELECT * FROM {$table} WHERE {$where}")->getFirstRow();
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

    public function getEmployeeLogin($usr, $pwd)
    {
        return $this->db->table('clark')
                        ->where('email', $usr)
                        ->where('password', sha1($pwd))
                        ->where('active', 1)
                        ->get();
    }

    public function targetAcheve($id = null)
    {
        return $this->db->query("SELECT SUM(monthly_sales_target) as totalSales, SUM(monthly_cash_flow_target) as totalCash, SUM(monthly_new_leads_target) as totalLeads, SUM(monthly_face_meeting_target) as totalMeeting, SUM(monthly_outbound_call_target) as totalCall, SUM(monthly_social_media_post_target) as totalPost, SUM(monthly_sms_target) as totalSms, SUM(monthly_email_target) as totalEmail FROM emp_commission_target_history WHERE com_tar_id = ?", [$id])->getFirstRow();
    }

    public function targetHistoryEveryday($id = null)
    {
        return $this->db->table('emp_commission_target_history')
                        ->where('com_tar_id', $id)
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getLastInsertedId($table, $orderId)
    {
        return $this->db->table($table)
                        ->orderBy($orderId, 'desc')
                        ->limit(1)
                        ->get()
                        ->getRowArray();
    }

    public function getCompanyInfo($id)
    {
        return $this->db->table('cld_company')
                        ->where('id', $id)
                        ->orderBy('id', 'desc')
                        ->get()
                        ->getFirstRow();
    }

    public function getCategoryData($id = null)
    {
        $explodCatID = explode("-", $id);
        $CatID = $explodCatID['1'] ?? null;
        return $this->db->table('cld_job_category')->where('id', $CatID)->get()->getResult();
    }

    public function getsubCatData($id = null)
    {
        return $this->db->table('cld_business_sub_category')->where('cat_id', $id)->get()->getResult();
    }
}
