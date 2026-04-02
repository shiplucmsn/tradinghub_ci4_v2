<?php

namespace App\Controllers;

use App\Models\IndexModel;
use App\Models\WebsiteModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class MyCustom404Ctrl extends BaseController
{
    protected $indexModel;
    protected $websiteModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        $this->indexModel = new IndexModel();
        $this->websiteModel = new WebsiteModel();
        date_default_timezone_set('Asia/Dhaka');
    }

    public function index()
    {
        $userTable = company_information();
        $websiteinfo = website_information();
        $websitecontact = website_contact();

        $data = $this->viewData;
        $data['title'] = '404 - Page Not Found';

        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getRow();
            $data['cname'] = $user->company_name;
            $data['cmob'] = $user->fcontact;
            $data['cem'] = $user->email;
            $data['cadd'] = $user->address;
            $data['clogo'] = $user->logo;
            $data['webtitle'] = $user->webtitle;
            $data['fbook'] = $user->facebook;
            $data['twtr'] = $user->twitter;
            $data['linked'] = $user->linkedin;
            $data['gplus'] = $user->googleplus;
            $data['instgrm'] = $user->instagram;
            $data['yout'] = $user->youtube;
            $data['fevicon'] = $user->fevicon;
        }

        if ($websiteinfo->getNumRows() > 0) {
            $value = $websiteinfo->getRow();
            $data['wtitle'] = $value->title;
            $data['subtitle'] = $value->subtitle;
            $data['wlogo'] = $value->logo;
            $data['wbackgroundimage'] = $value->backgroundimage;
            $data['wimage'] = $value->image;
            $data['wdetails'] = $value->details;
        }

        if ($websitecontact->getNumRows() > 0) {
            $value = $websitecontact->getRow();
            $data['contitle'] = $value->title;
            $data['conimage'] = $value->image;
            $data['condetails'] = $value->details;
        }

        $data['main_content'] = "404";
        
        $this->response->setStatusCode(404);
        return view('template', $data);
    }
}
