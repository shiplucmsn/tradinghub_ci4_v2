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
                    <li><a href="<?php echo base_url('AccountController/accountName');?>"><img src="<?php echo base_url('assets/icons/guest-male.png'); ?>" width="24"> Account Name <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li><a href="<?php echo base_url('AccountController/accountType');?>"><img src="<?php echo base_url('assets/icons/type.png'); ?>" width="24"> Account Type <span class="label label-info pull-right" id="inbox"></span></a></li>
                    <li><a href="<?php echo base_url('AccountController/accountCategory');?>"><img src="<?php echo base_url('assets/icons/categorize.png'); ?>" width="24"> Category <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li><a href="<?php echo base_url('AccountController/chequeNumber');?>"><img src="<?php echo base_url('assets/icons/bounced-check.png'); ?>" width="24"> B. cheque <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li class="active"><a href="<?php echo base_url('AccountController/bankName');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank <span class="label label-info pull-right" id="sent"></span></a></li> 
                </ul>
               
            </div>
        </div>
    </div>
</div>

<div class="box">
    <div class="box-body"><br/>
        <div class="row">
        <div class="col-md-11">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title control-label">
                  <a class="btn btn-info btn-sm" href="<?php echo base_url('AccountController/bankName'); ?>"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>                   
                   Create Bank name <small><i> Create  Bank name form here.</i></small>             
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-8">
            
                        <form role="form" method="post" enctype="multipart/form-data">
                     
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Bank Name <span class="text-danger">*</span>
                         </label>                      
                              <input type="hidden" class="form-control" id="bank_id" name="bank_id" value="<?php echo ($bankdata)? $bankdata->id: ''; ?>">                        
                              <input required type="text" class="form-control input-lg" id="bank_name" name="bank_name" value="<?php echo ($bankdata)? $bankdata->bank_name: ''; ?>">                        
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Account Number <span class="text-danger">*</span>
                         </label> 
                              <input required type="number" class="form-control input-lg" id="account_number" name="account_number" value="<?php echo ($bankdata)? $bankdata->account_number: ''; ?>">                        
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                        Type of bank account <span class="text-danger">*</span>
                        </label>    
                          <select required class="form-control  input-lg" name="type_of_bank">
                          <option value="0">-- Select Type of bank account --</option>
                             <?php if($bankdata){ ?>
                                <option <?php echo ($bankdata->type_of_bank == 'Current Account')? 'selected' : ''; ?> value="Current Account"> Current Account </option>
                                <option <?php echo ($bankdata->type_of_bank == 'Salary Account')? 'selected ': ''; ?> value="Salary Account"> Salary Account </option>
                                <option <?php echo ($bankdata->type_of_bank == 'Student Account')? 'selected' : ''; ?> value="Student Account"> Student Account </option>
                                <option <?php echo ($bankdata->type_of_bank == 'Foreign Currency Account')? 'selected' : ''; ?> value="Foreign Currency Account"> Foreign Currency Account </option>
                                <option <?php echo ($bankdata->type_of_bank == 'Savings Account')? 'selected' : ''; ?> value="Savings Account"> Savings Account </option>
                             <?php }else{ ?>
                                <option value="Current Account"> Current Account </option>
                                <option value="Salary Account"> Salary Account </option>
                                <option value="Student Account"> Student Account </option>
                                <option value="Foreign Currency Account"> Foreign Currency Account </option>
                                <option value="Savings Account"> Savings Account </option>
                             <?php } ?>
                            </select>                                       
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                          Branch Name <span class="text-danger">*</span>
                         </label> 
                              <input required type="text" class="form-control input-lg" id="branch_name" name="branch_name" value="<?php echo ($bankdata)? $bankdata->branch_name: ''; ?>">                        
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
