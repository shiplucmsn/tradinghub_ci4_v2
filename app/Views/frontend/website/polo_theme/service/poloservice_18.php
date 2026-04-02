 
 <!-- about breadcrumb -->
 <section class="w3l-about-breadcrumb text-center">
 	<div class="breadcrumb-bg breadcrumb-bg-about py-sm-5 py-4">
 		<div class="container">
 			<h2 class="title">Services</h2>
 			<ul class="breadcrumbs-custom-path mt-2">
 				<li><a href="<?php echo base_url('/')?>">Home</a></li>
 				<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> Services </li>
 			</ul>
 		</div>
 	</div>
 </section>
 <!-- //about breadcrumb -->
 <!-- call to action 5 -->
 <section class="w3l-cta5">
 	<div class="call-to-action-5 py-5">
 		<div class="container py-lg-5">
 			<div class="call-to-action-5-content text-center">
 			  
 				<div class="three-grids row">
					 <?php foreach($web_serviceData->getResult() as $value){?>
 					<div class="col-lg-4 col-md-6 grid mt-md-0 mt-4">
 						<div class="icon">
						 <img class="img-responsive" style="height:50px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 										alt="blog-image">
 						</div>
 						<div class="icon-info">
 							<h4><a href="#"><?php echo $value->title;?></a></h4>
							 <?php echo    substr($value->details,0,100);?>
							 <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" class="btn read-button d-flex align-items-center mt-4 p-0">Read
										More<i class="fas fa-angle-right"></i></a>
 						</div>
 					</div>
					 <?php } ?>
 				</div>
 			</div>
 		</div>
 	</div>
 </section> 

 <section class="w3l-services1">
 	<div id="content-with-photo4-block" class="py-5">
 		<div class="container py-md-5">
 			<div class="header-section text-center mb-5">
 				<h6 class="sub-title"> Service</h6>
 				 
 			</div>
 			<div class="cwp4-two row">
 				<?php foreach($web_workprocess->getResult() as $value){?>
				 <div class="cwp4-image col-lg-4 col-md-6 mt-4">
 					<div class="grids4-info">
 						<a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 								class="img-fluid" alt=""></a>
 						<div class="info-bg">
 							<h5><a href="#"><?php echo $value->title;?></a></h5> 							 
							 <?php echo    substr($value->details,0,100);?>
							 <a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>">More</a>
 						</div>
 					</div>
 				</div>
				 <?php } ?>

 			</div>
 		</div>
 	</div>
 </section>
 <!--//services-->
 
