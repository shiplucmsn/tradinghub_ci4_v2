<?php
if($BusinesscategoryUpdate->getNumRows()>0){
	 foreach($BusinesscategoryUpdate->getResult() as $value);
        $id=$value->id;
        $field_name=$value->field_name;
        $remarks=$value->remarks;	
		 
		 
}
else{
	$id='';
	$field_name='';
	$remarks=''; 
 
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
											<h4 class="panel-title">Vetting Category Information </h4>
										</a>

										<a href="<?php echo base_url('adminproducts/vettingCategory');?>"
											class="btn btn-success pull-right" style="margin-top:-30px;">Vetting
											Category List</a>

									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Vetting Field Name<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="field_name" required
														class="form-control col-md-7 col-xs-12"
														placeholder='Field  Name' value="<?php echo $field_name;?>"
														<?php echo ($field_name)? 'readonly':'';?>
														onFocus="this.placeholder=''"
														onBlur="this.placeholder='Category Name'">
													<?php echo form_error('field_name', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
												</div>

												
											</div>

											<div class="form-group">
												<label class="control-label col-md-3 col-sm-3 col-xs-12"
													for="first-name">Instruction<span class="required">*</span>
												</label>
												<div class="col-md-5 col-sm-5 col-xs-12">
													<input type="text" name="remarks" required
														class="form-control col-md-7 col-xs-12"
														placeholder='Field  Name' value="<?php echo $remarks;?>" onFocus="this.placeholder=''"
														onBlur="this.placeholder='Instructions'">
													<?php echo form_error('remarks', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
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
