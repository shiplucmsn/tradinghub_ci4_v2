<div class="container">
	<div class="row">
		<div class="col-md-12">
		<style>
		#s ul>li>a {
			color: #053361;;
		}
		</style>
		<br>
			 <?php echo  session()->getFlashdata('successMsg') ?> 
			<div id="s">
				<ul class="nav nav-tabs">
					<li class="active"><a href="#section1"  data-toggle="tab" aria-expanded="true">					  
						<strong> Clickattell</strong></a>
					</li>
					<li class=""><a href="#section2" data-toggle="tab" aria-expanded="false"> 					 
						<strong>Twilio</strong></a></li>
					<li class=""><a href="#section3" data-toggle="tab" aria-expanded="false">					 
						<strong>Bulk</strong></a>
					</li>
					<li class=""><a href="#section4" data-toggle="tab" aria-expanded="false">					 
						<strong>MSG91</strong></a>
					</li>	 

				</ul>
				<div class="tab-content">
					<div class="tab-pane active" id="section1">
						<div class="col-md-8  well"> 
							<form action="<?php echo base_url('Ecommerce/smssettingsstore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<input type="hidden" name="clickatell"  class="form-control"  value="clickatell">
								<!-- <div class="form-group">
									<label class="control-label">Username<span  style="color:red">*</span></label>
									<input type="text" name="clickatell_username" required class="form-control" placeholder="Username" value="<?php if($clickatell){ echo $clickatell->clickatell_username;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">Password<span  style="color:red">*</span></label>
									<input type="text" name="clickatell_password" required class="form-control" placeholder="Password" value="<?php if($clickatell){ echo $clickatell->clickatell_password;}?>">  
								</div> -->
								<div class="form-group">
									<label class="control-label">Sender ID<span  style="color:red">*</span></label>
									<input type="text" name="clickatell_senderid" required class="form-control" placeholder="Sender ID" value="<?php if($clickatell){ echo $clickatell->clickatell_senderid;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">Api Key<span  style="color:red">*</span></label>
									<input type="text" name="clickatell_apikey" required class="form-control" placeholder="Api Key" value="<?php if($clickatell){ echo $clickatell->clickatell_apikey;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">Api URL<span  style="color:red">*</span></label>
									<input type="text" name="clickatell_apiurl" required class="form-control" placeholder="Api URL" value="<?php if($clickatell){ echo $clickatell->clickatell_apiurl;}?>">  
								</div>
								<div class="form-group">
									<div class="col-md-12  col-xs-12"> 									 
										<?php 
											if($clickatell){
												$clickatell=$clickatell->sms_settings_type;

											}else{
												$clickatell='';
											}
											
											if($clickatell){
										 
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
							<form action="<?php echo base_url('Ecommerce/smssettingsstore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<input type="hidden" name="twilio"  class="form-control"  value="twilio">
								<div class="form-group">
									<label class="control-label">AccountSID<span  style="color:red">*</span></label>
									<input type="text" name="twilio_accountsid" required class="form-control" placeholder="AccountSID" value="<?php if($twilio){ echo $twilio->twilio_accountsid;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">Auth Token<span  style="color:red">*</span></label>
									<input type="text" name="twilio_authtoken" required class="form-control" placeholder="Auth Token" value="<?php if($twilio){ echo $twilio->twilio_authtoken;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">From Number <span  style="color:red">*</span></label>
									<input type="text" name="twilio_fromnumber" required class="form-control" placeholder="From Number " value="<?php if($twilio){ echo $twilio->twilio_fromnumber;}?>">  
								</div>
								<div class="form-group">
									<div class="col-md-12  col-xs-12">						 

										<?php 
											if($twilio){
												$twilio=$twilio->sms_settings_type;

											}else{
												$twilio='';
											}
											
											if($twilio){
										 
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
						<div class="col-md-8 well">				

							<form action="<?php echo base_url('Ecommerce/smssettingsstore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<input type="hidden" name="bulk"  class="form-control"  value="bulk">
								<div class="form-group">
									<label class="control-label">Username<span  style="color:red">*</span></label>
									<input type="text" name="bulk_username" required class="form-control" placeholder="Username" value="<?php if($bulk){ echo $bulk->bulk_username;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">Password<span  style="color:red">*</span></label>
									<input type="text" name="bulk_password" required class="form-control" placeholder="Password" value="<?php if($bulk){ echo $bulk->bulk_password;}?>">  
								</div>
								<div class="form-group">
									<div class="col-md-12  col-xs-12"> 
										 
										<?php 
										if($bulk){
											$bulk=	$bulk->sms_settings_type;

										}else{
											$bulk='';
										}
										
										if($bulk){
										 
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
							<form action="<?php echo base_url('Ecommerce/smssettingsstore');?>"	class="form-horizontal form-label-left" enctype="multipart/form-data" method="post"	accept-charset="utf-8"> 
								<input type="hidden" name="msg91"  class="form-control"  value="msg91">
								<div class="form-group">
									<label class="control-label">Auth Key<span  style="color:red">*</span></label>
									<input type="text" name="msg91_authKey" required class="form-control" placeholder="Auth Key" value="<?php if($msg91){ echo $msg91->msg91_authKey;}?>">  
								</div>
								<div class="form-group">
									<label class="control-label">Sender ID <span  style="color:red">*</span></label>
									<input type="text" name="msg91_senderID" required class="form-control" placeholder="Sender ID" value="<?php if($msg91){ echo $msg91->msg91_senderID;}?>">  
								</div>
								<div class="form-group">
									<div class="col-md-12  col-xs-12"> 
									 <?php 
										if($msg91){
											$msg91=	$msg91->sms_settings_type;

										}else{
											$msg91='';
										}
										
										if($msg91){
										 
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
