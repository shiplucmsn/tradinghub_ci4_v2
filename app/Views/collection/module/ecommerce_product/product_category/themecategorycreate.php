<?php
if($categoryUpdate->getNumRows()>0){
	 foreach($categoryUpdate->getResult() as $categoryData);
		 $id=$categoryData->id;
		 $catname=$categoryData->catname;
		 
}
else{
	$id='';
	$catname="";
	 
	}
?>

<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title"> 
						<h2 style="float:right"><a
								href="<?php echo base_url('Ecommerce/themecategorylist');?>"
								class="btn btn-success"> Theme Category List</a></h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
						<div id="registration_form">
							<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">Theme Category Information</h4>
										</a>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Theme Category<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="catname" required
														class="form-control col-md-7 col-xs-12" placeholder='Theme Category Name' value="<?php echo $catname;?>">
													<?php echo form_error('category_name', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
												</div>
											</div> 
										<div class="form-group">
											<label class="control-label col-md-3 col-sm-3 col-xs-12">Status<span class="required">*</span>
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
							<input type="submit" name="registration" class="btn btn-success" value="Submit">
						</div>
					</div>
					<?php echo form_close();?>
				</div>
			</div>
		</div>
	</div>
</div>
