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
                    <li class="active"><a href="<?php echo base_url('AccountController/chequeNumber');?>"><img src="<?php echo base_url('assets/icons/bounced-check.png'); ?>" width="24"> B. cheque <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li><a href="<?php echo base_url('AccountController/bankName');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank <span class="label label-info pull-right" id="sent"></span></a></li> 
                </ul>
               
            </div>
        </div>
    </div>
</div>

<div class="box">
    <div class="box-body"><br/>
        <div class="row">
        <?php 
        $bankid = ($chequedata) ? $chequedata->bank_id: '';
        ?>
        <div class="col-md-11">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title control-label">
                  <a class="btn btn-info btn-sm" href="<?php echo base_url('AccountController/chequeNumber'); ?>"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>                   
                   Create Bank Cheque Number <small><i> Create  Bank Cheque Number form here.</i></small>             
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-8">            
                     <form role="form" method="post" enctype="multipart/form-data">                     
                     <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Bank Name, Account Number, Type of Bank, Branch Name<span class="text-danger">*</span>
                        </label>    
                            <select required class="form-control  input-lg"  name="bank_id">
                            <option value="">-- Choose Bank  --</option>
                            <?php                              
                                foreach($bankdata as $value){
                                    if($bankid == $value->id){
                                    ?>
                                    <option selected value="<?php echo $value->id ?>"> <?php echo $value->bank_name; ?> </option>
                                    <?php }else{ ?>
                                    <option value="<?php echo $value->id ?>"> <?php echo $value->bank_name; ?>, <?php echo $value->account_number; ?>, <?php echo $value->type_of_bank; ?>, <?php echo $value->branch_name; ?> </option>
                                <?php }} ?>
                            </select>                                       
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                            Cheque Number <span class="text-danger">*</span>
                         </label> 
                              <input type="hidden" class="form-control" id="cheque_id" name="cheque_id" value="<?php echo ($chequedata)? $chequedata->id: ''; ?>">                        
                              <input required type="text" class="form-control input-lg" id="cheque_number" name="cheque_number" value="<?php echo ($chequedata)? $chequedata->cheque_number: ''; ?>">                        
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
