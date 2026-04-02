
 	<!-- main-slider -->
 	<section class="w3l-main-slider position-relative" id="home">
 		<div class="companies20-content">
 			<div class="owl-one owl-carousel owl-theme">
			 <?php foreach($web_blogData->getResult() as $key=>$value){     ?>
				 <div class="item">
 					<li>
 						<div class="slider-info banner-view bg bg2">
 							<div class="banner-info">
 								<div class="container">
 									<div class="banner-info-bg text-center">
 										<a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id)?>" class="blog_post_title"><?php echo substr($value->title, 0, 200);?></a>
 										<ul
 											class="author-date mb-4 d-flex align-items-center mt-4 justify-content-center">
 											<li class="circle avatar"><img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=""></li>
 									 
 										</ul>
 									</div>
 								</div>
 							</div>
 						</div>
 					</li>
 				</div>
				 <?php }?>	
 			</div>
 		</div>

 	</section>
 	<!-- //banner-slider-->
 
 	<section class="w3l-latest-posts py-5">
 		<div class="container pt-lg-3">
 			<div class="header-section text-center mb-md-5 mb-4">
 				<h3>Services</h3>
 			</div>
 			<div class="row">
			 <?php foreach($web_serviceDataDeal3->getResult() as $key=>$value){     ?>
 				<div class="col-lg-4">
 					<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"
 						class="blog-article-post height-full bg-color-three d-flex flex-wrap align-content-between">
 						<div class="post-content">
 						 
 							<h4 class="blog_post_title"><?php echo $value->title;?>
 							</h4>
							 <?php echo substr($value->details, 0, 200);?>
 						</div>
 						<div class="read-button mt-5">Read story <span class="fa fa-long-arrow-right"
 								aria-hidden="true"></span></div>
 					</a>
 				</div>
				 <?php }?>	
 			</div>
 		</div>
 	</section>
 	<section class="w3l-latest-posts py-5">
 		<div class="container">
 			<div class="row">
 				<div class="col-lg-10 position-relative">
 					<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image)?>" class="img-fluid" alt="" />
 					<div class="member-login-content text-center position-absolute">
 						<div>
 							<h3><?php echo substr($web_aboutData->title, 0, 200);?></h3>
							 <?php echo substr($web_aboutData->details, 0, 500);?>
 							<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-light theme-button">About us</a>
 						</div>
 					</div>
 				</div>
 			 
 			</div>
 		</div>
 	</section>

 	<section class="w3l-latest-posts pt-lg-5 pt-0 pb-5">
 		<div class="container pb-lg-3">
 			<div class="row">
			 <?php foreach($web_workprocess->getResult() as $key=>$value){ ?>
 				<div class="col-lg-4">
 					<a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"
 						class="blog-article-post height-full bg-color-three d-flex flex-wrap align-content-between">
 						<div class="post-content">
 							 
 							<h4 class="blog_post_title"> <?php echo $value->title;?>
 							</h4>
 			 
							 <?php echo substr($value->details, 0, 200);?>
 						</div>
 						<div class="read-button mt-5">Read story <span class="fa fa-long-arrow-right"
 								aria-hidden="true"></span></div>
 					</a>
 				</div>
 			 
				 <?php }?>
 			</div>
 		</div>
 	</section>

 
 	<!-- subscribe form -->
 	<section class="w3l-subscribe">
 		<div class="main-w3 py-5">
 			<div class="container py-lg-3">
 				<div class="grids-forms text-center">
 					<div class="row">
 						<div class="col-md-12">
 							<span class="fa fa-envelope mb-3" aria-hidden="true"></span>
 							<div class="header-section text-center">
 								<h3>Keep up to date - Get Email updates</h3>
 								<p>Get our latest news straight into your inbox</p>
 							</div>
 						</div>
 					</div>
 					<div class="row mt-md-5 mt-4">
 						<div class="col-lg-7 col-md-9 mx-auto main-midd-2">
 							<form action="#" method="post" class="rightside-form">
 								<input type="email" name="email" placeholder="Input your e-mail" required>
 								<button type="submit" class="btn btn-primary theme-button">Subscribe</button>
 							</form>
 						</div>
 					</div>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //subscribe form -->

 	
