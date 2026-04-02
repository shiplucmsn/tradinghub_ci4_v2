<?php
if($themeupdate->getNumRows()>0){
	 foreach($themeupdate->getResult() as $value);
		 $id=$value->id;
		 $themeid=$value->tcid;
		 $themename=$value->themename;
		 $themeImage=$value->image;
		 $themelink=$value->themelink;  
}
else{
	$id="";
	$themeid="";
	$themename="";
	$themeImage="";
	$themelink="";  
	}
?>

<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
						<h2>Theme Form</h2>
						<h2 style="float:right"><a href="<?php echo base_url('Ecommerce/themelist');?>"
								class="btn btn-success">Theme List</a></h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
						<div id="registration_form">
							<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">Theme Information</h4>
										</a>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Theme Category<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													 <select name="themecat" class="form-control">
													 <?php foreach($themelist as $value): ?>
													 	<option value="<?php echo $value->id;?>" <?php if($themeid==$value->id){echo "selected";}?>><?php echo $value->catname;?></option>
													 <?php  endforeach;?>
													 </select>
												</div>
											</div>
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Theme Name<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="themename" required
														class="form-control col-md-7 col-xs-12" placeholder='Theme Name'
														value="<?php echo $themename;?>">
													<?php echo form_error('themename', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
												</div>
											</div>
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Theme Link
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="themelink" class="form-control col-md-7 col-xs-12" placeholder='Theme Link'
														value="<?php  if($themelink){echo $themelink;}else {echo 'http://demo.websitemaker.com/Preview/index/';}?>">
													 
												</div>
											</div>

											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Image
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="file" name="themeImage" class="form-control col-md-7 col-xs-12">
													<?php
													if($themeImage!=""){
													?>
													<img src="<?php echo base_url('uploads/images/product_theme/'.$themeImage);?>"
														style="width:100px; height:50px" />
													<?php
													}
													?>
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
								<input type="hidden" name="stillimage" value="<?php echo $themeImage; ?>">  
								<input type="submit" name="registration" class="btn btn-success" value="Submit">
							</div>
						</div>
						<?php echo form_close();?>
					</div>
				</div>
			</div>
		</div>
	</div>
