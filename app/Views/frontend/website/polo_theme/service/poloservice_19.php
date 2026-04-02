 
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
 					<img style="height:200px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
 						class="img-fluid" />
 				</div>
 				<div class="agileits-services-info">
 					<h4 class="my-sm-3 my-2"><?php echo $value->title;?></h4>
 					<p><?php echo $value->details;?> </p>
					 <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" >Read
										More<i class="fas fa-angle-right"></i></a>
 				</div>
 			</div>
 			<?php } ?>

 		</div>

 	</div>
 </div>
 <!-- //services -->
 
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
 

 
