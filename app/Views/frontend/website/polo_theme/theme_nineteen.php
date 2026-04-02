
 	<!--Slider-->
 	<div class="slider">
 		<div class="callbacks_container">
 			<ul class="rslides callbacks callbacks1" id="slider4">
 		 
 			  
 				<li>
 					<div class="slider-img4">
 						<div class="dot">
 							<div class="container">
 								<div class="slider_banner_info_w3ls">
 									<h4 class="text-uppercase mb-3"> <?php echo substr($bannerbackground->title, 0, 400);?></h4>
 									<p>  <?php echo substr($bannerbackground->details, 0, 400);?></p>

 									<a href="<?php echo base_url('WebsiteTheme/about')?>" class="read" 
 										role="button">Read more </a>
 								</div>
 							</div>
 						</div>
 					</div>
 				</div>
 			</li>
 			<div class="clearfix"></div>
 		</ul>
 	</div>

	 <style>
		 .slider-img4 {
			background: url(<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>) no-repeat 0px 0px;
		}
	 </style>

 	<!--//Slider-->
 	<!-- //banner -->
 	<!-- welcome -->
 	<div class="welcome py-5" id="about">
 		<div class="container py-md-3">
 			<div class="row">
 				<div class="col-lg-6 welcome-w3lright">
 					<div class="video-grid-single-page-agileits">
 						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>" alt=""
 							class="img-responsive img-fluid" />
 					</div>
 				</div>
 				<div class="col-lg-6 welcome_left">
 					<h3 class="agileits-title">Welcome To Our <?php echo substr($web_aboutData->title, 0, 200);?></h3>
 					<h4> <?php echo substr($web_aboutData->subtitle, 0, 200);?></h4>
 					<p><?php echo substr($web_aboutData->details, 0, 400);?></p>
 				</div>
 			</div>
 			<div class="clearfix"> </div>
 		</div>
 	</div>
 	<!-- //welcome -->

 	<!-- services -->
 	<div class="services py-5" id="services">
 		<div class="container py-md-3">
 			<div class="w3-head-all mb-3 w3-head-col">
 				<h3>Our Services</h3>
 			</div>
 			<div class="row w3-services-grids mt-md-5 mt-3">
			 <?php foreach($web_serviceData->getResult() as $key=>$value){     ?>
 				<div class="col-md-4 w3l-services-grid">
 					 
 					<div class="agileits-services-info">
 						<h4 class="my-sm-3 my-2"><?php echo substr($value->title, 0, 300);?></h4>
 						<p> <?php echo substr($value->details, 0, 300);?> </p>
 					</div>
 				</div>
				 <?php }?>	
 			</div>
 		 
 		</div>
 	</div>
 	<!-- //services -->
 	<!-- team -->
 	<section class="team py-5" id="team">
 		<div class="container py-md-3">
 			<div class="w3-head-all mb-3">
 				<h3>Our Team</h3>
 			</div>
 			<div class="row text-center">
			 <?php foreach($web_expertData->getResult() as $key=>$value){     ?>
 				<div class=" col-md-3 col-sm-6 col-6 mb-md-0 mb-5 profile">
 					<div class="img-box">
 						<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="" class="img-fluid">
 						<ul class="text-center">
 							<li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
 							<li><a href="#"><span class="fab fa-twitter"></span></a></li>
 							<li><a href="#"><span class="fa fa-rss"></span></a></li>
 						</ul>
 					</div>
 					<h4 class="mt-3"> <?php echo substr($value->title, 0, 30);?></h4>
 					<p class="mt-2"> <?php echo substr($value->designation, 0, 30);?></p>
 				</div>
				 <?php }?>	
 			</div>
 		</div>
 	</section>
 	<!--//team -->

 	<!--/Gallry-->
 	<div class="banner-bottom py-5" id="gallery">
 		<div class="container py-md-3">
 			<div class="w3-head-all mb-3">
 				<h3>Our Gallery</h3>
 			</div>
 			<div class="row inner-sec">

			 <?php foreach($web_galleryData->getResult() as $key=>$value){     ?>
 				<div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 proj_gallery_grid" data-aos="zoom-in">
 					<div class="section_1_gallery_grid">
 						<a title="Donec sapien massa, placerat ac sodales ac, feugiat quis est."
 							href="<?php echo base_url('uploads/images/website/'.$value->image)?>" class="img-fluid">
 							<div class="section_1_gallery_grid1">
 								<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:300px;" alt=" "
 									class="img-fluid" />
 								<div class="proj_gallery_grid1_pos">
 									<h3><?php echo substr($value->title, 0, 30);?></h3>
 									<p><?php echo substr($value->details, 0, 200);?></p>
 								</div>
 							</div>
 						</a>
 					</div> 
 				</div>
				 <?php }?>	
 			</div>
 		</div>
 	</div>
 	<!--//gallery-->
 	<!-- odometer stats-->
 	<section class="odometer1">
 		<div class="layer py-5">
 			<div class="container py-md-3">
 				<div class="w3-head-all mb-3 w3-head-col">
 					<h3>Company Stats</h3>
 				</div>
 				<div class="row w3layouts_statistics_grid_right">
 					<div class="col-sm-3 col-6 text-center w3_stats_grid">
 						<h3 id="w3l_stats1" class="odometer">0</h3>
 						<p class="mt-2">Branches</p>
 					</div>
 					<div class="col-sm-3 col-6 text-center w3_stats_grid">
 						<h3 id="w3l_stats2" class="odometer">0</h3>
 						<p class="mt-2">Clients</p>
 					</div>
 					<div class="col-sm-3 col-6 mt-sm-0 mt-4 text-center w3_stats_grid">
 						<h3 id="w3l_stats3" class="odometer">0</h3>
 						<p class="mt-2">Team</p>
 					</div>
 					<div class="col-sm-3 col-6 mt-sm-0 mt-4 text-center w3_stats_grid">
 						<h3 id="w3l_stats4" class="odometer">0</h3>
 						<p class="mt-2">Reviews</p>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //odometer stats -->

 

 	<!--reviews_sec-->
 	<section class="banner-bottom reviews_sec py-5" id="testimonials">
 		<div class="container py-md-3">
 			<div class="w3-head-all mb-3 w3-head-col">
 				<h3>Testimonial</h3>
 			</div>
 			<div class="inner-sec">
 				<div class="flexslider mx-auto">
 					<ul class="slides">
					 <?php foreach($web_galleryData->getResult() as $key=>$value){     ?>
					 	<li>
 							<div class="row">
 								<div class="col-md-3 testimonials_grid-inn">

 									<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=" "
 										class="img-fluid" />
 								</div>
 								<div class="col-md-9 testimonials_grid text-left">
 									<h3><?php echo substr($value->title, 0, 30);?>

 									</h3>
 								 
 									<p><span>"</span> <?php echo substr($value->details, 0, 400);?><span>"</span></p>
 								</div>
 							</div>
 						</li>
						 <?php }?>	
 					</ul>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!---->
 	<!--//main-->

 	<!-- Contact-form -->
 	<div class="contact py-5" id="contact">
 		<div class="container  py-md-3">
 			<div class="w3-head-all mb-3 w3-head-col">
 				<h3>Contact us</h3>
 			</div>
 			<div class="address-below">
 				<div class="contact-icons text-center row">
 					<div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
 						<div class="icon_grid_left">
 							<span class="fas fa-map-marker" aria-hidden="true"></span>
 						</div>
 						<div class="address-gried">
 							<p>333 Broome St<span>New York,Ny 10002,</span></p>
 						</div>
 						<div class="clearfix"> </div>
 					</div>
 					<div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
 						<div class="icon_grid_left">
 							<span class="fas fa-phone" aria-hidden="true"></span>
 						</div>
 						<div class="address-gried">
 							<p>+(000) 123 4565 32 <span>+(010) 123 4565 35</span></p>
 						</div>
 						<div class="clearfix"> </div>
 					</div>
 					<div class="col-md-4 col-sm-4 col-xs-4 footer_grid_left">
 						<div class="icon_grid_left">
 							<span class="fas fa-envelope-open" aria-hidden="true"></span>
 						</div>
 						<div class="address-gried">
 							<p><a href="mailto:info@example.com">info@example1.com</a>
 								<span><a href="mailto:info@example.com">info@example2.com</a></span>
 							</p>
 						</div>
 					</div>
 					<div class="clearfix"> </div>
 				</div>
 			</div>
 			<div class="w3layouts_mail_grid_right">
 				<form action="#" method="post">
 					<div class="row contact-grids">
 						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
 							<input type="text" name="Name" placeholder="Name" required="">
 						</div>
 						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
 							<input type="email" name="Email" placeholder="Email" required="">
 						</div>
 						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
 							<input type="text" name="Telephone" placeholder="Telephone" required="">
 						</div>
 						<div class="col-md-6 col-xs-6 wthree_contact_left_grid">
 							<input type="text" name="Subject" placeholder="Subject" required="">
 						</div>
 						<div class="clearfix"> </div>
 						<textarea name="Message" placeholder="Message..." required=""></textarea>
 						<input type="submit" value="Submit">
 						<input type="reset" value="Clear">
 					</div>
 				</form>
 			</div>
 		</div>
 	</div>
 	<!--map-->
 	<div class="map">
 		<iframe
 			src="<?php echo $web_contactdata->maplink;?>"></iframe>
 	</div>
 	<!-- //map-->
 	<!-- //Contact-form -->
 
