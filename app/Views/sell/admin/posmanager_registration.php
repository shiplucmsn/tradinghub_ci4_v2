<div>
	<?php

 if($PosmanagerUpdate->getNumRows()>0){
	foreach($PosmanagerUpdate->getResult() as $PosmanagerData);
	$posmanager_id=$PosmanagerData->id;
	$managerName=$PosmanagerData->managerName;
	$email=$PosmanagerData->email;
	$posmanager_mobile=$PosmanagerData->posmanager_mobile;
	$gender=$PosmanagerData->gender;
	$password=$PosmanagerData->pass_hints;
	
	  
 } 
 else{
	$posmanager_id='';
	$managerName=set_value('managerName');
	$email=set_value('email');
	$posmanager_mobile='';
	$gender='';
	$password=set_value('password');
 }
 ?>
<div class="row">
	<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
		<?php echo session()->getFlashdata('successMsg');?>
		<div class="col-md-6">
			<h1>POS Manager Registration</h1>
		</div>
		<div class="col-md-6">
			<a href="<?php echo base_url('posmanager/posmanager_list');?>" class="btn btn-success pull-right"
				style="margin-top: 30px;">POS Manager List</a>
		</div>
	</div>
	<!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
	<div class="col-lg-12 ">
		<div class="panel-body" style="border: 1px solid #93bf9369; border-radius: 10px;margin-bottom: 20px;">
			<?php echo form_open_multipart('');?>
			<div class="col-md-6">
				<div class="form-group">
					<label class="control-label" for="managerName">Name<span class="required">*</span> </label>
					<input type="text" name="managerName" id="managerName" required class="form-control"
						placeholder='Manager Name' value="<?php echo $managerName; ?>" onFocus="this.placeholder=''"
						onBlur="this.placeholder='Manager Name'">
					<?php echo form_error('managerName', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
				</div>

				<div class="form-group">
					<label class="control-label " for="posmanager_mobile">Mobile No.</label>
					<input type="text" name="posmanager_mobile" class="form-control" placeholder='Mobile No'
						value="<?php echo $posmanager_mobile; ?>" onFocus="this.placeholder=''"
						onBlur="this.placeholder='Mobile No'">
				</div>
				<div class="form-group">
					<label class="control-label">Password<span class="required">*</span>
					</label>
					<input type="password" name="password" class="form-control " placeholder='Password'
						onFocus="this.placeholder=''" onBlur="this.placeholder='Password'"
						value="<?php echo $password; ?>" required>
					<?php echo form_error('password', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label class="control-label" for="last-name">Email<span class="required">*</span>
					</label>
					<input type="email" name="email" required class="form-control" placeholder='Email'
						onFocus="this.placeholder=''" value="<?php echo $email; ?>"
						onBlur="this.placeholder='Email'">
					<?php echo form_error('email', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
				</div>
				<div class="form-group">
					<label class="control-label" for="first-name">Gender </label>
					<select name="gender" class="form-control" id="gender">
						<option value="male">Male</option>
						<option value="female">Female</option>
						<option value="common">Common</option>
					</select>
				</div>
				<div class="form-group">
					<label for="middle-name" class="control-label ">Confirm
						Password<span class="required">*</span></label>
					<input type="password" name="confirmpassword" required class="form-control"
						placeholder='Confirm Password' onFocus="this.placeholder=''"
						onBlur="this.placeholder='Confirm Password'" value="<?php echo $password; ?>">
					<?php echo form_error('confirmpassword', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
				</div>
			</div>
			<div class="col-md-12 ">
				<div class="form-group">
					<div class="col-md-12 col-xs-12">
						<input type="hidden" name="posmanager_id" value="<?php echo $posmanager_id; ?>">
						
						<input type="submit" name="registration" class="btn btn-success pull-right" value="Update Information">
					</div>
				</div>
				<?php echo form_close();?>
			</div>
		</div>
	</div>
</div>
<!-- /#page-wrapper -->
