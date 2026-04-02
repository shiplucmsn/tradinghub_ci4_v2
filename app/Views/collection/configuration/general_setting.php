<?php
//ALTER TABLE company_info CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
if($configurationUpdate->getNumRows()>0){
	foreach($configurationUpdate->getResult() as $adminData); 
	$user_id=$adminData->id;
	$username=$adminData->company_name;
	$fcontact=$adminData->fcontact;
	$bkash=$adminData->bkash;
	$rocket=$adminData->rocket;
	$contactno=$adminData->contact;
	$email=$adminData->email;
	$address=$adminData->address;
	$logo=$adminData->logo;
	$fevicon=$adminData->fevicon;
	$webtitle=$adminData->webtitle;
	$editor=$adminData->editor;
	$subeditor=$adminData->subeditor;
	$facebook=$adminData->facebook;
	$twitter=$adminData->twitter;
	$linkedin=$adminData->linkedin;
	$googleplus=$adminData->googleplus;
	$instagram=$adminData->instagram;
	$youtube=$adminData->youtube;
	$currency=$adminData->currency;
	$sales_email1=$adminData->sales_email1;
	$sales_email2=$adminData->sales_email2;
	$paypal_email=$adminData->paypal_email;
	$paypal_url=$adminData->paypal_url;
	$expiredsoon=$adminData->expiredsoon;
	$printerOption=$adminData->printerOption;
	$smssettingoption=$adminData->smssettingoption;
	$gstorvatname=$adminData->gstorvatname;
	$gstorvatvalue=$adminData->gstorvatvalue;
	$installment=$adminData->installment;
	$provident_fund=$adminData->provident_fund;
	$due_fee=$adminData->due_fee;
	$printerStatus=$adminData->printerStatus;
	$phone=$adminData->phone;
	$website=$adminData->website;
	$reg_no=$adminData->reg_no;
	$tax_no=$adminData->tax_no;
	$emailpassword=$adminData->emailpassword;
	$shippingcharge=$adminData->shippingcharge;
	$salessmsstatus=$adminData->salessmsstatus;	
	$ecomSmsStatus=$adminData->ecomSmsStatus;

	$income_tax_name=$adminData->income_tax_name;
	$income_tax_value=$adminData->income_tax_value;
	$about=$adminData->about;

	$shppingcharge_status=$adminData->shppingcharge_status;
	$mail_welcome_template=$adminData->mail_welcome_template;
	
}
else{
	$user_id='';
	$username=set_value('username');
	$contactno=set_value('contactno');
	$fcontact=set_value('fcontact');
	$bkash=set_value('bkash');
	$rocket =set_value('rocket');
	$email=set_value('email'); 
	$address=set_value('address');
	$logo='';
	$fevicon='';
	$webtitle=set_value('webtitle');
	$editor=set_value('editor');
	$subeditor=set_value('subeditor');
	$facebook=set_value('facebook');
	$twitter=set_value('twitter');
	$linkedin=set_value('linkedin');
	$googleplus=set_value('googleplus');
	$instagram=set_value('instagram');
	$youtube=set_value('youtube');
	$currency=set_value('currency');
	$sales_email1="";
	$sales_email2="";
	$paypal_email="";
	$paypal_url="";
	$expiredsoon="";
	$printerOption="";
	$smssettingoption="";
	$gstorvatname="";
	$gstorvatvalue="";
	$installment="";
	$provident_fund="";
	$due_fee="";
	$printerStatus="";
	$phone="";
	$website="";
	$reg_no="";
	$tax_no="";
	$emailpassword="";
	$shippingcharge="";
	$salessmsstatus="";
	$ecomSmsStatus='';
	$income_tax_name='';
	$income_tax_value='';
	$about='';
	$shppingcharge_status='';
	$mail_welcome_template='';
	
	}

	 $json = file_get_contents('./emailtemplate/app/Mail/templates.json');
    $newarray  = json_decode($json);
	
?>
<style>
	.required {
		color: #f00;
	}

