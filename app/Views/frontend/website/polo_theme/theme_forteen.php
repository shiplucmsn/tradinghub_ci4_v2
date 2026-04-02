
 	<!--about-->
 	<div id="about" class="about">
 		<div class="container">
 			<h1>About <span>us</span></h1>
 			<h2><?php echo substr($web_aboutData->details, 0, 200);?>.</h2>
 			<div class="specialty-grids-top">
			 <?php foreach($web_serviceDataDeal3->getResult() as $key=>$value){     ?>
			 	<div class="col-md-4 service-box" style="visibility: visible; -webkit-animation-delay: 0.4s;">
 					<figure class="icon">
 						<span class="glyphicon glyphicon-education a1" aria-hidden="true"></span>
 					</figure>
 					<h5><?php echo $value->title;?></h5>
 					<p><?php echo substr($value->details, 0, 300);?></p>
 				</div>
				 <?php }?>	
 				<div class="clearfix"> </div>
 			</div>
 			<div class="buttons">
 				<div class="button">
 					<h5><a href="#contact" class="scroll" id="Contact">Contact with us</a></h5>
 				</div>
 		 
 			</div>
 
 			<!-- //Modal1 -->
 			<div class="clearfix"></div>
 		</div>
 	</div>
  
 	<!--//about-->

 	<!-- services -->
 	<div class="services" id="services">
 		<h3>Services</h3>
		 <?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
 		<div class="col-md-2 services-gd text-center" data-wow-delay=".5s">
 			<div class="hi-icon-wrap hi-icon-effect-9 hi-icon-effect-9a">
 				<a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>" class="hi-icon"> 
					 <img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:50px;"
 						alt=" " /></a>
 			</div>
 			<h4><?php echo substr($value->title, 0, 30);?></h4>
 		  <?php echo substr($value->details, 0, 50);?>  
 		</div>
 	 
		 <?php }?>	
 	 
 		<div class="clearfix"> </div>
 	</div>
 	<!-- //services -->

 	<!-- gallery -->
 	<div class="portfolio" id="gallery">
 		<h3>Gallery</h3>

 		<div class="portfolio-top wow fadeInDown animated" data-wow-delay=".5s">
		 <?php foreach($web_galleryData->getResult() as $key=>$value){     ?>
 			<div class="col-md-4 grid slideanim">
 				<figure class="effect-jazz">
 					<a href="#portfolioModal<?php echo $key;?>" data-toggle="modal">

 						<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:250px" alt="img25"
 							class="img-responsive" />
 						<figcaption>
 							<h4><?php echo $value->title;?></h4>
 							<p><?php echo substr($value->details, 0, 300);?></p>
 						</figcaption>
 					</a>
 				</figure>
 			</div>
			 <?php }?>	
 			<div class="clearfix"></div>
 		</div>
 	 
 	</div>
 	<!-- Portfolio Modals -->
	 <?php foreach($web_galleryData->getResult() as $key=>$value){     ?>
 	<div class="portfolio-modal modal fade slideanim" id="portfolioModal<?php echo $key;?>" tabindex="-1" role="dialog"
 		aria-hidden="true">
 		<div class="modal-content">
 			<div class="close-modal" data-dismiss="modal">
 				<div class="lr">
 					<div class="rl"></div>
 				</div>
 			</div>
 			<div class="container">

 				<div class="col-lg-8 col-lg-offset-2">
 					<div class="modal-body">
 						<h3><?php echo $value->title;?></h3>

 						<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" class="img-responsive" alt="">
 						<p><?php echo substr($value->details, 0, 300);?></p>
 					</div>
 				</div>

 			</div>
 		</div>
 	</div>
	 <?php }?>	
 	<!-- /Portfolio Modals -->
 	<!-- //gallery -->

 	<!-- team -->
 	<div class="team" id="team">
 		<div class="container">
 			<h3 class="title">Our <span>Team</span></h3>
 			<div class="team_gds">
			 <?php foreach($web_expertData->getResult() as $key=>$value){     ?>
 				<div class="col-md-3 team_gd1 wow zoomIn" data-wow-duration="1.5s" data-wow-delay="0.1s">
 					<div class="team_pos">
 						<div class="team_back"></div>
 						<img class="img-responsive" src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt=" ">
 						<div class="team_info">
 							<a href="#" class="face_one"><i class=" so1 fa fa-facebook fc1" aria-hidden="true"></i></a>
 							<a href="#" class="face_one"><i class=" so2 fa fa-twitter fc2" aria-hidden="true"></i></a>
 							<a href="#" class="face_one"><i class=" so3 fa fa-google fc3" aria-hidden="true"></i></a>
 						</div>
 					</div>
 					<h4><?php echo substr($value->title, 0, 300);?></h4>
 					<p><?php echo substr($value->designation, 0, 300);?></p>
 				</div>

				 <?php }?>	
 				<div class="clearfix"></div>
 			</div>
 		</div>
 	</div>
 	<!-- //team -->

 	<!-- Events -->
 	<div class="event" id="events">
 		<div class="container">
 			<h3>Events</h3>
			 <?php foreach($web_blogData->getResult() as $key=>$value){     ?>
 			<div class="col-md-4 eve-agile e1">
 				<div class="eve-sub1">
 					<a href="#" data-toggle="modal" data-target="#myModal<?php echo $key;?>"><img
 							src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:150px;" alt="image"></a>
 					<h4><a href="#" data-toggle="modal" data-target="#myModal<?php echo $key;?>"><?php echo substr($value->title, 0, 300);?></a></h4>
 				 
 					<p><?php echo substr($value->details, 0, 300);?></p>
 				</div>
 				<div class="eve-sub2">
 			 
 					<div class="eve-w3lright e1">
 						<a href="<?php echo base_url('WebsiteTheme/blogDetails/'.$value->id)?>" >
 							<h5>More</h5>
 						</a>
 					</div>
 					<div class="clearfix"></div>
 				</div>
 			</div>
			 <?php }?>	
 		</div>
 	</div>
	 <?php foreach($web_blogData->getResult() as $key=>$value){     ?>
 	<div class="modal fade" id="myModal<?php echo $key;?>" tabindex="-1" role="dialog">
 		<div class="modal-dialog">
 			<!-- Modal content-->
 			<div class="modal-content">
 				<div class="modal-header">
 					<button type="button" class="close" data-dismiss="modal">&times;</button>
 					<h4><?php echo substr($value->title, 0, 300);?></h4>
 					<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="blog-image" />
 					<span> <?php echo substr($value->details, 0, 300);?></span>
 				</div>
 			</div>

 		</div>
 	</div>
	 <?php }?>	

 	<!-- //Events -->

 	<!--test-->
 	<div id="testimonials" class="review">
 		<div class="container">
 			<h3 class="title-w3">Testimonials</h3>
 			<div class="test-monials">
 				<!--//screen-gallery-->
 				<div class="sreen-gallery-cursual">

 					<div id="owl-demo" class="owl-carousel">
					 <?php foreach($web_testimonialData->getResult() as $key=>$value){     ?>
						 <div class="item-owl">
 							<div class="test-review">
 								<p><img src="<?php echo base_url()?>web_asset/14/images/left-quote.png" alt=""> <?php echo substr($value->details, 0, 300);?><img
 										src="<?php echo base_url()?>web_asset/14/images/right-quote.png" alt="">
 								</p>
 								<div class="img-agile">
 									<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" class="img-responsive"
 										alt="" />
 								</div>
 								<h5><?php echo substr($value->title, 0, 300);?></h5>
 							</div>
 						</div>
						 <?php }?>	
 					</div>
 					<!--//screen-gallery-->
 				</div>
 			</div>
 		</div>
 	</div>
 	<!--//test-->
 
 	<div class="contact-agile" id="contact">
 		<h3>Contact <span>Us</span></h3>
 		<div class="container">

 			<form action="#" method="post" class="wow fadeInLeft animated" data-wow-delay=".5s">
 				<div class="contact-grids1 agileinfo">
 					<div class="contact-me ">
 						<h4>Message</h4>
 						<textarea name="Message" placeholder="" required=""> </textarea>
 					</div>
 					<div class="col-md-5 contact-form1">
 						<h4>Name</h4>
 						<input type="text" name="Name" placeholder="" required="">
 					</div>
 					<div class="col-md-5 contact-form1">
 						<h4>Email</h4>
 						<input type="email" name="Email" placeholder="" required="">
 					</div>
 					<div class="col-md-2 contact-form">
 						<input type="submit" value="Submit">
 					</div>
 					<div class="clearfix"> </div>

 				</div>
 			</form>

 		</div>
 	</div>
 	<!--//contact-->

 	
