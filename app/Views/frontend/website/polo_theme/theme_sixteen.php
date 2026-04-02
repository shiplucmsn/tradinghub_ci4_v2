 
 	<!-- banner section -->
 	<section id="home" class="w3l-banner py-5">
 		<div class="container pt-5 pb-md-4">
 			<div class="row align-items-center">
 				<div class="col-md-6 pt-md-0 pt-4">
 					<h3 class="mb-sm-4 mb-3 title"><?php echo $bannerbackground->title;?></h3>
 					<p>  <?php echo substr($web_aboutData->details, 0, 400);?></p>
 					<div class="mt-md-5 mt-4 mb-lg-0 mb-4">
 						<a class="btn button-style" href="<?php echo base_url('WebsiteTheme/about')?>">View</a>
 					</div>
 				</div>
 				<div class="col-md-6 mt-md-0 mt-4">
 					<img class="img-fluid" src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>"
 						alt=" ">
 				</div>
 			</div>
 		</div>
 	</section>
	 <style>
		 .w3l-banner {
			background: url(<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>) no-repeat center;
			background-size: cover;
			-webkit-background-size: cover;
			-moz-background-size: cover;
			-o-background-size: cover;
			-ms-background-size: cover;
			/* min-height: 800px; */
			min-height: 100vh;
			display: flex;
			align-items: center;
			}

	 </style>
 	<!-- //banner section -->
 
 	<!-- //about section -->
 	<!-- team with grids section -->
 	<section class="w3l-content-11-main">
 		<div class="content-design-11 pt-md-4 pt-1 pb-5">
 			<div class="container pb-md-4 pb-3">
 				<div class="row align-items-center">
 					<div class="col-lg-5">
 						<h3 class="title-main-2 text-center p-lg-4">  <?php echo substr($web_aboutData->subtitle, 0, 400);?></h3>
 					</div>
 					<div class="col-lg-7 mt-lg-0 mt-sm-5 mt-4">
 						<div class="row">
						 <?php foreach($web_serviceDataDeal->getResult() as $key=>$value){     ?>
 							<div class="col-sm-6">
 								<div class="position-relative">
 									<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>"
 										class="img-responsive" alt="content-photo">
 									<div class="text-position">
 										<h4><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo substr($value->title, 0, 300);?></a></h4>
 										<p><?php echo substr($value->details, 0, 200);?></p>
 									</div>
 								</div>
 							</div>
							 <?php }?>	
 						</div>
 					</div>
 				</div>
 				<div class="content-sec-11 mt-5 pt-lg-4">
 					<div class="row">
					 <?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
 						<div class="col-md-6 columns">
 							<div class="icon-eff">
 							 
 							</div>
 							<div class="right-side">
							 <h3 class="text-uppercase my-4"> <?php echo substr($value->title, 0, 300);?></h3>
 								<p>  <?php echo substr($value->details, 0, 300);?></p>
 								<a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>" class="read-button">Read More</a>
 							</div>
 						</div>
						<?php }?>	 
 					</div>
 		 
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //team with grids section -->
 	<!-- video section -->
 	<section class="video-section" id="work">
 		<div class="midd-w3 py-5">
 			<div class="container py-md-4 py-3">
 				<div class="row">
 					<div class="col-lg-5 about-right-faq align-self">
 						<h3 class="title-big">You can watch our cooking video process!</h3>
 						<p class="mt-3">Lorem ipsum viverra feugiat. Pellen tesque libero ut justo,
 							ultrices in ligula. Semper at tempufddfel. Lorem ipsum dolor sit amet consectetur
 							adipisicing
 							elit. Non quae, consequatur voluptatem ad.</p>
 						<a class="btn button-style mt-lg-5 mt-4 popup-with-zoom-anim play-view"
 							href="#small-dialog">Play Video
 						</a>
 					</div>
 					<div class="col-lg-7 left-wthree-img text-righ mt-lg-0 mt-5">
 						<div class="position-relative">
 							<img src="<?php echo base_url()?>web_asset/16/assets/images/video.jpg" alt=""
 								class="img-fluid radius-image-full">
 							<a href="#small-dialog"
 								class="popup-with-zoom-anim play-view text-center position-absolute">
 								<span class="video-play-icon">
 									<span class="fa fa-play"></span>
 								</span>
 							</a>
 							<!-- dialog itself, mfp-hide class is required to make dialog hidden -->
 							<div id="small-dialog" class="zoom-anim-dialog mfp-hide">
 								<iframe src="https://www.youtube.com/embed/oqaZV9Oxco0" frameborder="0"
 									allow="autoplay; fullscreen" allowfullscreen></iframe>
 							</div>
 						</div>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //video section -->
 	<!-- blog section -->
 	<section class="w3l-blog-sec py-5">
 		<div class="services-layout py-md-4 py-3">
 			<div class="container">
 				<h3 class="title-big mb-4 pb-2">Blog Posts</h3>
 				<div class="row">
				 	<?php foreach($web_blogData->getResult() as $key=>$value){     ?>
						<div class="col-lg-4 col-md-6 column column-img" id="zoomIn">
							<div class="services-gd">
								<div class="serve-info">
								 
									<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id)?>">
										<figure>
											<img class="img-responsive"
												src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:200px"
												alt="blog-image">
										</figure>
									</a>
									<h3> <a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id)?>" class="vv-link"> <?php echo substr($value->title, 0, 300);?></a>
									</h3>
									<ul class="admin-list">
										 
									</ul>
								</div>
							</div>
						</div>
					 <?php }?>	
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //blog section -->
 	<!-- call section -->
 	<section class="w3l-call-to-action-6">
 		<div class="call-vv-action py-5">
 			<div class="container py-md-4 py-3">
 				<div class="grid">
 					<div class="float-lt">
 						<h3 class="title-big">Contact us now!</h3>
 						<p>For Online queries, please call us today</p>
 					</div>
 					<div class="float-rt text-right">
 						<ul class="buttons">
 							<li class="phone"><span class="fa fa-volume-control-phone mr-1" aria-hidden="true"></span>
 								<a class="call-style-w3" href="tel:<?php echo $cmob;?>"><?php echo $cmob;?></a>
 							</li>
 							<li class="green">Or</li>
 							<li><a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn button-style">Get in touch</a></li>
 						</ul>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //call section -->
 
