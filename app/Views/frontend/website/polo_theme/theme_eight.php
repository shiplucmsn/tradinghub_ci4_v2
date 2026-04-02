
 	<!-- Slider -->
 	<div class="slider">
 		<div class="callbacks_container">
 			<ul class="rslides" id=""> 				
			 	<li>
 					<div class="w3layouts-banner-top w3layouts-banner-top1">
 						<div class="container">
 							<div class="slider-info">
 								<h3><?php echo $bannerbackground->title;?></h3>
 								<h4> <?php echo substr($bannerbackground->details, 0, 200);?> </h4>

 							</div>
 						</div>
 					</div>
 				</li>
 				 <style>

			.w3layouts-banner-top1{
				background: url(<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>) no-repeat 0px 0px;
				background-size: cover;	
				-webkit-background-size: cover;	
				-moz-background-size: cover;
				-o-background-size: cover;		
				-moz-background-size: cover;
				/* min-height:700px; */
			}
				  </style>
 			</ul>
 		</div>
 		<div class="clearfix"></div>
 	</div>
 	<!-- //Slider -->
 	<!--about-->
 	<div class="about">
 		<div class="container">
 			<div class="about-main">
 				<div class="col-md-6 about-left_w3ls_img">
 					<div class="about-left1_w3ls_img">
					 <img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>" style="height:300px;" class="img-fluid"
 									alt="">
 					</div>
 				</div>
 				<div class="col-md-6 about-right_w3ls">
 					<div class="about-top_agile_its">
 						<h3>About Us</h3>
 						<h5><?php echo substr($web_aboutData->title, 0, 200);?></h5>
						 <?php echo substr($web_aboutData->details, 0, 400);?>
 					</div>
 				</div>
 				<div class="clearfix"> </div>
 			</div>
 		</div>
 	</div>
 	<!-- //about -->
 	<!-- welcome -->
 	<div class="welcome all_pad wthree">
 		<div class="container">
 			<!--<h3 class="title">Welcome To Corporate<span></span></h3> -->
	
 			<div class="wel-grids">
			 <?php foreach($web_serviceDataDeal->getResult() as $key=>$value){     ?>
 				<div class="col-md-6 wel-grid-one bor_one text-center wow bounceInUp" data-wow-duration="1.5s"
 					data-wow-delay="0s"> 					 
 					<h4><?php echo $value->title;?></h4>
					 <?php echo substr($value->details, 0, 200);?>
 				</div> 	
				 <?php }?>		 
 				<div class="clearfix"></div>
 			</div>
		
 		</div>
 	</div>
 	<!-- //welcome -->
 	<!--team-->
 	<div class="team">
 		<div class="w3agile-spldishes">
 			<div class="container">

 				<div class="w3-agileits-heading">
 					<h3 class="title">Meet Our Team</h3>
 				</div>
 				<div class="spldishes-agileinfo">
 					<div class="spldishes-grids">
 						<!-- Owl-Carousel -->
 						<div id="owl-demo" class="owl-carousel text-center agileinfo-gallery-row">
						 <?php foreach($web_expertData->getResult() as $key=>$value){     ?>
							 <div class="item g1">
 								<img class="lazyOwl" src="<?php echo base_url('uploads/images/website/'.$value->image)?>" title="Our Team" alt="" />
 								<div class="agile-dish-caption">
 									<h4> <?php echo substr($value->title, 0, 200);?></h4>
 									<p> <?php echo substr($value->designation, 0, 200);?></p>
 									<span> <?php echo substr($value->details, 0, 200);?></span>
 									<ul class="top-links">
 										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
 										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
 										<li><a href="#"><i class="fa fa-linkedin"></i></a></li>
 										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
 									</ul>
 								</div>
 							</div>
							 <?php }?>	
 						 
 						</div>
 					</div>
 					<div class="clearfix"> </div>
 				</div>
 			</div>
 		</div>
 	</div>
 	<!--//team-->

 	<!-- subscribe section -->
 	<div class="subscribe">
 		<div class="container">
 			<div class="w3-agileits-heading">
 				<h3 class="title">Newsletter</h3>
 			</div>
 			<div class="heading">
 				<form action="#" method="post">
 					<input type="email" name="email" placeholder="Enter your email..." required="">
 					<input type="submit" value="Subscribe">
 				</form>
 			</div>
 		</div>
 	</div>
 	<!-- //subscribe section -->
 	<!-- news -->
 	<div class="posts">
 		<div class="container">
 			<div class="w3-agileits-heading">
 				<h3 class="title">Recent News</h3>
 			</div>
 			<div class="posts-grids">
			 <?php foreach($web_blogData->getResult() as $key=>$value){     ?>
			 	<div class="col-md-4 w3-agile-post-grids">
 					<div class="w3-agile-post-img">
					 <img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:200px"	class="img-fluid" alt="/">
 					</div>
 					<div class="w3-agile-post-info">
 						<h4><a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id)?>"  ><?php echo substr($value->title, 0, 200);?></a></h4>
						 <?php echo substr($value->details, 0, 200);?>
 					</div>
 				</div>
				 <?php }?>	
 				<div class="clearfix"> </div>
 			</div>
 		</div>
 	</div>
 	<!-- //news -->
 
