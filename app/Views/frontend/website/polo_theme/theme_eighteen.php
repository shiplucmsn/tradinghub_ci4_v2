 
 	<!--/grids-->
 	<section class="w3l-grids-3 py-5" id="about">
 		<div class="container py-md-5">
 			<div class="row bottom-ab-grids align-items-center">
 				<div class="col-lg-6 bottom-ab-left pr-lg-5">
 					<h6 class="sub-title">About Us</h6>
 					<h3 class="hny-title"> 	<?php echo substr($web_aboutData->title, 0, 200);?></h3>
 					<p class="my-3 pr-lg-4">  <?php echo substr($web_aboutData->details, 0, 400);?></p>
 					<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style btn-secondary mt-4">Read More</a>
 				</div>
 				<div class="col-lg-6 bottom-ab-right mt-lg-0 mt-5">
 					<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>" class="img-fluid" alt="">
 				</div>

 			</div>
 		</div>
 	</section>
 	<!--//grids-->
 	<!--/services-->
 	<section class="w3l-services1">
 		<div id="content-with-photo4-block" class="py-5">
 			<div class="container py-md-5">
 				<div class="cwp4-two row">
 					<div class="cwp4-text col-lg-4 mb-lg-0 mb-5">
 						<h6 class="sub-title">what We Do</h6>
 						<h3 class="hny-title">What We Offer for You</h3>
 						<p>	 <?php echo substr($bannerbackground->details, 0, 400);?>
 						</p>
 						<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style mt-lg-4 mt-2">Read More</a>
 					</div>
					 <?php foreach($web_serviceDataDeal->getResult() as $key=>$value){     ?>
 					<div class="cwp4-image col-lg-4 col-md-6">
 						<div class="grids4-info">
 							<a href="#"><img src="<?php echo base_url('uploads/images/website/'.$value->image)?>"
 									class="img-fluid" alt=""></a>
 							<div class="info-bg">
 								<h5><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo substr($value->title, 0, 200);?></a></h5>
 								 
 								<p><?php echo substr($value->details, 0, 100);?>
 								</p>
 								 
 							</div>
 						</div>
 					</div> 				 
					 <?php }?>	
 				</div>
 			</div>
 		</div>
 	</section>
 	<!--//services-->
 	<!-- stats -->
 	<section class="w3l-stats py-5" id="stats">
 		<div class="gallery-inner container py-lg-0 py-3">
 			<div class="row stats-con pb-lg-3">
 				<div class="col-lg-4 col-6 stats_info counter_grid">
 					<p class="counter">730</p>
 					<h4>Custom Products</h4>
 				</div>
 				<div class="col-lg-4 col-6 stats_info counter_grid1">
 					<p class="counter">680</p>
 					<h4>Our Farms</h4>
 				</div>
 				<div class="col-lg-4 col-6 stats_info counter_grid mt-lg-0 mt-5">
 					<p class="counter">812</p>
 					<h4>Happy Customers</h4>
 				</div>

 			</div>
 		</div>
 	</section>
 	<!-- //stats -->

  
 
 	<!-- //pricing11 -->
 	<!-- testimonials -->
 	<section class="w3l-clients" id="clients">
 		<!-- /grids -->
 		<div class="cusrtomer-layout py-5">
 			<div class="container py-lg-4 py-md-3 pb-lg-0">
 				<div class="heading text-center mx-auto">
 					<h6 class="sub-title text-center">Here’s what they have to say</h6>
 					<h3 class="hny-title mb-md-5 mb-4">our clients do the talking</h3>
 				</div>
 				<!-- /grids -->
 				<div class="testimonial-width mt-5">
 					<div id="owl-demo1" class="owl-two owl-carousel owl-theme">
					 <?php foreach($web_testimonialData->getResult() as $key=>$value){     ?>
 						<div class="item">
 							<div class="testimonial-content">
 								<div class="testimonial">
 									<blockquote>
 										<span class="fa fa-quote-left" aria-hidden="true"></span>
										 <?php echo substr($value->details, 0, 300);?>
 									</blockquote>
 									<div class="testi-des">
 										<div class="test-img"><img
 												src="<?php echo base_url('uploads/images/website/'.$value->image)?>"
 												class="img-fluid" alt="client-img">
 										</div>
 										<div class="peopl align-self">
 											<h3> <?php echo substr($value->title, 0, 30);?></h3>
 										 
 										</div>
 									</div>
 								</div>
 							</div>
 						</div>
						 <?php }?>	

 					</div>
 				</div>
 			</div>
 			<!-- /grids -->
 		</div>
 		<!-- //grids -->
 	</section>
 	<!-- //testimonials -->
 	<!-- home page video popup section -->
 	<section class="w3l-index5" id="about">
 		<div class="new-block py-5">
 			<div class="container py-lg-5">
 				<div class="middle-section text-center">
 					<div class="section-width">
 						<h6 class="sub-title text-center">Video</h6>
 						<h3 class="hny-title">People-oriented spaces that ensure the best quality of your everyday life
 						</h3>
 				 
 					</div>
 					<div class="history-info mt-5">
 						<div class="position-relative">
 							<img src="<?php echo base_url()?>web_asset/18/assets/images/banner3.jpg"
 								class="img-fluid radius-image video-popup-image" alt="video-popup">

 							<a href="#small-dialog"
 								class="popup-with-zoom-anim play-view text-center position-absolute">
 								<span class="video-play-icon">
 									<span class="fa fa-play"></span>
 								</span>
 							</a>

 							<!-- dialog itself, mfp-hide class is required to make dialog hidden -->
 							<div id="small-dialog" class="zoom-anim-dialog mfp-hide">
 								<iframe src="https://player.vimeo.com/video/23512331?title=0&byline=0&portrait=0"
 									frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
 							</div>
 						</div>
 					</div>

 					<!-- dialog itself, mfp-hide class is required to make dialog hidden -->
 					<div id="small-dialog" class="zoom-anim-dialog mfp-hide">
 						<iframe src="https://player.vimeo.com/video/23512331?title=0&byline=0&portrait=0"
 							frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //home page video popup section -->

 	<!--/get -->
 	<section class="w3l-grid-quote text-center py-5">
 		<div class="container py-3">
 			<h6 class="sub-title text-center">Work With Us</h6>
 			<h3 class="hny-title mb-md-5 mb-4">Let's start a Project! Hire Us.</h3>
 			<a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn btn-style btn-primary mr-2">Hire Us</a>
 			<a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn btn-style btn-outline-primary">Get in touch</a>
 		</div>
 	</section>
 	<!--//get -->
 
