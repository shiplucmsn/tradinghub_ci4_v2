<?php
if($categoryUpdate->getNumRows()>0){
	 foreach($categoryUpdate->getResult() as $categoryData);
		 $id=$categoryData->id;
		 $typeName=$categoryData->typeName;
}else{
	$id='';
	$typeName=set_value('typeName');
	}
?>

<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					
					<div class="x_content">
						<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
						<div id="registration_form">
							<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">Customer Type Information <a href="<?php echo base_url("CustomerController/customerTypeList"); ?>" class="pull-right btn btn-success" style="color:#fff;">Customer List</a></h4>
										</a>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
                                         
                                                    <div class="form-group">
                                                        <label class="control-label col-md-2 col-sm-2 col-xs-12"
                                                            for="first-name">Type Name<span class="required">*</span>
                                                        </label>
                                                        <div class="col-md-5 col-sm-5 col-xs-12">
                                                            <input type="text" name="typeName" required
                                                                class="form-control col-md-7 col-xs-12"
                                                                placeholder='Category Name' value="<?php echo $typeName; ?>"
                                                                onFocus="this.placeholder=''"
                                                                onBlur="this.placeholder='type Name'">
                                                            <?php echo form_error('typeName', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-2">					
                                                        <input type="hidden" name="typeId" value="<?php echo $id; ?>">
                                                            <input type="submit" name="registration" class="btn btn-success" value="Save Information">
                                                        </div>
                                                    </div>
                                            </div>

                                        </div>
                                          <?php echo form_close();?>
										
									</div>
								</div>
							</div>

						</div>

				
				</div>
			</div>
		</div>
	</div>
</div>
