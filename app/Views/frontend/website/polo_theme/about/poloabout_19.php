 
 <!-- //banner -->
 <!-- welcome -->
 <div class="welcome py-5" id="about">
 	<div class="container py-md-3">
 		<div class="row">
 			<div class="col-lg-6 welcome-w3lright">
 				<div class="video-grid-single-page-agileits">
 					<img src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt=""
 						class="img-responsive img-fluid" />
 				</div>
 			</div>
 			<div class="col-lg-6 welcome_left">
 				<h3 class="agileits-title">Welcome To Our <?php echo $wtitle; ?></h3>
 				<h4> <?php echo $wsubtitle; ?></h4>
 				<?php echo $wdetails; ?>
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
 			<?php foreach($web_serviceData->getResult() as  $value){ ?>
 			<div class="col-md-4 w3l-services-grid">
 				<div class="w3ls-services-img">
 					<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
 						class="img-fluid" />
 				</div>
 				<div class="agileits-services-info">
 					<h4 class="my-sm-3 my-2"><?php echo $value->title;?></h4>
 					<p><?php echo $value->details;?> </p>
 				</div>
 			</div>
 			<?php } ?>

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
 			<?php foreach($web_expertData->getResult() as  $value){ ?>
 			<div class=" col-md-3 col-sm-6 col-6 mb-md-0 mb-5 profile">
 				<div class="img-box">
 					<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
 						class="img-fluid">
 					<ul class="text-center">
 						<li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
 						<li><a href="#"><span class="fab fa-twitter"></span></a></li>
 						<li><a href="#"><span class="fa fa-rss"></span></a></li>
 					</ul>
 				</div>
 				<h4 class="mt-3"><?php echo $value->title;?></h4>
 				<p class="mt-2"><?php echo $value->designation;?></p>
 			</div>
 			<?php } ?>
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
 			<?php foreach($web_galleryData->getResult() as  $value){ ?>
 			<div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 proj_gallery_grid" data-aos="zoom-in">
 				<div class="section_1_gallery_grid">
 					<a title="Donec sapien massa, placerat ac sodales ac, feugiat quis est."
 						href="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid">
 						<div class="section_1_gallery_grid1">
 							<img style="height:250px"
 								src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=" "
 								class="img-fluid" />
 							<div class="proj_gallery_grid1_pos">
 								<h3><?php echo $value->title;?></h3>
 								<?php echo    substr($value->details,0,100);?>
 							</div>
 						</div>
 					</a>
 				</div>
 			</div>
 			<?php } ?>
 		</div>
 	</div>
 </div>
 <!--//gallery-->


 <!--reviews_sec-->
 <section class="banner-bottom reviews_sec py-5" id="testimonials">
 	<div class="container py-md-3">
 		<div class="w3-head-all mb-3 w3-head-col">
 			<h3>Testimonial</h3>
 		</div>
 		<div class="inner-sec">
 			<div class="flexslider mx-auto">
 				<ul class="slides">
 					<?php foreach($web_testimonialData->getResult() as  $value){ ?>
 					<li>
 						<div class="row">
 							<div class="col-md-3 testimonials_grid-inn">

 								<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=" "
 									class="img-fluid" />
 							</div>
 							<div class="col-md-9 testimonials_grid text-left">
 								<h3><?php echo $value->title;?>

 								</h3>

 								<p><span>"</span> <?php echo $value->details;?><span>"</span></p>
 							</div>
 						</div>
 					</li>
 					<?php } ?>
 				</ul>
 			</div>
 		</div>
 	</div>
 </section>
 <!---->
 <!--//main-->

 
