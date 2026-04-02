

 	<!-- banner section -->
 	<section id="home" class="w3l-banner py-5">
 		<div class="container py-lg-5 py-md-4">
 			<div class="row align-items-center">
 				<div class="col-lg-6 col-sm-12 mt-lg-0 mt-4">
 					<span class="title-small mb-2"><?php echo $bannerbackground->title;?></span>
 					<h3 class="mb-2 title-big mb-4">			 	<?php echo substr($bannerbackground->details, 0, 200);?> </p>
 					<div class="mt-sm-5 mt-4">
 						<a class="btn btn-outline-primary btn-style mr-2" href="<?php echo base_url('WebsiteTheme/about')?>"> See how <span
 								class="fa fa-chevron-right"></span></a>
 						<a class="btn btn-primary btn-style" href="<?php echo base_url('WebsiteTheme/contact')?>"> Get a Quote </a>
 					</div>
 				</div>
 				<div class="col-lg-6 col-md-8 col-sm-10 mt-lg-0 mt-5">
 					<div class="img-effect text-lg-center">
 						<img src="<?php echo base_url()?>web_asset/12/assets/images/banner.png" alt="banner"
 							class="img-fluid">
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //banner section -->
 	<section class="w3l-homeblock1" id="features">
 		<div class="w3-services-ab py-5">
 			<div class="container py-lg-5 py-md-4">
 				<span class="title-small text-center mb-2">Iterative process</span>
 				<h3 class="title-big text-center mb-5">Our Key features</h3>
 				<div class="w3-services-grids">
 					<div class="row w3-services-right-grid">
 						<div class="col-lg-4">
 							<img src="<?php echo base_url()?>web_asset/12/assets/images/mobile.png" alt=""
 								class="img-fluid" />
 						</div>
 						<div class="col-lg-8 mt-lg-0 mt-5">
 							<div class="fea-gd-vv row">
							 <?php foreach($web_serviceDataDeal->getResult() as $key=>$value){     ?>
							 	<div class="col-md-6">
 									<div class="float-lt feature-gd color-orange">
 										<div class="icon">
 											<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>"
 												alt="" class="img-fluid" />
 										</div>
 										<div class="icon-info">
 											<h5><?php echo $value->title;?> </h5>
 											<p><?php echo substr($value->details, 0, 300);?></p>

 										</div>
 									</div>
 								</div>
								 <?php }?>	
 							</div>
 						</div>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>

 	<!-- /bottom-grids-->
 	<section class="w3l-bottom-grids-6 py-5">
 		<div class="container py-lg-5 py-md-4">
 			<span class="title-small text-center mb-2">Achieve online success</span>
 			<h3 class="title-big text-center mb-5">Guiding your business</h3>
 			<div class="grids-area-hny main-cont-wthree-fea row">
			 <?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
 				<div class="col-lg-4 col-md-6 grids-feature">
 					<div class="area-box">
 					 
 						<h4><a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>" class="title-head"><?php echo $value->title;?> </a></h4>
 						<p> <?php echo substr($value->details, 0, 300);?></p>
 					</div>
 				</div> 
				 <?php }?>	
 			</div>
 		</div>
 	</section>
 	<!-- //bottom-grids-->
 	<!-- home page block2 grids -->
 	<section class="w3l-grids-3 py-5">
 		<div class="container py-lg-5 py-md-4">
 			<div class="row bottom-ab-grids">

 				<div class="col-lg-6 bottom-ab-left">
 					<h3 class="title-big mb-4"><?php echo substr($web_aboutData->title, 0, 200);?></h3>
 					<p class=""> <?php echo substr($web_aboutData->details, 0, 400);?> </p>
 				 
 					<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style btn-primary mt-lg-5 mt-4">Read More</a>
 				</div>
 				<div class="col-lg-6 client-grids mt-lg-0 mt-5">
 					<div class="clients-grid align-self">
					 <?php foreach($web_clientData->getResult() as $key=>$value){     ?>
 						<div class="icon">
 							<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=""
 								class="img-fluid">
 						</div>
						 <?php }?>	
 					</div>
 				</div>
 			</div>
 		</div>
 		</div>
 	</section>
 	<!-- //home page block2 grids -->

 	<!-- stats -->
 	<section class="w3l-stats py-5" id="stats">
 		<div class="gallery-inner container py-lg-5 py-md-4">
 			<div class="row stats-con">
 				<div class="col-md-3 col-6 stats_info counter_grid">
 					<p class="counter">86</p>
 					<h3>Apps developed</h3>
 				</div>
 				<div class="col-md-3 col-6 stats_info counter_grid1">
 					<p class="counter">3825</p>
 					<h3>Websites designed</h3>
 				</div>
 				<div class="col-md-3 col-6 stats_info counter_grid mt-md-0 mt-4">
 					<p class="counter">1300</p>
 					<h3>Happy clients</h3>
 				</div>
 				<div class="col-md-3 col-6 stats_info counter_grid2 mt-md-0 mt-4">
 					<p class="counter">45</p>
 					<h3>Web designers</h3>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //stats -->
 
 
 	<div class="w3l-follow-social py-5">
 		<div class="container">
 			<div class="social-accounts">
 				<div class="align-self">
 					<h4>Don’t miss to follow us on our Social networks.</h4>
 				</div>
 				<div class="text-lg-right">
 					<ul class="social-icons">
 						<li class="facebook">
 							<a href="#link" title="Facebook">
 								<span class="fa fa-facebook" aria-hidden="true"></span>
 							</a>
 						</li>
 						<li class="twitter">
 							<a href="#link" title="Twitter">
 								<span class="fa fa-twitter" aria-hidden="true"></span>
 							</a>
 						</li>
 						<li class="dribbble">
 							<a href="#link" title="Dribbble">
 								<span class="fa fa-dribbble" aria-hidden="true"></span>
 							</a>
 						</li>
 						<li class="google mr-0">
 							<a href="#link" title="Google">
 								<span class="fa fa-google" aria-hidden="true"></span>
 							</a>
 						</li>
 					</ul>
 				</div>
 			</div>

 		</div>
 	</div>
 	
