 
 <!-- about breadcrumb -->
 <section class="w3l-about-breadcrumb text-left">
 	<div class="breadcrumb-bg breadcrumb-bg-services py-sm-5 py-4">
 		<div class="container grid-breadcrumb py-2">
 			<h2 class="title-big">Our Services</h2>
 			<ul class="breadcrumbs-custom-path mt-md-2">
 				<li><a href="<?php echo base_url('/')?>">Home</a></li>
 				<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> Services </li>
 			</ul>
 		</div>
 	</div>
 </section>
 <!-- //about breadcrumb -->
 <section class="w3l-servicesblock1 py-5" id="services">
 	<div class="container py-lg-5 py-md-4">
 		<h3 class="title-big text-center mb-5">Services we offer</h3>
 		<div class="w3-services-grids">
 			<div class="fea-gd-vv row">
 				<?php foreach($web_serviceData->getResult() as $value){?>
					<div class="col-lg-3 col-md-6">
						<div class="feature-gd icon-yellow">
							<div class="icon">
								<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="" class="img-fluid" />
							</div>
							<div class="icon-info">
								<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo $value->title;?></a>
							</div>
						</div>
					</div>
				 <?php } ?>
 			</div>
 		</div>
 	</div>
 </section>

 <div class="w3l-services py-5">
 	<div class="container py-lg-5 py-sm-4">
 		<div class="row about-text">
 			<div class="col-lg-12">
 				<h3 class="title-big"><?php echo $wsubtitle; ?></h3>
 			</div>
 			<div class="col-lg-12 mt-lg-0 mt-3">
			 <?php echo $wdetails; ?>
 			</div>
 		 
 		</div>
 	</div>
 </div>

 <section class="w3l-services1">
 	<div id="content-with-photo4-block" class="py-lg-5 pt-5">
 		<div class="container pt-lg-5 pt-md-3">
 			<div class="cwp4-two row">
 				<div class="cwp4-image col-lg-6 mb-lg-0 mb-md-5 mb-4 pr-lg-5 ">
 					<a href="#url" class="d-block"><img src="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image);?>" class="radius-image img-fluid"
 							alt=""></a>
 				</div>
 				<div class="cwp4-text col-lg-6 ">
 					<div class="icon">
 						<span class="fa fa-bar-chart"></span>
 					</div>
 					<h3 class="title-big my-3"><?php echo $web_serviceDataDealBackground->title; ?></h3>
					 <?php echo $web_serviceDataDealBackground->details; ?>
 					<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$web_serviceDataDealBackground->id)?>" class="btn btn-style btn-primary mt-lg-5 mt-4">Read More</a>
 				</div>

 			</div>
 		</div>
 	</div>
 </section>

 <section class="w3l-services1">
 	<div id="content-with-photo4-block" class="py-lg-5 py-5">
 		<div class="container pb-lg-5 pb-md-3">
 			<div class="cwp4-two row">
 				<div class="cwp4-text col-lg-6 order-lg-1 order-2">
 					<div class="icon">
 						<span class="fa fa-line-chart"></span>
 					</div>
 					<h3 class="title-big my-3"><?php echo $web_workprocessOne->title; ?></h3>
					 <?php echo $web_workprocessOne->details; ?>
 					 
 					<a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$web_workprocessOne->id)?>" class="btn btn-style btn-primary mt-lg-5 mt-4">Read More</a>
 				</div>
 				<div class="cwp4-image col-lg-6 mt-lg-0 mt-md-5 mt-4 pl-lg-5 order-lg-2 order-1">
 					<a href="#url" class="d-block"><img src="<?php echo base_url('uploads/images/website/'.$web_workprocessOne->image);?>"
 							class="radius-image img-fluid" alt=""></a>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 
