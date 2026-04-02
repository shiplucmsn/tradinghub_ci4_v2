<?php
if($adminUpdate->getNumRows()>0){
	foreach($adminUpdate->getResult() as $adminData);
	$user_id=$adminData->id;
	$accountno=$adminData->accountno;
	$storename=$adminData->storename;
	$contactno=$adminData->contactno; 
	$email=$adminData->email;
	$password=$adminData->pass_hints;
		 
}
else{
	$user_id='';
	$storename='';
	$accountno='';
	$contactno=''; 
	$email= '';
	$password=''; 	 
}
?>
<style>
	.required {
		color: #f00;
	}

</style>
<script>
	function userAccess() {
		var userType = document.getElementById('userRoll').value;
		// alert(userType);
		if (userType == 'Precident' || userType == 'CEO' || userType == 'Country Manager') {
			document.getElementById('user_access').style.display = 'none';
		} else {
			document.getElementById('user_access').style.display = 'block';
		}
	}

</script>
<div class="right_col" role="main">
<div class="">
<div class="clearfix"></div>
<div class="row">
<div class="col-md-12 col-sm-12 col-xs-12">
<div class="x_panel">				 
<div class="x_content">
	<?php echo session()->getFlashdata('successMsg');?>
	<?php echo form_open_multipart('','class="form-horizontal form-label-left"');?>
	<div id="registration_form">
		<div class="col-md-6">
			<a>
				<h4 class="panel-title">Store Create</h4>
			</a>
			</div>
			<div class="col-md-6">
			<a href="<?php echo base_url('administration/store_list');?>">
				<h4 class="panel-title pull-right">Store List</h4>
			</a>
			</div>
		<div class="panel-group" id="accordion">
			<div class="panel panel-default">
				<div class="panel-heading">
						
				</div>
				<?php 
					function generateCode($limit){
					$code = '';
					for($i = 0; $i < $limit; $i++) { $code .= mt_rand(0, 9); }
					return $code;
					}
					
				?>
				<div id="collapseOne" class="panel-collapse collapse in">
					<div class="panel-body">
					<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12"
								for="first-name">Account No.<span class="required">*</span>
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<input type="text" name="accountno" required class="form-control col-md-7 col-xs-12"  
									value="<?php if($accountno){ echo $accountno;}else{echo generateCode(4);}  ?>" >
									
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12"
								for="first-name">Store Name
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<input type="text" name="storename" class="form-control col-md-7 col-xs-12"  
									value="<?php echo $storename; ?>" >
									
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12"
								for="first-name">Contact No.
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<input type="number" name="contactno" class="form-control col-md-7 col-xs-12" 
									value="<?php echo $contactno; ?>"  >
							</div>
						</div> 
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12"
								for="last-name">Email 
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<input type="email" name="email"  
									class="form-control col-md-7 col-xs-12"
									placeholder='example@gmail.com' onFocus="this.placeholder=''"
									value="<?php echo $email; ?>" >
									
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12">Password<span
									class="required">*</span>
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<input type="password" name="password" required
									class="form-control col-md-7 col-xs-12" placeholder='Password'
									onFocus="this.placeholder=''"
									onBlur="this.placeholder='Password'"
									value="<?php echo $password; ?>">
									
							</div>
						</div>										 
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="ln_solid"></div>
	<div class="form-group">
		<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
			<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
			<input type="reset" class="btn btn-primary" value="Reset">
			<input type="submit" name="registration" class="btn btn-success" value="Submit">
		</div>
	</div>
	<?php echo form_close();?>
</div>
</div>
</div>
</div>
</div>
