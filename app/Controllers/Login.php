<?php

namespace App\Controllers;

use App\Models\IndexModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Login extends BaseController
{
    protected $indexModel;
    protected $userModel;

    protected $cname, $cmob, $cem, $cadd, $clogo, $webtitle, $fbook, $twtr, $linked, $gplus, $instgrm, $yout;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->indexModel = new IndexModel();
        $this->userModel = new UserModel();
        date_default_timezone_set('Asia/Dhaka');

        $userTable = company_information();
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
        }
    }

    public function index()
    {
        $data = [
            'cname'    => $this->cname,
            'cmob'     => $this->cmob,
            'cem'      => $this->cem,
            'cadd'     => $this->cadd,
            'clogo'    => $this->clogo,
            'webtitle' => $this->webtitle,
            'fbook'    => $this->fbook,
            'twtr'     => $this->twtr,
            'linked'   => $this->linked,
            'gplus'    => $this->gplus,
            'instgrm'  => $this->instgrm,
            'yout'     => $this->yout,
            'title'    => "Login",
            'footermenu' => $this->indexModel->getAllMenu(),
            'main_content' => "frontend/login",
            // Placeholders for social auth URLs
            'authURL'  => '#', 
            'loginURL' => '#',
        ];

        return view('template', $data);
    }

    public function userLogin()
    {
        $rules = [
            'email'    => 'trim|required',
            'password' => 'trim|required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/index');
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $usertype = 2; // Assuming customer type is 2 based on CI3 logic

        $response = $this->indexModel->get_customerLogin($email, $password, $usertype);

        if ($response->getNumRows() > 0) {
            $user = $response->getRowArray();

            $sessionData = [
                'userAccessMail'    => $user['customeremail'],
                'customername'      => $user['customername'],
                'lname'             => $user['lname'],
                'userAccessId'      => $user['id'],
                'customermobile'    => $user['customermobile'],
                'customeraddress'   => $user['customeraddress'],
                'country'           => $user['country'],
                'city'              => $user['city'],
                'zipcode'           => $user['zip'],
                'loggedIn'          => true,
                'password'          => true // Keeping original session key logic
            ];

            session()->set($sessionData);
            return redirect()->to('/Index'); // Match original redirect casing if needed
        } else {
            session()->setFlashdata('invalidmsg', '<div class="alert alert-danger text-center" style="padding:7px; margin-bottom:5px; color:red">Invalid Email and password!</div>');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->back(); // Or redirect()->to('/index')
    }

    public function profile()
    {
        if (!session()->get('loggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'userData'   => session()->get(),
            'footermenu' => $this->indexModel->getAllMenu(),
            'main_content' => "frontend/profile",
        ];

        return view('template', $data);
    }

    public function facebooklogout()
    {
        // Placeholder for Facebook session destruction
        session()->remove('userData');
        return redirect()->to('/index');
    }

    public function googlelogout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
