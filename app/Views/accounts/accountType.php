<link href="<?php
$db = \Config\Database::connect(); echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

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
</script>
<br/>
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
                    <li class="active"><a href="<?php echo base_url('AccountController/accountType');?>"><img src="<?php echo base_url('assets/icons/type.png'); ?>" width="24"> Account Type <span class="label label-info pull-right" id="inbox"></span></a></li>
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
                    
        <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title control-label">
                  Account Type <small><i> All of the Account Type shows here.</i></small>                  
                  <a href="<?php echo base_url("AccountController/accountTypeCreate"); ?>" type="button" class="btn btn-primary pull-right"> <img src="<?php echo base_url('assets/icons/create-new.png'); ?>" width="22"> Create Account Type</a>                
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 <!-------------- start searching --------------->
                        <?php 
                        $catid = $this->input->get('catId');
                        $search = $this->input->get('search');
                        ?>
                        <form method="get">
                        <div class="col-md-12" style="padding: 0;">
                            <div class="col-md-3"></div>
                            <div class="col-md-5 row">
                                <input type="text" class="form-control input-lg" value="<?php echo $search; ?>" placeholder="SEARCH FORM HERE" value="" name="search">
                            </div> 
                            <div class="col-md-3">
                            <select class="form-control input-lg"  name="catId">
                                    <option value="">-- Select Category --</option> 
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
                            
                            <div class="col-md-1 row">
                                <input type="submit" class="btn btn-info btn-lg" value="Search">
                            </div>
                        </div>
                        </form>
                    <!-------------- end searching --------------->
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
				<div class="bs-example" data-example-id="condensed-table">
					<table class="table table-condensed">
					<thead class="control-label">
						<tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Code Number</th>
                            <th>Account Type</th>
                            <th>Actions</th>
						</tr>
					</thead>
					<tbody>
                    
                    <?php 
                    $uri = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                    $i = 1;
                    foreach($typedata as $value){ 
                    $catname = $db->query("SELECT cat_name FROM account_category WHERE id = {$value->cat_id}")->getFirstRow();
		           
                        ?>
						<tr>
						<th scope="row"><?php echo $i+$uri; ?></th>
						<td><?php echo $value->cat_name; ?></td>
						<td><?php echo $value->code_number; ?></td>
						<td><?php echo $value->type_name; ?></td>
						<td>
                            <a href="<?php echo base_url("AccountController/accountTypeCreate/").$value->id; ?>" class="btn btn-info btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Edit"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                            <a href="#" onclick="ajaxDelete(<?php echo $value->id; ?>,'account_type','id',0);" class="btn btn-danger btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Delete"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
                        </td>
						</tr>
                    <?php 
                $i++;
                } ?>	

												
					</tbody>
					</table>
                    <p><?php echo $links; ?></p>
				</div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
        </div>
    </div>
</div>

<script type="text/javascript">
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
