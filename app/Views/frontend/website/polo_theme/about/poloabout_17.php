 
 

 	<!-- inner banner -->
 	<section class="inner-banner py-lg-4 pt-lg-0 pt-5">
 		<div class="w3l-breadcrumb py-5 mt-lg-0 mt-3">
 			<div class="container py-xl-5 py-md-4">
 				<h4 class="inner-text-title font-weight-bold mb-md-2 mb-1">About Us</h4>
 				<ul class="breadcrumbs-custom-path">
 					<li><a href="<?php echo base_url('/');?>">Home</a></li>
 					<li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span>About Us</li>
 				</ul>
 			</div>
 		</div>
 	</section>
 	<!-- //inner banner -->

 	<!-- about section -->
 	<section class="w3l-features-6 pt-5">
 		<div class="container pt-md-5 pt-4">
 			<div class="row">
 				<div class="col-lg-5 w3l-features-6-left order-lg-first order-last text-center">
 					<img src="<?php echo base_url('uploads/images/website/'.$wimage);?>" class="img-fluid" alt="" />
 				</div>
 				<div class="col-lg-7 w3l-features-6-right order-lg-last order-first mb-lg-0 mb-4">
 					<div class="title-main text-center mx-auto mb-sm-5 mb-4" style="max-width:600px;">
 						<p class="mt-md-2">About Us</p>
 						<h3 class="title-style"><?php echo $wtitle; ?> 
 						</h3>
 					</div>
 					<div class="row mt-5 pt-lg-4">
					 <?php foreach($web_serviceData->getResult() as  $value){ ?>
 						<div class="col-sm-6 w3l-features-6-sub d-flex">
 							<div class="mr-3">
 								<i class="fas fa-thumbs-up"></i>
 							</div>
 							<div class="">
 								<h5 class="w3l-feature-text mb-3"><?php echo $value->title;?></h5>
 								<p><?php echo    substr($value->details,0,50);?></p>
 							</div>
 						</div> 

						 <?php } ?>
					</div>
 					 
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //about section -->

 

 	<!-- team section -->
 	<section class="w3l-team py-5">
 		<div class="container py-md-5 py-4">
 			<div class="title-main text-center mx-auto mb-md-5 mb-4" style="max-width:500px;">
 				<p class="">Team</p>
 				<h3 class="title-style">Meet Our Excellent <span>Team</span>
 				</h3>
 			</div>
 			<div class="row team-row pt-lg-3">
			 <?php foreach($web_expertData->getResult() as  $value){ ?>
				 <div class="col-lg-3 col-sm-6 team-wrap">
 					<div class="team-info">
 						<div class="column position-relative img-circle">
 							<a href="#url"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
 									class="img-fluid team-image" /></a>
 						</div>
 						<div class="column-btm">
 							<h3 class="name-pos"><a href="#url"><?php echo $value->title;?></a></h3>
 							<p><?php echo $value->designation;?></p>
 							<div class="social">
 								<a href="#facebook" class="facebook"><i class="fab fa-facebook-f"></i></a>
 								<a href="#twitter" class="twitter"><i class="fab fa-twitter"></i></a>
 							</div>
 						</div>
 					</div>
 				</div>
 				<!-- end team member -->
				 <?php } ?>
 				 
 			</div>
		
 		</div>
 	</section>
 	<!-- //team section -->

 	<!-- content section -->
 	<section class="w3l-content-sec py-5" id="testimonials">
 		<div class="container py-md-5 py-4">
 			<div class="title-main text-center mx-auto mb-lg-5 pb-lg-5" style="max-width:600px;">
 				<p class="mt-2 text-white"><?php echo $web_serviceDataDealBackground->title;?></p>
 				<h3 class="title-style text-white"> <?php echo $web_serviceDataDealBackground->details;?> 
 				</h3>
 			</div>
 		</div>
 	</section>

 	<section class="top-content-w3l">
 		<div class="container">
 			<div class="row justify-content-center">
			 <?php foreach($web_serviceData->getResult() as $value){?>
			 <div class="col-lg-4 col-sm-6">
 					<div class="grid-content-spe"> 					 
 						<h4><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo $value->title;?></a></h4>
 						<p>  <?php echo    substr($value->details,0,50);?></p>
 						<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" class="btn btn-style mt-5">Learn More</a>
 					</div>
 				</div>
				 <?php } ?>
 			</div>
			
 		</div>
 	</section>
 	<!-- //content section -->


 	<!-- testimonials section -->
 	<section class="w3l-clients py-5" id="testimonials">
 		<div class="container py-md-5 py-4">
 			<div class="title-main text-center mx-auto mb-5" style="max-width:600px;">
 				<p class="mt-2">Testimonials</p>
 				<h3 class="title-style">Happy With Customers & <span>Clients</span>
 				</h3>
 			</div>
 			<div class="row mt-4 py-md-2 mb-md-4">
				 <?php foreach($web_testimonialData->getResult() as $value){?>
					<div class="item col-md-6 pl-md-0">
						<div class="testimonial-content">
							<div class="testimonial">
								<blockquote>
								 
								</blockquote>
								<p><?php echo $value->details;?></p>
							</div>
							<div class="bottom-info mt-4">
								<div class="people-info align-self">
									<h3><?php echo $value->title;?></h3>
									 
								</div>
								<a class="comment-img mt-3" href="#url">
									<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
										class="img-responsive" alt="placeholder image"></a>
							</div>
						</div>
					</div>
					<?php } ?>
 			</div>
 		</div>
 	</section>
 	<!-- //testimonials section -->

 
 
