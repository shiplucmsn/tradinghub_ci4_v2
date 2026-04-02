<?php
	if($cld_businessesUpdate->getNumRows()>0){
		foreach($cld_businessesUpdate->getResult() as $value); 
			$id=$value->id;
			$b_cat_id=$value->b_cat_id;
			$b_s_cat_id=$value->b_s_cat_id;
			$abn=$value->abn;
			$acn=$value->acn; 	
			$cname=$value->cname; 
			$buildingname=$value->buildingname; 
			$labelunit=$value->labelunit; 
			$streetnumber=$value->streetnumber; 
			$streetname=$value->streetname;
			$businesssuberb=$value->businesssuberb; 
			$state=$value->state; 
			$postcode=$value->postcode; 
			$cmobile=$value->cmobile; 
			$cemail=$value->cemail; 
			$cwebsite=$value->cwebsite; 
			$clongdetails=$value->clongdetails; 
			$cshortdetails=$value->cshortdetails; 
			$cmap=$value->cmap; 
		 	$cthumbnail=$value->cthumbnail; 
			$cbackgroundimage=$value->cbackgroundimage; 
			$termsandcondtion=$value->termsandcondtion; 
			$authorise=$value->authorise; 
			
			$startingday=$value->startingday; 
			$closingday=$value->closingday; 
			$startingtime=$value->startingtime; 
			$closingtime=$value->closingtime; 

			$username=$value->username;
			$paswords=$value->pass_hints;
			   
			
	}else{
		$closingtime='';
		$startingtime='';
		$closingday='';
		$startingday='';
		$id='';
		$abn='';
		$acn=''; 
		$cname=''; 
		$buildingname=''; 
		$labelunit=''; 
		$streetnumber=''; 
		$streetname=''; 
		$businesssuberb=''; 
		$state=''; 
		$postcode=''; 
		$cmobile=''; 
		$cemail='';
		$cwebsite='';
		$clongdetails=''; 
		$cshortdetails=''; 
		$cmap=''; 
		$cthumbnail=''; 
		$cbackgroundimage=''; 
		$termsandcondtion=''; 
		$authorise='';  
		$b_cat_id='';
		$b_s_cat_id='';

		$username='';
		$paswords='';

			
		
 
	}
?>
<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
<div class="col-md-12">

	<div class="row">
		<div class="form-group col-sm-6"></div>
<<<<<<< HEAD
=======

