<?php

namespace App\Controllers;

use App\Models\IndexModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Administration extends BaseController
{
    protected $indexModel;
    protected $cname, $cmob, $cem, $cadd, $clogo;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->indexModel = new IndexModel();
        date_default_timezone_set('Asia/Dhaka');

        $userTable = company_information();
        if ($userTable->getNumRows() > 0) {
            $user = $userTable->getRow();
            $this->cname = $user->company_name;
            $this->cmob = $user->fcontact;
            $this->cem = $user->email;
            $this->cadd = $user->address;
            $this->clogo = $user->logo;
        }
    }

    public function index()
    {
        if (session()->get('AdminAccessMail')) {
            return redirect()->to("administration/dashboard");
        }

        $data = [
            'cname' => $this->cname,
            'cmob'  => $this->cmob,
            'cem'   => $this->cem,
            'cadd'  => $this->cadd,
            'clogo' => $this->clogo,
            'title' => $this->cname,
        ];

        return view('admin/login', $data);
    }

    public function userLogin()
    {
        $rules = [
            'username' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('administration');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $usr_result = $this->indexModel->get_AdminLogin($username, $password);

        if ($usr_result) {
            $sessiondata = [
                'AdminAccessMail'       => $username,
                'AdminAccessName'       => $usr_result['username'],
                'AdminType'             => $usr_result['admin_type'],
                'AdminAccessPermission' => $usr_result['admin_access'],
                'AdminAccessId'         => $usr_result['id'],
                'password'              => true
            ];
            session()->set($sessiondata);
            return redirect()->to("administration/dashboard/");
        } else {
            session()->setFlashdata('msg', '<div class="alert alert-danger text-center" style="padding:7px; margin-bottom:5px">Invalid Email and password!</div>');
            return redirect()->to('administration');
        }
    }

    public function logout()
    {
        $sessiondata = [
            'AdminAccessMail',
            'AdminAccessName',
            'AdminType',
            'AdminAccessPermission',
            'AdminAccessId',
            'password'
        ];
        session()->remove($sessiondata);
        session()->destroy();
        return redirect()->to('administration/');
    }
}
