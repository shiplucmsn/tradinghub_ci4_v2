<?php

	if($cld_businessesUpdate->getNumRows()>0)
	{
		foreach($cld_businessesUpdate->getResult() as $value);
		// echo "<pre>";
		// print_r($value);
			   $b_id=$value->id;
			   $com_id=$value->com_id;
			   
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
			$username=$value->username;
			$paswords=$value->pass_hints;
			$startingday=$value->startingday; 
			$closingday=$value->closingday; 
			$startingtime=$value->startingtime; 
			$closingtime=$value->closingtime; 
			  
			
	}else{
		$closingtime='';
		$startingtime='';
		$closingday='';
		$startingday='';
		$b_id='';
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
		$username='';  
		$paswords=0;
		$b_cat_id='';
		$b_s_cat_id='';
		$com_id='';
 
	}
?>
 
<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
<div class="col-md-12">
	<div class="row">
		<div class="form-group col-sm-6"></div>	 
		<div class="form-group col-sm-6">
		<a href="<?php echo base_url('Employee/businesslist/');?>" class="btn btn-success pull-right	" style="background-color:#3D9EA0"> Business List  </a>
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-4">
			<label class="control-label" for="company_name">Company Name <span class="text-danger">*</span> </label>
			<select name="company_name" onchange="getCompanyInfo(this.value);" class="form-control" id="company_name" required>			 
				<option value="">Please Select Company</option >
				<?php foreach($cld_cld_company as $value){?>
					<option value="<?php echo $value->id;?>" <?php if($value->id==$com_id){ echo 'selected';} ?> ><?php echo $value->cname;?></option>
				<?php }?>				 
			</select>
		</div>
	
		<div class="form-group col-sm-4">
			<label class="control-label" for="abn">ABN</label>
			<input type="number" class="form-control" value="<?php echo $abn;?>" id="abn" name="abn"
				placeholder="Enter ABN : 65874569" autocomplete="off">
		</div>
		<div class="col-sm-1" style="margin-top: 37px;">
			<span>OR</span>
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label" for="acn">ACN </label>
			<input type="number" class="form-control" value="<?php echo $acn;?>" id="acn" name="acn"
				placeholder=" Enter  ACN :2547864" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-4">
			<label class="control-label" for="cname">Business Name <span class="text-danger">*</span>
			</label>
			<input type="text" required class="form-control" value="<?php echo $cname;?>" id="cname" name="cname"
				placeholder="Enter Business Name" autocomplete="off">
		</div>
		<div class="form-group col-sm-4">
			<label class="control-label" for="username">Username <span class="text-danger">*</span>
			</label>
			<input type="text" required class="form-control" value="<?php echo $username;?>" id="username" name="username"
				placeholder="Enter Username/Email/ABN/ACN" autocomplete="off">
		</div>
			<?php 
				function generateCode($limit){
				$code = '';
				for($i = 0; $i < $limit; $i++) { $code .= mt_rand(0, 9); }
				return $code;
				}
				
			?>
		
		<div class="form-group col-sm-4">
			<label class="control-label" for="cname">Pasword <span class="text-danger">*</span>
			</label>
			<input type="text" required class="form-control" value="<?php if($paswords){ echo $paswords;}else{echo generateCode(7);}  ?>"  id="pasword" name="password"
				placeholder="Enter Business Name" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label">Business Category <span class="text-danger">*</span></label>
			<select required class="form-control" name="b_cat_id" id="buscatshow">
			<option value="">Select Business Category</option >
				<?php foreach($cld_job_category as $value){?>
				<option value="<?php echo $value->id;?>" <?php if($b_cat_id==$value->id){echo "selected";} ?> ><?php echo $value->category_name;?></option>
				<?php }?>
			</select>
		</div>
		
		<div class="form-group col-sm-6">
			<label class="control-label">Business Sub Category <span class="text-danger">*</span></label>
			<select required class="form-control" name="b_s_cat_id"  onchange="getbuscatID(this.value);">
				<option value="">Select Business  Sub Category</option >
				<?php foreach($b_s_categoryData as $value){?>
				<option value="<?php echo $value->id .'-'.$value->cat_id ;?> " <?php if($b_s_cat_id==$value->id){echo "selected";} ?> ><?php echo $value->sub_category_name;?></option>
				<?php }?>
			</select>
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-8">
			<label class="control-label" for="buildingname">Building Name</label>
			<input type="text" class="form-control" value="<?php echo $buildingname;?>" id="buildingname" name="buildingname"
				placeholder="Enter Building Name" autocomplete="off">
		</div>
		<div class="form-group col-sm-4">
			<label class="control-label" for="labelunit">Label / Unit</label>
			<input type="text" class="form-control" value="<?php echo $labelunit;?>" id="labelunit" name="labelunit"
				placeholder=" Enter Label / Unit" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-4">
			<label class="control-label" for="streetnumber">Street Number</label>
			<input type="number" class="form-control" value="<?php echo $streetnumber;?>" id="streetnumber" name="streetnumber"
				placeholder="Enter Street Number" autocomplete="off">
		</div>
		<div class="form-group col-sm-8">
			<label class="control-label" for="streetname">Street Name</label>
			<input type="text" class="form-control" value="<?php echo $streetname;?>" id="streetname" name="streetname"
				placeholder=" Enter Street Name" autocomplete="off">
		</div>
	</div>
	
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="businesssuberb">Business Suburbs </label>
			<input type="text" class="form-control" value="<?php echo $businesssuberb;?>" id="businesssuberb" name="businesssuberb"
				placeholder="Enter Business Suburb" autocomplete="off">
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label ">State </label>
			<select class="form-control" name="state" >
				<option value="New South Wales" <?php if($state=='New South Wales'){echo "selected";}?> >New South Wales</option>
				<option value="Queensland" <?php if($state=='Queensland'){echo "selected";}?> >Queensland</option>
				<option value="South Australia" <?php if($state=='South Australia'){echo "selected";}?> >South Australia</option>
				<option value="Tasmania" <?php if($state=='Tasmania'){echo "selected";}?> >Tasmania</option>
				<option value="Victoria" <?php if($state=='Victoria'){echo "selected";}?> >Victoria</option>
				<option value="Western Australia" <?php if($state=='Western Australia'){echo "selected";}?> >Western Australia</option>
				<option value="Australian Capital Territory" <?php if($state=='Australian Capital Territory'){echo "selected";}?> >Australian Capital Territory</option>
				<option value="Northern Territory" <?php if($state=='Northern Territory'){echo "selected";}?> >Northern Territory</option>
			</select>
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label" for="postcode">Post Code</label>
			<input type="number"  class="form-control" value="<?php echo $postcode;?>" id="postcode" name="postcode"
				placeholder=" Enter Post Code" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="cmobile">Mobile <span class="text-danger">*</span></label>
			<input type="number" required class="form-control" value="<?php echo $cmobile;?>" id="cmobile" name="cmobile"
				placeholder="Enter Business Mobile" autocomplete="off">
		</div>
		<div class="form-group col-sm-6">
			<label class="control-label" for="cemail">E-mail  
			</label>
			<input type="email"  class="form-control" value="<?php echo $cemail;?>" id="cemail" name="cemail"
				placeholder=" Enter Business E-mail" autocomplete="off">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-sm-3">
			<label for="startingday">Starting Day</label>
			<select name="startingday" class="form-control" id="startingday">
				<option <?php if($startingday=='Saturday'){echo "selected";}?> >Saturday</option>
				<option  <?php if($startingday=='Sunday'){echo "selected";}?>>Sunday</option>
				<option <?php if($startingday=='Monday'){echo "selected";}else{ echo "selected";}?>>Monday</option>
				<option <?php if($startingday=='Twesday'){echo "selected";}?>>Twesday</option>
				<option <?php if($startingday=='Wednesday'){echo "selected";}?>>Wednesday</option>
				<option <?php if($startingday=='Thursday'){echo "selected";}?>>Thursday</option>
				<option <?php if($startingday=='Friday'){echo "selected";}?>>Friday</option>
			</select>
		</div>
		<div class="form-group col-sm-3">
			<label for="closingday">Closing Day</label>
			<select name="closingday" class="form-control" id="closingday">
				<option <?php if($closingday=='Saturday'){echo "selected";}?> >Saturday</option>
				<option <?php if($closingday=='Sunday'){echo "selected";}?>>Sunday</option>
				<option <?php if($closingday=='Monday'){echo "selected";}?>>Monday</option>
				<option <?php if($closingday=='Twesday'){echo "selected";}?>>Twesday</option>
				<option <?php if($closingday=='Wednesday'){echo "selected";}?>>Wednesday</option>
				<option <?php if($closingday=='Thursday'){echo "selected";}?>>Thursday</option>
				<option  <?php if($closingday=='Friday'){echo "selected";}else{ echo "selected";}?>>Friday</option>
			</select>
		</div>

		<div class="form-group col-sm-3">
			<label class="control-label" for="cbackgroundimage">Starting Time</label>
			<div class='input-group date' id='datetimepicker3' style="color:#111">
				<input type='text' name="startingtime"  value="<?php if($startingtime){ echo $startingtime;}else{echo '9:00 AM';}?>" class="form-control" id="startingtime" />
				<span class="input-group-addon">
					<span class="glyphicon glyphicon-time"></span>
				</span>
			</div>
		</div>
		<div class="form-group col-sm-3">
			<label class="control-label" for="cbackgroundimage">Closing Time</label>
			<div class='input-group date' id='datetimepicker34' style="color:#111">
				<input type='text' name="closingtime"   value="<?php if($closingtime){ echo $closingtime;}else{echo '5:00 PM';}?>"  class="form-control" id="closingtime" />
				<span class="input-group-addon">
					<span class="glyphicon glyphicon-time"></span>
				</span>
			</div>
		</div>
	</div> 
	<div class="row">
		<div class="form-group col-sm-6">
			<label class="control-label" for="cshortdetails">Short Description</label>
			<textarea class="form-control"     id="cshortdetails" name="cshortdetails"  
				placeholder=" Enter Short Description" autocomplete="off"><?php echo $cshortdetails; ?></textarea>
		</div>
		<div class="form-group col-sm-6">
			<label class="control-label" for="clongdetails">About</label>
			<textarea class="form-control " id="clongdetails" name="clongdetails"  placeholder="Enter About"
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
			<label class="control-label" for="cthumbnail">Thumbnail</label>
			<input type="file"  class="form-control" value="<?php echo $cthumbnail;?>" id="cthumbnail"
				name="cthumbnail" placeholder="Enter Business Thumbnail" autocomplete="off">
			<?php if($cthumbnail!=""){ ?>
			<img  src="<?php echo base_url('uploads/images/business/'.$cthumbnail);?>" style="width:100px; height:auto" />
			<?php } ?>
		 
		</div>
		<div class="form-group col-sm-6">
			<label class="control-label" for="cbackgroundimage">Background Image</label>
			<input type="file" class="form-control" id="cbackgroundimage" name="cbackgroundimage"
				placeholder="Enter Business Background Image" autocomplete="off">
			<?php if($cbackgroundimage!=""){ ?>
			<img src="<?php echo base_url('uploads/images/business/'.$cbackgroundimage);?>" style="width:100px; height:auto" />
			<?php } ?>
		</div>	 
	</div> 
	<div class="row">
		<div class="col-sm-6">
			<?php if(!empty($cmap)){ echo $cmap; }?>
			  
			<style>
				iframe{
					height: 200px !important;
					width: 100% !important;
				}
			</style>
		</div> 
		<div class="col-sm-6">
			<input type="hidden" name="id" value="<?php echo $b_id; ?>">
			<input type="hidden" name="still_cthumbnail" value="<?php echo $cthumbnail; ?>">
			<input type="hidden" name="still_cbackgroundimage" value="<?php echo $cbackgroundimage; ?>">
			<?php if($b_id){?>
			<input type="submit" name="registration" class="btn btn-primary  btn-lg pull-right" value="Update">
			<?php }else{?>
			<input type="submit" name="registration" class="btn btn-success  btn-lg pull-right" value="Submit">
			<?php }?>
		</div>
	</div>
 
