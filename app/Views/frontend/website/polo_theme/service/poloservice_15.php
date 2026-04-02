 


 <!-- inner page banner -->
 <section class="innerpage_banner py-5">
 	<div class="dot1">

 	</div>
 </section>
 <!-- //inner page banner -->

 <!-- services -->
 <section class="services py-5 my-lg-5">
 	<div class="container">
 		<div class="heading">
 			<h3 class="heading text-uppercase mb-5 pb-3"><span>Quality</span> Services </h3>
 			<h4 class="position cont">SERVICES</h4>
 		</div>
 		<div class="row service-grids">
		 <?php foreach($web_serviceDataFour->getResult() as $value){?>
 			<div class="col-md-4">
 				<span class="fas fa-cloud-download-alt"></span>
 				<h3 class="text-uppercase my-4"><?php echo $value->title;?></h3>
 				<p >  <?php echo $value->details;?></p>
 				<div>
				 <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"> Read more </a>
				 </div>
 			</div>
			 
			 <?php } ?>
 		</div>
 	</div>
 </section>
 <!-- services -->

 <!-- testimonals section -->
 <div class="testimonials py-5">
 	<div class="container">
 		<div class="heading">
 			<h3 class="heading text-uppercase mb-5 pb-3"><span>Clients</span> Reviews </h3>
 			<h4 class="position cont">REVIEWS</h4>
 		</div>
 		<div class="agileits-feedback-grids">
 			<div id="owl-demo" class="owl-carousel owl-theme">
			 <?php foreach($web_testimonialData->getResult() as $value){?>
			 	<div class="item">
 					<div class="test-review">
 						<i class="fa fa-quote-left" aria-hidden="true"></i>
 						<p><?php echo $value->details;?></p>
 						<div class="img-agile my-3">
 							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-responsive"
 								alt="" />
 						</div>
 						<div class="info">
 							<h5><?php echo $value->title;?></h5>
 						 
 						</div>
 					</div>
 				</div>
				 <?php } ?>
 			</div>
 		</div>
 	</div>
 </div>
 <!-- /testimonals section -->

 <!-- team -->
 <section class="team py-5 my-md-5 my-3">
 	<div class="container">
 		<div class="heading">
 			<h3 class="heading text-uppercase mb-5 pb-3"><span>Quality</span> Team </h3>
 			<h4 class="position cont">TEAM</h4>
 		</div>
 		<div class="row text-center">
		 <?php foreach($web_expertData->getResult() as $value){?>
		 	<div class=" col-md-3 col-sm-6 col-6 mb-md-0 mb-5 profile">
 				<div class="img-box">
 					<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="">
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

 
