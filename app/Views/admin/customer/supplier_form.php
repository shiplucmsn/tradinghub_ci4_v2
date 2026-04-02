<?php
if($supplierUpdate->getNumRows()>0){
	foreach($supplierUpdate->getResult() as $supplier);
			$supplierId=$supplier->user_id;
			$fname=$supplier->fname;
			$lname=$supplier->lname;
			$company=$supplier->company;
			$mobile=$supplier->mobile;
			$email=$supplier->email;
			$gender=$supplier->gender;
			$address=$supplier->address;
			$website=$supplier->website;			
			$photo=$supplier->photo;
	}else{
			$supplierId='';
			$fname= set_value('fname');
			$lname= set_value('lname');
			$company= set_value('company');
			$mobile=set_value('mobile');
			$email=set_value('email');
			$gender=set_value('gender');
			$address=set_value('address');
			$website=set_value('website');			
			$photo='';
	}
?>

<div class="right_col" role="main">
<div class="clearfix"></div>
<div class="row">
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_content">
			<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
			<div class="col-sm-10 col-sm-offset-1">
				<div class="col-sm-8">
					<fieldset id="account" style="margin-top:20px;">
						<legend style="font-size:18px; font-weight:bold">Added Supplier Information</legend>
						<div class="form-group required">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="text" class="form-control" value="<?php echo $fname;?>" required
									style="margin-bottom:5px;" id="firstname" placeholder="First Name"
									name="fname" required>
								<?php echo form_error('fname', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
							</div>
						</div>
						<div class="form-group required">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="text" class="form-control" required value="<?php echo $lname;?>"
									style="margin-bottom:5px;" id="lastname" placeholder="Last Name"
									name="lname" required>
								<?php echo form_error('lname', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
							</div>
						</div>
						<div class="form-group">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="text" class="form-control" value="<?php echo $company;?>"
									style="margin-bottom:5px;" id="company" placeholder="Company"
									name="company">
							</div>
						</div>								
						<div class="form-group required">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="email" class="form-control" required style="margin-bottom:5px;"
									value="<?php echo $email;?>" id="email" placeholder="E-Mail" name="email" requered>
								<?php echo form_error('email', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
							</div>
						</div>								
						<div class="form-group">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="text" class="form-control" value="<?php echo $mobile;?>"
									style="margin-bottom:5px;" id="mobile" placeholder="Mobile Number"
									name="mobile">
							</div>
						</div>
						<div class="form-group">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="text" class="form-control" value="<?php echo $website;?>"
									style="margin-bottom:5px;" id="website" placeholder="Website"
									name="website">
							</div>
						</div>								
						<div class="form-group">
							<div class="col-sm-11" style="padding:0; margin:0">
								<select name="gender" id="gender" class="form-control"
									style="margin-bottom:5px;">
									<option value="Male">Male</option>
									<option value="Female">Female</option>
								</select>
							</div>
						</div>
						<div class="form-group required">
							<div class="col-sm-11" style="padding:0; margin:0">
								<textarea class="form-control" style="margin-bottom:5px;" id="address"
									placeholder="Address" name="address"><?php echo $address;?></textarea>
							</div>
						</div>
						<div class="form-group required">
							<div class="col-sm-11" style="padding:0; margin:0">
								<input type="file" name="photo" class="form-control"
									style="margin-bottom:5px;" />
								<?php
									if($photo!=""){
										echo '<img src="'.base_url('uploads/images/supplier/'.$photo).'" style="width:100px; height:auto" />';
									}
								?>
							</div>
						</div>
					</fieldset>
				</div>
			</div>

			<div class="ln_solid"></div>
			<div class="form-group">
				<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-1">
					<input type="hidden" name="supplier_id" value="<?php echo $supplierId; ?>">
					<input type="hidden" name="stillimg" value="<?php echo $photo; ?>">
					<input type="submit" name="registration" class="btn btn-success" value="Added Supplier">
				</div>
			</div>
			<?php echo form_close();?>
		</div>
	</div>
</div>
</div>
