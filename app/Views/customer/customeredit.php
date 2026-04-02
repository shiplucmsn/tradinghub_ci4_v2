<br>
<?php 
//  echo "<pre>";
//  print_r($customereditData);
?>
<div class="row" style="width:100%; background:#FFF;  z-index:1; position:relative; float:left">
	<div class="container">
		<div class="row">
			<div class="col-md-12 customerreg ">
				<form action="<?php echo base_url('Customer/customerupdate')?>" method="post"
					enctype="multipart/form-data">
					<div class="col-sm-10 col-sm-offset-1 ">
						<div class="panel panel-default">
							<div class="panel-body">
								<div class="col-sm-6">
								 
									<div class="form-group">
										<label for="name">Name <span style="color:red">*</span></label>
										<input required="" type="text" class="form-control" id="name" name="fname" value="<?php echo $customereditData->customername;?>"
											placeholder="Name">
									</div>
									<div class="form-group">
										<label for="name">Email  <span style="color:red">*</span></label>
										<input type="email" required class="form-control" id="email" name="email" value="<?php echo $customereditData->customeremail;?>"
											placeholder="email">
									</div>
									<div class="form-group">
										<label for="name">Mobile <span style="color:red">*</span> </label>
										<input required="" type="number" class="form-control" id="mobile" name="mobile" value="<?php echo $customereditData->customermobile;?>"
											placeholder="mobile">
									</div>
									<div class="form-group">
										<label for="name">Post Code </label>
										<input type="text" class="form-control" id="postcode" name="postcode" value="<?php echo $customereditData->zip;?>"
											placeholder="postcode">
									</div>
									<div class="form-group">
										<label for="name">Address </label>
										<textarea class="form-control" id="address" placeholder="Address" 
											name="address"> <?php echo $customereditData->customeraddress;?></textarea>
									</div>
									
								
									 
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label for="name">Last Name <span style="color:red">*</span></label>
										<input required="" type="text" class="form-control" id="lname" name="lname" value="<?php echo $customereditData->lname;?>"
											placeholder="Last Name">
									</div>
									<div class="form-group">
										<label for="name">Password <span style="color:red">*</span> </label>
										<input required type="text" class="form-control" id="password" value="<?php echo $customereditData->passwordhint;?>"
											name="password" placeholder="Password">
									</div>
								 
									<div class="form-group">
								 	<label for="sel1">Country</label>
									<select class="form-control" id="countryall" name="country">
										 <?php 
										  foreach($allcountry as $value){
										 ?>
											<option value="<?php echo $value->location_id;?>" <?php if($value->location_id == $customereditData->country){echo("selected");}?>> <?php echo $value->name; ?></option>	
										<?php } ?>									 
									</select>
 								</div>
								
								 <div class="form-group">
 									<label for="name">City </label>
									 <select class="form-control" id="cityshow" name="city"> 
										 <?php 
										 
										  foreach($allcountry as $value){
										 ?>
											<option value="<?php echo $value->location_id;?>" <?php if($value->location_id === $customereditData->city){echo("selected");}?>> <?php echo $value->name; ?></option>	
										<?php } ?>
									 
									</select>
 								</div>
									
									
									<input type="hidden" class="form-control" id="company" name="customerid" value="<?php echo $customereditData->id;?>"
											placeholder="Company">
									<div class="pull-right">
										<button name="savedata" type="submit" class="btn btn-success" value="Save"><i
												class="fa fa-save"></i> Update</button>
									</div>
								</div>
							</div>

						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<script>
	$(document).ready(function () {
		$("#countryall").change(function () { 
			var selectedVal = $("#countryall option:selected").val();                     
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('Registration/Getcity/'); ?>"+ selectedVal,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success : function(data){ 
				var html = '<option value="">All</option>'; 
				for(var i=0; i<data.length; i++){
					html +='<option value="'+data[i].location_id+'">'+data[i].name+'</option>';
				}
				$('#cityshow').html(html);
				}
			});

		});
	});
</script>

