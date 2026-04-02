 <style>
 	.w3l-banner .banner-image {
 		position: absolute;
 		overflow: hidden;
 		background-image: url(<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>);
 		background-size: cover;
 		background-position: center;
 		top: 0;
 		width: 100%;
 		height: 100%;
 		z-index: -1;
 		transform: scale(1.1);
 		min-height: calc(100vh - 80px);
 	}


 	/*-- stats --*/
 	.w3l-empty-bg {
 		background: url(<?php echo base_url('uploads/images/offer/'.$centeroffer->image)?>) no-repeat center;
 		background-size: cover;
 		min-height: 100vh;
 	}

 </style>

 <div class="w3l-banner">
 	<div class="banner-image">
 	</div>
 	<div class="banner-content">
 		<div class="container">
 			<h1><?php echo $bannerbackground->title;?></h1>
 			<p class="mt-2 mb-md-5 mb-4"><?php echo $bannerbackground->details;?></p>
 			<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-outline-primary theme-button">Learn
 				More</a>
 		</div>
 	</div>
 </div>

 <section class="w3l-index1">
 	<div class="services-6 py-5">
 		<div class="container py-lg-3">
 			<div class="header-section">
 				<h3>We Grow Your Business</h3>
 			</div>
 			<div class="row story-6-grids text-left mt-lg-5 mt-4">
 				<div class="col-lg-5 story-gd-left">

 					<img src="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image);?>"
 						class="img-fluid img-curve" style="height:600px;width:100%" alt="Los Angeles">
 				</div>
 				<div class="col-lg-7 story-gd-right">
 					<?php foreach($web_serviceDataDeal->getResult() as  $value){ ?>
 					<div class="serve-6-hny">
 						<div class="serve-6-hny-icon">

 							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 								style="height:100px;width:100px" alt="Los Angeles">
 						</div>
 						<div class="serve-6-hny-info">
 							<h6><a
 									href="<?php  echo base_url('WebsiteTheme/services') ?>"><?php echo $value->title;?></a>
 							</h6>
 							<p><?php echo $value->details;?></p>
 						</div>
 					</div>
 					<?php } ?>
 				</div>

 			</div>

 		</div>
 	</div>
 	</div>
 </section>
 <section class="w3l-stats py-5" id="stats">
 	<div class="gallery-inner container py-lg-3">
 		<div class="header-section mb-md-5 mb-4">
 			<h3>Statistical growth</h3>
 		</div>
 		<div class="row stats-con text-white">
 			<div class="col-lg-3 col-sm-6">
 				<div class="stats_info counter_grid">
 					<div class="stat-icon">
 						<span class="fa fa-lightbulb-o"></span>
 					</div>
 					<p class="counter">245</p>
 					<h4>Projects</h4>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6 mt-sm-0 mt-4">
 				<div class="stats_info counter_grid1">
 					<div class="stat-icon">
 						<span class="fa fa-smile-o"></span>
 					</div>
 					<p class="counter">563</p>
 					<h4>Satisfied Clients</h4>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6 mt-lg-0 mt-sm-5 mt-4">
 				<div class="stats_info counter_grid">
 					<div class="stat-icon">
 						<span class="fa fa-trophy"></span>
 					</div>
 					<p class="counter">114</p>
 					<h4>Awards</h4>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6 mt-lg-0 mt-sm-5 mt-4">
 				<div class="stats_info counter_grid2">
 					<div class="stat-icon">
 						<span class="fa fa-heart"></span>
 					</div>
 					<p class="counter">104</p>
 					<h4>Coffee Cups</h4>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //stats -->
 <section class="w3l-index2 py-5">
 	<div class="container py-lg-3">
 		<div class="row">
 			<div class="col-lg-6 about-left mb-lg-0 mb-5">
 				<div class="header-section">
 					<h3>Start your business easily with Deal</h3>
 					<p class="mt-3 text-justify"><?php echo $web_aboutData->details;?></p>
 				</div>
 				<a href="<?php echo base_url('WebsiteTheme/contact')?>"
 					class="btn theme-button btn-secondary mt-lg-5 mt-4 mr-2">Start a Project</a>
 				<a href="<?php echo base_url('WebsiteTheme/about')?>"
 					class="btn theme-button btn-outline-secondary mt-lg-5 mt-4">Learn More</a>
 			</div>
 			<div class="col-lg-6 about-right position-relative mt-lg-0 mt-2 pl-lg-5">
 				<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image);?>" alt=""
 					class="img-fluid img-curve" />
 			</div>
 		</div>
 	</div>
 </section>
 <section class="w3l-index5 py-5">
 	<h3 class="text-center">Services</h3>
 	<div class="container py-lg-5 py-md-3">
 		<div class="row">

 			<?php foreach($web_serviceData->getResult() as $key=>$value){?>
 			<div class="col-lg-4 col-md-6 mt-lg-0 mt-5" style="padding:10px">
 				<div class="img-block">
 					<a href="about.html">
 						<img style="height:300px;width:100%;"
 							src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 							class="img-fluid img-curve" alt="image" />
 						<span class="title"> <?php echo $value->title;?> </span>
 					</a>
 				</div>

 			</div>
 			<?php } ?>

 		</div>
 	</div>
 </section>
 <!-- scripts -->
 <!-- News Section -->
 <section class="w3l-news" id="news">
 	<section id="grids5-block" class="py-5">
 		<div class="container py-lg-3">
 			<div class="header-section mb-4">
 				<h3>Latest News</h3>
 			</div>
 			<div class="grid-view">
 				<div class="row">
 					<?php foreach($web_blogData->getResult() as $key=>$value){ 	?>
 					<div class="col-lg-4 col-md-6 mt-md-4 mt-4">
 						<div class="grids5-info">
 							<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
 								class="d-block zoom"><img
 									src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 									style="height:300px;width:100%;" alt="" class="img-fluid news-image" /></a>
 							<div class="blog-info">
 								<h4><a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>">Welcome to
 										the Professional Business Theme!</a></h4>
 								<p class="date"> <?php echo $value->date;?></p>
 								<p class="blog-text"> <?php echo $value->title;?></p>
 								<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
 									class="btn btn-news">Read More <span class="fa fa-arrow-right"
 										aria-hidden="true"></span> </a>
 							</div>
 						</div>
 					</div>
 					<?php } ?>
 				</div>
 			</div>
 		</div>
 	</section>
 </section>
 <!-- //News Section -->
 <section class="w3l-index6" id="testimonials">
 	<div class="testimonials py-5">
 		<div class="container text-center py-lg-3">
 			<div class="header-section white text-center mx-auto">
 				<h3>What they said
 					about us </h3>
 			</div>
 			<div class="row">
 				<div class="col-md-10 mx-auto">
 					<div class="owl-one owl-carousel owl-theme">
 						<?php foreach($web_testimonialData->getResult() as $value){?>
 						<div class="item">
 							<div class="slider-info mt-lg-4 mt-3">
 								<div class="img-circle">
 									<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 										class="img-fluid rounded" alt="client image">
 								</div>
 								<div class="message" style="color:#fff;"><?php echo $value->details;?></div>
 								<div class="name"><?php echo $value->title;?></div>
 							</div>
 						</div>
 						<?php } ?>
 					</div>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
