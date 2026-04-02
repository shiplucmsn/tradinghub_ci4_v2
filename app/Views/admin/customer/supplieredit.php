 <script>
 	var states = '<?php echo base_url("CustomerController/getstates"); ?>/';
 </script>
 <div class="container">
	<div class="col-md-12">
		<a href="<?php echo base_url('CustomerController/suppliers')?>" class="btn btn-success"> <span class="glyphicon glyphicon-step-backward"></span> Back</a>
	</div>
    <h3 class="text-center">Update Supplier Registration</h3>
 	<div class="well">
		 <form action="<?php echo base_url('CustomerController/updateSupplier/'.$supplierdata['id']);?>" method="post" enctype="multipart/form-data">
			<div class="col-md-6">
				<div class="form-group">
					<label for="Date" class="control-lebel">Date</label>
					<input class="form-control input-sm" id="Date" name="date" type="text" value="<?php echo $supplierdata['date']?>" placeholder="Date">
				</div>
				<div class="form-group">
					<label for="compnayname">Company Name</label>
					<input class="form-control input-sm" id="compnayname" name="compnayname" value="<?php echo $supplierdata['compnayname']?>"   type="text"
						placeholder="CMSN GROUP">
				</div>
				<div class="form-group">
					<label for="country">Country</label>
					<select class="form-control" id="country" name="country" onchange="getstate(this.value)">
							<?php 
							foreach ($country as $key => $value) {
								$selected = "";
								$MyCountry = 21;
								if($key == $MyCountry)
								{
									$selected = ' selected="selected" ';
								}
								$countryname=$value->name;
								echo $id=$value->location_id;
							?>
						<option value="<?php echo $id;?>"  <?php echo $selected; ?> ><?php echo $countryname;?></option>
						<?php 	}	?>
					</select>
				</div>
				<div class="form-group">
					<label for="address_1" class="control-lebel">Address 1  </label>
					<textarea class="form-control" name="address_1" rows="1" id="address_1"><?php echo $supplierdata['address_1']?></textarea>
				</div>
				<div class="form-group">
					<label for="c_p_number">Phone Number</label>
					<input class="form-control input-sm" id="c_p_number" name="c_p_number"   value="<?php echo $supplierdata['c_p_number']?>"  type="number" placeholder="(880) 1728055183">
				</div>
				<div class="form-group">
					<label for="industry">Industry</label>
					<input class="form-control input-sm" id="industry"  name="industry"    type="text"   value="<?php echo $supplierdata['industry']?>" placeholder="IT Software">
				</div>
				<h4>Main Contact Information</h4>
				<div class="form-group">
					<label for="contact_Name">Contact Name <span style="color:red;">*</span></label>
					<input class="form-control input-sm" id="contact_Name" name="contact_Name"  value="<?php echo $supplierdata['contact_Name']?>" onkeyup="Contactnamevalidation()" type="text"
						placeholder="Md.Haidar Ali">
					<div id="contact_Name_response" style="color:red;"></div>
				</div>
				<div class="form-group">
					<label for="contact_email">Email  </label>
					<input class="form-control input-sm" id="contact_email"  name="contact_email" type="email" value="<?php echo $supplierdata['contact_email']?>"  
						placeholder="haidar@gmail.com">
					 
				</div>
				<div class="form-group">
					<label for="contact_number" class="control-lebel">Password </label>
					<input class="form-control  input-sm " id="password"  name="password" value="<?php echo $supplierdata['password_hints']?>"  type="text"
						placeholder="password">
					 
				</div>
				
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="time" class="control-lebel">Time</label>
					<input class="form-control  input-sm" id="time" name="time"  type="text" value="<?php echo $supplierdata['time']?>"  >
				</div>
				<div class="form-group">
					<label for="c_email" class="control-lebel">Company Email </label>
					<input class="form-control  input-sm" id="c_email" name="c_email" onkeyup="emailvalidation()" type="email" value="<?php echo $supplierdata['c_email']?>" 
						placeholder="haidar@cmsngroup.com">
					<div id="email_response" style="color:red;"></div>
				</div>
				<div class="form-group">
					<label for="stateshow">State</label>
					<select class="form-control"  name="states"  id="stateshow">
					<?php
						foreach($town as $key=>$value){
						$selected = "";
						$MyCountry = 2;
						if($key == $MyCountry)
						{
							$selected = ' selected="selected" ';
						}
						$countryname=$value->name;
						echo $id=$value->location_id;
						?>
						<option value="<?php echo $id;?>" <?php echo $selected; ?> ><?php echo $countryname;?></option>
						<?php } ?>
					
					</select>
				</div>
				<div class="form-group">
					<label for="address_2" class="control-lebel">Address 2</label>
					<textarea class="form-control" rows="1" name="address_2"  id="address_2"> <?php echo $supplierdata['address_2']?></textarea>
				</div>
				<div class="form-group">
					<label for="zip_code" class="control-lebel">Zip code</label>
					<input class="form-control  input-sm" id="zip_code" name="zip_code" value="<?php echo $supplierdata['zip_code']?>"  type="text" placeholder="1206">
				</div>
				<div class="form-group">
					<label for="serviceDescription" class="control-lebel">Products/Service
						Description
					</label>

					<textarea class="form-control"  name="serviceDescription" rows="2" id="serviceDescription"><?php echo $supplierdata['serviceDescription']?></textarea>
				</div>
				<div class="form-group">
					<label for="c_position" class="control-lebel">Company Position </label>
					<input class="form-control  input-sm " name="c_position" id="c_position" value="<?php echo $supplierdata['c_position']?>" type="text" placeholder="Sales Manager">

				</div>
				<div class="form-group">
					<label for="contact_number" class="control-lebel">Phone Number </label>
					<input class="form-control  input-sm "   name="contact_number" value="<?php echo $supplierdata['contact_number']?>"  id="contact_number" type="number"
						placeholder="(880) 1521495194">

				</div>
			</div>
			<button type="submit" class="btn btn-success pull-right" >Update</button>
		 </form>
		 <div class="clearfix"></div>
 	</div>
 </div>
 
