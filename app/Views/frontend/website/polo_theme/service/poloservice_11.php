 
 <!--//Header-->
 <!--Breadcrumb-->
 <div class="services-breadcrumb">
 	<div class="inner_breadcrumb">
 		<ul class="short_ls">
 			<li>
 				<a href="<?php echo base_url('/')?>">Home</a>
 				<span>| |</span>
 			</li>
 			<li>Services</li>
 		</ul>
 	</div>
 </div>
 <!--//Breadcrumb-->
 <!-- Services -->
 <div class="services">
 	<div class="container">
 		<h3 class="tittle-w3layouts">Our services</h3>
 		<div class="services-left-sctn">
 			<div class="services-left-sctn-grid">
			 	<?php foreach($web_serviceData->getResult() as $value){?>
					<div class="col-md-4 services-icon">
						<div class="services-icon-info">
							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid"
										alt="author image">
						</div>
						<div class="services-icon-text">
							<h4><?php echo $value->title;?></h4>
							<?php echo  substr($value->details,0,100);?> <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" >Read more »</a>
						</div>
					</div>
				 <?php } ?>
 				<div class="clearfix"> </div>
 			</div>
 		 
 		</div>

 		<div class="clearfix"> </div>
 	</div>
 </div>
 <!--// Services -->

 
