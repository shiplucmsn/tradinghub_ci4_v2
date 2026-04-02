
 	

 	<!-- banner section -->
 	<div class="slider">
 		<div class="slide current">
 			<div class="bg-layer">
 				<div class="content">
 					<h1><?php echo $bannerbackground->title;?></h1>
 					<p>
					 <?php echo substr($bannerbackground->details, 0, 400);?>
 					</p>
 					<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style mt-4">Learn More</a>
 				</div>
 			</div>
 		</div>
 	</div>
	 <style>
		 
		.slide:first-child {
		background: url(<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>) no-repeat center top/cover;
		}
	 </style>
 	<!-- //banner section -->

 	<!-- home about section -->
 	<section class="w3l-aboutblock py-5">
 		<div class="container py-md-5 py-4">
 			<div class="row">
 				<div
 					class="col-lg-6 left-wthree-img position-relative order-lg-first order-last mt-lg-0 mt-5 pb-lg-0 pb-5 mb-md-0 mb-4">
 					<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>" alt="" class="img-fluid">
 					<img src="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image)?>" style="width:50%;height:80%;" alt=""
 						class="img-fluid img-border position-absolute img-position mr-xl-5">
 				</div>
 				<div class="col-lg-6 about-right-faq align-self pl-lg-5 mt-xl-4 order-lg-last order-first">
 					 
 					<h3 class="title-style"> 		<?php echo substr($web_aboutData->title, 0, 200);?></h3>
 					<p class="ab-text mt-4 pt-lg-2">  <?php echo substr($web_aboutData->details, 0, 400);?></p>
 				 
 				 
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //home about section -->

 	<!-- services section -->
 	<section class="w3l-content-11-main">
 		<div class="content-design-11 py-5">
 			<div class="container py-md-5 py-4">
 				<div class="title-main text-center mx-auto mb-md-5 mb-4" style="max-width:600px;">
 					<p class="">What we do?</p>
 					<h3 class="title-style">Our <span>Services</span>
 					</h3>
 				</div>
 				<div class="content-sec-11">
 					<div class="row">
					 <?php foreach($web_serviceDataDeal->getResult() as $key=>$value){     ?>
 						<div class="col-lg-6">
 							<div class="services-single d-flex p-sm-5 p-4">
 								<div class="service-icon mr-sm-4 mr-3">
 								 
 								</div>
 								<div class="services-content">
 									<h5><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo substr($value->title, 0, 300);?></a></h5>
 									<p> <?php echo substr($value->details, 0, 200);?></p>
 									<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" class="btn read-button d-flex align-items-center mt-4 p-0">Read
 										More<i class="fas fa-angle-right"></i></a>
 								</div>
 							</div>
 						</div>
						 <?php }?>	
 					</div>
 					 
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //services section -->

 	<!-- service 3 grids -->
 	<section class="w3l-service-3 py-5">
 		<div class="container py-md-5 py-4">
 			<div class="title-main text-center mx-auto mb-md-5 mb-4" style="max-width:600px;">
 				<p class="">Services</p>
 				<h3 class="title-style">We Provide the Best <span>Services</span>
 				</h3>
 			</div>
 			<div class="row">
			 <?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
 				<div class="col-lg-4 col-md-6">
 					<div class="service-single-grid">
 						<div class="service-image">
 							<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" class="img-fluid"
 								alt="">
 						</div>
 						<div class="service-content p-4">
 							<h5 class="mb-2"><a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"><?php echo substr($value->title, 0, 30);?></a></h5>
 							<p><?php echo substr($value->details, 0, 300);?></p>
 						</div>
 					</div>
 				</div>
				 <?php }?>	
 			</div>
 		</div>
 	</section>
 	<!-- service 3 grids -->

  
 	<!-- middle -->
 	<div class="middle-inner py-5">
 		<div class="container py-md-5 py-4">
 			<div class="about-left text-center py-lg-4">
 				<h3 class="title-big">Extend Your Home With a Beautiful </h3>
 				<p >	 <?php echo substr($web_aboutData->subtitle, 0, 400);?>
 				</p>
 				<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style btn-style-white mt-sm-5 mt-4 mr-2">Get started</a>
 				<a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn btn-style mt-sm-5 mt-4">Contact Us</a>
 			</div>
 		</div>
 	</div>
 	<!-- //middle -->

 	<!-- testimonials section -->
 	<section class="w3l-clients py-5" id="testimonials">
 		<div class="container py-md-5 py-4">
 			<div class="title-main text-center mx-auto mb-5" style="max-width:600px;">
 				<p class="mt-2">Testimonials</p>
 				<h3 class="title-style">Happy With Customers & <span>Clients</span>
 				</h3>
 			</div>
 			<div class="row mt-4 py-md-2 mb-md-4">
			 <?php foreach($web_testimonialData->getResult() as $key=>$value){     ?>
 				<div class="item col-md-6 pl-md-0">
 					<div class="testimonial-content">
 						<div class="testimonial">
 							<blockquote>
 								<q><?php echo substr($value->title, 0, 300);?></q>
 							</blockquote>
 							<p> <?php echo substr($value->details, 0, 300);?></p>
 						</div>
 						<div class="bottom-info mt-4">
 							<div class="people-info align-self">
 								<h3>Johnson william</h3>
 								<ul class="d-flex">
 									<li><a href="#rating"><i class="fas fa-star"></i></a></li>
 									<li><a href="#rating"><i class="fas fa-star"></i></a></li>
 									<li><a href="#rating"><i class="fas fa-star"></i></a></li>
 									<li><a href="#rating"><i class="fas fa-star"></i></a></li>
 									<li><a href="#rating"><i class="fas fa-star"></i></a></li>
 								</ul>
 							</div>
 							<a class="comment-img mt-3" href="#url"><img
 									src="<?php echo base_url('uploads/images/website/'.$value->image)?>"
 									class="img-responsive" alt="placeholder image"></a>
 						</div>
 					</div>
 				</div>
				 <?php }?>	 
 			</div>
 		</div>
 	</section>
 	<!-- //testimonials section -->

 
