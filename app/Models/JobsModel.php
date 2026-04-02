<?php

namespace App\Models;

use CodeIgniter\Model;

class JobsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getbusiness($start = null, $limit = null)
    {
        $request = request();
        $subcat = $request->getGet('subcat');
        $search = $request->getGet('search');

        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left');
        $builder->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left');
        
        $builder->where('cld_jobs.status', 1);

        if ($subcat) {
            $builder->like('cld_jobs.b_sub_cat_id', $subcat);
        }
        if ($search) {
            $builder->like('cld_jobs.job_title', $search);
        }

        $builder->orderBy('cld_jobs.id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        return $builder->get()->getResult();
    }

    public function getbusinessCount($id = null)
    {
        $request = request();
        $subcat = $request->getGet('subcat');
        $search = $request->getGet('search');

        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left');
        $builder->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left');

        if ($subcat) {
            $builder->like('cld_jobs.b_sub_cat_id', $subcat);
        }
        if ($search) {
            $builder->like('cld_jobs.job_title', $search);
        }

        $builder->orderBy('cld_jobs.id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getbusinessBackend($start = null, $limit = null)
    {
        $request = request();
        $subcat = $request->getGet('subcat');
        $search = $request->getGet('search');

        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left');
        $builder->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left');

        if ($subcat) {
            $builder->like('cld_jobs.b_sub_cat_id', $subcat);
        }
        if ($search) {
            $builder->like('cld_jobs.job_title', $search);
        }

        $builder->orderBy('cld_jobs.id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        return $builder->get()->getResult();
    }

    public function getbusinessCountBackend($id = null)
    {
        $request = request();
        $subcat = $request->getGet('subcat');
        $search = $request->getGet('search');

        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left');
        $builder->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left');
        
        $builder->where('cld_jobs.status', 1);

        if ($subcat) {
            $builder->like('cld_jobs.b_sub_cat_id', $subcat);
        }
        if ($search) {
            $builder->like('cld_jobs.job_title', $search);
        }

        $builder->orderBy('cld_jobs.id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getJobs($start = null, $limit = null)
    {
        $bId = session()->get('CustomerAccessId');
        $search = request()->getGet('search');

        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left');
        $builder->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left');

        if ($search) {
            $builder->like('cld_jobs.job_title', $search);
        }

        $builder->where('cld_jobs.bus_id', $bId);
        $builder->orderBy('cld_jobs.id', 'DESC');
        if ($limit) {
            $builder->limit($limit, $start);
        }

        return $builder->get()->getResult();
    }

    public function getJobsCount($id = null)
    {
        $bId = session()->get('CustomerAccessId');
        $search = request()->getGet('search');

        $builder = $this->db->table('cld_jobs');
        $builder->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode');
        $builder->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left');
        $builder->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left');
        $builder->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left');

        if ($search) {
            $builder->like('cld_jobs.job_title', $search);
        }

        $builder->where('cld_jobs.bus_id', $bId);
        $builder->orderBy('cld_jobs.id', 'DESC');
        return $builder->get()->getResult();
    }

    public function getBusinessData($id = null)
    {
        return $this->db->table('cld_jobs')
                        ->select('cld_jobs.*, cld_job_category.category_name, cld_businesses.cmap, cld_company.cmobile as mobile, cld_company.cemail as email_address, cld_company.buildingname, cld_company.labelunit, cld_company.streetnumber, cld_company.streetname, cld_company.state, cld_company.postcode')
                        ->join('cld_job_category', 'cld_jobs.b_cat_id = cld_job_category.id', 'left')
                        ->join('cld_businesses', 'cld_jobs.bus_id = cld_businesses.id', 'left')
                        ->join('cld_company', 'cld_company.id = cld_jobs.com_id', 'left')
                        ->where('cld_jobs.id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function getAllBusinessCount($id = null)
    {
        return $this->db->table('cld_businesses')
                        ->select('cld_businesses.*, cld_job_category.category_name, cld_business_sub_category.sub_category_name')
                        ->join('cld_job_category', 'cld_businesses.b_cat_id = cld_job_category.id', 'left')
                        ->join('cld_business_sub_category', 'cld_businesses.b_s_cat_id = cld_business_sub_category.id', 'left')
                        ->get()
                        ->getResult();
    }

    public function getAllBusiness($id = null)
    {
        return $this->db->table('cld_businesses')
                        ->select('cld_businesses.*, cld_job_category.category_name, cld_business_sub_category.sub_category_name')
                        ->join('cld_job_category', 'cld_businesses.b_cat_id = cld_job_category.id', 'left')
                        ->join('cld_business_sub_category', 'cld_businesses.b_s_cat_id = cld_business_sub_category.id', 'left')
                        ->get()
                        ->getResult();
    }
}
