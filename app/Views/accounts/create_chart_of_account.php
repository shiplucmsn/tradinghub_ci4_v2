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
                    <li class="active"><a  href="<?php echo base_url('AccountController/chartOfAccount');?>"><img src="<?php echo base_url('assets/icons/positive-dynamic.png'); ?>" width="24"> Chart of Account <span class="label label-info pull-right" id="inbox"></span></a></li>                  
                    <li><a href="<?php echo base_url('AccountController/accountName');?>"><img src="<?php echo base_url('assets/icons/guest-male.png'); ?>" width="24"> Account Name <span class="label label-info pull-right" id="sent"></span></a></li> 
                    <li ><a href="<?php echo base_url('AccountController/accountType');?>"><img src="<?php echo base_url('assets/icons/type.png'); ?>" width="24"> Account Type <span class="label label-info pull-right" id="inbox"></span></a></li>
                    <li><a href="<?php echo base_url('AccountController/accountCategory');?>"><img src="<?php echo base_url('assets/icons/categorize.png'); ?>" width="24"> Category <span class="label label-info pull-right" id="sent"></span></a></li>
                    <li><a href="<?php echo base_url('AccountController/chequeNumber');?>"><img src="<?php echo base_url('assets/icons/bounced-check.png'); ?>" width="24"> B. cheque <span class="label label-info pull-right" id="sent"></span></a></li>  
                    <li><a href="<?php echo base_url('AccountController/bankName');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank <span class="label label-info pull-right" id="sent"></span></a></li> 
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
                     <a class="btn btn-info btn-sm " href="<?php echo base_url('AccountController/chartOfAccount'); ?>"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a> 
                     Create a Chart of Account<small><i> Create a Chart of Account form here.</i></small>            
					    </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                <div class="col-md-8">
                    <?php 
                      $catid = ($chartdata)? $chartdata->cat_id: 0;
                      $type_id = ($chartdata)? $chartdata->type_id: 0;
                      $name_id = ($chartdata)? $chartdata->name_id: 0;
                    ?>
                        <form role="form" method="post" enctype="multipart/form-data">
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Category Name <span class="text-danger">*</span>
                        </label>    
                          <select required class="form-control input-lg"  name="cat_id" id="cat_id">
                          <option value="0">-- Select Category Name --</option>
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
                        <select required class="form-control input-lg"  name="type_id" id="type_id">
                            <option value="">-- Select Account type --</option>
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
                                Select Account Name <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control input-lg" required name="name_id" id="name_id">
                          <option value="">-- Select Account Name --</option>
                            <?php                              
                               foreach($namedata as $value){
                                   if($name_id == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->accountName ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->accountName ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>
                        <div class="form-group">
                            <label for="name" class="control-label"> Date <span class="text-danger">*</span></label>
                            <input required type="hidden" class="form-control " id="acc_id" name="acc_id" value="<?php echo ($chartdata)? $chartdata->id: ''; ?>"> 
                            <input type="text" required name="appointDate" class="form-control floating-label meterialDate input-lg" placeholder="Date" value="<?php echo ($chartdata)? $chartdata->appointDate: ''; ?>">
                        </div>
                     
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Remarks <span class="text-danger">*</span>
                         </label>                      
                                <textarea class="form-control input-lg" name="remarks"><?php echo ($chartdata)? $chartdata->remarks: ''; ?></textarea>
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
    $('#all').click(function() {
        if(!$('.checkbox').is(':checked'))
            $('.checkbox').prop('checked', true)
        else
            $('.checkbox').prop('checked', false);
    });
    $('.fav').click(function () {
        var id = $(this).attr('value');
        $.ajax({
            type: 'POST',
            url: "http://localhost/limpid/conversation/fav_status",
            data: "id=" + id,
            dataType: "html",
            success: function(data) {
                window.location.href = data;
            }
        });
    });
    

    $('#refresh').click(function(){
        location.reload();
    });

</script>

    <script>
        $('#delete_submit').click(function() {
            var conversations = "";
            var result = [];
            $('input:checkbox.checkbox').each(function (index) {
                 conversations = (this.checked ? $(this).attr('id') : "");
                 result.push(conversations);

            });
            if (result.lenth!=0) {
                    $.ajax({
                    type: 'POST',
                    url: "http://localhost/limpid/conversation/delete_conversation",
                    data: "id=" + result,
                    dataType: "html",
                    success: function(data) {
                        location.reload();
                    }
                });
            }
        });
    </script>
    </div>

</div>