>>>>>>> 917fe10ab3f647c2f2a85caf06e1b3e0d8e87e37
		<div class="form-group col-sm-6">
			<a href="<?php echo base_url('Employee/companylist/');?>" class="btn btn-success pull-right	"
				style="background-color:#3D9EA0"> Company List </a>
		</div>
	</div>

	<script>
		function checkABN() {
			var checkABN = $('#abn').val();
			console.log(checkABN);
			$("#username").val(checkABN);
			
			if (checkABN != '') {
				$.ajax({
					url: '<?php echo base_url('Employee/checkABN');?>',
					type: 'post',
					data: {
						checkABN: checkABN
					},
					success: function (data) {
						//  console.log(data);
						if (data > 0) {
							$("#abn_response").html(
								"<span class='not-exists'>* ABN Already Exits</span>");
							$("#abn_response").show();
						} else {
							$("#abn_response").hide();
						}
					}
				});
			}

	}
	
	</script>
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="abn">ABN <span class="text-danger">*</span></label>
			<input required type="number" onkeyup="checkABN();" id="abn" class="form-control" value="<?php echo $abn;?>" name="abn"
				placeholder="Enter ABN : 65874569" autocomplete="off">
				<div id="abn_response" style="color:red;"></div>
		</div>
		<div class="col-sm-1" style="margin-top: 37px;">
			<span>OR</span>
		</div>
		<div class="form-group col-sm-5">
			<label class="control-label" for="acn">ACN </label>
			<input type="number" class="form-control" value="<?php echo $acn;?>" id="acn" name="acn"
				placeholder=" Enter  ACN :2547864" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-4">
			<label class="control-label" for="cname">Company Name <span class="text-danger">*</span>
			</label>
			<input type="text" required class="form-control" value="<?php echo $cname;?>" name="cname"
				placeholder="Enter Company Name" autocomplete="off">
		</div>
		<?php 
			function generateCode($limit){
			$code = '';
			for($i = 0; $i < $limit; $i++) { $code .= mt_rand(0, 9); }
			return $code;
			}
				
		?>
		<div class="form-group col-sm-4">
			<label class="control-label" for="username">Username <span class="text-danger">*</span>
			</label>
			<input type="text" required class="form-control"
				value="<?php if($username){ echo $username;}  ?>" id="username"
				name="username" placeholder="ABN" autocomplete="off">
		</div>


		<div class="form-group col-sm-4">
			<label class="control-label" for="cname">Pasword <span class="text-danger">*</span>
			</label>
			<input type="text" required class="form-control"
				value="<?php if($paswords){ echo $paswords;}else{echo generateCode(7);}  ?>" id="pasword"
				name="password" placeholder="Enter Business Name" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-8">
			<label class="control-label" for="buildingname">Building Name</label>
			<input type="text" class="form-control" value="<?php echo $buildingname;?>" name="buildingname"
				placeholder="Enter Building Name" autocomplete="off">
		</div>
		<div class="form-group col-sm-4">
			<label class="control-label" for="labelunit">Label / Unit</label>
			<input type="text" class="form-control" value="<?php echo $labelunit;?>" name="labelunit"
				placeholder=" Enter Label / Unit" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-4">
			<label class="control-label" for="streetnumber">Street Number</label>
			<input type="number" class="form-control" value="<?php echo $streetnumber;?>" name="streetnumber"
				placeholder="Enter Street Number" autocomplete="off">
		</div>
		<div class="form-group col-sm-8">
			<label class="control-label" for="streetname">Street Name</label>
			<input type="text" class="form-control" value="<?php echo $streetname;?>" name="streetname"
				placeholder=" Enter Street Name" autocomplete="off">
		</div>
	</div>

	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="businesssuberb">Business Suburbs </label>
			<input type="text" class="form-control" value="<?php echo $businesssuberb;?>" name="businesssuberb"
				placeholder="Enter Business Suburb" autocomplete="off">
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label ">State </label>
			<select class="form-control" name="state">
				<option value="New South Wales" <?php if($state=='New South Wales'){echo "selected";}?>>New South Wales
				</option>
				<option value="Queensland" <?php if($state=='Queensland'){echo "selected";}?>>Queensland</option>
				<option value="South Australia" <?php if($state=='South Australia'){echo "selected";}?>>South Australia
				</option>
				<option value="Tasmania" <?php if($state=='Tasmania'){echo "selected";}?>>Tasmania</option>
				<option value="Victoria" <?php if($state=='Victoria'){echo "selected";}?>>Victoria</option>
				<option value="Western Australia" <?php if($state=='Western Australia'){echo "selected";}?>>Western
					Australia</option>
				<option value="Australian Capital Territory"
					<?php if($state=='Australian Capital Territory'){echo "selected";}?>>Australian Capital Territory
				</option>
				<option value="Northern Territory" <?php if($state=='Northern Territory'){echo "selected";}?>>Northern
					Territory</option>
			</select>
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label" for="postcode">Post Code</label>
			<input type="number" class="form-control" value="<?php echo $postcode;?>" name="postcode"
				placeholder=" Enter Post Code" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="cmobile">Mobile <span class="text-danger">*</span></label>
			<input type="number" required class="form-control" value="<?php echo $cmobile;?>" name="cmobile"
				placeholder="Enter Company Mobile" autocomplete="off">
		</div>
		<div class="form-group col-sm-6">
			<label class="control-label" for="cemail">E-mail
			</label>
			<input type="email" class="form-control" value="<?php echo $cemail;?>" name="cemail"
				placeholder=" Enter Company E-mail" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-3">
			<label for="exampleFormControlSelect1">Starting Day</label>
			<select name="startingday" class="form-control" id="exampleFormControlSelect1">
				<option <?php if($startingday=='Saturday'){echo "selected";}?>>Saturday</option>
				<option <?php if($startingday=='Sunday'){echo "selected";}?>>Sunday</option>
				<option <?php if($startingday=='Monday'){echo "selected";}else{ echo "selected";}?>>Monday</option>
				<option <?php if($startingday=='Twesday'){echo "selected";}?>>Twesday</option>
				<option <?php if($startingday=='Wednesday'){echo "selected";}?>>Wednesday</option>
				<option <?php if($startingday=='Thursday'){echo "selected";}?>>Thursday</option>
				<option <?php if($startingday=='Friday'){echo "selected";}?>>Friday</option>
			</select>
		</div>
		<div class="form-group col-sm-3">
			<label for="exampleFormControlSelect1">Closing Day</label>
			<select name="closingday" class="form-control" id="exampleFormControlSelect1">
				<option <?php if($closingday=='Saturday'){echo "selected";}?>>Saturday</option>
				<option <?php if($closingday=='Sunday'){echo "selected";}?>>Sunday</option>
				<option <?php if($closingday=='Monday'){echo "selected";}?>>Monday</option>
				<option <?php if($closingday=='Twesday'){echo "selected";}?>>Twesday</option>
				<option <?php if($closingday=='Wednesday'){echo "selected";}?>>Wednesday</option>
				<option <?php if($closingday=='Thursday'){echo "selected";}?>>Thursday</option>
				<option <?php if($closingday=='Friday'){echo "selected";}else{ echo "selected";}?>>Friday</option>
			</select>
		</div>

		<div class="form-group col-sm-3">
			<label class="control-label" for="cbackgroundimage">Starting Time</label>
			<div class='input-group date' id='datetimepicker3' style="color:#111">
				<input type='text' name="startingtime"
					value="<?php if($startingtime){ echo $startingtime;}else{echo '9:00 AM';}?>" class="form-control" />
				<span class="input-group-addon">
					<span class="glyphicon glyphicon-time"></span>
				</span>
			</div>
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label" for="cbackgroundimage">Closing Time</label>
			<div class='input-group date' id='datetimepicker34' style="color:#111">
				<input type='text' name="closingtime"
					value="<?php if($closingtime){ echo $closingtime;}else{echo '5:00 PM';}?>" class="form-control" />
				<span class="input-group-addon">
					<span class="glyphicon glyphicon-time"></span>
				</span>
			</div>
		</div>
	</div> 
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="cshortdetails">Title</label>
			<textarea class="form-control" id="cshortdetails editor" name="cshortdetails"
				placeholder=" Enter Company Title " autocomplete="off"><?php echo $cshortdetails; ?></textarea>
		</div>
		<div class="form-group col-sm-6">
			<label class="control-label" for="clongdetails">About</label>
			<textarea class="form-control" id="clongdetails" name="clongdetails" placeholder="Enter About"
				autocomplete="off"><?php echo $clongdetails; ?></textarea>
		</div>

	</div>

	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="cmap">Map</label>
			 
				<textarea class="form-control " id="cmap" name="cmap"  placeholder="Enter map"
				autocomplete="off"><?php echo $cmap; ?></textarea>
		</div>

		<div class="form-group col-sm-6">
			<label class="control-label" for="cwebsite">Website</label>
			<input type="text" class="form-control" value="<?php echo $cwebsite;?>" id="cwebsite" name="cwebsite"
				placeholder="Enter Company Map" multiple autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="cbackgroundimage">Background Image</label>
			<input type="file" class="form-control" id="cbackgroundimage" name="cbackgroundimage"
				placeholder="Enter Company Background Image" autocomplete="off">
			<?php if($cbackgroundimage!=""){ ?>
			<img src="<?php echo base_url('uploads/images/business/'.$cbackgroundimage);?>"
				style="width:100px; height:50px" />
			<?php } ?>
		</div>
		<div class="form-group col-sm-6">
			<label class="control-label" for="cthumbnail">Thumbnail</label>
			<input type="file" class="form-control" value="<?php echo $cthumbnail;?>" id="cthumbnail" name="cthumbnail"
				placeholder="Enter Company Thumbnail" autocomplete="off">
			<?php if($cthumbnail!=""){ ?>
			<img src="<?php echo base_url('uploads/images/business/'.$cthumbnail);?>"
				style="width:100px; height:50px" />
			<?php } ?>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-6">
			<?php if(!empty($cmap)){ echo 	$cmap; }?>
			<style>
				iframe {
					height: 200px !important;
					width: 100% !important;
				}
			</style>
		</div> 
		<div class="col-sm-6">
			<input type="hidden" name="id" value="<?php echo $id; ?>">
			<input type="hidden" name="still_cthumbnail" value="<?php echo $cthumbnail; ?>">
			<input type="hidden" name="still_cbackgroundimage" value="<?php echo $cbackgroundimage; ?>">
			<?php if($id){?>
			<input type="submit" name="registration" class="btn btn-primary  btn-lg pull-right" value="Update">
			<?php }else{?>
			<input type="submit" name="registration" class="btn btn-success  btn-lg pull-right" value="Submit">
			<?php }?>
		</div>
	</div>
	<?php echo form_close();?>
</div>
 
	<style>
		.form-control {
			border-radius: 0;
			line-height: 30px;
			width: 100%;
			border-left: none;
			border-top: none;
			border-right: none;
			border-bottom: 1px solid #3d9ea0;
		}
	</style>

	<script type="text/javascript">
		// ********************************************************
		// *            getsubbusinesscategory                    *
		// ********************************************************
		function getsubbusinesscategory(id) {

			$.ajax({
				type: "POST",
				url: "<?php echo base_url('Employee/getsubbusinesscategory'); ?>/" + id,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					// console.log(data)
					var html = '';
					for (var i = 0; i < data.length; i++) {
						html += '<option value="' + data[i].id + '">' + data[i].sub_category_name + '</option>';
					}
					$('#subcatshow').html(html);
				}
			});
		}

		$(function () {
			$('#datetimepicker34').datetimepicker({
				format: 'LT'
			});
		});
		$(function () {
			$('#datetimepicker3').datetimepicker({
				format: 'LT'
			});
		});
	</script>
