<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">
<?php 

$search = $this->input->get('search');
$uri = $this->uri->segment(3);

?>
<div class="right_col" role="main">
<div class="col-xs-12">
<div class="box">  
  
    <h6 class="text-left">
    <a href="<?php echo base_url('Payroll/monthlyEmpTarget'); ?>" class="btn-sm btn-info">
        <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back 
     </a>
    </h6>
    <h6 class="text-center">
       <span style="font-size:20px; font-weight:600;"> <?php //echo $employeeData->username; ?></span><br/>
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
                    <th>Monthly Sales Target</th> 
                    <th>Monthly SMS Target</th> 
                    <th>Monthly Email Target</th> 
                    <th>Actions</th> 
                </tr>
            </thead>
            <tbody>
            <?php foreach($targetData as $key=>$value){ ?>
                <tr>
                    <td><?php echo $value->month; ?></td>
                    <td><?php echo $value->monthly_sales_target; ?></td>
                    <td><?php echo $value->monthly_sms_target; ?></td>
                    <td><?php echo $value->monthly_email_target; ?></td>
                    <td>
                        <a class="btn-info btn-xs" href="<?php echo base_url('Payroll/targetDetails/'); ?><?php echo $uri; ?>/<?php echo $value->id; ?>"><i class="fa fa-eye"></i></a>
                        <a class="btn-info btn-xs" href="<?php echo base_url('Payroll/monthlyEmpTargetCreate/'); ?><?php echo $uri; ?>/<?php echo $value->id; ?>"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                        <a class="btn-info btn-xs" href="<?php echo base_url('Payroll/targetEverydayHistory/'); ?><?php echo $uri; ?>/<?php echo $value->id; ?>" title="Everyday Target History"><i class="fa fa-history" aria-hidden="true"></i></span></a>
                        <a href="#" onclick="ajaxDelete(<?php echo $value->id; ?>,'emp_commission_target','id',0);" class="btn btn-danger btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Delete"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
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
