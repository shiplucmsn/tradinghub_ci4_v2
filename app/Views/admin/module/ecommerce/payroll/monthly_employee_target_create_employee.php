<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">
<?php 

$search = $this->input->get('search');
$uri = $this->uri->segment(3);
$uri4 = $this->uri->segment(4);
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
    <?php 
    if($uri4){
        $backUrl = "Employee/targetHistory/{$uri}";
    }else{
        $backUrl = 'Employee/targetHistory';
    }
    ?>
    <a href="<?php echo base_url($backUrl); ?>" class="btn-sm btn-info">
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
<?php
$eId = session()->get('posEmployeeId'); 
echo session()->getFlashdata('successMsg');
?>
<div class="row">
 <div class="col-sm-12" style="border-right:1px solid #79554826;">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-body">
             <form role="form" method="post">  
                <!-------------- start searching --------------->   
                <input type="hidden" name="com_tar_his_id" class="form-control" id="com_tar_his_id" value="<?php echo $this->uri->segment(4); ?>">                    
                <input type="hidden" name="com_tar_id" class="form-control" id="com_tar_id" value="<?php echo $this->uri->segment(3); ?>">                    
                <input type="hidden" name="emp_id" class="form-control" id="emp_id" value="<?php echo $eId; ?>">                   
                 <!------------- start first box form ---------------->
                <div class="col-md-6">                    
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly sales target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_sales_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_sales_target" class="form-control floating-label input-lg" placeholder="Monthly sales target">                    
                    </div>
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly cash flow target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_cash_flow_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_cash_flow_target" class="form-control floating-label input-lg" placeholder="Monthly cash flow target">                    
                    </div>
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly new leads target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_new_leads_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_new_leads_target" class="form-control floating-label input-lg" placeholder="Monthly new leads target">                    
                    </div>
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly face to face meeting target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_face_meeting_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_face_meeting_target" class="form-control floating-label input-lg" placeholder="Monthly face to face meeting target">                    
                    </div>
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly Outbound call target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_outbound_call_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_outbound_call_target" class="form-control floating-label input-lg" placeholder="Monthly Outbound call target">                    
                    </div>
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly social media post target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_social_media_post_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_social_media_post_target" class="form-control floating-label input-lg" placeholder="Monthly social media post target">                    
                    </div>                    
                                       
                </div>
        <!------------- start second box form ---------------->
                <div class="col-md-6">  
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly sms target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_sms_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_sms_target" class="form-control floating-label input-lg" placeholder="Monthly sms target">                    
                    </div>                    
                    <div class="form-group">
                        <label for="month" class="control-label">Monthly email target <span class="text-warning">(<b><?php echo ($targetData)? $targetData->monthly_email_target:''; ?></b>)</span></label>
                        <input type="type" name="monthly_email_target" class="form-control floating-label input-lg" placeholder="Monthly email target">                    
                    </div> 
                <input required type="hidden" name="month" value="<?php echo ($targetData)? $targetData->month:''; ?>" class="form-control meterialYearMonth floating-label input-lg" placeholder="YYYY-MM">                    
                    
                <div class="form-group ">
                    <label class="control-label">Comments</label>
                    <textarea name="comments" class="form-control floating-label"></textarea>                    
                </div>
                  <button type="submit" class="btn btn-primary pull-right">Submit Target</button>

                </div>
             </form> 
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

<script type="text/javascript">
    $("#cat_id").change(function(){
        var catId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxAccountType/'); ?>"+catId).then(function(res){      
             var obj = res.data;
             var data = `<option value="0">-- Select Account type --</option>`;
             obj.forEach(function(val,ind){
                data += `<option  value="${val.id}"> ${val.type_name} </option>`;
             })
            $("#type_id").html(data);
            $("#loadingpage").hide();
        });
    });

    $("#type_id").change(function(){
        var typeId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxAccountName/'); ?>"+typeId).then(function(res){
            var obj = res.data;
             var dat = `<option value="0">-- Select Account Name --</option>`;
             obj.forEach(function(val,ind){
                dat += `<option value="${val.id}"> ${val.accountName} </option>`;
             })
            $("#name_id").html(dat);
            $("#loadingpage").hide();
        });
    });

    $("#name_id").change(function(){
        var typeId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxAccountChart/'); ?>"+typeId).then(function(res){
            var obj = res.data;
             var dat = `<option value="0">-- Select Account Name --</option>`;
             obj.forEach(function(val,ind){
                dat += `<option value="${val.id}"> ${val.remarks} </option>`;
             })
            $("#chart_id").html(dat);
            $("#loadingpage").hide();
        });
    });
    
</script>
</div>
