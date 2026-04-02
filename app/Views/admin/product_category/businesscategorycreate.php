<?php
if($BusinesscategoryUpdate->getNumRows()>0){
	 foreach($BusinesscategoryUpdate->getResult() as $value);
		 $id=$value->id;
		 $cat_name=$value->category_name;
		 $catImage=$value->image;
		 
		 
}
else{
	$id='';
	$cat_name='';
	$catImage=''; 
 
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
											<h4 class="panel-title">Business Category Information </h4>
										</a>

										<a href="<?php echo base_url('admin/businesscategorylist');?>"
											class="btn btn-success pull-right" style="margin-top:-30px;">Business
											Category List</a>

									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Business Category Name<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="category_name" required
														class="form-control col-md-7 col-xs-12"
														placeholder='Category Name' value="<?php echo $cat_name;?>"
														<?php echo ($cat_name)? 'readonly':'';?>
														onFocus="this.placeholder=''"
														onBlur="this.placeholder='Category Name'">
													<?php echo form_error('category_name', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
												</div>
											</div>
											<div class="form-group">
											<label class="control-label col-md-3 col-sm-3 col-xs-12"
												for="first-name">Category Image
											</label>
											<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="file" name="catImage"
														class="form-control col-md-7 col-xs-12">
													<?php
														if($catImage!=""){
														?>
													<img src="<?php echo base_url('uploads/images/business/business_cat/'.$catImage);?>"
														style="width:100px; height:100px" />
														<?php }else{ ?>
															<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg');?>" style="width:100px; height:100px" />
														<?php }?>
												</div>
											</div>

											 

											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12">Status<span
														class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-3 col-xs-12">
													<select name="status" class="form-control  col-md-7 col-xs-12">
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

						<div class="ln_solid"></div>
						<div class="form-group">
							<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
								<input type="hidden" name="id" value="<?php echo $id; ?>">
								<input type="hidden" name="stillimage" value="<?php echo $catImage; ?>">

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
