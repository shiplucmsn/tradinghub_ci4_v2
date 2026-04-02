 
 <!-- /breadcrumbs -->
 <nav id="breadcrumbs" class="breadcrumbs">
 	<div class="container page-wrapper">
 		<a href="<?php echo base_url('/')?>">Home</a> » <span class="breadcrumb_last"
 			aria-current="page">Services</span>
 	</div>
 </nav>
 <!-- //breadcrumbs -->
 <!-- services block1 -->
 <div class="w3-services py-5">
 	<div class="container py-lg-4">
 		<div class="row w3-services-grids">
		
 			<div class="col-lg-12 w3-services-right-grid mt-lg-0 mt-5 pl-lg-5">
 				<div class="row w3-icon-grid-gap1">
				 <?php foreach($web_serviceData->getResult() as $value){?>
				 	<div class="col-md-6 col-sm-6 w3-icon-grid1">
 						<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>">
 							 
 							<h4><?php echo $value->title;?></h4>
 							<div class="clearfix"></div>
 						</a>
 						<p><?php echo $value->details;?></p>
 					</div>
					 <?php } ?>
 				</div>
 			</div>
			
 		</div>
 	</div>
 </div>
 <!-- //services block1 -->
 
