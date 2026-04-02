
 	<!--banner-slider-->
 	<!-- main-slider -->
 	<section class="w3l-main-slider" id="home">
 		<div class="banner-content">
 			<div id="demo-1" 	
			 data-zs-src='["<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>"]'
 				data-zs-overlay="dots">
 				<div class="demo-inner-content">
 					<div class="container">
 						<div class="banner-infhny">
 							<span>Let's go, together.</span>
 							<h3> <?php echo $bannerbackground->title;?></h3>
 							<p class="pr-lg-5">	<?php echo substr($bannerbackground->details, 0, 200);?></p>

 						</div>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- /main-slider -->
 	<!-- //banner-slider-->
 	<!-- /specification-6-->
 	<section class="w3l-specification-6">
 		<div class="specification-6-mian py-5">
 			<div class="container py-lg-4">
 				<div class="row story-6-grids text-left">
 					<div class="col-lg-5 story-gd">
 						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>" class="img-fluid" alt="/">
 					</div>
 					<div class="col-lg-7 story-gd pl-lg-4">
 						<div class="title-content text-left">
 							<h6 class="sub-title">Our Company</h6>
 							<h3 class="hny-title"><?php echo substr($web_aboutData->title, 0, 200);?></h3>
 							<p class="mt-3">  <?php echo substr($web_aboutData->details, 0, 400);?></p>
 						</div>
 						<div class="skill_info mt-lg-5 mt-4">
 							<div class="stats_left">
 								<div class="counter_grid">
 									<div class="icon_info">
 										<p class="counter">165</p>
 										<h4>Daily Quotes</h4>

 									</div>
 								</div>
 							</div>
 							<div class="stats_left">
 								<div class="counter_grid">
 									<div class="icon_info">
 										<p class="counter">563</p>
 										<h4>Happy Clients</h4>

 									</div>
 								</div>
 							</div>
 							<div class="stats_left">
 								<div class="counter_grid">
 									<div class="icon_info">
 										<p class="counter">6063</p>
 										<h4>Total boxed moved</h4>

 									</div>
 								</div>
 							</div>
 						</div>

 					</div>

 				</div>
 			</div>
 		</div>
 	</section>
 
 	<!--/video-6-->
 	<section class="w3l-video-6">
 		<div class="container-fluid px-0">
 			<div class="history-info position-relative">
 				<div class="heading text-center mx-auto">
 					<div clas="position-relative">
 						<!--popup-->
 						<a href="#small-dialog" class="popup-with-zoom-anim play-view text-center position-absolute">
 							<span class="video-play-icon">
 								<span class="fa fa-play"></span>
 							</span>
 						</a>
 						<!-- dialog itself, mfp-hide class is required to make dialog hidden -->
 						<div id="small-dialog" class="zoom-anim-dialog mfp-hide">
 							<iframe src="https://player.vimeo.com/video/22385411" frameborder="0"
 								allow="autoplay; fullscreen" allowfullscreen></iframe>
 						</div>
 						<!--//popup-->
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!--//video-->

 	<!--/blog-grids-home-->
 	<section class="bloghny-gds py-5">
 		<div class="container py-lg-4">
 			<div class="title-content text-left mb-lg-5 mb-4">
 				<h6 class="sub-title">Services</h6>
 				<h3 class="hny-title">We can help you with</h3>
 				 
 			</div>
 			<div class="row text-left img-grids">
			 <?php foreach($web_serviceDataDeal3->getResult() as $key=>$value){     ?>
 				<div class="col-lg-4 col-md-6 col-sm-12">
 					<div class="ser-bg1">
 						<div class="p-md-5 p-3">
 							<h4><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo $value->title;?></a></h4>
 							<p><?php echo substr($value->details, 0, 300);?></p> 
 						</div>
 					</div>
 				</div>
			
				 <?php }?>	
 			</div>
			 <?php foreach($web_serviceDataDeal3->getResult() as $key=>$value){     ?>
			 <style>
					  .ser-bg1 {
						background: url(<?php echo base_url('uploads/images/website/'.$value->image)?>) no-repeat center;
						background-size: cover;
						min-height: 400px;
						position: relative;
						z-index: 0;
						display: grid;
						align-items: end;
						border-radius: 4px;
						}
				 </style>
 	  	 <?php }?>	
 		</div>
 	</section>
 	<!--//blog-grids-home-->

 	<!--/testimonials-->
 	<section class="w3l-companies-hny-6">
 		<!-- /grids -->
 		<div class="cusrtomer-layout py-5">
 			<div class="container py-lg-4">
 				<div class="title-content text-center mb-lg-5 mb-4">
 					<span class="sub-title">Testimonials</span>
 					<h3 class="hny-title two">Feedback from our Customers</h3>
 				</div>
 				<!-- /grids -->
 				<div id="owl-demo1" class="owl-carousel owl-theme">
				 <?php foreach($web_testimonialData->getResult() as $key=>$value){     ?>
				 <div class="item">
 						<div class="testimonial-content">
 							<div class="testimonial">
 								<div class="testi-des">
 									<div class="test-img"><img
 											src="<?php echo base_url('uploads/images/website/'.$value->image)?>"
 											class="img-fluid" alt="/">
 									</div>
 									<div class="peopl">
 										<h3><?php echo $value->title;?></h3>
 									 
 									</div>
 								</div>
 								<blockquote>
 									<p><?php echo substr($value->details, 0, 300);?></p>
 								</blockquote>

 							</div>
 						</div>
 					</div>
					 <?php }?>	
 				</div>
			
 			</div>
 			<!-- /grids -->
 		</div>
 		</div>
 		<!-- //grids -->
 	</section>
 	<!--//testimonials-->
 
