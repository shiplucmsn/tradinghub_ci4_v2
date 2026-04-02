 

 <!--about-->
 <div id="about" class="about">
 	<div class="container">

 		<div class="specialty-grids-top">
 			<?php foreach($web_serviceData->getResult() as $value){?>
 			<div class="col-md-4 service-box" style="visibility: visible; -webkit-animation-delay: 0.4s;">
 				<figure class="icon">
 					<img style="height:100px" src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 						alt="" class="img-fluid team-image" />
 				</figure>
 				<h5><?php echo $value->title;?></h5>
 				<p><?php echo $value->details;?></p>
 			</div>
 			<?php } ?>
 			<div class="clearfix"> </div>
 		</div>
 		<div class="buttons">
 			<div class="button">
 				<h5><a href="<?php echo base_url('WebsiteTheme/contact')?>" class="scroll" id="Contact">Contact with
 						us</a></h5>
 			</div>

 		</div>

 		<div class="clearfix"></div>
 	</div>
 </div>
 <div class="about-info">
 	<img src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt="about-image">
 	<div class="right-agile">

 		<?php echo $wdetails; ?>
 	</div>
 </div>
 <div class="clearfix"></div>
 <!--//about-->


 <!-- gallery -->
 <div class="portfolio" id="gallery">
 	<h3>Gallery</h3>

 	<div class="portfolio-top wow fadeInDown animated" data-wow-delay=".5s">
 		<?php foreach($web_galleryData->getResult() as $value){?>
 		<div class="col-md-4 grid slideanim">
 			<figure class="effect-jazz">
 				<a href="#portfolioModal1" data-toggle="modal">

 					<img style="height:250px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 						alt="img25" class="img-responsive" />
 					<figcaption>
 						<h4><?php echo $value->title;?></h4>
 						<p> <?php echo    substr($value->details,0,50);?></p>
 					</figcaption>
 				</a>
 			</figure>
 		</div>
 		<?php } ?>
 		<div class="clearfix"></div>
 	</div>

 </div>

 <!-- //gallery -->

 <!-- team -->
 <div class="team" id="team">
 	<div class="container">
 		<h3 class="title">Our <span>Team</span></h3>
 		<div class="team_gds">
 			<?php foreach($web_expertData->getResult() as  $value){ ?>
 			<div class="col-md-3 team_gd1 wow zoomIn" data-wow-duration="1.5s" data-wow-delay="0.1s">
 				<div class="team_pos">
 					<div class="team_back"></div>
 					<img class="img-responsive" src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 						alt=" ">
 					<div class="team_info">
 						<a href="#" class="face_one"><i class=" so1 fa fa-facebook fc1" aria-hidden="true"></i></a>
 						<a href="#" class="face_one"><i class=" so2 fa fa-twitter fc2" aria-hidden="true"></i></a>
 						<a href="#" class="face_one"><i class=" so3 fa fa-google fc3" aria-hidden="true"></i></a>
 					</div>
 				</div>
 				<h4><?php echo $value->title;?></h4>
 				<p><?php echo $value->designation;?></p>
 			</div>

 			<?php } ?>

 			<div class="clearfix"></div>
 		</div>
 	</div>
 </div>
 <!-- //team -->

 
