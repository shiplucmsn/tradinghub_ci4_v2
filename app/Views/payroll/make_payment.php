<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

<br/>
<div class="right_col" role="main">
<div class="col-xs-12">
<div class="box"><br/>
<div class="box-body">
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#11b8c1;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo round($totalEmployee, 2); ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Registered Employee Total</h5>
            </div>
        </div>							
    </div>
</div>
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#09b549;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo round($totalRunEmployee, 2); ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Running Employee</h5>
            </div>
        </div>
        
    </div>
</div>
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#766aed;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo round($payrolltotaldata->totalPaid, 2); ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Total Paid</h5>
            </div>
        </div>
        
    </div>
</div>
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#fb9d3b;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo round(($payrolltotaldata->totalNet - $payrolltotaldata->totalPaid), 2); ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Total Due</h5>
            </div>
        </div>        
    </div>
</div>

<div class="row">                     
 <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">
                    <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="tab" role="tabpanel">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">                           
                                    <li><a href="<?php echo base_url('AccountController/payable');?>"><img src="<?php echo base_url('assets/icons/guest-male.png'); ?>" width="24"> Cash Payable <span class="label label-info pull-right" id="sent"></span></a></li> 
                                    <li><a href="<?php echo base_url('AccountController/payableBank');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank Payable <span class="label label-info pull-right" id="sent"></span></a></li> 
                                    <li class="active"><a href="<?php echo base_url('Payroll/makePayroll');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Payroll <span class="label label-info pull-right" id="sent"></span></a></li> 
                                </ul>
                            
                            </div>
                        </div>
                    </div>
                </div>
                   Make Payment        
                    </h3>
                </div>
                
                <div class="box-body">
                 <!-------------- start searching --------------->
                 <?php 
                $search = $this->input->get('search');
                ?>
                <form method="get">
                <div class="col-md-12" style="padding: 0;">
                    <div class="col-md-5"></div>
                    <div class="col-md-5 row">
                        <input type="text" class="form-control" value="<?php echo $search; ?>" placeholder="SEARCH FORM HERE" value="" name="search">
                    </div> 
                    <div class="col-md-2 row">
                        <input type="submit" class="btn btn-info" value="Search">
                        <?php if($search){ ?>
                            <a href="<?php echo base_url("Payroll/makePayroll"); ?>" class="btn btn-danger">X</a>
                        <?php } ?>
                    </div>
                </div>
                </form>
            <!-------------- end searching --------------->
                <div style="width:70%"><?php echo session()->getFlashdata('successMsg');?></div>
				<div class="bs-example" data-example-id="condensed-table">
					<table class="table table-condensed">
					<thead>
						<tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email Address</th>
                            <th>Gross Salary</th> 
                            <th>Actions</th>
						</tr>
					</thead>
					<tbody>
                    <?php 
                    $uri = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                   $i = 1;
                    foreach($employeeData as $value){ 
                        ?>
						<tr>
                            <th scope="row"><?php echo  $i+$uri; ?></th>
                            <td><?php echo $value->username; ?></td>
                            <td><?php echo $value->clark_number; ?></td>
                            <td><?php echo $value->email; ?></td>
                            <td><?php echo $value->gross_salary; ?></td>
                            <td data-title="Action">
                                <a href="<?php echo base_url('Payroll/makePayrollAdd/'); ?><?php echo $value->id; ?>" class="btn btn-sm btn-success">Make Payment</a>
                                <a href="<?php echo base_url('Payroll/paymentHistory/'); ?><?php echo $value->id; ?>" class="btn btn-sm btn-info">Payment History</a>
                            </td>
						</tr>
                      
                    <?php   $i++;
                } ?>								
                </tbody>
                </table>
                <p><?php echo $links; ?></p>
				</div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
			<!---------------------- Start Modal ------------------>
	

        </div>
    </div>
</div>

    </div>

</div>
