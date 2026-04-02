<div class="container">
	<div class="row">
		<div class="col-md-12">
		<br>
		<style>
			#d ul>li>a
			{
				color:  #053361;
			}
		</style>
			<?php echo  session()->getFlashdata('successMsg') ?> 
			<div id="d">
				<ul class="nav nav-tabs">
					<li class="active"><a href="#section1"  data-toggle="tab" aria-expanded="true">
					 <img src="<?php echo base_url('assets/icons/customer.png');?>" alt="" style="height: 22px;">
					<strong> Customer</strong></a>
					</li>
					<li class=""><a href="#section2" data-toggle="tab" aria-expanded="false">
						<img src="<?php echo base_url('assets/icons/users.png');?>" alt="" style="height: 22px;">
					<strong>Employee</strong></a></li>
					<li class=""><a href="#section3" data-toggle="tab" aria-expanded="false">
						<img src="<?php echo base_url('assets/icons/supplier.png');?>" alt="" style="height: 22px;">
					<strong>Supplier</strong></a>
					</li>
					 
				</ul>
				<div class="tab-content">
					<div class="tab-pane active" id="section1">
						<div class="col-md-8  well"> 
							<form action="<?php echo base_url('Ecommerce/messagestore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<div class="form-group">
									<label class="control-label">Subject<span  style="color:red">*</span></label>
									<input type="text" name="subject" required class="form-control" placeholder="Subject" value="<?php if($customer){ echo $customer->subject;}?>"  >
								</div>

								<div class="form-group">
									<label class="control-label " for="customermessage">Message<span style="color:red" >*</span>
									</label>
									<textarea name="customermessage" required class="form-control col-md-7 col-xs-12"><?php if($customer){ echo $customer->message;}?></textarea>
								</div>
							
								<input type="hidden" name="customer"  class="form-control"  value="customer"  >
								<div class="form-group">
									<div class="col-md-12  col-xs-12"> 
										<?php 
											if($customer){
												$customer=$customer->sms_type;

											}else{
												$customer='';
											}
											
											if($customer){
										 
										?>
										<button type="submit" class="btn btn-success btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Update
										</button>
										 <?php } else{?>
										<button type="submit" class="btn btn-primary btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Save
										</button>
										 <?php } ?>
									</div>
								</div>
														
							</form>  
						</div>
					</div>
					<div class="tab-pane" id="section2">
						<div class="col-md-8  well ">  
							<form action="<?php echo base_url('Ecommerce/messagestore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
                            
									<div class="form-group">
									<label class="control-label">Subject<span  style="color:red">*</span></label>
									<input type="text" name="subject" required class="form-control"
										placeholder="Subject" value="<?php if($employee){ echo $employee->subject;}?>"  >
								</div>

								<div class="form-group">
									<label class="control-label " for="employeemessage">Message<span style="color:red" >*</span>
									</label>
									<textarea name="employeemessage" required class="form-control col-md-7 col-xs-12"><?php if($employee){ echo $employee->message;}?></textarea>

								</div>
								<input type="hidden" name="employee"  class="form-control"  value="employee"  >
                                <div class="form-group">
                                    <div class="col-md-12  col-xs-12"> 
										<?php 
											if($employee){
												$employee=$employee->sms_type;

											}else{
												$employee='';
											}
											
											if($employee){
										 
										?>
										<button type="submit" class="btn btn-success btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Update
										</button>
										 <?php } else{?>
										<button type="submit" class="btn btn-primary btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Save
										</button>
										 <?php } ?>
                                    </div>
                                </div>                            							 
							</form>
						</div>
					</div>
					<div class="tab-pane" id="section3">
						<div class="col-md-8   well">  
							<form action="<?php echo base_url('Ecommerce/messagestore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
                           
								<div class="form-group">
									<label class="control-label">Subject<span  style="color:red">*</span></label>
									<input type="text" name="subject" required class="form-control"
										placeholder="Subject" value="<?php if($supplier){ echo $supplier->subject;}?>" >
								</div>

								<div class="form-group">
									<label class="control-label " for="suppliermessage">Message<span style="color:red" >*</span>
									</label>
									<textarea name="suppliermessage" required class="form-control col-md-7 col-xs-12"><?php if($supplier){ echo $supplier->message;}?></textarea>

								</div>
								<input type="hidden" name="supplier"  class="form-control"  value="supplier"  >
                                <div class="form-group">
                                    <div class="col-md-12  col-xs-12"> 
										<?php 
											if($supplier){
												$supplier=$supplier->sms_type;

											}else{
												$supplier='';
											}
											
											if($supplier){
										 
										?>
										<button type="submit" class="btn btn-success btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Update
										</button>
										 <?php } else{?>
										<button type="submit" class="btn btn-primary btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Save
										</button>
										 <?php } ?>
                                    </div>
                                </div>                          
							</form>
						</div>
					</div>
					<div class="tab-pane" id="section4">
						<div class="col-md-8   well">  
							<form action="<?php echo base_url('Ecommerce/messagestore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<div class="form-group">
									<label class="control-label">Subject<span  style="color:red">*</span></label>
									<input type="text" name="subject" required class="form-control"
										placeholder="Subject"  value="<?php if($offer){ echo $offer->subject;}?>" >
								</div> 
								<div class="form-group">
									<label class="control-label " for="offermessage">Message<span style="color:red" >*</span>
									</label>
									<textarea name="offermessage" required class="form-control col-md-7 col-xs-12"><?php if($offer){ echo $offer->message;}?></textarea>
								</div>   
								<input type="hidden" name="offer"  class="form-control"  value="offer"  >                          
                                <div class="form-group">
                                    <div class="col-md-12  col-xs-12"> 
										<?php 
											if($offer){
												$offer=$offer->sms_type;

											}else{
												$offer='';
											}
											
											if($offer){
										 
										?>
										<button type="submit" class="btn btn-success btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Update
										</button>
										 <?php } else{?>
										<button type="submit" class="btn btn-primary btn-sm pull-right">
												<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Save
										</button>
										 <?php } ?>
                                    </div>
                                </div>                            							 
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script>
		// CKEDITOR.replace( 'customermessage' );
		// CKEDITOR.replace( 'employeemessage' );
		// CKEDITOR.replace( 'suppliermessage' );
		// CKEDITOR.replace( 'offermessage' );
</script>
