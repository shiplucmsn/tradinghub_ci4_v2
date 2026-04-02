 
 <!--about-->
 <div class="about">
 	<div class="container">
 		<div class="about-main">
 			<div class="col-md-6 about-left_w3ls_img">
 				<div class="about-left1_w3ls_img">

 				</div>
 			</div>
 			<div class="col-md-6 about-right_w3ls">
 				<div class="about-top_agile_its">
 					<h3>About Us</h3>
 					<h5><?php echo $wtitle; ?></h5>
 					<p> <?php echo $wdetails; ?></p>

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
         <?php foreach($web_serviceData->getResult() as $value){?>
 			<div class="col-md-6 wel-grid-one bor_one text-center wow bounceInUp" data-wow-duration="1.5s"
 				data-wow-delay="0s">
 				<div class="wel-img">
                 <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 							style="height:100px;" alt="Popup Image" class="img-fluid" />
 				</div>
 				<h4><?php echo $value->title;?></h4>
 				<p><?php echo    substr($value->details,0,50);?></p>
 			</div>
             <?php } ?>
 			<div class="clearfix"></div>

 		</div>
 	</div>
 </div>
 <!-- //welcome -->
  
