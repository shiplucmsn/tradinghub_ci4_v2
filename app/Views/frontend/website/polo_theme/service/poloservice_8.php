 

<div class="banner">
</div>
<!-- services -->
<div class="services">
	<div class="container">
		<div class="w3-agileits-heading">
			<h3 class="title">Our Services</h3>
		</div>
		<div class="wthree-services-grids">
			<?php foreach($web_serviceData->getResult() as $value){?>
			<div class="col-sm-3 wthree-services">
				<div class="wthree-services-grid">
					<div class="wthree-services-info">
						 
						<h4><?php echo $value->title;?></h4>
						<div class="w3ls-border"> </div>
					</div>
					<div class="wthree-services-captn">
						<h4><?php echo $value->title;?></h4>
						<?php echo  substr($value->details,0,100);?> <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>">Details</a>
					</div>
				</div>
			</div>
			<?php } ?>
			<div class="clearfix"> </div>
		</div>
	 
	</div>
</div>
<!-- //services -->
 
 
