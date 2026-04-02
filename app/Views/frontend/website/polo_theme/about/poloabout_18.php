 
	<!-- about breadcrumb -->
	<section class="w3l-about-breadcrumb text-center">
		<div class="breadcrumb-bg breadcrumb-bg-about py-sm-5 py-4">
			<div class="container py-2">
				<h2 class="title">About Us</h2>
				<ul class="breadcrumbs-custom-path mt-2">
					<li><a href="<?php echo base_url('/')?>">Home</a></li>
					<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> About </li>
				</ul>
			</div>
		</div>
	</section>
	<!-- //about breadcrumb -->
	<!-- /about-6-->
	<section class="w3l-cta4 py-5">
		<div class="container py-lg-5">
			<div class="ab-section text-center">
				<h6 class="sub-title">About Us</h6>
				<h3 class="hny-title">	<?php echo $wsubtitle; ?></h3>
			 
				<div class="row mt-5 text-center">
					<?php foreach($web_serviceData->getResult() as  $value){ ?>
						<div class="col-md-6">
							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="height:250px;" class="img-fluid" alt="">
						</div>					 
					<?php } ?>
				</div>
			</div>

		</div>
	</section>
	<!-- //about-6-->
	<!-- /content-6-->
	<section class="w3l-content-6 py-5" id="why">
		<div class="container py-lg-5">
			<div class="row">
				<div class="col-lg-4 content-6-left">
					<h6 class="sub-title">Why Choose Us</h6>
					<h3 class="hny-title"><?php echo $wtitle; ?></h3>
				</div>
				<div class="col-lg-8 content-6-right mt-lg-0 mt-4">
				<?php echo $wdetails; ?>						 

				</div>
			 
			</div>
		</div>
	</section>
	<!-- //content-6-->
 
	<!-- team -->
	<section class="w3l-team" id="team">
		<div class="team-block py-5">
			<div class="container py-lg-5">
				<div class="title-content text-center mb-lg-3 mb-4">
					<h6 class="sub-title">Our Team</h6>
					<h3 class="hny-title">Meet Our Agents</h3>
				</div>
				<div class="row">
				<?php foreach($web_expertData->getResult() as  $value){ ?>
					<div class="col-lg-4 col-md-6 mt-lg-5 mt-4">
						<div class="box16">
							<a href="#url"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="" class="img-fluid" /></a>
							<div class="box-content">
								<h3 class="title"><a href="#url"><?php echo $value->title;?></a></h3>
								<span class="post"><?php echo $value->designation;?></span>
								<ul class="social">
									<li>
										<a href="#" class="facebook">
											<span class="fa fa-facebook-f"></span>
										</a>
									</li>
									<li>
										<a href="#" class="twitter">
											<span class="fa fa-twitter"></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</section>
	<!-- //team -->
  
