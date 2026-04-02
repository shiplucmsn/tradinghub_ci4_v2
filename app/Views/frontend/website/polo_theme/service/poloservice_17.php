 
 
	<!-- inner banner -->
	<section class="inner-banner py-lg-4 pt-lg-0 pt-5">
		<div class="w3l-breadcrumb py-5 mt-lg-0 mt-3">
			<div class="container py-xl-5 py-md-4">
				<h4 class="inner-text-title font-weight-bold mb-md-2 mb-1">Services</h4>
				<ul class="breadcrumbs-custom-path">
					<li><a href="<?php echo base_url('/')?>">Home</a></li>
					<li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span>Services</li>
				</ul>
			</div>
		</div>
	</section>
	<!-- //inner banner -->

	<!-- services section -->
	<section class="w3l-content-11-main">
		<div class="content-design-11 py-5">
			<div class="container py-md-5 py-4">
				<div class="title-main text-center mx-auto mb-md-5 mb-4" style="max-width:600px;">
					<p class="">What we do?</p>
					<h3 class="title-style">Our <span>Services</span>
					</h3>
				</div>
				<div class="content-sec-11">
					<div class="row">
						<?php foreach($web_serviceData->getResult() as $value){?>
						<div class="col-lg-6">
							<div class="services-single d-flex p-sm-5 p-4">
								<div class="service-icon mr-sm-4 mr-3">
									<img class="img-responsive" style="height:50px;"
 										src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
 										alt="blog-image">
								</div>
								<div class="services-content">
									<h5><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo $value->title;?></a></h5>
									<p><?php echo    substr($value->details,0,100);?></p>
									<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" class="btn read-button d-flex align-items-center mt-4 p-0">Read
										More<i class="fas fa-angle-right"></i></a>
								</div>
							</div>
						</div>
						<?php } ?>
					</div>					 
				</div>
			</div>
		</div>
	</section>
	<!-- //services section -->

	<!-- middle -->
	<div class="middle-inner py-5">
		<div class="container py-md-5 py-4">
			<div class="about-left text-center py-lg-4">
				<h3 class="title-big"><?php echo $web_serviceDataDealBackground->title;?></h3>
			 <?php echo $web_serviceDataDealBackground->details;?>
				<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style btn-style-white mt-sm-5 mt-4 mr-2">Get started</a>
				<a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn btn-style mt-sm-5 mt-4">Contact Us</a>
			</div>
		</div>
	</div>
	<!-- //middle -->
 
	<!-- service 3 grids -->
	<section class="w3l-service-3 py-5">
		<div class="container py-md-5 py-4">
			<div class="title-main text-center mx-auto mb-md-5 mb-4" style="max-width:600px;">
				<p class="">Services</p>
				<h3 class="title-style">We Provide the Best <span>Services</span>
				</h3>
			</div>
			<div class="row">
				<?php foreach($web_workprocess->getResult() as $value){?>
				<div class="col-lg-4 col-md-6">
						<div class="service-single-grid">
							<div class="service-image">
								<img style="height:250px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid" alt="">
							</div>
							<div class="service-content p-4">
								<h5 class="mb-2"><a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"><?php echo $value->title;?></a></h5>
								<?php echo    substr($value->details,0,100);?>
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
				
			</div>
	</section>
	<!-- service 3 grids -->
  