</div>
<?php echo form_close();?>

 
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
<script>
	
	 
	// ********************************************************
	// *                     getCompanyInfo                   *
	// ********************************************************
	function getCompanyInfo(id) { 
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('Employee/getCompanyInfo');?>/" + id,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
		 
			success: function (result) {
				// console.log(result);
				// console.log(result.abn);
				// var s = $.parseJSON(result);
        		// alert(result.cmap);
				// console.log(data);
				$("#abn").val(result.abn);
				$("#username").val(result.abn);
				$("#acn").val(result.acn);
				$("#cname").val(result.cname);
				$("#buildingname").val(result.buildingname);
				$("#labelunit").val(result.labelunit);
				$("#streetnumber").val(result.streetnumber);
				$("#streetname").val(result.streetname);
				$("#businesssuberb").val(result.businesssuberb);
				$("#postcode").val(result.postcode);
				$("#cmobile").val(result.cmobile);
				$("#cemail").val(result.cemail);  
				$("#startingtime").val(result.startingtime);
				$("#closingtime").val(result.closingtime);
				$("#clongdetails").text(result.clongdetails);
				$("#cshortdetails").text(result.cshortdetails);
				$("#cmap").text(result.cmap); 
				$("#cwebsite").val(result.cwebsite);
				$("#still_cthumbnail").val(result.cthumbnail);
				$("#still_cbackgroundimage").val(result.cbackgroundimage);
   
			},
			failure: function (result) {
				alert(result.d);
			}
		});
	}

	// ********************************************************
	// *            getbuscatID                    *
	// ********************************************************
	function getbuscatID(id) { 
		
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('Employee/getCategoryData'); ?>/"+id,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
				// console.log(data)
			var html = ''; 
			for(var i=0; i<data.length; i++){
				html += '<option value="'+ data[i].id+'">'+data[i].category_name+'</option>';
			}
			$('#buscatshow').html(html);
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


 
