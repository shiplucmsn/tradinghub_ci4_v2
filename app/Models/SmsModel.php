<?php

namespace App\Models;

use CodeIgniter\Model;

class SmsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function todayssmscount()
    {
        $session = session();
        $admin_type = $session->get('AdminType');
        $accessname = $session->get('SMSAccessName');
        $comId = $session->get('companyId');
        $busiId = $session->get('businessId');

        $d = date('Y-m-d');
        $builder = $this->db->table('sms');
        $builder->where("date LIKE", "$d%");

        if ($admin_type === 'marketing') {
            $builder->where('admin_type', $admin_type);
            $builder->where('admin_name', $accessname);
        }
        $builder->where('com_id', $comId);
        $builder->where('busi_id', $busiId);

        return $builder->get()->getResult();
    }

    public function totalsmscount()
    {
        $session = session();
        $admin_type = $session->get('AdminType');
        $accessname = $session->get('SMSAccessName');
        $comId = $session->get('companyId');
        $busiId = $session->get('businessId');

        $builder = $this->db->table('sms');
        if ($admin_type === 'marketing') {
            $builder->where('admin_type', $admin_type);
            $builder->where('admin_name', $accessname);
        }
        $builder->where('com_id', $comId);
        $builder->where('busi_id', $busiId);

        return $builder->get()->getResult();
    }

    public function totalsmsbalance()
    {
        $session = session();
        $comId = $session->get('companyId');
        $busiId = $session->get('businessId');

        $companyQuery = $this->db->table('company_info')->get()->getFirstRow();
        if (!$companyQuery) return 0;

        $smssettingoption = $companyQuery->smssettingoption;

        $smsquery = $this->db->table('smssettings')
                            ->where('sms_settings_type', $smssettingoption)
                            ->get()
                            ->getFirstRow();

        $clickatell_apikey = 0;
        if ($smsquery && $smsquery->sms_settings_type === 'clickatell') {
            $clickatell_apikey = $smsquery->clickatell_apikey;
        }

        // External API call with error handling
        $apiUrl = "http://isms.zaman-it.com/miscapi/$clickatell_apikey/getBalance";
        $balance = @file_get_contents($apiUrl);
        
        return $balance ?: 0;
    }

    public function deliveryreport()
    {
        $session = session();
        $admin_type = $session->get('AdminType');
        $accessname = $session->get('SMSAccessName');
        $comId = $session->get('companyId');
        $busiId = $session->get('businessId');

        $d = date('Y-m-d');
        $builder = $this->db->table('sms');
        $builder->where("date LIKE", "$d%");

        if ($admin_type === 'marketing') {
            $builder->where('admin_type', $admin_type);
            $builder->where('admin_name', $accessname);
        }
        $builder->where('com_id', $comId);
        $builder->where('busi_id', $busiId);
        $builder->orderBy('id', 'DESC');

        return $builder->get()->getResult();
    }

    public function datewisereport()
    {
        $session = session();
        $admin_type = $session->get('AdminType');
        $accessname = $session->get('SMSAccessName');
        $comId = $session->get('companyId');
        $busiId = $session->get('businessId');

        $request = request();
        $from_date = $request->getGet('from_date');
        $to_date = $request->getGet('to_date');

        $builder = $this->db->table('sms');
        if (!empty($from_date) && !empty($to_date)) {
            $builder->where('DATE(date) >=', $from_date);
            $builder->where('DATE(date) <=', $to_date);
        }
        if ($admin_type === 'marketing') {
            $builder->where('admin_type', $admin_type);
            $builder->where('admin_name', $accessname);
        }
        $builder->where('com_id', $comId);
        $builder->where('busi_id', $busiId);
        $builder->orderBy('id', 'DESC');

        return $builder->get()->getResult();
    }

    public function getSmsLogin($usr, $pwd, $admin_type)
    {
        $builder = $this->db->table('users');
        $builder->where('username', $usr);
        $builder->where('admin_type', $admin_type);
        $builder->where('password', sha1($pwd));
        $builder->where('active', 1);
        
        return $builder->get();
    }
}
