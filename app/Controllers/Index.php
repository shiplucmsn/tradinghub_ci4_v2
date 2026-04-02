<?php

namespace App\Controllers;

use App\Models\IndexModel;
use App\Models\WebsiteModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Index extends BaseController
{
    protected $indexModel;
    protected $websiteModel;

    protected $cname, $cmob, $cem, $cadd, $clogo, $webtitle, $fbook, $twtr, $linked, $gplus, $instgrm, $yout, $customeTheme, $theme_5_banner, $theme_7_banner, $fevicon;
    protected $wtitle, $subtitle, $wlogo, $wbackgroundimage, $wimage, $wdetails;
    protected $contitle, $conimage, $condetails;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        $this->indexModel = new IndexModel();
        $this->websiteModel = new WebsiteModel();
        date_default_timezone_set('Asia/Dhaka');

        $userTable = company_information();
        $websiteinfo = website_information();
        $websitecontact = website_contact();

        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getRow();
            $this->cname = $user->company_name;
            $this->cmob = $user->fcontact;
            $this->cem = $user->email;
            $this->cadd = $user->address;
            $this->clogo = $user->logo;
            $this->webtitle = $user->webtitle;
            $this->fbook = $user->facebook;
            $this->twtr = $user->twitter;
            $this->linked = $user->linkedin;
            $this->gplus = $user->googleplus;
            $this->instgrm = $user->instagram;
            $this->yout = $user->youtube;
            $this->customeTheme = $user->customeTheme;
            $this->theme_5_banner = $user->theme_5_banner;
            $this->theme_7_banner = $user->theme_7_banner;
            $this->fevicon = $user->fevicon;
        }

        if ($websiteinfo->getNumRows() > 0) {
            $value = $websiteinfo->getRow();
            $this->wtitle = $value->title;
            $this->subtitle = $value->subtitle;
            $this->wlogo = $value->logo;
            $this->wbackgroundimage = $value->backgroundimage;
            $this->wimage = $value->image;
            $this->wdetails = $value->details;
        }

        if ($websitecontact->getNumRows() > 0) {
            $value = $websitecontact->getRow();
            $this->contitle = $value->title;
            $this->conimage = $value->image;
            $this->condetails = $value->details;
        }
    }

    public function index()
    {
        $pager = \Config\Services::pager();
        
        $data = [
            'title' => $this->wtitle,
            'cname' => $this->cname,
            'cmob'  => $this->cmob,
            'cem'   => $this->cem,
            'cadd'  => $this->cadd,
            'wlogo' => $this->wlogo,
            'fbook' => $this->fbook,
            'twtr'  => $this->twtr,
            'linked' => $this->linked,
            'gplus'  => $this->gplus,
            'fevicon' => $this->fevicon,
        ];

        $perPage = 20;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->indexModel->businesssGet());

        $data['businessdata'] = $this->indexModel->businesssGet($perPage, ($page - 1) * $perPage);
        $data['links'] = $pager->makeLinks($page, $perPage, $totalRows, 'default_full');
        
        $jobcategory = $this->db->table('cld_job_category')->get();
        $data['jobcategory'] = $jobcategory->getResult();
        
        $data['main_content'] = "frontend/home_business";
        return view('template', $data);
    }

    public function video()
    {
        $data = [
            'cname' => $this->cname,
            'cmob'  => $this->cmob,
            'cem'   => $this->cem,
            'cadd'  => $this->cadd,
            'clogo' => $this->clogo,
            'webtitle' => $this->webtitle,
            'fbook' => $this->fbook,
            'twtr'  => $this->twtr,
            'linked' => $this->linked,
            'gplus'  => $this->gplus,
            'instgrm' => $this->instgrm,
            'yout'  => $this->yout,
        ];
        return view('frontend/video', $data);
    }

    public function updatefrontbanner()
    {
        $file = $this->request->getFile('theme_5_banner');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = 'themebanner_' . $file->getRandomName();
            $file->move('./uploads/images/themebanner/', $newName);
            
            $result = $this->db->table('company_info')->get()->getFirstRow();
            $this->db->table('company_info')
                     ->where('id', $result->id)
                     ->update(['theme_5_banner' => $newName]);
        }
        return redirect()->to('/index');
    }

    public function updatefrontbannerSeven()
    {
        $file = $this->request->getFile('theme_7_banner');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = 'themebanner_' . $file->getRandomName();
            $file->move('./uploads/images/themebanner/', $newName);
            
            $result = $this->db->table('company_info')->get()->getFirstRow();
            $this->db->table('company_info')
                     ->where('id', $result->id)
                     ->update(['theme_7_banner' => $newName]);
        }
        return redirect()->to('/index');
    }

    public function search_data()
    {
        $keyword = addslashes($this->request->getPost('keyword') ?: '');
        $data = [
            'cname' => $this->cname,
            'cmob'  => $this->cmob,
            'cem'   => $this->cem,
            'cadd'  => $this->cadd,
            'clogo' => $this->clogo,
            'webtitle' => $this->webtitle,
            'fbook' => $this->fbook,
            'twtr'  => $this->twtr,
            'linked' => $this->linked,
            'gplus'  => $this->gplus,
            'instgrm' => $this->instgrm,
            'yout'  => $this->yout,
            'slug'  => ucfirst($keyword),
            'title' => $this->cname,
        ];

        $pager = \Config\Services::pager();
        $perPage = 20;
        $page = $this->request->getVar('page') ?: 1;
        $totalRows = count($this->indexModel->searchdata($keyword, '', '')->getResult());

        $data['productgallery'] = $this->indexModel->searchdataAll($keyword, $perPage, ($page - 1) * $perPage);
        $data['links'] = $pager->makeLinks($page, $perPage, $totalRows, 'default_full');
        
        $data['menu'] = $this->indexModel->getDataById('menu', 'root_id', 0, 'm_id', 'asc', '');
        $data['footermenu'] = $this->indexModel->getAllMenu();
        $data['main_content'] = "frontend/product_search";
        
        return view('template', $data);
    }

    public function subscription()
    {
        $rules = [
            'subcribe' => 'trim|required|valid_email|is_unique[subscriptions.email]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('globalMsg', '<div class="alert alert-danger" style=" background:#fff; color:green">Subscription Failed</div>');
            return redirect()->back();
        }

        $email = $this->request->getPost('subcribe');
        $promotion = [
            'email'      => $email,
            'created_at' => date('Y-m-d')
        ];

        if ($this->indexModel->inertTable('subscriptions', $promotion)) {
            session()->setFlashdata('globalMsg', '<div class="alert alert-success" style=" background:#fff; color:green">Successfully Subscription</div>');
            
            $emailService = \Config\Services::email();
            $emailService->setFrom('info@bargainnshop.com', 'bargainnshop.com');
            $emailService->setTo([$email, 'wasim.html@gmail.com']);
            $emailService->setSubject('Thank You for Subscription');
            
            $email_body = view('emails/subscription_thankyou', ['base_url' => base_url()]); // Ideally use a view
            $emailService->setMessage($email_body);
            $emailService->send();
        }
        
        return redirect()->back();
    }

    public function wishlistProduct($productId)
    {
        if (!session()->get('userAccessId')) {
            return redirect()->to('/index');
        }

        $customerId = session()->get('userAccessId');
        $wishlistquery = $this->indexModel->getAllItemTable('customer_wishlist', 'customer_id', $customerId, 'product_id', $productId, 'wid', 'desc');

        if ($wishlistquery->getNumRows() == 0) {
            $save = ['customer_id' => $customerId, 'product_id' => $productId, 'date' => date('Y-m-d')];
            $this->indexModel->wishlistProductSave($save);
        }
        
        return redirect()->back();
    }

    public function removeWishlistProduct()
    {
        $wid = $this->request->getGet('wid');
        $this->indexModel->deletetable_row('customer_wishlist', 'wid', $wid);
        return redirect()->back();
    }
}
