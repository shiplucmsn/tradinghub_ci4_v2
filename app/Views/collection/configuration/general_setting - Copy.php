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
	$due_fee=$adminData->due_fee;
	$printerStatus=$adminData->printerStatus;
	$phone=$adminData->phone;
	$website=$adminData->website;
	$reg_no=$adminData->reg_no;
	$tax_no=$adminData->tax_no;
	$emailpassword=$adminData->emailpassword;
	$shippingcharge=$adminData->shippingcharge;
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
	$due_fee="";
	$printerStatus="";
	$phone="";
	$website="";
	$reg_no="";
	$tax_no="";
	$emailpassword="";
	$shippingcharge="";
	}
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
	<div class="x_title">
		<h2>Company Form</h2>
	</div>
	<div class="x_content">
		<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"');?>
		<div id="registration_form">
			<div class="col-md-12">
			<!------------------ First cloumn ----------------------->
				<div class="col-md-4"><br /><br />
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
					<!---------------Start for order setting ---------------->
					<div class="form-group">
						<label for="last-name">Sales Email (One)</label>
						<input type="text" name="sales_email1" class="form-control col-md-7 col-xs-12"
							value="<?php echo $sales_email1;?>">
					</div>
					<div class="form-group">
						<label class="control-label" for="last-name">Sales Email (Two)
						</label>
						<input type="text" name="sales_email2" class="form-control col-md-7 col-xs-12"
							value="<?php echo $sales_email2;?>">
					</div>
					
					<!---------------End  for order setting ---------------->
					
					<div class="form-group">
						<label class="control-label" for="last-name">Editor<span
								class="required">*</span></label>
						<input type="text" name="editor" class="form-control "
							value="<?php echo $editor;?>">
					</div>
					<div class="form-group">
						<label class="control-label" for="last-name">Sub Editor<span
								class="required">*</span></label>
						<input type="text" name="subeditor" class="form-control"
							value="<?php echo $subeditor;?>">
					</div>
					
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
						<label class="control-label " for="gstorvatvalue">Installment (%)</label>
						<input type="text" name="installment" value="<?php echo $installment;?>"
							placeholder="%" class="form-control col-md-7">
					</div>

					<div class="form-group">
						<label class="control-label " for="due_fee">Due fee (Per month wise) (%)</label>
						<input type="text" name="due_fee" value="<?php echo $due_fee;?>"
							placeholder="%" class="form-control col-md-7">
					</div>
					<div class="form-group">
						<label class="control-label " for="due_fee">Phone</label>
						<input type="text" name="phone" value="<?php echo $phone;?>"
							placeholder="Phone" class="form-control col-md-7">
					</div>
					
					<div class="form-group">
						<label class="control-label " for="due_fee">TAX NUMBER</label>
						<input type="text" name="tax_no" value="<?php echo $tax_no;?>"
							placeholder="TAX NUMBER" class="form-control col-md-7">
					</div>
					<div class="form-group">
						<label class="control-label " for="due_fee">Shipping Charge</label>
						<input type="text" name="shippingcharge" value="<?php echo $shippingcharge;?>"
							placeholder="Shipping Charge" class="form-control col-md-7">
					</div>
					<div style="clear:both"></div>
				</div>
<!------------------ Two clumn ----------------------->

				<div class="col-md-4"><br/><br/>
				   
					
				  
					<div class="form-group">
						<label class="control-label" for="last-name">Currency<span class="required">*</span>
						</label>
						<input type="text" name="currency" value="<?php echo $currency; ?>"
							class="form-control col-md-7">

					</div>
					<div class="form-group">
						<label class="control-label" for="last-name">Expired Soon</label>
						<input type="text" name="expiredsoon" value="<?php echo $expiredsoon;?>"
							class="form-control col-md-7 date-picker">
					</div>

					

					
				</div>
		<!------------------ Third clumn ----------------------->
				<div class="col-md-4"><br/><br/>
			

					
				  
					
					
				</div>
				<div class="col-md-10">
					<div class="form-group">
							<label class="control-label " for="last-name">Address<span class="required">*</span>
							</label>
							<textarea name="address" required
								class="form-control col-md-7 col-xs-12"><?php echo $address;?></textarea>

						</div>
				</div>
				<div class="ln_solid"></div>
				<div class="form-group">
					<div class="col-md-6 col-sm-6 col-xs-12">
						<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
						<input type="hidden" name="mainImg" value="<?php echo $logo; ?>">
						<!-- <input type="reset" class="btn btn-primary" value="Reset"> -->
						<button type="submit" name="registration" class="btn btn-primary" value="registration"> <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span>  Update Informations</button>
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
