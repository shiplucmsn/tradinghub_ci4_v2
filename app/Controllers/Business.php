<?php

namespace App\Controllers;

use App\Models\IndexModel;
use App\Models\BusinessModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Business extends BaseController
{
    protected $indexModel;
    protected $businessModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->indexModel = new IndexModel();
        $this->businessModel = new BusinessModel();

        // Initialize common data like in CI3 __construct
        $userTable = company_information();
        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getRow();
            $this->viewData['cname'] = $user->company_name;
            $this->viewData['cmob'] = $user->fcontact;
            $this->viewData['cem'] = $user->email;
            $this->viewData['cadd'] = $user->address;
            $this->viewData['clogo'] = $user->logo;
            $this->viewData['webtitle'] = $user->webtitle;
            $this->viewData['fbook'] = $user->facebook;
            $this->viewData['twtr'] = $user->twitter;
            $this->viewData['linked'] = $user->linkedin;
            $this->viewData['gplus'] = $user->googleplus;
            $this->viewData['instgrm'] = $user->instagram;
            $this->viewData['yout'] = $user->youtube;
        } else {
            $this->viewData['cname'] = '';
            $this->viewData['cmob'] = '';
            $this->viewData['cem'] = '';
            $this->viewData['cadd'] = '';
            $this->viewData['clogo'] = '';
            $this->viewData['webtitle'] = '';
            $this->viewData['fbook'] = '';
            $this->viewData['twtr'] = '';
            $this->viewData['linked'] = '';
            $this->viewData['gplus'] = '';
            $this->viewData['instgrm'] = '';
            $this->viewData['yout'] = '';
        }
    }

    public function index()
    {
        $request = service('request');
        $slug = urldecode($request->getUri()->getSegment(2) ?? '');
        $expval = explode('-', $slug);
        $impval = implode(' ', $expval);
        $this->viewData['title'] = ucfirst($impval);
        
        $this->viewData['footermenu'] = $this->indexModel->getAllMenu();
        $this->viewData['articledetails'] = $this->indexModel->getOneItemTable('article_manage', 'menu_title', $slug, 'a_id', 'desc');
        
        $jobcategory = $this->db->table('cld_job_category')->get();
        $this->viewData['jobcategory'] = $jobcategory->getResult();

        // Pagination setup in CI4
        $pager = \Config\Services::pager();
        $perPage = 10;
        $page = $request->getVar('page') ?? 1;

        $this->viewData['businessdata'] = $this->indexModel->businesssGet($perPage, ($page - 1) * $perPage);
        $this->viewData['pager'] = $this->indexModel->pager; // Note: You'll need to use CI4 pagination specifically if you want the built-in links.
        
        $this->viewData['main_content'] = "frontend/home_business";
        
        return view('template', $this->viewData);
    }

    public function businessdetails($id = null)
    {
        $request = service('request');
        $this->viewData['bus_id'] = $id;
        
        $slug = urldecode($request->getUri()->getSegment(2) ?? '');
        $expval = explode('-', $slug);
        $impval = implode(' ', $expval);
        $this->viewData['title'] = ucfirst($impval);
        
        $this->viewData['footermenu'] = $this->indexModel->getAllMenu();
        $this->viewData['articledetails'] = $this->indexModel->getOneItemTable('article_manage', 'menu_title', $slug, 'a_id', 'desc');

        // Business data with join
        $builder = $this->db->table('cld_businesses');
        $builder->select('cld_businesses.*, cld_job_category.category_name');
        $builder->join('cld_job_category', 'cld_businesses.b_cat_id = cld_job_category.id', 'left');
        $builder->where('cld_businesses.id', $id);
        $businessquery = $builder->get();
        $this->viewData['businessdata'] = $businessquery->getRow();

        if ($this->viewData['businessdata']) {
            $businesssingleData = $this->viewData['businessdata'];
            $b_s_cat_id = $businesssingleData->b_s_cat_id;
            if (!empty($b_s_cat_id)) {
                $subcatData = $this->db->table('cld_business_sub_category')->where('id', $b_s_cat_id)->get()->getRow();
                if ($subcatData) {
                    $this->viewData['subBackgroundImage'] = $subcatData->backgroundImage;
                    $this->viewData['subThumbnail'] = $subcatData->thumbnail;
                    $this->viewData['subAboutimage'] = $subcatData->aboutimage;
                    $this->viewData['subGallery'] = $subcatData->gallery;
                }
                $this->viewData['firstAbout'] = $businesssingleData->clongdetails;
                $this->viewData['firstShortAbout'] = $businesssingleData->cshortdetails;
            }
        }

        $this->viewData['aboutData'] = $this->db->table('web_about')->where('busi_id', $id)->get()->getRow();
        $this->viewData['serviceData'] = $this->db->table('web_service')->where('busi_id', $id)->get()->getResult();
        $this->viewData['clientData'] = $this->db->table('web_client')->where('busi_id', $id)->get()->getResult();
        $this->viewData['galleryData'] = $this->db->table('web_gallery')->where('busi_id', $id)->get()->getResult();
        $this->viewData['expertData'] = $this->db->table('web_expert')->where('busi_id', $id)->get()->getResult();
        $this->viewData['contactData'] = $this->db->table('cld_businesses')->where('id', $id)->get()->getRow();

        $this->viewData['main_content'] = "frontend/business_details";
        return view('template', $this->viewData);
    }

    public function login()
    {
        if (session()->get('EmployeeAccessMail')) {
            return redirect()->to("Employee/dashboard/");
        }
        return view('business/loginPage', $this->viewData);
    }

    public function businesslogin()
    {
        $request = service('request');
        $userid = $request->getPost('userid');
        $password = $request->getPost('password');

        $validation = \Config\Services::validation();
        $validation->setRules([
            'password' => 'trim|required'
        ]);

        if (!$validation->withRequest($request)->run()) {
            return redirect()->to('Business/login');
        } else {
            $query = $this->businessModel->getLoginData($userid, $password);
            $usr_result = $query->getRow();
            if (!empty($usr_result)) {
                $sessiondata = [
                    'EmployeeAccessMail' => ($usr_result->cemail) ? $usr_result->cemail : $usr_result->username,
                    'AdminAccessName' => $usr_result->cname,
                    'AdminType' => 'Business',
                    'username' => $usr_result->username,
                    'com_id' => $usr_result->com_id,
                    'busi_id' => $usr_result->id,
                    'pass_hints' => $usr_result->pass_hints,
                    'isLoggedIn' => true
                ];

                session()->set($sessiondata);
                return redirect()->to("business/dashboard/");
            } else {
                session()->setFlashdata('msg', '<div class="alert alert-danger text-center" style="padding:7px; margin-bottom:5px">Invalid Email and password!</div>');
                return redirect()->to('Business/login');
            }
        }
    }

    public function dashboard()
    {
        if (!session()->get('EmployeeAccessMail')) {
            return redirect()->to("/employee");
        }
        $this->viewData['title'] = $this->viewData['cname'];
        $this->viewData['main_content'] = "business/dashboard";
        return view('businessTemplate', $this->viewData);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('business/login');
    }
}
