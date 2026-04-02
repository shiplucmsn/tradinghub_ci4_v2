<?php

namespace App\Controllers;

use App\Models\JobsModel;
use App\Models\IndexModel;

class Leads extends BaseController
{
    private $cname;
    private $cmob;
    private $cem;
    private $cadd;
    private $clogo;
    private $webtitle;
    private $fbook;
    private $twtr;
    private $linked;
    private $gplus;
    private $instgrm;
    private $yout;

    protected $jobsModel;
    protected $indexModel;

    public function __construct()
    {
        $this->jobsModel = new JobsModel();
        $this->indexModel = new IndexModel();

        helper(['form', 'url', 'common', 'text']);

        $db = \Config\Database::connect();
        $userTable = $db->table('company_info')->get();
        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getFirstRow();
            $this->cname    = $user->company_name ?? '';
            $this->cmob     = $user->fcontact ?? '';
            $this->cem      = $user->email ?? '';
            $this->cadd     = $user->address ?? '';
            $this->clogo    = $user->logo ?? '';
            $this->webtitle = $user->webtitle ?? '';
            $this->fbook    = $user->facebook ?? '';
            $this->twtr     = $user->twitter ?? '';
            $this->linked   = $user->linkedin ?? '';
            $this->gplus    = $user->googleplus ?? '';
            $this->instgrm  = $user->instagram ?? '';
            $this->yout     = $user->youtube ?? '';
        } else {
            $this->cname    = '';
            $this->cmob     = '';
            $this->cem      = '';
            $this->cadd     = '';
            $this->clogo    = '';
            $this->webtitle = '';
            $this->fbook    = '';
            $this->twtr     = '';
            $this->linked   = '';
            $this->gplus    = '';
            $this->instgrm  = '';
            $this->yout     = '';
        }
    }

    public function index()
    {
        $data['cname']    = $this->cname;
        $data['cmob']     = $this->cmob;
        $data['cem']      = $this->cem;
        $data['cadd']     = $this->cadd;
        $data['clogo']    = $this->clogo;
        $data['webtitle'] = $this->webtitle;
        $data['fbook']    = $this->fbook;
        $data['twtr']     = $this->twtr;
        $data['linked']   = $this->linked;
        $data['gplus']    = $this->gplus;
        $data['instgrm']  = $this->instgrm;
        $data['yout']     = $this->yout;

        // Note: CI4 segments are indexed dynamically.
        $uri = current_url(true);
        $totalSegments = $uri->getTotalSegments();
        $slug = null;
        if ($totalSegments >= 2) {
            $slug = urldecode($uri->getSegment(2));
        }
        
        if (empty($slug) || strtolower($slug) === 'leads' || strtolower($slug) === 'index') {
            $slug = '';
        }

        $expval = explode('-', $slug);
        $impval = implode(' ', $expval);
        $data['title'] = ucfirst($impval);
        
        $data['footermenu'] = $this->indexModel->getAllMenu();
        
        $db = \Config\Database::connect();
        
        $articledetails = [];
        if (!empty($slug)) {
            $builder = $db->table('article_manage');
            $builder->where('menu_title', $slug);
            $builder->orderBy('a_id', 'desc');
            $articledetails = $builder->get(1)->getResult();
        }
        $data['articledetails'] = $articledetails;
        
        $jobcategory = $db->table('cld_job_category')->get();

        $pager = \Config\Services::pager();
        $perPage = 30;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->jobsModel->getbusinessCount());

        // JobsModel signature: getbusiness($start, $limit) -> we pass start, limit
        $data["businessData"] = $this->jobsModel->getbusiness(($page - 1) * $perPage, $perPage);
        $data["links"] = $pager->makeLinks($page, $perPage, $totalRows, 'default_full');

        $data['jobcategory'] = $jobcategory->getResult();
        $data['main_content'] = "frontend/leads/lead_list";

        return view('template', $data);
    }

    public function leadsDetails($id = null)
    {
        $data['cname']    = $this->cname;
        $data['cmob']     = $this->cmob;
        $data['cem']      = $this->cem;
        $data['cadd']     = $this->cadd;
        $data['clogo']    = $this->clogo;
        $data['webtitle'] = $this->webtitle;
        $data['fbook']    = $this->fbook;
        $data['twtr']     = $this->twtr;
        $data['linked']   = $this->linked;
        $data['gplus']    = $this->gplus;
        $data['instgrm']  = $this->instgrm;
        $data['yout']     = $this->yout;
        $data['bus_id']   = $id;

        $uri = current_url(true);
        $totalSegments = $uri->getTotalSegments();
        $slug = null;
        if ($totalSegments >= 2) {
            $slug = urldecode($uri->getSegment(2));
        }
        
        if (empty($slug) || strtolower($slug) === 'leads') {
            $slug = '';
        }

        $expval = explode('-', $slug);
        $impval = implode(' ', $expval);
        $data['title'] = ucfirst($impval);
        
        $data['footermenu'] = $this->indexModel->getAllMenu();
        
        $db = \Config\Database::connect();
        
        $articledetails = [];
        if (!empty($slug)) {
            $builder = $db->table('article_manage');
            $builder->where('menu_title', $slug);
            $builder->orderBy('a_id', 'desc');
            $articledetails = $builder->get(1)->getResult();
        }
        $data['articledetails'] = $articledetails;

        $data['businessdata'] = $this->jobsModel->getBusinessData($id);

        if ($id) {
            $data['aboutData']   = $db->table('web_about')->where('busi_id', $id)->get()->getFirstRow();
            $data['serviceData'] = $db->table('web_service')->where('busi_id', $id)->get()->getResult();
            $data['clientData']  = $db->table('web_client')->where('busi_id', $id)->get()->getResult();
            $data['galleryData'] = $db->table('web_gallery')->where('busi_id', $id)->get()->getResult();
            $data['expertData']  = $db->table('web_expert')->where('busi_id', $id)->get()->getResult();
            $data['contactData'] = $db->table('cld_businesses')->where('id', $id)->get()->getFirstRow();
        } else {
            $data['aboutData']   = null;
            $data['serviceData'] = [];
            $data['clientData']  = [];
            $data['galleryData'] = [];
            $data['expertData']  = [];
            $data['contactData'] = null;
        }

        $data['main_content'] = "frontend/leads/lead_details";
        return view('template', $data);
    }
}
