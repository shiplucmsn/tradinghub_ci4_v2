 
 <div class="banner">
 	<h2>Services</h2>
 	<p><a href="<?php echo base_url('/')?>">Home »</a> Services </p>
 </div>
 <!--//banner -->

 <!-- services -->
 <div class="services">
 	<div class="container">
 		<h3 class="heading">Professional Services</h3>
 		<div class="service_grids">
		 <?php foreach($web_serviceData->getResult() as $value){?>
 			<div class="col-md-3 service_grid2">
 				<h3><?php echo $value->title;?></h3>
				 <?php echo  substr($value->details,0,100);?>
 				<div class="read">
 					<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" >Read more »</a>
 				</div>
 			</div>
			 <?php } ?>
 			<div class="clearfix"></div>
 		</div>
 	</div>
 </div>
 <!-- //services -->

  
