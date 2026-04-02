
 	<!--/w3l-banner-content-->
 	<div class="banner-w3l-main">
 		<div class="w3l-banner-content">
 			<div class="container">
 				<div class="bannerhny-info text-center">
 					<h6 class="title-subhny mb-2"><?php echo substr($bannerbackground->title, 0, 400);?></h6>
 					<h3 class=""> <?php echo substr($bannerbackground->details, 0, 400);?></h3>
 					<a class="btn btn-style btn-white mt-sm-5 mt-4" href="<?php echo base_url('WebsiteTheme/about')?>">
 						Read More</a>
 				</div>
 			</div>
 		</div>
 		<!-- home page block1 -->
 		<section class="home-services pt-lg-0">
 			<div class="container">
 				<div class="row">
				 <?php foreach($web_serviceDataDeal3->getResult() as $key=>$value){     ?>
				 	<div class="col-lg-4 col-md-6 col-sm-12">
 						<div class="box-wrap">
 							<div class="box-wrap-grid">
 								<div class="icon">
 									<span class="fa fa-users"></span>
 								</div>
 								<div class="info">
 								 
 									<h4><a href="#url"><?php echo substr($value->title, 0, 300);?></a></h4>
 								</div>
 							</div>
 							<p class="mt-3"> <?php echo substr($value->details, 0, 300);?>
 							</p>
 						</div>
 					</div>
					 <?php }?>	
 				</div>
 			</div>
 		</section>
 		<!-- //home page block1 -->
 	</div>
	 <style>
		 .banner-w3l-main{
				z-index: 0;
				position: relative;
				display: grid;
				align-items: center;
				background-size: cover;
				-ms-background-size: cover;
				background-image: linear-gradient(to right, rgb(3 15 39 / 69%), rgb(3 15 39 / 70%)), url(<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>);
				background-repeat: no-repeat, no-repeat, no-repeat;
				background-position: top;
				background-attachment: fixed;
				min-height: 710px;
				}

	 </style>
 	<!--//w3l-banner-content-->

 	<!-- banner bottom shape -->
 	<div class="position-relative">
 		<div class="shape overflow-hidden">
 			<svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
 				<path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
 			</svg>
 		</div>
 	</div>
 	<!-- banner bottom shape -->

 	<!--/w3l-content-1-->
 	<div class="w3l-content-1 py-5">
 		<div class="container py-lg-5 py-md-4 py-2">
 			<div class="row w3l-content-inf mt-lg-5 pt-lg-5">
 				<div class="col-lg-5 w3l-content-left mt-lg-4">
 					<h6 class="title-subhny mb-2">About Us</h6>
 					<h3 class="title-w3l mb-4">  <?php echo substr($web_aboutData->subtitle, 0, 200);?></h3>
 				</div>
 				<div class="col-lg-7 w3l-content-right pl-lg-5 mt-lg-4">
 					<p class="para-sub pr-lg-5 mt-md-4 mt-3 mx-auto">  <?php echo substr($web_aboutData->details, 0, 400);?>
 					</p> 		 
 					<a class="btn btn-style btn-outline-light mt-sm-5 mt-4 mr-2" href="<?php echo base_url('WebsiteTheme/about')?>">
 						Read More</a>
 				</div>
 			</div>
 		</div>
 	</div>
 	<!--//w3l-content-1-->
 	<!-- /w3l-content-2-->
 	 
 	<!-- /w3l-content-4-->
 	<section class="w3l-content-4 py-5" id="features">
 		<div class="content-4-main py-lg-5 py-md-4">
 			<div class="container">
 				<div class="title-content text-center">
 					<h6 class="title-subhny">Extraordinary Services</h6>
 					<h3 class="title-w3l mb-sm-5 mb-4 pb-lg-2">Our Services.</h3>
 				</div>
 				<div class="content-info-in row">
 					<div class="content-left col-lg-">
					 <?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
 						<div class="row content4-right-grids mb-sm-5 mb-4">
 							<div class="col-lg-2 col-3 content4-right-icon">
 								<div class="content4-icon icon-clr1">
									 <?php if($value->image){?>
									<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=""
								class="img-responsive img-fluid" />	
								<?php }else{?>
									<img src="<?php echo base_url('asset/images/noimage.png')?>" alt=""
								class="img-responsive img-fluid" />	
									<?php }?>
 								</div>
 							</div>
 							<div class="col-lg-10 col-9 content4-right-info pl-4">
 								<h6><a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"><?php echo substr($value->title, 0, 300);?></a></h6>
 								<p><?php echo substr($value->details, 0, 300);?></p>
 							</div>
 						</div>
						 <?php }?>	
 					</div>
 			
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //w3l-content-4-->
 
 	<!--/Blog-Posts-->
 	<section class="w3l-blog py-5" id="blog">
 		<div class="container py-lg-5 py-md-4 py-2">
 			<div class="title-content text-center">
 				<h6 class="title-subhny text-center">Latest News</h6>
 				<h3 class="title-w3l pb-sm-o pb-2 text-center">Blog Posts</h3>
 			</div>
 			<div class="row inner-sec-w3ls">
 				<!--/services-grids-->
				 <?php foreach($web_blogData->getResult() as $key=>$value){     ?>
 				<div class="col-lg-4 col-md-6 about-in blog-grid-info text-left mt-5">
 					<div class="card img">
 						<div class="card-body img">
 							<a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id)?>" class="d-block">
 								<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=""
 									class="img-fluid radius-image">
 							</a>
 							<div class="blog-des mt-4">
 								<h6 class="card-cap mb-2"><a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id)?>"><?php echo substr($value->title, 0, 300);?></a></h6>
 								<h5 class="card-title mb-2"><a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id)?>"> <?php echo substr($value->details, 0, 300);?></a>
 								</h5>
 						 
 								 

 							</div>
 						</div>
 					</div>
 				</div>
				 <?php }?>	
 			</div>
 		</div>
 		</div>
 	</section>
 	<!--//Blog-Posts-->
 
 	<!-- testimonials section -->
 	<section class="w3l-clients w3l-test pb-5" id="testimonials">
 		<div class="midd-w3 py-5">
 			<div class="container py-lg-5 py-md-4 pt-2 pb-lg-5">
 				<div class="title-content text-center">
 					<h6 class="title-subhny text-center">Happy Clients</h6>
 					<h3 class="title-w3l mb-sm-5 mb-4 pb-sm-o pb-2 text-center">What Our Clients Say</h3>
 				</div>
 				<div id="owl-demo2" class="owl-carousel owl-theme mt-4 py-md-2 mb-md-4">
				 <?php foreach($web_testimonialData->getResult() as $key=>$value){     ?>
 					<div class="item">
 						<div class="testimonial-content">
 							<div class="testimonial">
 								<blockquote>
 									<q><?php echo substr($value->details, 0, 300);?> </q>
 								</blockquote>
 						 
 							</div>
 							<div class="bottom-info mt-4">
 								<a class="comment-img" href="#url"><img
 										src="<?php echo base_url('uploads/images/website/'.$value->image)?>" 	class="img-responsive" alt="placeholder image"></a>
 								<div class="people-info align-self">
 									<h3><?php echo substr($value->title, 0, 300);?></h3>
 								 
 								</div>
 							</div>
 						</div>
 					</div>
					 <?php }?>	
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //testimonials section -->

 	
