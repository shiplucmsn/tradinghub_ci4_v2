<?php
if($BusinesscategoryUpdate->getNumRows()>0){
	foreach($BusinesscategoryUpdate->getResult() as $value);
		$id=$value->id;
		$cat_id=$value->cat_id;
		$sub_category_name=$value->sub_category_name;
		$thumbnail=$value->thumbnail;	
		$backgroundImage=$value->backgroundImage;	
		$aboutimage=$value->aboutimage;	
		$gallery=$value->gallery;	

		$gallerySlice = explode(",",$gallery); 	 
	 
}
else{
	$id='';
	$sub_category_name='';
	$thumbnail='';
	$backgroundImage=''; 
	$aboutimage='';
	$gallery='';
 
	}
?>

<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">

					<div class="x_content">
						<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
						<div id="registration_form">
							<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">Business Sub Category Information </h4>
										</a>
										<a href="<?php echo base_url('admin/businesssubcategorylist');?>"
											class="btn btn-success pull-right" style="margin-top:-30px;">Business sub
											Category List</a>

									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div class="col-md-10 col-md-offset-1">
												<div class="col-md-6">
													<div class="form-group">
														<label class="control-label" for="first-name">Category Name<span class="required">*</span>
														</label>
														<div class="">
															<select class="form-control" name="cat_id" id="" required>
																<?php if($cat_id){?>
																<option value="">Select Category</option>
																<?php foreach($businesscategorylist as $value){?>
																<option value="<?php echo $value->id;?>"
																	<?php if($value->id==$cat_id){echo "selected";}?>>
																	<?php echo $value->category_name;?></option>

																<?php }}else{?>
																<option value="">Select Category</option>
																<?php foreach($businesscategorylist as $value){?>
																<option value="<?php echo $value->id;?>">
																	<?php echo $value->category_name;?></option>

																<?php }}?>

															</select>
														</div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label class="control-label" for="first-name">Business Sub Category
															Name<span class="required">*</span>
														</label>
														<div class="">
															<input type="text" name="sub_category_name" required
																class="form-control"
																placeholder='Business Sub Category Name'
																value="<?php echo $sub_category_name;?>">
															<?php echo form_error('sub_category_name', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
														</div>
													</div>
												</div>
												<!-- Thumbnail -->
												<div class="col-md-6">													
													<div class="form-group">
														<label class="control-label" for="first-name">Thumbnail</label>
														<input type="file" name="thumbnail" class="form-control">
														<?php if($thumbnail!=""){ ?>
														<img src="<?php echo base_url('uploads/images/business/thumbnail/'.$thumbnail);?>"
															style="width:100px; height:50px" />
														<?php }else{ ?>
														<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>"
															style="width:100px; height:50px" />
														<?php }?>
													</div>
												</div>
												<!-- About Image -->
												<div class="col-md-6">													
													<div class="form-group">
														<label class="control-label" for="first-name">About Image</label>
														<input type="file" name="aboutimage" class="form-control">
														<?php if($aboutimage!=""){ ?>
														<img src="<?php echo base_url('uploads/images/business/aboutimage/'.$aboutimage);?>"
															style="width:100px; height:50px" />
														<?php }else{ ?>
														<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>"
															style="width:100px; height:50px" />
														<?php }?>
													</div>			
												</div>
												<!-- Background Image -->
												<div class="col-md-6">
													<div class="form-group">
														<label class="control-label" for="first-name">Background Image</label>
														<input type="file" name="backgroundImage" class="form-control">
														<?php if($backgroundImage!=""){ ?>
														<img src="<?php echo base_url('uploads/images/business/backgroundImage/'.$backgroundImage);?>"
															style="width:100px; height:50px" />
														<?php }else{ ?>
														<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>"
															style="width:100px; height:50px" />
														<?php }?>
													</div>
												</div>
												<!-- gallery -->
												<div class="col-md-6">
													<div class="form-group">
														<label class="control-label" for="first-name">Gallery</label>
														<input type="file" name="gallery[]" multiple="multiple" class="form-control">
														<?php if($gallery!=""){ ?>
															  <?php foreach($gallerySlice  as $value):?>
														      <div class="col-md-3">
																<img src="<?php echo base_url('uploads/images/business/gallery/'.$value);?>"
																style="width:100%; height:50px; padding:5px;" />
															  </div>
														<?php endforeach;?>
														<?php }else{ ?>
														<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>"
															style="width:100px; height:50px" />
														<?php }?>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label class="control-label ">Status<span
																class="required">*</span></label>
														<div class="">
															<select name="status" class="form-control">
																<option value="1">Enable</option>
																<option value="0">Disable</option>
															</select>
														</div>
													</div>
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
								<input type="hidden" name="id" value="<?php echo $id; ?>">
								
								<input type="hidden" name="stillthumbnail" value="<?php echo $thumbnail; ?>">

								<input type="hidden" name="stillAbout" value="<?php echo $aboutimage; ?>">
								<input type="hidden" name="stillbackground" value="<?php echo $backgroundImage; ?>">
								<input type="hidden" name="stillgallery" value="<?php echo $gallery; ?>">
								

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
	<style>
		.required {
			color: red;
		}

	</style>
