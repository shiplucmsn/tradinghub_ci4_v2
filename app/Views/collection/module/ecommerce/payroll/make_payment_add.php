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
 <div class="col-sm-8" style="border-right:1px solid #79554826;">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-body">
             <form role="form" method="post">  
                <!-------------- start searching --------------->
           
        <!-------------- end searching --------------->
           
                <input type="hidden" name="gross_salary" class="form-control" id="gross_salary" value="<?php echo $employeeData->gross_salary; ?>">               
                 <!-- TAX -->
                 <?php 
                  $tValue = (($gSalary * $tax)/100);
                 ?>                   
                    <input type="hidden" name="tax_value" class="form-control" id="tax_value" value="<?php echo $employeeData->tax_value; ?>">
                
                   <?php
                  $gTvalue = ($gSalary - $tValue);
                   $pValue = (($gTvalue * $pFund)/100); 
                   ?>                    
                    <input type="hidden" name="provident_fund" class="form-control" id="provident_fund" value="<?php echo $pValue; ?>">             
                 <?php 
                 $gTPValue = ($gTvalue - $pValue);
                 $saContri = (($gTPValue * $cpFund)/100);
                 ?>                   
                    <input type="hidden" name="sales_contri_pro_fund" class="form-control" id="sales_contri_pro_fund" value="<?php echo $saContri; ?>">
                    <?php 
                   // $comValue = (($gSalary * $commission)/100);
                    $comValue = 0;
                    ?>
                    <input type="hidden" name="commission" class="form-control" id="commission" value="<?php echo $comValue; ?>">        
                    <input type="hidden" name="allowance" class="form-control" id="allowance" value="<?php echo $allowance; ?>">                
                    <input type="hidden" name="deduction" class="form-control" id="deduction" value="<?php echo $deductions; ?>">
               
                <div class="form-group">
                    <?php 
                        $gSalary;
                        $tValue;
                        $pValue;
                        $saContri;
                        $comValue;
                        $allowance;
                        $deductions;
                        $netSalary = (((((($gSalary - $tValue)-$pValue)-$saContri)+$comValue)+$allowance)-$deductions);
                    ?>                   
                    <input type="hidden" name="net_salary" class="form-control" id="net_salary" value="<?php echo $netSalary; ?>">
                </div>

        <!------------- start first box form ---------------->
                <div class="col-md-6">
                    <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Category Name <span class="text-danger">*</span>
                        </label>    
                          <select required class="form-control  input-lg"  name="cat_id" id="cat_id">
                          <option value="0">-- Select Category Name --</option>
                            <?php                              
                               foreach($categorydata as $value){
                                   if($catid == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->cat_name; ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->cat_name; ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>
                       
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Account Type <span class="text-danger">*</span>
                        </label>    
                        <select required class="form-control input-lg"  name="type_id" id="type_id">
                            <option value="">-- Select Account type --</option>
                            <?php                              
                               foreach($typedata as $value){
                                   if($type_id == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->type_name; ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->type_name; ?> </option>
                               <?php }} ?>
                            </select>                                      
                        </div>
                    
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Select Account Name <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control input-lg" required name="name_id" id="name_id">
                          <option value="">-- Select Account Name --</option>
                            <?php                              
                               foreach($namedata as $value){
                                   if($name_id == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->accountName; ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->accountName; ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>

                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Select Chart Of Account <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control input-lg" required name="chart_id" id="chart_id">
                          <option value="">-- Chart Of Account --</option>
                            <?php                              
                               foreach($chartdataCat as $value){
                                   if($chartId == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->remarks; ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->remarks; ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>
                        <div class="form-group ">
                            <label for="month" class="control-label">Month <span class="text-danger">*</span></label>
                            <input required type="type" onchange="monthOnchange(this.value)" name="pay_month" class="form-control meterialYearMonth floating-label input-lg" placeholder="YYYY-MM">                    
                        </div>
                        <script>
                            function monthOnchange(value){
                                    var grossV = $("#grossValue").html();
                                    var netV = $("#netValue").html();
                                    $("#loadingpage").show();
                                    axios.post("<?php echo base_url("Payroll/ajaxCommission/"); ?>"+value+'/'+<?php echo $uri; ?>).then(function(res){                                   
                                        var obj = res.data;
                                        percent = parseInt(obj.percentice);
                                         grossValue = parseInt(grossV);
                                         netValue = parseInt(netV);
                                        comValue = ((grossValue * percent)/100);
                                       
                                        netValue = (comValue+netValue);
                                       // console.log(obj);
                                        // var dat = `<option value="0">-- Select Account Name --</option>`;
                                        // obj.forEach(function(val,ind){
                                        //     dat += `<option value="${val.id}"> ${val.remarks} </option>`;
                                        // })
                                        $("#commissionPercent").html(' ('+percent+'%) ');
                                        $("#commissionValue").html(comValue);
                                        $("#netValue").html(netValue);
                                        $("#commission").val(comValue);
                                        $("#loadingpage").hide();
                                    });
                            }
                        </script>
                </div>
        <!------------- start second box form ---------------->
                <div class="col-md-6">
                 
                 <div class="form-group">
                    <label for="name" class="control-label">Amount </label>                            
                    <input type="number" readonly  name="amount" class="form-control floating-label input-lg" placeholder="Amount" id="payment_amount" value="<?php echo $netSalary; ?>">
                </div>
                <div class="form-group">
                    <label for="name" class="control-label">Paid <span class="text-danger">*</span></label>                            
                    <input type="number" name="paidAmount" required class="form-control floating-label input-lg" placeholder="Paid Amount" value="Paid Amount">
                </div>

                <!-- <div class="form-group ">
                    <label for="payment_amount">Payment Amount <span class="text-danger">*</span></label>                            
                     <input type="text" required name="payment_amount" class="form-control" id="payment_amount" value="<?php echo $netSalary; ?>">
                  
                </div> -->

                <div class="form-group ">
                    <label class="control-label">Payment Method <span class="text-danger">*</span></label>
                    <select name="payment_method" id="payment_method" class="form-control input-lg" requred>                   
                    <option value="Cash">Cash</option>
                    <option value="Cheque">Cheque</option>
                    </select>
                    <span class="text-red">
                 </span>
                </div>
                <div class="form-group ">
                    <label class="control-label">Comments</label>
                    <input type="text" name="comments" class="form-control floating-label input-lg" id="comments">
                </div>
                  <button type="submit" class="btn btn-primary pull-right">Add Payment</button>

                </div>
             </form> 
            </div><!-- /.box-body -->           
            </div><!-- /. box -->
        </div>
    </div>



    <div class="col-sm-4">
    <div class="box" style="margin-bottom:40px">              
        <!-- form start -->
        <div class="box-body">
           

                  <table class="table table-condensed">
                <thead>
                    <tr>
                        <th class="control-label">#</th> 
                        <th class="control-label">#</th> 
                    </tr>
                </thead>
                <tbody class="control-label">
                    <tr>
                        <th>Gross Salary</th>
                        <td><span id = "grossValue"><?php echo $employeeData->gross_salary; ?></span></th>
                    </tr>
                    <tr>
                        <th><?php echo $income_tax_name; ?> (<?php echo $tax; ?>%)</th>
                        <td><?php echo $employeeData->tax_value; ?></th>
                    </tr>
                    <tr>
                        <th>Provident Fund (<?php echo $pFund; ?>%)</th>
                        <td><?php echo $pValue; ?></th>
                    </tr>
                    <tr>
                        <th>Sales contributation (Provident Fund) (<?php echo $cpFund; ?>%)</th>
                        <td><?php echo $saContri; ?></th>
                    </tr>
                    <tr>
                        <th>Commission  <?php echo ($commission==1)? ' <span class="glyphicon glyphicon-ok text-success" aria-hidden="true"></span> (Yes)': ' <span class="glyphicon glyphicon-remove text-danger" aria-hidden="true"></span> (No)'; ?><span id ="commissionPercent"></span></th>
                        <td><span id="commissionValue">0</span></th>
                    </tr>
                    <tr>
                        <th>Allowance</th>
                        <td><?php echo $allowance; ?></th>
                    </tr>
                    <tr>
                        <th>Deduction</th>
                        <td><?php echo $deductions; ?></th>
                    </tr>
                    <tr>
                        <th>Net Salary</th>
                        <td><span id ="netValue"><?php echo $netSalary; ?></span></th>
                    </tr>
                   
              </tbody>
             </table>
           
        </div>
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
