
<div class="row">
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">		
	  	 <a href="<?php echo base_url('configuration/configuration');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/setting.png')?>" alt="setting"	style="height:70px;">
		   <p> General Settings </p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">		
	  	 <a href="<?php echo base_url('configuration/themeSetting');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('assets/icons/themesetting.png')?>" alt="setting"	style="height:70px;">
		   <p> Theme Settings </p>
		</a>
	</div>	 
	 
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('configuration/passwordChange');?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('uploads/images/setting/password.png')?>" alt="password"	style="height:70px;">
		   <p> Change Password </p>
		</a>
	</div>	 
	 
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('CustomerController/discounttype')?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('assets/icons/discount.png')?>" alt=" Discount Type Create"	style="height:70px;">
		   <p> Discount Type</p>
		</a>
	</div>	 
	 
	<!-- <div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php //echo base_url('assets/icons/reset.png')?>" alt="setting"	style="height:70px;">
		   <p>Reset Settings </p>
		</a>
	</div>	 -->
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('sms/index')?>" class="btn btn-default btn-block btn-lg text-center buttoniconfour">
		   <img src="<?php echo base_url('assets/icons/sms.png')?>" alt="setting"	style="height:70px;">
		   <p>SMS Template </p>
		</a>
	</div>	  

</div>
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 quicks" style="">
		<div class="text-center quicklink"> Quick Links</div>
	</div>
</div>
 
<?php echo view($quicklink);?>

 
