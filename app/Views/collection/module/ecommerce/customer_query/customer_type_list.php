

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
											<h4 class="panel-title">Customer Type Information <a href="<?php echo base_url("CustomerController/customerType"); ?>" class="pull-right btn btn-success">Added Customer type</a></h4>
										</a>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
                                                <table class="table table-striped" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th >SI</th>
                                                        <th >Type Name</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php  foreach($customertypedata as $key=>$value){ ?>
                                                <tr>
                                                    <td><?php echo  $key+1; ?></td>										
                                                    <td><?php echo $value->typeName; ?></td>										
                                                    <td>
                                                        <a href="<?php echo base_url('CustomerController/customerType/').$value->id; ?>" class="btn btn-default btn-sm">
                                                            <span class="glyphicon glyphicon-edit"></span> Edit
                                                        </a>											
                                                    </td>
                                                </tr>
                                                <?php } ?>      
                                                
                                                </tbody>
                                            </table>    
                                        </div>
                                    </div>
										
									</div>
								</div>
							</div>

						</div>

				
				</div>
			</div>
		</div>
	</div>
</div>
