 
 <!--//header-->
 <!-- banner section -->
 <section id="home" class="w3l-banner py-5">
 	<div class="container pt-5 pb-md-4">
 		<div class="row align-items-center">
 			<div class="col-md-6 pt-md-0 pt-4">
 				<h3 class="mb-sm-4 mb-3 title">	<?php echo $wtitle;?></h3>
					<?php echo $wsubtitle;?>
 				<div class="mt-md-5 mt-4 mb-lg-0 mb-4">
 					<a class="btn button-style" href="<?php echo base_url('WebsiteTheme/about')?>">More</a>
 				</div>
 			</div>
 			<div class="col-md-6 mt-md-0 mt-4">
 				<img class="img-fluid" src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt=" ">
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //banner section -->
  
 <!-- blog section -->
 <section class="w3l-blog-sec py-5">
 	<div class="services-layout py-md-4 py-3">
 		<div class="container">
 			<h3 class="title-big mb-4 pb-2">Service</h3>
 			<div class="row">
			 <?php foreach($web_serviceData->getResult() as $value){?>
			 	<div class="col-lg-4 col-md-6 column column-img" id="zoomIn">
 					<div class="services-gd">
 						<div class="serve-info"> 							 
 							<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>">
 								<figure>
 									<img class="img-responsive" style="height:250px;"
 										src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 										alt="blog-image">
 								</figure>
 							</a>
 							<h3> <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" class="vv-link"><?php echo $value->title;?></a>
 							</h3>
 							<ul class="admin-list">
 								<li><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><span class="fa fa-user-circle" aria-hidden="true"></span>
 										More</a></li>
 							 
 							</ul>
 						</div>
 					</div>
 				</div>
				 <?php } ?>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //blog section -->

  
