<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\IndexModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Cart extends BaseController
{
    protected $cartModel;
    protected $indexModel;

    protected $cname, $cmob, $cem, $cadd, $clogo, $webtitle, $fbook, $twtr, $linked, $gplus, $instgrm, $yout, $gstorvatvalue, $gstorvatname, $shippingcharge, $shppingcharge_status;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->cartModel = new CartModel();
        $this->indexModel = new IndexModel();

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
            $this->gstorvatvalue = $user->gstorvatvalue;
            $this->gstorvatname = $user->gstorvatname;
            $this->shippingcharge = $user->shippingcharge;
            $this->shppingcharge_status = $user->shppingcharge_status;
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
            'title'    => 'Shopping Cart',
            'footermenu' => $this->indexModel->getAllMenu(),
        ];

        if (!$this->cart->contents()) {
            $this->viewData['message'] = '<p>Your cart is empty!</p>';
        } else {
            $this->viewData['message'] = session()->getFlashdata('message');
        }

        session()->setFlashdata('cartMsg', '<div class="alert alert-success">Your Item added into Shopping Cart</div>');
        return redirect()->back();
    }

    public function shopping_cart()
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
            'shippingcharge' => $this->shippingcharge,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'footermenu'     => $this->indexModel->getAllMenu(),
            'allcountry'     => $this->indexModel->allcountry(),
            'allcity'        => $this->indexModel->allcity(),
            'title'          => 'Shopping Cart',
            'message'        => '<p>Your cart is empty!</p>',
            'menu'           => $this->indexModel->getDataById('menu', 'root_id', 0, 'm_id', 'asc', ''),
            'main_content'   => "frontend/shopping_cart"
        ];

        return view('template', $data);
    }

    public function checkout()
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
            'shippingcharge' => $this->shippingcharge,
            'gstorvatvalue'  => $this->gstorvatvalue,
            'gstorvatname'   => $this->gstorvatname,
            'footermenu'     => $this->indexModel->getAllMenu(),
            'allcountry'     => $this->indexModel->allcountry(),
            'allcity'        => $this->indexModel->allcity(),
            'title'          => 'Shopping Cart',
            'message'        => '<p>Your cart is empty!</p>',
            'menu'           => $this->indexModel->getDataById('menu', 'root_id', 0, 'm_id', 'asc', ''),
            'main_content'   => "frontend/checkout"
        ];

        $city = session()->get('city');
        $shppingcharge_status = $this->shppingcharge_status;

        if ($shppingcharge_status == 0) {
            $data['shippingcharge'] = $this->shippingcharge;
        } elseif ($city) {
            $reuslt_shipping = $this->db->table('shipping_charge')
                                        ->where('city', $city)
                                        ->get()
                                        ->getRowArray();
            $data['shippingcharge'] = $reuslt_shipping['charge'] ?? 0;
        } else {
            $data['shippingcharge'] = 0;
        }

        return view('template', $data);
    }

    public function view_trolly()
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
            'footermenu' => $this->indexModel->getAllMenu(),
            'page_title' => 'View Trolly',
            'message'    => '<p>Your cart is empty!</p>',
        ];

        return view('frontend/viewTrolly', $data);
    }

    public function add()
    {
        $qty = $this->request->getPost('productQuantity') ?: 1;
        $bonusid = $this->request->getPost('bonusid');

        $insert_room = [
            'id'       => $this->request->getPost('id'),
            'bonus_id' => $bonusid,
            'name'     => preg_replace("/'/", '', $this->request->getPost('name') ?: ''),
            'price'    => $this->request->getPost('price'),
            'qty'      => $qty,
            'options'  => [
                'size'  => $this->request->getPost('size'),
                'color' => $this->request->getPost('color')
            ]
        ];

        // Custom Order Image Handling
        if ($this->request->getPost('check_custom_order')) {
            $files = $this->request->getFiles();
            if (isset($files['custom_images'])) {
                $uploadImgData = [];
                foreach ($files['custom_images'] as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        $file->move('./uploads/images/custom_order/', $newName);
                        $uploadImgData[] = $newName;
                    }
                }

                if (!empty($uploadImgData)) {
                    $insert_room['custom_order_images'] = implode(',', $uploadImgData);
                }
            }

            if ($this->request->getPost('custom_order_text')) {
                $insert_room['custom_order_text'] = $this->request->getPost('custom_order_text');
            }
        }

        $this->cart->insert($insert_room);
        $cartContents = $this->cart->contents();

        foreach ($cartContents as $key => $value) {
            $id = $value['id'];
            $row = $this->db->table('product')
                            ->select('main_image')
                            ->where('product_id', $id)
                            ->get()
                            ->getFirstRow();
            if ($row) {
                $cartContents[$key]['image'] = $row->main_image;
            }
        }

        return $this->response->setJSON($cartContents);
    }

    public function remove($rowid)
    {
        if ($rowid == "all") {
            $this->cart->destroy();
        } else {
            $this->cart->update([
                'rowid' => $rowid,
                'qty'   => 0
            ]);
        }

        return redirect()->back();
    }

    public function update_cart()
    {
        $qty = $this->request->getPost('qty');
        $rowid = $this->request->getPost('rowid');
        $price = $this->request->getPost('price');
        $amount = $price * $qty;

        $this->cartModel->update_cart($rowid, $qty, $price, $amount);
    }

    public function cartlogin()
    {
        $data = [
            'allcountry' => $this->indexModel->allcountry(),
            'allcity'    => $this->indexModel->allcity(),
        ];

        $usertype = 2;
        $username = $this->request->getPost("email");
        $password = $this->request->getPost('password');

        $response = $this->indexModel->get_customerLogin($username, $password, $usertype);
        $user = $response->getRowArray();

        if ($user) {
            $sessionData = [
                'CustomerAccessMail' => $user['customeremail'],
                'userAccessMail'     => $user['customeremail'],
                'userAccessId'       => $user['id'],
                'customername'       => $user['customername'],
                'lname'              => $user['lname'],
                'customermobile'     => $user['customermobile'],
                'customeraddress'    => $user['customeraddress'],
                'country'            => $user['country'],
                'city'               => $user['city'],
                'zipcode'            => $user['zip'],
                'loggedIn'           => true
            ];

            session()->set($sessionData);
            return redirect()->to("cart/checkout");
        }

        return redirect()->back();
    }
}
