<?php
if($departmentUpdate->getNumRows()>0){
	 foreach($departmentUpdate->getResult() as $value);
		 $id=$value->id;
		 $department_name=$value->department_name;
		 $departImage=$value->departImage; 
}
else{
	$id='';
	$department_name='';
	$departImage=''; 
	}
?>

<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">					 
						<h2 style="float:right"><a 	href="<?php echo base_url('admin/departmentlist');?>" class="btn btn-success">Department List</a></h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
						<div id="registration_form">
							<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">Department Information </h4>
										</a>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Department Name<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="department_name" required
														class="form-control col-md-7 col-xs-12" 	placeholder='department Name' value="<?php echo $department_name;?>"  >
													<?php echo form_error('department_name', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
												</div>
											</div>
									 
										<div class="form-group">
											<label class="control-label col-md-3 col-sm-3 col-xs-12" for="department_Image">Department Image</label>
											<div class="col-md-5 col-sm-5 col-xs-12">
												<input type="file" name="departImage" class="form-control col-md-7 col-xs-12">
												<?php if($departImage!=""){ ?>
												<img src="<?php echo base_url('uploads/images/department/'.$departImage);?>" 	style="width:100px; height:100px" />
												<?php 	} ?>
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
							<input type="hidden" name="cid" value="<?php echo $id; ?>">
							<input type="hidden" name="stillimage" value="<?php echo $departImage; ?>">  
							<input type="submit" name="registration" class="btn btn-success" value="Submit">
						</div>
					</div>
					<?php echo form_close();?>
				</div>
			</div>
		</div>
	</div>
</div>
