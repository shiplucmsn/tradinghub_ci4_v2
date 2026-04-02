<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>

<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
			   data: "deleteId="+pid,
			   success: function() {
				  alert("Successfully Delete");
				  window.location.reload(true);
				},
				error: function() {
				  alert("There was an error. Try again please!");
			}
		 });
	}
	else{
	 return;
	}
	 
}
</script><br/>
<div class="right_col" role="main">
<div class="col-xs-12">
<div class="container">
    <div class="row">
        <div class="col-md-12"><br/>
            <div class="tab" role="tabpanel">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs" role="tablist">
                    <li><a  href="<?php echo base_url('AccountController/chartOfAccount');?>"><img src="<?php echo base_url('assets/icons/positive-dynamic.png'); ?>" width="24"> Chart of Account <span class="label label-info pull-right" id="inbox"></span></a></li>                    
                    <li class="active"><a href="<?php echo base_url('AccountController/accountName');?>"><img src="<?php echo base_url('assets/icons/guest-male.png'); ?>" width="24"> Account Name <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li><a href="<?php echo base_url('AccountController/accountType');?>"><img src="<?php echo base_url('assets/icons/type.png'); ?>" width="24"> Account Type <span class="label label-info pull-right" id="inbox"></span></a></li>
                    <li><a href="<?php echo base_url('AccountController/accountCategory');?>"><img src="<?php echo base_url('assets/icons/categorize.png'); ?>" width="24"> Category <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li><a href="<?php echo base_url('AccountController/chequeNumber');?>"><img src="<?php echo base_url('assets/icons/bounced-check.png'); ?>" width="24"> B. cheque <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li><a href="<?php echo base_url('AccountController/bankName');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank <span class="label label-info pull-right" id="sent"></span></a></li> 
                </ul>
               
            </div>
        </div>
    </div>
</div>
<?php 
if($namedata){
    $reportType = $namedata->reportType;
}else{
    $reportType = '';
}
?>
<div class="box">
    <div class="box-body"><br/>
        <div class="row">
                   
        <div class="col-md-11">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title control-label">
                  <a class="btn btn-info btn-sm" href="<?php echo base_url('AccountController/accountName'); ?>"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>                   
                   Create name <small><i> Create an Account name form here.</i></small>             
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-8">
                    <?php 
                      $catid = ($namedata)? $namedata->cat_id: 0;
                      $type_id = ($namedata)? $namedata->type_id: 0;
                    ?>
                        <form role="form" method="post" enctype="multipart/form-data">
                        
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Category Name <span class="text-danger">*</span>
                        </label>    
                            <select class="form-control input-lg" required name="cat_id" id="cat_id">
                            <option value="">-- Select Category Name --</option>
                            <?php                              
                               foreach($categorydata as $value){
                                   if($catid == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->cat_name ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->cat_name ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Account Type <span class="text-danger">*</span>
                        </label>    
                            <select class="form-control input-lg" required name="type_id" id="type_id">
                            <option value="">-- Select Account Type --</option>
                            <?php                              
                               foreach($typedata as $value){
                                   if($type_id == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->type_name ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->type_name ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Account Name <span class="text-danger">*</span>
                         </label>                      
                              <input type="hidden" class="form-control" id="acc_id" name="acc_id" value="<?php echo ($namedata)? $namedata->id: ''; ?>">                        
                                <input required type="text" class="form-control input-lg" id="accountName" name="accountName" value="<?php echo ($namedata)? $namedata->accountName: ''; ?>">                        
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Code Number 
                         </label>
                                <input type="text" placeholder="Code Number" class="form-control input-lg" id="code_number" name="code_number" value="<?php echo ($namedata)? $namedata->code_number: ''; ?>">                        
                        </div>
                         <?php                           
                            $explodeType =  explode(",",$reportType);
                        ?>
                        <div class="form-group">                        
                            <!-- <label for="namea" class="control-label"> Approve for Reports View  <span class="text-danger">*</span>
                            </label><br/> -->
                           
                            <?php 
                            if($explodeType){
                                $blanceSelect = "";
                                $profitSelect = "";
                                $generalSelect = "";
                                $trailSelect = "";
                                $activitySelect = "";
                                foreach($explodeType as $value){
                                    if($value == 1){
                                        $blanceSelect = "checked";
                                    }
                                    if($value == 2){
                                        $profitSelect = "checked";
                                    }
                                    if($value == 3){
                                        $generalSelect = "checked";
                                    }
                                    if($value == 4){
                                        $trailSelect = "checked";
                                    }
                                    if($value == 5){
                                        $activitySelect = "checked";
                                    }
                                }
                            }
                            ?>
                            <!-- <input type="checkbox" class="form-check-input" <?php //echo $blanceSelect; ?> name="reportType[]" value="1"> Blance Sheet <br>
                            <input type="checkbox" <?php //echo $profitSelect; ?> class="form-check-input" name="reportType[]" value="2"> Profit And Loss <br>
                            <input type="checkbox" <?php //echo $generalSelect; ?> class="form-check-input" name="reportType[]" value="3"> General Ledger <br>
                            <input type="checkbox" <?php //echo $trailSelect; ?> class="form-check-input" name="reportType[]" value="4"> Trail Balance <br>
                            <input type="checkbox" <?php //echo $activitySelect; ?> class="form-check-input" name="reportType[]" value="5"> Activity Statement <br>                                                              -->
                        </div>

                        <div class="form-group">
                                <input type="submit" class="btn btn-primary btn-lg" value="Create Account">                      
                        </div>
                        </form>
                    </div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
        </div>
    </div>
</div>

</div>

</div>
<script>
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
</script>
