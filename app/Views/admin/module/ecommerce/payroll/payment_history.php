<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">
<?php 

$search = $this->input->get('search');
$uri = $this->uri->segment(3);
// print "<pre>";
// print_r($employeeData);
$gSalary = ($employeeData->gross_salary)? $employeeData->gross_salary : 0;
$pFund = $provident_fund_setting;
$cpFund = ($employeeData->sales_con_pro_fund)? $employeeData->sales_con_pro_fund : 0;
$tax = $income_tax_value;
$deductions = 0;
$allowance = ($employeeData->allowance)? $employeeData->allowance : 0;
$commission = ($employeeData->commission)? $employeeData->commission : 0;

?>
<div class="right_col" role="main">
<div class="col-xs-12">
<div class="box">  
  
    <h6 class="text-left">
    <a href="<?php echo base_url('Ecommerce/makePayroll'); ?>" class="btn-sm btn-info">
        <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back 
     </a>
    </h6>
    <h6 class="text-center">
       <span style="font-size:20px; font-weight:600;"> <?php echo $employeeData->username; ?></span><br/>
         <?php echo $cmob; ?>, <?php echo $cem; ?><br />
    </h6>
    
</div>
<div class="box">

<hr/>
<div class="box-body">
<div class="row">
<div class="col-xs-12"> 
<?php echo session()->getFlashdata('successMsg');?>
<div class="row">
<div class="col-md-12">
    <div class="box box-primary">
        <div class="box-body">
            <!-------------- start searching --------------->
        <form method="get">
        <div class="col-md-12" style="padding: 0;">
            <div class="col-md-4"></div>
            <div class="col-md-5 row">
                <input type="text" style="height:30px" class="form-control" value="<?php echo $search; ?>" placeholder="SEARCH FORM HERE" name="search">
            </div> 
            <div class="col-md-3 row">
                <input type="submit" style="padding: 4px 11px;" class="btn btn-info" value="Search">
                    <?php if($search){ ?>
                    <a href="<?php echo base_url("Payroll/makePayrollAdd/{$uri}"); ?>" style="padding: 4px 11px;" class="btn btn-danger">X</a>
                <?php } ?>
            </div>
        </div>
        </form>
    <!-------------- end searching --------------->
        <div style="width:70%"></div>
        <div class="bs-example" data-example-id="condensed-table">
            <table class="table table-condensed">
            <thead>
                <tr>
                    <th>Date</th> 
                    <th>Net Salary</th> 
                    <th>Payment Amount</th> 
                    <th><?php echo $income_tax_name; ?></th> 
                    <th>Actions</th> 
                </tr>
            </thead>
            <tbody>
            <?php foreach($payrollData as $key=>$value){ ?>
                <tr>
                    <td><?php echo $value->pay_month; ?></td>
                    <td><?php echo $value->net_salary; ?></td>
                    <td><?php echo $value->paidAmount; ?></td>
                    <td><?php echo $value->tax_value; ?></td>
                    <td>
                        <a class="btn-info btn-xs" href="<?php echo base_url('Ecommerce/paySlip/'); ?><?php echo $value->id.'/'.$uri; ?>">paySlip</a>
                        <a href="#" onclick="ajaxDelete(<?php echo $value->id; ?>,'emp_payroll','id',0);" class="btn btn-danger btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Delete"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
                    </td>
                </tr>
            <?php } ?>                    								
        </tbody>
        </table>
        <p><?php echo $links; ?></p>
        </div>
        </div><!-- /.box-body -->
        </div><!-- /. box -->
    </div>
</div>

    </div>
</div>



</div>
</div>
</div>
</div>

</div>
