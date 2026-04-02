
 	<!-- banner -->
 	<div id=" " class="carousel slide" data-ride="carousel">
 		<!-- Indicators -->
 	 
 		<div class=" " role="listbox">
 			<div class="item active">
 				<div class="container">
 					<div class="carousel-caption">
 						<div class="col-md-6  ">
 							<h4><?php echo $bannerbackground->title;?></h4>
							 <?php echo substr($bannerbackground->details, 0, 200);?> 
 							<div class="agileits-button top_ban_agile" style="margin-top: 100px;">
 								<a class="btn btn-primary btn-lg" href="#" data-toggle="modal"
 									data-target="#myModal">Read More »</a>
 							</div>
 			 
 						</div>
 						<!-- <div class="col-md-6  ">
						 	<?php echo substr($bannerbackground->details, 0, 200);?> 
 							<div class="agileits-button top_ban_agile">
 								<a class="btn btn-primary btn-lg" href="#" data-toggle="modal"
 									data-target="#myModal">Read More »</a>
 							</div>
 						</div>
 						<div class="clearfix"></div> -->
 					</div>
 				</div>
 			</div>
 			 
 			 <style>
				   .item {
						background: -webkit-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>) no-repeat;
						background: -moz-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>) no-repeat;
						background: -ms-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>) no-repeat;
						background: linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>) no-repeat;
						background-size: cover;
					}
			  </style>
 			 
 		</div>
 		 
 	</div>
 	<!-- //banner -->

 	<!-- banner bottom -->
 	<div class="welcome">
 		<div class="container">
 			<div class="col-md-6 welcome_left">
 				<div class="layer1">
 					<div class="welcome_left_info">
 						<h3><?php echo substr($web_aboutData->title, 0, 200);?></h3>
						 <?php echo substr($web_aboutData->details, 0, 400);?>
 						<div class="read">
 							<a href="<?php echo base_url('WebsiteTheme/about')?>">Read more »</a>
 						</div>
 					</div>
 				</div>
 			</div>
 			<div class="col-md-6 welcome_right">
			 <div class="about-img-wrapper wow fadeInUp" data-wow-delay="1s">
                    <img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image);?>" alt="">
                </div>
 			</div>
 			<div class="clearfix"></div>
 		</div>
 	</div>
 	<!-- //banner bottom -->

 	<!-- Team -->
 	<div class="team" id="team">
 		<h3 class="heading">Professional Team</h3>
 		<div class="container">
 			<div class="flexslider-info">
 				<section class="slider">
 					<div class="flexslider">
 						<ul class="slides">
						 <?php foreach($web_expertData->getResult() as $key=>$value){     ?>
 							<li>
 								<div class="w3l-info1">
 									<div class="col-md-6">
 										<div class="col-md-5 team-grid-1">
 											<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="" />
 										</div>
 										<div class="col-md-7 team-grid-2">
 											<h4><?php echo substr($value->title, 0, 200);?></h4>
 											<h5>  <?php echo substr($value->designation, 0, 200);?></h5>
											 <?php echo substr($value->details, 0, 200);?>
 											<div class="w3ls-social-icons text-left">
 												<a class="facebook" href="#"><i class="fa fa-facebook"></i></a>
 												<a class="twitter" href="#"><i class="fa fa-twitter"></i></a>
 												<a class="pinterest" href="#"><i class="fa fa-pinterest-p"></i></a>
 												<a class="linkedin" href="#"><i class="fa fa-linkedin"></i></a>
 											</div>
 										</div>
 										<div class="clearfix"></div>
 									</div>
 							 
 									<div class="clearfix"></div>
 								</div>
 							</li>
							 <?php }?>	
 						</ul>
 					</div>
 				</section>
 			</div>
 		</div>
 	</div>
 	<!-- //Team -->

 	<!-- Services -->
 	<div class="services" id="services">
 		<h3 class="heading">Services</h3>
 		<div class="container-fluid">
 			<div class="services_grids">
			 <?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
 				<div class="col-md-3 ser_grid1">
					 <a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>">
					 <?php if($value->image){?>
 						<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="service1" />
					 <?php }else{?>
						<img src="<?php echo base_url('asset/images/noimage.png')?>" style="height:150px;" alt="service1" />
						<?php }?>
 					<div class="ser_info">
 						<i class="fa icon fa-suitcase"></i>
 						<h4> <?php echo $value->title;?> </h4>
 						<i class="fa fa-plus"></i>
 						<div class="clearfix"></div>
 					</div>
					 <?php echo substr($value->details, 0, 100);?>
					 </a>
 				</div>
				 <?php }?>	
 				<div class="clearfix"> </div>
 				 
 			</div>
 		</div>
 	</div>
 	<!-- //Services -->

 

 	<!-- counter -->
 	<div class="services-bottom stats">
 		<div class="banner-dott1">
 			<div class="container">
 				<h3 class="heading">Our Statistics</h3>
 				<div class="wthree-agile-counter">
 					<div class="col-md-3 w3_agile_stats_grid-top">
 						<div class="w3_agile_stats_grid">
 							<div class="agile_count_grid_left">
 								<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
 							</div>
 							<div class="agile_count_grid_right">
 								<p class="counter">324</p>
 							</div>
 							<div class="clearfix"> </div>
 							<h4>Best clients</h4>
 						</div>
 					</div>
 					<div class="col-md-3 w3_agile_stats_grid-top">
 						<div class="w3_agile_stats_grid">
 							<div class="agile_count_grid_left">
 								<span class="glyphicon glyphicon-user" aria-hidden="true"></span>
 							</div>
 							<div class="agile_count_grid_right">
 								<p class="counter">543</p>
 							</div>
 							<div class="clearfix"> </div>
 							<h4>Happy Customers</h4>
 						</div>
 					</div>
 					<div class="col-md-3 w3_agile_stats_grid-top">
 						<div class="w3_agile_stats_grid">
 							<div class="agile_count_grid_left">
 								<span class="glyphicon glyphicon-folder-open" aria-hidden="true"></span>
 							</div>
 							<div class="agile_count_grid_right">
 								<p class="counter">434</p>
 							</div>
 							<div class="clearfix"> </div>
 							<h4>Projects Worked</h4>
 						</div>
 					</div>
 					<div class="col-md-3 w3_agile_stats_grid-top">
 						<div class="w3_agile_stats_grid">
 							<div class="agile_count_grid_left">
 								<span class="fa fa-trophy" aria-hidden="true"></span>
 							</div>
 							<div class="agile_count_grid_right">
 								<p class="counter">234</p>
 							</div>
 							<div class="clearfix"> </div>
 							<h4>Winning Awards</h4>
 						</div>
 					</div>
 					<div class="clearfix"> </div>
 				</div>
 			</div>
 		</div>
 	</div>
 	<!-- //counter -->

 	<!-- /newsletter-->
 	<div class="newsletter_w3layouts_agile">
 		<div class="col-sm-6 newsleft">
 			<h3>Sign up for Newsletter !</h3>
 		</div>
 		<div class="col-sm-6 newsright">
 			<form action="#" method="post">
 				<input type="email" placeholder="Enter your email..." name="email" required="">
 				<input type="submit" value="Submit">
 			</form>
 		</div>
 		<div class="clearfix"></div>
 	</div>
 	<!-- //newsletter-->

 
