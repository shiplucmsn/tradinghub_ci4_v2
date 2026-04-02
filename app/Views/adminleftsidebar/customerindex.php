<style>
	
</style>
<div class="row">
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 settingcolpart" style="padding:5px;"></div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('CustomerController/customer_list');?>" class="btn btn-default btn-block btn-lg text-center buttoniconone">
		   <img src="<?php echo base_url('uploads/images/setting/customerlist.png')?>" alt="customer_list"	style="height:70px;">
		   <p>Customer List</p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('CustomerController/customer_registration'); ?>" class="btn btn-default btn-block btn-lg text-center buttoniconone">
		   <img src="<?php echo base_url('uploads/images/setting/customerlist.png')?>" alt="customer_registration"	style="height:70px;">
		   <p>New Customer</p>
		</a>
	</div>
</div>

<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 quicks" style="">
		<div class="text-center quicklink"> Quick Links</div>
	</div>
</div>
<?php echo view($quicklink);?>

 
