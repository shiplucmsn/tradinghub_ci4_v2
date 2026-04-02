<style>
	
</style>
<div class="row">
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 settingcolpart" style="padding:5px;"></div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('sell/sattlementlist');?>" class="btn btn-default btn-block btn-lg text-center buttoniconone">
		   <img src="<?php echo base_url('uploads/images/setting/sattlement.png')?>" alt="sattlementlist"	style="height:70px;">
		   <p>Sattlement Print</p>
		</a>
	</div>
	<div class="col-md-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
	  	 <a href="<?php echo base_url('sell/createsattlement'); ?>" class="btn btn-default btn-block btn-lg text-center buttoniconone">
		   <img src="<?php echo base_url('uploads/images/setting/sattlement.png')?>" alt="createsattlement"	style="height:70px;">
		   <p>Create</p>
		</a>
	</div>
</div>

<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 quicks" style="">
		<div class="text-center quicklink"> Quick Links</div>
	</div>
</div>
<?php echo view($quicklink);?>

 
