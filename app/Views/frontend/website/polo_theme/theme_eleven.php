
 	<!--//Header-->
 	<!-- banner-w3-agileits-btm -->
 	<div class="banner-w3-agileits-btm">
 		<div class="container">
 			<h3 class="tittle-w3layouts">About Us</h3>
 			<div class="banner-w3-agileits-btm-main">
 				<div class="banner-w3-agileits-btm-right">
				 <?php foreach($web_serviceDataDeal3->getResult() as $key=>$value){     ?>
 					<h6><?php echo $value->title;?>
 						<span class="fa fa-leaf" aria-hidden="true"></span>
 					</h6>
 					<p class="paragraph-w3-agile">  <?php echo substr($value->details, 0, 200);?></p>
						 <?php }?>	
 				</div>
 				<div class="banner-w3-agileits-btm-left">
 					<div class="banner-w3-agileits-btm-top">
 						<div class="banner-w3-agileits-btm-inner a1">
 							<h6><?php echo substr($web_aboutData->title, 0, 200);?></h6>
							 <?php echo substr($web_aboutData->details, 0, 400);?>
 							<a href="<?php echo base_url('WebsiteTheme/about')?>" class="text-btn">Know More</a>
 						</div>
 						<div class="banner-w3-agileits-btm-inner a2">

 						</div>
 					</div>
 					 <style>
						  .a2 {
								background: url(<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>) no-repeat 0px 0px;
								background-size: cover;
								-webkit-background-size: cover;
								-moz-background-size: cover;
								-o-background-size: cover;
								-ms-background-size: cover;
								background-position: center;
							}
					  </style>
 				</div>
 			</div>
 		</div>
 	</div>
 	<!-- //banner-w3-agileits-bottom -->
 	<!-- stats -->
 	<div class="stats">
 		<div class="container-fluid">
 			<h3 class="tittle-w3layouts white-clr">Immaculate Best Sellers</h3>
 			<div class="stats-inner-agileits-w3layouts">
 				<div class="col-md-3 col-sm-6 stat-grids">
 					<div class="stats-text">
 						<p class="counter">1,546</p>
 						<h3>Tables</h3>
 					</div>
 				</div>
 				<div class="col-md-3 col-sm-6 stat-grids">
 					<div class="stats-text">
 						<p class="counter">2,879</p>
 						<h3>Chairs & Armchairs</h3>
 					</div>
 				</div>
 				<div class="col-md-3 col-sm-6 stat-grids">
 					<div class="stats-text">
 						<p class="counter">1,546</p>
 						<h3>Sofas & Couches</h3>
 					</div>
 				</div>
 				<div class="col-md-3 col-sm-6 stat-grids">
 					<div class="stats-text">
 						<p class="counter">953</p>
 						<h3>Outdoor Furniture</h3>
 					</div>
 				</div>
 				<div class="clearfix"> </div>
 			</div>
 		</div>
 	</div>
 	<!-- //stats -->
 	<!-- What-we-do -->
 	<div class="what-wedo-w3ls">
 		<div class="container">
 			<h3 class="tittle-w3layouts">Customers Feedback</h3>
 			<div class="wedo-main">
 				<div class="wedo-left">
 					<!-- Clients -->
 					<h4 class="sub-hdng">Our Clients Saying About Us</h4>
 					<div class="flexslider">
 						<ul class="slides">
						 <?php foreach($web_testimonialData->getResult() as $key=>$value){     ?>
						 	<li>
 								<div class="banner-w3-agileits-bottom-2">
 									<div class="footer-w3-gridsd-main">
 										<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=" "
 											class="img-responsive">
 										<h4><?php echo $value->title;?> </h4>
 										<p class="paragraph-w3-agile"> <?php echo substr($value->details, 0, 300);?></p>
 									</div>
 								</div>
 							</li>
							 <?php }?>	
 						</ul>
 					</div>
 					<div class="clear"> </div>
 					<!--// Clients -->
 				</div>
 			 
 			</div>
 		</div>
 	</div>
 	<!--// What-we-do -->

 	
