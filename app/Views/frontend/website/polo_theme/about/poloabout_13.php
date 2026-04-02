 
 <!-- /content-6-->
 <section class="w3l-content-6">
 	<!-- /content-6-main-->
 	<div class="content-6-mian py-5">
 		<div class="container py-lg-5">
 			<div class="content-info-in row">
 				<div class="content-gd col-lg-5 pl-lg-4">
 					<div class="title-content text-left mb-2">
 						<h6 class="sub-title">About Us</h6>
 						<h3 class="hny-title"><?php echo $wtitle; ?></h3>
 					</div>
 					<h4> <?php echo $wsubtitle; ?></h4>
 				</div>
 				<div class="content-gd col-lg-7 pl-lg-4 pl-lg-4 mt-lg-0 mt-md-5 mt-4">
 					<?php echo $wdetails; ?>

 				</div>

 			</div>
 		</div>
 </section>
 <!-- //content-6-->


 <!-- feature1 -->
 <section class="w3l-feature-1">
 	<div class="feature-1sec py-5">
 		<div class="container py-lg-5">
 			<div class="feature-1-content py-lg-3">

 				<h3 class="hny-title two"><?php echo $bannerbackground->title;?></h3>
 				<p class="mt-3"><?php echo $bannerbackground->details;?></p>

 			</div>
 		</div>
 	</div>
 </section>
 <!-- //feature1 -->
 <section class="w3l-content-4">
 	<!-- /content-6-section -->
 	<div class="content-4-main py-5">
 		<div class="container py-lg-4">
 			<div class="content-info-in row">
 				<div class="content-left col-lg-6 pr-lg-4 text-lg-right">
 					<h6 class="sub-title">
 						Who we are</h6>
 					<h3 class="hny-title">
 						<?php echo $web_serviceDataDealBackground->title;?></h3>
 					<p class="mt-3"><?php echo $web_serviceDataDealBackground->details;?> </p>
 					<img src="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image);?>"
 						class="img-fluid mt-3" alt="">
 				</div>

 				<div class="content-right col-lg-6 pl-lg-4">
					 <?php foreach($web_serviceData->getResult() as $value){?>
						<div class="row content4-right-grids mb-lg-5 mb-4">
							<div class="col-md-2 content4-right-icon">
								<div class="content4-icon">
									 
								</div>
							</div>
							<div class="col-md-10 content4-right-info">
								<h6><a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo $value->title;?></a></h6>
								<p><?php echo $value->details;?></p>
							</div>
						</div>
					 <?php } ?>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- //content-6-section -->
 <!--/team-sec-->
 <section class="w3l-team-main">
 	<div class="team py-5">
 		<div class="container py-lg-4">
 			<div class="title-content text-center mb-lg-5 mb-4">
 				<h6 class="sub-title">Our Company</h6>
 				<h3 class="hny-title">Our Team</h3>
 	 
 			</div>
 			<div class="row team-row">
				 <?php foreach($web_expertData->getResult() as  $value){ ?>
					<div class="col-lg-3 col-6 team-wrap">
						<div class="team-info text-center">
							<div class="column position-relative">
								<a href="#url"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
										alt="" class="img-fluid team-image" /></a>
							</div>
							<div class="column">

								<h3 class="name-pos"><a href="#url"><?php echo $value->title;?></a></h3>
								<p><?php echo $value->designation;?></p>
								<div class="social">
									<div class="social-left">
										<a href="#facebook" class="facebook"><span class="fa fa-facebook"
												aria-hidden="true"></span></a>
										<a href="#twitter" class="twitter"><span class="fa fa-twitter"
												aria-hidden="true"></span></a>
										<a href="#linkedin"><span class="fa fa-linkedin" aria-hidden="true"></span></a>
										<a href="#google"><span class="fa fa-google-plus" aria-hidden="true"></span></a>
									</div>

								</div>
							</div>
						</div>
					</div>
					<!-- end team member -->

					<?php } ?>
				</div>
			
 		</div>
 	</div>
 </section>
 <!--//team-sec-->
 
