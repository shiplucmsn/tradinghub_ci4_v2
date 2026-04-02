<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function get_data($search)
    {
        if ($search != "") {
            $query = $this->db->query("SELECT * FROM product WHERE (product_name LIKE ? OR product_name LIKE ? OR product_name LIKE ?) ORDER BY product_name", ["%$search", "$search%", "%$search%"]);
            return $query->getResult();
        } else {
            $query = $this->db->query("SELECT * FROM product ORDER BY cat_id,product_name");
            return $query->getResult();
        }
    }

    //================================ Purchase

    public function purchaseinvoice()
    {
        $query = $this->db->query("SELECT bi_id FROM purchase_invoice ORDER BY bi_id DESC LIMIT 1");
        $data  = $query->getRow();
        $inv_id = $data ? $data->bi_id : 0;
        return $inv_id + 1;
    }

    public function finditem_($itemname)
    {
        if ($itemname != '') {
            $ex = explode('~', $itemname);
            $id = $ex[0];
            $query = $this->db->query("SELECT * FROM product WHERE product_id=?", [$id]);
            $rdata = $query->getRow();

            if ($rdata) {
                echo $rdata->pro_code . '~' . $rdata->price . '~' . $rdata->product_id;
            }
        } else {
            echo 0;
        }
    }

    public function invoice_submit($invNO, $mainDate, $mainDeliDate, $net_total, $pro_code, $pro_name, $pro_id, $qty, $price, $net, $minvoice)
    {
        // Note: $payment was not defined in the source but used in the query. 
        // I'll keep it as is or handle it if I can find where it comes from.
        $payment = ''; 
        $this->db->query("INSERT INTO purchase_invoice (bi_minvoice, bi_date, bi_netamount) VALUES(?,?,?)", [$minvoice, $mainDate, $net_total]);

        $query = $this->db->query("SELECT * FROM purchase_invoice ORDER BY bi_id DESC LIMIT 1");
        $rows = $query->getRow();
        $inv_id = $rows->bi_id;

        $proInv = count($pro_code);

        for ($i = 0; $i < $proInv; $i++) {
            if (($qty[$i] != '' && $qty[$i] > 0)) {
                $query1 = $this->db->query("SELECT * FROM stock WHERE pro_id=?", [$pro_id[$i]]);
                $date = date('Y-m-d');

                if ($query1->getNumRows() > 0) {
                    $data1 = $query1->getRow();
                    $as_qty = $data1->pro_qty;
                    $mainStock = ($as_qty + $qty[$i]);
                    $this->db->query("UPDATE stock SET pro_qty=? WHERE pro_id=?", [$mainStock, $pro_id[$i]]);
                } else {
                    $this->db->query("INSERT INTO stock (pro_qty, pro_id, s_date) VALUES(?,?,?)", [$qty[$i], $pro_id[$i], $date]);
                }

                $this->db->query("INSERT INTO purchase_invoice_details (bi_id, bi_minvoice, bid_productname, bid_productcode, bid_productid, bid_qty, bid_price, bid_cur_netamount, bid_date) VALUES(?,?,?,?,?,?,?,?,?)", 
                    [$inv_id, $minvoice, $pro_name[$i], $pro_code[$i], $pro_id[$i], $qty[$i], $price[$i], $net[$i], $mainDate]);
            }
        }
    }

    public function stock_pro($id)
    {
        return $this->db->table('product')->where('p_id', $id)->get()->getResult();
    }

    public function stock_pro_stock($id)
    {
        return $this->db->table('admin_stock')->where('as_proid', $id)->get()->getResult();
    }

    public function check_data()
    {
        return $this->db->table('product')->countAllResults();
    }

    public function stock_check($product_id, $qty)
    {
        // CI3 used mysql_query here. Refactored to CI4.
        $row = $this->db->table('admin_stock')->where('as_proid', $product_id)->get()->getRowArray();
        $qty1 = $row ? $row['as_qty'] : 0;

        if ($qty1 < $qty) {
            return 0;
        } else {
            return 1;
        }
    }

    public function stock_insert($product_id, $as_procatid, $as_qty, $as_challan, $as_date, $as_vd)
    {
        $uid = session()->get('a_id');

        $row = $this->db->table('admin_stock')->where('as_proid', $product_id)->get()->getRowArray();
        
        if ($row) {
            $qty = $row['as_qty'];
            $mainqty = $qty + $as_qty;
            $this->db->table('admin_stock')->where('as_proid', $product_id)->update(['as_qty' => $mainqty]);
        } else {
            $this->db->table('admin_stock')->insert([
                'as_proid' => $product_id,
                'as_qty' => $as_qty,
                'as_date' => $as_date,
                'as_vd' => $as_vd
            ]);
        }

        $this->db->table('admin_stock_history')->insert([
            'as_proid' => $product_id,
            'as_uid' => $uid,
            'as_procatid' => $as_procatid,
            'as_qty' => $as_qty,
            'as_challan' => $as_challan,
            'as_type' => 'Plus',
            'as_date' => $as_date,
            'as_vd' => $as_vd
        ]);
    }

    public function stock_update($product_id, $as_procatid, $as_qty, $as_challan, $as_date, $as_vd)
    {
        $uid = session()->get('a_id');

        $row = $this->db->table('admin_stock')->where('as_proid', $product_id)->get()->getRowArray();
        
        if ($row) {
            $qty = $row['as_qty'];
            $mainqty = $qty - $as_qty;
            $this->db->table('admin_stock')->where('as_proid', $product_id)->update(['as_qty' => $mainqty]);
            
            $this->db->table('admin_stock_history')->insert([
                'as_proid' => $product_id,
                'as_uid' => $uid,
                'as_procatid' => $as_procatid,
                'as_qty' => $as_qty,
                'as_challan' => $as_challan,
                'as_type' => 'Minus',
                'as_date' => $as_date,
                'as_vd' => $as_vd
            ]);
        }
    }

    public function check_hub()
    {
        return $this->db->table('business_hub')
                        ->where('bh_publish', '1')
                        ->orderBy('bh_name')
                        ->get()
                        ->getResult();
    }

    public function invoice()
    {
        $row = $this->db->table('bh_invoice')->orderBy('inv_id')->get()->getRowArray();
        $inv_id = $row ? $row['inv_id'] : 0;
        return $inv_id + 1;
    }

    public function ajaxData($idSelect)
    {
        $results = $this->db->table('product')
                            ->like('p_name', $idSelect, 'after')
                            ->get()
                            ->getResultArray();

        foreach ($results as $row) {
            // CI3 code had 'supplier_name' but query was for 'p_name'. 
            // I'll stick to what the original code likely intended but with CI4 syntax.
            echo ($row['p_name'] ?? '') . "\n";
        }
    }

    public function preajaxData($idSelect)
    {
        // Fixed the broken SQL in CI3: "...WHERE preorder=1 p_name LIKE..."
        $results = $this->db->table('product')
                            ->where('preorder', 1)
                            ->like('p_name', $idSelect, 'after')
                            ->get()
                            ->getResultArray();

        foreach ($results as $row) {
            echo ($row['p_name'] ?? '') . "\n";
        }
    }

    public function view_data()
    {
        return $this->db->table('product')
                        ->select('product.*,category.c_id,category.c_name,admin_stock.as_proid,admin_stock.as_qty')
                        ->join('category', 'product.p_category=category.c_id', 'left')
                        ->join('admin_stock', 'product.p_id=admin_stock.as_proid', 'left')
                        ->orderBy('category.c_id,product.p_name')
                        ->get()
                        ->getResult();
    }

    public function accountType($limit = null, $start = null)
    {
        $catid = request()->getGet('catId');
        $searchvalue = request()->getGet('search');
        
        $builder = $this->db->table('account_type');
        $builder->select('account_type.*,account_category.cat_name');
        $builder->join('account_category', 'account_category.id = account_type.cat_id', 'left');
        
        if ($catid) {
            $builder->where('account_type.cat_id', $catid);
        }
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_category.cat_name', $searchvalue, 'after')
                    ->orLike('account_type.type_name', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function accountName($limit = null, $start = null)
    {
        $catid = request()->getGet('catId');
        $searchvalue = request()->getGet('search');
        
        $builder = $this->db->table('account_name');
        $builder->select('account_name.*,account_category.cat_name,account_type.type_name');
        $builder->join('account_category', 'account_category.id = account_name.cat_id', 'left');
        $builder->join('account_type', 'account_type.id = account_name.type_id', 'left');

        if ($catid) {
            $builder->where('account_name.cat_id', $catid);
        }
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_name.accountName', $searchvalue, 'after')
                    ->orLike('account_category.cat_name', $searchvalue, 'after')
                    ->orLike('account_type.type_name', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function chartOfAccount($limit = null, $start = null)
    {
        $catid = request()->getGet('catId');
        $searchvalue = request()->getGet('search');
        
        $builder = $this->db->table('account_chart');
        $builder->select('account_chart.*,account_category.cat_name,account_name.accountName,account_type.type_name');
        $builder->join('account_category', 'account_category.id = account_chart.cat_id', 'left');
        $builder->join('account_name', 'account_name.id = account_chart.name_id', 'left');
        $builder->join('account_type', 'account_type.id = account_chart.type_id', 'left');
        
        if ($catid) {
            $builder->where('account_name.cat_id', $catid);
        }
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_name.accountName', $searchvalue, 'after')
                    ->orLike('account_category.cat_name', $searchvalue, 'after')
                    ->orLike('account_type.type_name', $searchvalue, 'after')
                    ->orLike('account_chart.appointDate', $searchvalue, 'after')
                    ->orLike('account_chart.remarks', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function receivableAccount($limit = null, $start = null)
    {
        $catid = request()->getGet('catId');
        $searchvalue = request()->getGet('search');
        
        $builder = $this->db->table('account_receivable');
        $builder->select('account_receivable.*,account_chart.remarks as acRemarks,account_category.cat_name,account_name.accountName,account_type.type_name');
        $builder->join('account_category', 'account_category.id = account_receivable.cat_id', 'left');
        $builder->join('account_name', 'account_name.id = account_receivable.name_id', 'left');
        $builder->join('account_type', 'account_type.id = account_receivable.type_id', 'left');
        $builder->join('account_chart', 'account_chart.id = account_receivable.chart_id', 'left');
        
        if ($catid) {
            $builder->where('account_name.cat_id', $catid);
        }
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_name.accountName', $searchvalue, 'after')
                    ->orLike('account_category.cat_name', $searchvalue, 'after')
                    ->orLike('account_type.type_name', $searchvalue, 'after')
                    ->orLike('account_receivable.appointDate', $searchvalue, 'after')
                    ->orLike('account_receivable.remarks', $searchvalue, 'after')
                    ->orLike('account_chart.remarks', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        $builder->orderBy('account_receivable.id', 'DESC');
        return $builder->get()->getResult();
    }

    public function accountSum($table)
    {
        return $this->db->table($table)
                        ->select('SUM(amount) as totalAmount,SUM(paidAmount) as totalPaidAmount')
                        ->get()
                        ->getFirstRow();
    }

    public function payableAccount($limit = null, $start = null)
    {
        $catid = request()->getGet('catId');
        $searchvalue = request()->getGet('search');
        
        $builder = $this->db->table('account_payable');
        $builder->select('account_payable.*,account_chart.remarks as acRemarks,account_category.cat_name, account_name.accountName,account_type.type_name,clark.username,supplier.compnayname');
        $builder->join('account_category', 'account_category.id = account_payable.cat_id', 'left');
        $builder->join('account_name', 'account_name.id = account_payable.name_id', 'left');
        $builder->join('account_type', 'account_type.id = account_payable.type_id', 'left');
        $builder->join('account_chart', 'account_chart.id = account_payable.chart_id', 'left');
        $builder->join('clark', 'clark.id = account_payable.employee_id', 'left');
        $builder->join('supplier', 'supplier.id = account_payable.supplier_id', 'left');

        if ($catid) {
            $builder->where('account_name.cat_id', $catid);
        }
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_name.accountName', $searchvalue, 'after')
                    ->orLike('account_category.cat_name', $searchvalue, 'after')
                    ->orLike('account_type.type_name', $searchvalue, 'after')
                    ->orLike('account_payable.appointDate', $searchvalue, 'after')
                    ->orLike('account_payable.remarks', $searchvalue, 'after')
                    ->orLike('account_chart.remarks', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        $builder->orderBy('account_payable.id', 'DESC');
        return $builder->get()->getResult();
    }

    public function payableAccountBank($limit = null, $start = null)
    {
        $catid = request()->getGet('catId');
        $searchvalue = request()->getGet('search');
        $statusId = request()->getGet('statusId');
        
        $builder = $this->db->table('account_payable_bank');
        $builder->select('account_payable_bank.*,account_bank_cheque.cheque_number,account_bank.bank_name,account_bank.account_number, account_bank.type_of_bank,account_bank.branch_name');
        $builder->join('account_bank', 'account_bank.id = account_payable_bank.bank_id', 'left');
        $builder->join('account_bank_cheque', 'account_bank_cheque.id = account_payable_bank.cheque_id', 'left');

        if ($statusId == 2 || $statusId == 1) {
            if ($statusId == 2) {
                $statusId = 0;
            }
            $builder->where('account_payable_bank.depo_with_cat', $statusId);
        }
        if ($catid) {
            $builder->where('account_bank.id', $catid);
        }
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_payable_bank.remarks', $searchvalue, 'after')
                    ->orLike('account_bank.bank_name', $searchvalue, 'after')
                    ->orLike('account_bank.account_number', $searchvalue, 'after')
                    ->orLike('account_bank.type_of_bank', $searchvalue, 'after')
                    ->orLike('account_bank.branch_name', $searchvalue, 'after')
                    ->orLike('account_payable_bank.appointDate', $searchvalue, 'after')
                    ->orLike('account_payable_bank.remarks', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        $builder->orderBy('account_payable_bank.id', 'DESC');
        return $builder->get()->getResult();
    }

    public function payableInvoice($id = null)
    {
        return $this->db->table('account_payable')
                        ->select('account_payable.*,account_chart.remarks as acRemarks,account_category.cat_name, account_name.accountName,account_type.type_name,clark.username,supplier.compnayname')
                        ->join('account_category', 'account_category.id = account_payable.cat_id', 'left')
                        ->join('account_name', 'account_name.id = account_payable.name_id', 'left')
                        ->join('account_type', 'account_type.id = account_payable.type_id', 'left')
                        ->join('account_chart', 'account_chart.id = account_payable.chart_id', 'left')
                        ->join('clark', 'clark.id = account_payable.employee_id', 'left')
                        ->join('supplier', 'supplier.id = account_payable.supplier_id', 'left')
                        ->where('account_payable.id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function payableInvoiceBank($id = null)
    {
        return $this->db->table('account_payable_bank')
                        ->select('account_payable_bank.*,account_bank_cheque.cheque_number,account_bank.bank_name,account_bank.account_number, account_bank.type_of_bank,account_bank.branch_name')
                        ->join('account_bank_cheque', 'account_bank_cheque.id = account_payable_bank.cheque_id', 'left')
                        ->join('account_bank', 'account_bank.id = account_payable_bank.bank_id', 'left')
                        ->where('account_payable_bank.id', $id)
                        ->get()
                        ->getFirstRow();
    }

    public function checqueBank($limit = null, $start = null)
    {
        $searchvalue = request()->getGet('search');
        $builder = $this->db->table('account_bank_cheque');
        $builder->select('account_bank_cheque.*,account_bank.bank_name,account_bank.account_number, account_bank.type_of_bank,account_bank.branch_name');
        $builder->join('account_bank', 'account_bank.id = account_bank_cheque.bank_id', 'left');
        
        if ($searchvalue) {
            $builder->groupStart()
                    ->like('account_bank_cheque.cheque_number', $searchvalue, 'after')
                    ->orLike('account_bank.bank_name', $searchvalue, 'after')
                    ->orLike('account_bank.account_number', $searchvalue, 'after')
                    ->orLike('account_bank.type_of_bank', $searchvalue, 'after')
                    ->orLike('account_bank.branch_name', $searchvalue, 'after')
                    ->groupEnd();
        }
        if ($limit) {
            $builder->limit($limit, $start);
        }
        return $builder->get()->getResult();
    }

    public function blanceSheet()
    {
        $queryCat = $this->db->query("SELECT id,reportType FROM account_category WHERE (account_category.reportType LIKE '%1%')");
        $catRes = $queryCat->getResult();
        $catid = array_map(function($v) { return $v->id; }, $catRes);

        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        
        $builder = $this->db->table('account_payable');
        $builder->select('account_payable.*,account_category.cat_name');
        $builder->join('account_category', 'account_category.id = account_payable.cat_id', 'left');
        
        if (!empty($catid)) {
            $builder->whereIn('account_payable.cat_id', $catid);
        }
        if ($from_date && $to_date) {
            $builder->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $builder->groupBy('account_payable.cat_id');
        return $builder->get()->getResult();
    }

    public function blanceSheetGST()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        
        $builder = $this->db->table('sell');
        $builder->select('sell.gst, SUM(sell.gst) as totalGST');
        
        if ($from_date && $to_date) {
            $builder->where("sell.date BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        return $builder->get()->getFirstRow();
    }

    public function categoryWiseReport()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        
        $builder = $this->db->table('account_payable');
        $builder->select('account_payable.*,account_category.cat_name');
        $builder->join('account_category', 'account_category.id = account_payable.cat_id', 'left');
        
        if ($from_date && $to_date) {
            $builder->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $builder->groupBy('account_payable.cat_id');
        return $builder->get()->getResult();
    }

    public function salesRevenue()
    {
        return $this->db->table('sellproduct')
                        ->select('COALESCE(SUM(sellproduct.total),0) as totalSalesPrice,COALESCE(SUM(product.purchase_price * sellproduct.qty),0) as totalPurchasePrice')
                        ->join('product', 'product.product_id = sellproduct.product_id', 'left')
                        ->get()
                        ->getFirstRow();
    }

    public function generalLedgerCount()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        
        if ($from_date && $to_date) {
            $queryDate = $this->db->query("SELECT appointDate FROM account_payable WHERE appointDate BETWEEN ? AND ? GROUP BY appointDate ORDER BY appointDate DESC", [$from_date, $to_date])->getResult();
        } else {
            $queryDate = $this->db->query("SELECT appointDate FROM account_payable GROUP BY appointDate ORDER BY appointDate DESC")->getResult();
        }

        foreach ($queryDate as $key => $view) {
            $dateValue = $view->appointDate;
            $queryCategory = $this->db->query("SELECT account_payable.cat_id,account_category.cat_name FROM account_payable LEFT JOIN account_category on account_category.id = account_payable.cat_id WHERE account_payable.appointDate = ? GROUP BY account_payable.cat_id", [$dateValue])->getResult();
            
            $queryDate[$key]->catData = $queryCategory;
            foreach ($queryCategory as $k => $v) {
                $catId = $v->cat_id;
                $queryPay = $this->db->query("SELECT account_payable.amount,account_payable.paidAmount,account_payable.debitCredit,account_payable.remarks,account_payable.reportType, account_name.accountName,account_type.type_name FROM account_payable LEFT JOIN account_type on account_type.id = account_payable.type_id LEFT JOIN account_name on account_name.id = account_payable.name_id WHERE account_payable.appointDate = ? AND account_payable.cat_id = ?", [$dateValue, $catId])->getResult();
                $queryDate[$key]->catData[$k]->payDate = $queryPay;
            }
        }
        return $queryDate;
    }

    public function trailBalance()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        
        $arraydata = [];

        // POS Sales
        $builder = $this->db->table('sell');
        $builder->select('COALESCE(SUM(sell.paytotal),0) as totalSalesPrice, COALESCE(SUM(sell.paidvalue),0) as chashAmount');
        if ($from_date && $to_date) {
            $builder->where("sell.date BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $arraydata['salesdata'] = $builder->get()->getFirstRow();

        // Ecommerce Sales
        $builder = $this->db->table('orders');
        $builder->select('COALESCE(SUM(orders.total_price),0) as totalSalesPrice, COALESCE(SUM(orders.paid_amount),0) as ePaidAmount');
        $builder->where('orders.status', 'Delivered');
        if ($from_date && $to_date) {
            $builder->where("DATE_FORMAT(orders.date,'%Y-%m-%d') BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $arraydata['esalesdata'] = $builder->get()->getFirstRow();

        // Cash
        $builder = $this->db->table('account_payable');
        $builder->select('COALESCE(SUM(account_payable.amount),0) as cashAmount');
        if ($from_date && $to_date) {
            $builder->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $arraydata['cashdata'] = $builder->get()->getFirstRow();

        // Bank
        $builder = $this->db->table('account_payable_bank');
        $builder->select('COALESCE(SUM(account_payable_bank.amount),0) as bankAmount');
        if ($from_date && $to_date) {
            $builder->where("account_payable_bank.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $arraydata['bankdata'] = $builder->get()->getFirstRow();

        // Category Wise Sales
        $queryCat = $this->db->query("SELECT id,reportType FROM account_category WHERE (account_category.reportType LIKE '%4%')");
        $catRes = $queryCat->getResult();
        $catid = array_map(function($v) { return $v->id; }, $catRes);

        $builder = $this->db->table('account_payable');
        $builder->select('COALESCE(SUM(account_payable.amount),0) as grandTotal,account_category.cat_name,account_category.debitCredit');
        $builder->join('account_category', 'account_category.id = account_payable.cat_id', 'left');
        if ($from_date && $to_date) {
            $builder->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        if (!empty($catid)) {
            $builder->whereIn('account_payable.cat_id', $catid);
        }
        $builder->groupBy('account_payable.cat_id');
        $arraydata['categorydata'] = $builder->get()->getResult();

        return $arraydata;
    }

    public function activityStatement()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        
        $builder = $this->db->table('sell');
        $builder->select('sell.id,sell.paytotal,sell.paidvalue,sell.gst,sellproduct.sell_id');
        $builder->join('sellproduct', 'sell.id = sellproduct.sell_id', 'inner');
        if ($from_date && $to_date) {
            $builder->where("sell.date BETWEEN '{$from_date}' AND '{$to_date}'");
        }
        $salesQuery = $builder->get()->getResult();

        foreach ($salesQuery as $key => $value) {
            $salesId = $value->id;
            $sellProduct = $this->db->table('sellproduct')->where('sell_id', $salesId)->get()->getResult();
            $salesQuery[$key]->sellpro = $sellProduct;
            
            $gstfreeVal = 0;
            $gstWithVal = 0;
            
            foreach ($sellProduct as $v) {
                $proId = $v->product_id;
                $productQuery = $this->db->table('product')->select('salegst')->where('product_id', $proId)->get()->getFirstRow();
                if ($productQuery) {
                    if ($productQuery->salegst == 1) {
                        $gstfreeVal += $v->total;
                    } else if ($productQuery->salegst == 0) {
                        $gstWithVal += $v->total;
                    }
                }
            }
            $salesQuery[$key]->gstWithValue = $gstWithVal;
            $salesQuery[$key]->gstFreeValue = $gstfreeVal;
        }
        return $salesQuery;
    }

    public function activityStatementCategory()
    {
        $queryCat = $this->db->query("SELECT id,reportType FROM account_category WHERE (account_category.reportType LIKE '%5%')");
        $catRes = $queryCat->getResult();
        $catid = array_map(function($v) { return $v->id; }, $catRes);

        $builder = $this->db->table('account_payable');
        $builder->select('COALESCE(SUM(account_payable.amount),0) as grandTotal,account_category.cat_name,account_category.debitCredit,account_payable.cat_id');
        $builder->join('account_category', 'account_category.id = account_payable.cat_id', 'left');
        if (!empty($catid)) {
            $builder->whereIn('account_payable.cat_id', $catid);
        }
        $catQuery = $builder->get()->getResult();

        foreach ($catQuery as $k => $v) {
            $catId = $v->cat_id;
            $queryPay = $this->db->query("SELECT SUM(account_payable.amount) as totalAmount,SUM(account_payable.paidAmount) as totalPaid, account_payable.reportType,account_type.type_name FROM account_payable LEFT JOIN account_type on account_type.id = account_payable.type_id WHERE account_payable.cat_id = ? GROUP BY account_payable.type_id", [$catId])->getResult();
            $catQuery[$k]->typeData = $queryPay;
        }
        return $catQuery;
    }

    public function generalLedger()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        $today = date("Y-m-d");
        
        if ($from_date && $to_date) {
            $queryDate = $this->db->query("SELECT appointDate FROM account_payable WHERE appointDate BETWEEN ? AND ? GROUP BY appointDate ORDER BY appointDate DESC", [$from_date, $to_date])->getResult();
        } else {
            $queryDate = $this->db->query("SELECT appointDate FROM account_payable WHERE appointDate BETWEEN ? AND ? GROUP BY appointDate ORDER BY appointDate DESC", [$today, $today])->getResult();
        }

        foreach ($queryDate as $key => $view) {
            $dateValue = $view->appointDate;
            $queryCategory = $this->db->query("SELECT account_payable.cat_id,account_category.cat_name,account_category.debitCredit FROM account_payable LEFT JOIN account_category on account_category.id = account_payable.cat_id WHERE account_payable.appointDate = ? GROUP BY account_payable.cat_id", [$dateValue])->getResult();
            
            $queryDate[$key]->catData = $queryCategory;
            foreach ($queryCategory as $k => $v) {
                $catId = $v->cat_id;
                $queryPay = $this->db->query("SELECT account_payable.amount,account_payable.paidAmount,account_payable.remarks,account_payable.reportType, account_name.accountName,account_type.type_name, SUM(account_payable.amount) as totalAmount FROM account_payable LEFT JOIN account_type on account_type.id = account_payable.type_id LEFT JOIN account_name on account_name.id = account_payable.name_id WHERE account_payable.appointDate = ? AND account_payable.cat_id = ? GROUP BY account_payable.type_id", [$dateValue, $catId])->getResult();
                $queryDate[$key]->catData[$k]->payDate = $queryPay;
            }
        }
        return $queryDate;
    }

    public function generalLedgerDetailed()
    {
        $from_date = request()->getGet('from_date');
        $to_date = request()->getGet('to_date');
        $today = date("Y-m-d");
        
        if ($from_date && $to_date) {
            $queryDate = $this->db->query("SELECT appointDate FROM account_payable WHERE appointDate BETWEEN ? AND ? GROUP BY appointDate ORDER BY appointDate DESC", [$from_date, $to_date])->getResult();
        } else {
            $queryDate = $this->db->query("SELECT appointDate FROM account_payable WHERE appointDate BETWEEN ? AND ? GROUP BY appointDate ORDER BY appointDate DESC", [$today, $today])->getResult();
        }

        foreach ($queryDate as $key => $view) {
            $dateValue = $view->appointDate;
            $queryCategory = $this->db->query("SELECT account_payable.cat_id,account_category.cat_name,account_category.debitCredit FROM account_payable LEFT JOIN account_category on account_category.id = account_payable.cat_id WHERE account_payable.appointDate = ? GROUP BY account_payable.cat_id", [$dateValue])->getResult();
            
            $queryDate[$key]->catData = $queryCategory;
            foreach ($queryCategory as $k => $v) {
                $catId = $v->cat_id;
                $queryPay = $this->db->query("SELECT account_payable.amount,account_payable.paidAmount,account_payable.remarks,account_payable.reportType, account_name.accountName,account_type.type_name FROM account_payable LEFT JOIN account_type on account_type.id = account_payable.type_id LEFT JOIN account_name on account_name.id = account_payable.name_id WHERE account_payable.appointDate = ? AND account_payable.cat_id = ?", [$dateValue, $catId])->getResult();
                $queryDate[$key]->catData[$k]->payDate = $queryPay;
            }
        }
        return $queryDate;
    }

    public function profitAndLoss()
    {
        $queryCat = $this->db->query("SELECT id,reportType FROM account_category WHERE (account_category.reportType LIKE '%2%')");
        $catRes = $queryCat->getResult();
        $catid = array_map(function($v) { return $v->id; }, $catRes);

        $builder = $this->db->table('account_payable');
        $builder->select('account_payable.*,COALESCE(SUM(account_payable.amount),0) as grandTotal,account_chart.remarks as acRemarks,account_category.cat_name');
        $builder->join('account_chart', 'account_chart.id = account_payable.chart_id', 'left');
        $builder->join('account_category', 'account_category.id = account_payable.cat_id', 'left');
        
        if (!empty($catid)) {
            $builder->whereIn('account_payable.cat_id', $catid);
        }
        $builder->groupBy('account_payable.chart_id');
        return $builder->get()->getResult();
    }

    public function ajaxAccount($where)
    {
        return $this->db->table('account_payable')
                        ->select('COALESCE(SUM(account_payable.paidAmount),0) as totalPaid,COALESCE(SUM(account_payable.amount),0) as grandTotal,account_category.cat_name')
                        ->join('account_category', 'account_category.id = account_payable.cat_id', 'left')
                        ->where($where)
                        ->groupBy('account_payable.cat_id')
                        ->get()
                        ->getResult();
    }

    public function ajaxAccountSUM($where)
    {
        return $this->db->table('account_payable')
                        ->select('COALESCE(SUM(account_payable.paidAmount),0) as totalPaid,COALESCE(SUM(account_payable.amount),0) as grandTotal,account_category.cat_name')
                        ->join('account_category', 'account_category.id = account_payable.cat_id', 'left')
                        ->where($where)
                        ->get()
                        ->getFirstRow();
    }

    public function ajaxAccountBankSUM($where)
    {
        return $this->db->table('account_payable_bank')
                        ->select('account_payable_bank.*,account_bank.bank_name')
                        ->join('account_bank', 'account_bank.id = account_payable_bank.bank_id', 'left')
                        ->where($where)
                        ->orderBy('account_payable_bank.id', 'desc')
                        ->limit(2)
                        ->get()
                        ->getResult();
    }

    public function ajaxAccountSales($where)
    {
        $builder = $this->db->table('sellproduct');
        $builder->select('COALESCE(SUM(sellproduct.total),0) as totalSalesPrice,COALESCE(SUM(product.purchase_price * sellproduct.qty),0) as totalPurchaseQty');
        $builder->join('product', 'product.product_id = sellproduct.product_id', 'left');
        if ($where != 1) {
            $builder->where($where);
        }
        return $builder->get()->getFirstRow();
    }

    public function dynamicInsert($table, $data)
    {
        $this->db->table($table)->insert($data);
        return $this->db->insertID();
    }

    public function dynamicselectqueryfirst($table = null, $field = null, $where = null)
    {
        return $this->db->query("SELECT {$field} FROM {$table} WHERE {$where}")->getFirstRow();
    }

    public function dynamicselectqueryget($table = null, $field = null, $where = null, $limit = null, $start = null)
    {
        if ($limit) {
            return $this->db->query("SELECT {$field} FROM {$table} WHERE {$where} LIMIT {$start},{$limit}")->getResult();
        } else {
            return $this->db->query("SELECT {$field} FROM {$table} WHERE {$where}")->getResult();
        }
    }
}