</style>
<div class="right_col" role="main">
	<div class="clearfix"></div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
			 
				<div class="x_content">
					<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
					<div id="registration_form">
						<div class="col-md-12">
						<div class="panel-group" id="accordion">
								<div class="panel panel-default">
									<div class="panel-heading">
										<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
											<h4 class="panel-title">
												Settings</h4>
										</a>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in">
										<div class="panel-body">
											<div id="exTab2">
												<ul class="nav nav-tabs">
													<li class="active">
														<a href="#section_1" id="invitation" data-toggle="tab"><strong>General Information</strong>
														</a>
													</li>
													<li><a href="#section_2" data-toggle="tab"><strong>Email </strong></a></li>
													<li><a href="#section_3" data-toggle="tab"><strong>Social</strong></a></li>
													<li><a href="#section_4" data-toggle="tab"><strong>Payment</strong></a></li>
													<li><a href="#section_5" data-toggle="tab"><strong>Activation</strong></a></li>
													<li><a href="#section_6" data-toggle="tab"><strong>Accounts/Sales</strong></a></li>

												</ul>
												<div class="tab-content">
													<div class="tab-pane active" id="section_1">
														<div class="col-md-6"> 
															<div class="form-group">
																<label class="control-label">Company Name<span class="required">*</span></label>
																<input type="text" name="username" required class="form-control"
																	placeholder='Username' value="<?php echo $username; ?>"
																	onFocus="this.placeholder=''" onBlur="this.placeholder='Username'">
																<?php echo form_error('username', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Website Title<span
																		class="required">*</span>
																</label>
																<input type="text" name="webtitle" required class="form-control col-md-7 col-xs-12"
																	placeholder='Website Title' onFocus="this.placeholder=''"
																	value="<?php echo $webtitle; ?>" onBlur="this.placeholder='Website Title'">
																<?php echo form_error('webtitle', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>

															</div> 
															
															
															<div class="form-group">
																<label class="control-label" for="last-name">ABN Number</label>
																<input type="text" name="abn" class="form-control" value="<?php echo $cabn;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="first-name">
																	Admin Contact No.<span class="required">*</span>
																</label>
																<input type="text" name="contactno" required class="form-control col-md-7 col-xs-12"
																	placeholder='Contact No' value="<?php echo $contactno; ?>"
																	onFocus="this.placeholder=''" onBlur="this.placeholder='Contact No'">
															</div>	
															<div class="form-group">
																<label class="control-label " for="due_fee">Phone</label>
																<input type="text" name="phone" value="<?php echo $phone;?>"
																	placeholder="Phone" class="form-control col-md-7">
															</div>	 
															
															 
															<div class="form-group">
																<label class="control-label " for="due_fee">Fixed Shipping Charge</label>
																<input type="text" name="shippingcharge" value="<?php echo $shippingcharge;?>"
																	placeholder="Shipping Charge" class="form-control col-md-7">
															</div>																									
															<div class="form-group">
																<label class="control-label" for="last-name">Logo<span class="required">*</span>
																</label>
																<input type="file" name="logo" class="form-control col-md-7">
																<?php 
																	if($logo!=""){
																		echo '<img src="'.base_url('uploads/images/company/'.$logo).'" style="width:100px; height:auto" />';
																	}
																?>
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Fevicon
																</label>
																<input type="file" name="fevicon" class="form-control col-md-7">
																<?php 
																	if($fevicon!=""){
																		echo '<img src="'.base_url('uploads/images/company/'.$fevicon).'" />';
																	}
																?>
															</div>		
															<div class="form-group">
																<label class="control-label" for="last-name">Mail WelCome Template
																</label>
																 <select class="form-control" id="mail_welcome_template" name="mail_welcome_template">
																	<?php foreach($newarray as $key=> $vlaue){ 
																		if($mail_welcome_template == $vlaue->template_slug){
																		?>
																	   <option selected value="<?php echo $vlaue->template_slug; ?>"><?php echo $vlaue->template_slug; ?></option>
																	<?php }else{ ?>
																		<option value="<?php echo $vlaue->template_slug; ?>"><?php echo $vlaue->template_slug; ?></option>
																	<?php }} ?>
																</select>
															</div>										
															<div style="clear:both"></div>
														</div>
														<div  class="col-md-6">
															
															
															<div class="form-group">
																<label class="control-label " for="due_fee">REGISTRATION NO</label>
																<input type="text" name="reg_no" value="<?php echo $reg_no;?>"
																	placeholder="REGISTRATION NO" class="form-control col-md-7">
															</div>
															<div class="form-group">
																<label class="control-label" for="first-name">
																	Others Contact No.<span class="required">*</span>
																</label>
																<input type="text" name="fcontact" required class="form-control col-md-7 col-xs-12"
																	placeholder='Footer Contact No' value="<?php echo $fcontact; ?>"
																	onFocus="this.placeholder=''" onBlur="this.placeholder='Contact No'">
															</div>
															<div class="form-group">
																<label class="control-label " for="due_fee">Website Address</label>
																<input type="text" name="website" value="<?php echo $website;?>"
																	placeholder="Address" class="form-control col-md-7">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Expired Soon</label>
																<input type="text" name="expiredsoon" value="<?php echo $expiredsoon;?>"
																	class="form-control col-md-7 date-picker">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Currency<span class="required">*</span>
																</label>
																<input type="text" name="currency" value="<?php echo $currency; ?>"
																	class="form-control col-md-7">
															</div>	
															<div class="form-group">
																<label class="control-label " for="last-name">Address<span class="required">*</span>
																</label>
																<textarea name="address" required
																	class="form-control col-md-7 col-xs-12"><?php echo $address;?></textarea>

															</div>	
															<div class="form-group">
																<label class="control-label " for="last-name">About Company</label>
																<textarea name="about" class="form-control col-md-7 col-xs-12"><?php echo $about;?></textarea>

															</div>															
															
														</div>
													</div>
													<div class="tab-pane" id="section_2">
														<div class="col-md-6">
															<div class="form-group">
																<label for="last-name">Sales Email (One)</label>
																<input type="text" name="sales_email1" class="form-control col-md-7 col-xs-12"
																	value="<?php echo $sales_email1;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Email<span class="required">*</span>
																</label>
																<input type="email" name="email" required class="form-control col-md-7 col-xs-12"
																	placeholder='Login Email' onFocus="this.placeholder=''"
																	value="<?php echo $email; ?>" onBlur="this.placeholder='Login Email'">
																<?php echo form_error('email', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
															</div>
														
															
														</div>
														<div class="col-md-6">
															<div class="form-group">
																<label class="control-label" for="last-name">Sales Email (Two)
																</label>
																<input type="text" name="sales_email2" class="form-control col-md-7 col-xs-12"
																	value="<?php echo $sales_email2;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Password<span class="required">*</span>
																</label>
																<input type="text" name="emailpassword" required class="form-control col-md-7 col-xs-12"
																	placeholder='Login Email' onFocus="this.placeholder=''"
																	value="<?php echo $emailpassword; ?>" onBlur="this.placeholder='Email Password'">
																<?php echo form_error('emailpassword', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
															</div>
														</div>
													</div>
													<div class="tab-pane" id="section_3">
													  <div class="col-md-6">
															<div class="form-group">
																<label class="control-label" for="last-name">Facebook<span class="required">*</span>
																</label>
																<input type="text" name="facebook" class="form-control"
																	value="<?php echo $facebook;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Twitter<span class="required">*</span>
																</label>
																<input type="text" name="twitter" class="form-control"
																	value="<?php echo $twitter;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Linked In<span
																		class="required">*</span>
																</label>
																<input type="text" name="linkedin" class="form-control"
																	value="<?php echo $linkedin;?>">
															</div>
															
													  </div>
													  <div class="col-md-6">
														  <div class="form-group">
																<label class="control-label" for="last-name">Google Plus<span
																		class="required">*</span></label>
																<input type="text" name="googleplus" class="form-control col-md-7 col-xs-12"
																	value="<?php echo $googleplus;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Instagram<span
																		class="required">*</span></label>
																<input type="text" name="instagram" class="form-control col-md-7 col-xs-12"
																	value="<?php echo $instagram;?>">
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Youtube<span
																		class="required">*</span></label>
																<input type="text" name="youtube" class="form-control col-md-7 col-xs-12"
																	value="<?php echo $youtube;?>">
															</div>
													  </div>
													</div>

													<div class="tab-pane" id="section_4">
														<div class="col-md-6">
															<div class="form-group">
																
																<label class="control-label " for="last-name">Paypal URL Link</label>
																<input type="text" name="paypal_url" class="form-control col-md-7 col-xs-12"
																	value="<?php echo $paypal_url;?>">
																	<div class="col-md-12 ">
																	<strong>Developer Paypal URL:</strong> <span
																		class="">https://www.sandbox.paypal.com/cgi-bin/webscr</span><br />
																	<strong>Original Paypal URL:</strong> <span
																		class="">https://www.paypal.com/cgi-bin/webscr</span>
																</div>
																<div style="clear:both"></div>
															</div>
															<div class="form-group">
																<label class="control-label" for="first-name">
																	bKash No.<span class="required">*</span>
																</label>
																<input type="text" name="bkash" required class="form-control col-md-7 col-xs-12"
																	placeholder='bKash No' value="<?php echo $bkash; ?>"
																	onFocus="this.placeholder=''" onBlur="this.placeholder='Contact No'">
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">															
																<label class="control-label" for="last-name">Paypal Email Address</label>
																<input type="text" name="paypal_email" class="form-control"
																	value="<?php echo $paypal_email;?>">
																	<div class="col-md-12">
																	<strong>Developer Paypal id:</strong> <span>haidarcse2017-facilitator@gmail.com</span><br />
																	<!-- <strong>Original Paypal ID:</strong> <span
																		class="text-danger">sumonmiah2003@technodesk.com.au</span> -->
																</div>
																<div style="clear:both"></div>
															</div>
															<div class="form-group">
																<label class="control-label" for="first-name">
																	Rocket No.<span class="required">*</span>
																</label>
																<input type="text" name="rocket" required class="form-control col-md-7 col-xs-12"
																	placeholder='Rocket No' value="<?php echo $rocket; ?>"
																	onFocus="this.placeholder=''" onBlur="this.placeholder='Contact No'">

															</div>
														</div>
													</div>
													<div class="tab-pane" id="section_5">
														<div class="col-md-6">
															<div class="form-group">
																<label class="control-label" for="last-name">Printer Option</label>
																<select type="text" name="printerOption" class="form-control">
																	<option value="0" <?php echo ($printerOption == 0)? "selected": ""; ?>>Thermal</option>
																	<option value="1" <?php echo ($printerOption == 1)? "selected": ""; ?>>Normal</option>
																</select>						
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Printer Status</label>
																<select type="text" name="printerStatus" class="form-control">
																	<option value="0" <?php echo ($printerStatus == 0)? "selected": ""; ?>>Inactive</option>
																	<option value="1" <?php echo ($printerStatus == 1)? "selected": ""; ?>>Active</option>
																</select>						
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name"> E commerce Sales SMS</label>
																<select type="text" name="ecomSmsStatus" class="form-control">
																	<option value="0" <?php echo ($ecomSmsStatus == 0)? "selected": ""; ?>>Inactive</option>
																	<option value="1" <?php echo ($ecomSmsStatus == 1)? "selected": ""; ?>>Active</option>
																</select>						
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">
																<label class="control-label" for="last-name">SMS Settings</label>
																	<select type="text" name="smssettingoption" class="form-control">
																	<option value="msg91" <?php echo ($smssettingoption == 'msg91')? "selected": ""; ?>>MSG91</option>
																	<option value="clickatell" <?php echo ($smssettingoption == 'clickatell')? "selected": ""; ?>>Clickattell</option>
																	<option value="twilio" <?php echo ($smssettingoption == 'twilio')? "selected": ""; ?>>Twilio</option>
																	<option value="bulk" <?php echo ($smssettingoption == 'bulk')? "selected": ""; ?>>Bulk</option>
																</select>
															</div>
															<div class="form-group">
																<label class="control-label" for="last-name">Sales SMS</label>
																<select type="text" name="salessmsstatus" class="form-control">
																	<option value="0" <?php echo ($salessmsstatus == 0)? "selected": ""; ?>>Inactive</option>
																	<option value="1" <?php echo ($salessmsstatus == 1)? "selected": ""; ?>>Active</option>
																</select>						
															</div>	
															<div class="form-group">
																<label class="control-label" for="last-name">Shipping charge Type</label>
																<select type="text" name="shppingcharge_status" class="form-control">
																	<option value="0" <?php echo ($shppingcharge_status == 0)? "selected": ""; ?>>Fixed Price</option>
																	<option value="1" <?php echo ($shppingcharge_status == 1)? "selected": ""; ?>>Location Wise Price</option>
																</select>						
															</div>	
															
														</div>
														
													</div>

													<div class="tab-pane" id="section_6">
														<div class="col-md-6">
															<div class="form-group">
																<label class="control-label " for="GST/VAT Name">GST/VAT Name </label>
																<input type="text" name="gstorvatname" value="<?php echo $gstorvatname;?>"
																	placeholder="GST , VAT , TAX" class="form-control col-md-7">
															</div>
															<div class="form-group">
																<label class="control-label " for="gstorvatvalue">GST/VAT Value</label>
																<input type="text" name="gstorvatvalue" value="<?php echo $gstorvatvalue;?>"
																	placeholder="10%, 20%" class="form-control col-md-7">
															</div>															
															
															<div class="form-group">
																<label class="control-label " for="first-name">Income TAX Name</label>
																<input type="text" name="income_tax_name" class="form-control" placeholder='Tax Name'
																	value="<?php echo $income_tax_name; ?>">
															</div>
															<div class="form-group">
																<label class="control-label " for="first-name">Income Tax Value (%)</label>
																<input type="text" name="income_tax_value" class="form-control" placeholder='Tax Value %'
																	value="<?php echo $income_tax_value; ?>">
															</div>
															
														</div>
														<div class="col-md-6">	
													    	<div class="form-group">
																<label class="control-label " for="first-name">Provident Fund (%)</label>
																<input type="text" name="provident_fund" class="form-control" placeholder='%'
																	value="<?php echo $provident_fund; ?>">
															</div>	
															<div class="form-group">
																<label class="control-label " for="due_fee">Due fee (Per month wise) (%)</label>
																<input type="text" name="due_fee" value="<?php echo $due_fee;?>"
																	placeholder="%" class="form-control col-md-7">
															</div>
															<div class="form-group">
																<label class="control-label " for="gstorvatvalue">Installment (%)</label>
																<input type="text" name="installment" value="<?php echo $installment;?>"
																	placeholder="%" class="form-control col-md-7">
															</div>
															<div class="form-group">
																<label class="control-label " for="due_fee">TAX NUMBER</label>
																<input type="text" name="tax_no" value="<?php echo $tax_no;?>"
																	placeholder="TAX NUMBER" class="form-control col-md-7">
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
								<div class="col-md-6 col-sm-6 col-xs-12">
									<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
									<input type="hidden" name="mainImg" value="<?php echo $logo; ?>">
									<input type="hidden" name="fevicon_" value="<?php echo $fevicon; ?>">
									<!-- <input type="reset" class="btn btn-primary" value="Reset"> -->
									<button type="submit" name="registration" class="btn btn-primary"
										value="registration"> <span class="glyphicon glyphicon-refresh"
											aria-hidden="true"></span> Update Informations</button>
								</div>
							</div>
						</div>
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

<script>
	// ********************************************************
	// *                 date time picker                     *
	// ********************************************************
	$(document).ready(function () {
		$('.date-picker').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		}, function (start, end, label) {
			console.log(start.toISOString(), end.toISOString(), label);
		});
	});

</script>
