 
	<!--/breadcrumb-bg-->
	<div class="breadcrumb-bg w3l-inner-page-breadcrumb py-5">
		<div class="container pt-lg-5 pt-md-3 p-lg-4 pb-md-3 my-lg-3">
			<h2 class="title pt-5">About</h2>
			<ul class="breadcrumbs-custom-path mt-3 text-center">
				<li><a href="<?php echo base_url('/')?>">Home</a></li>
				<li class="active"><span class="fa fa-arrow-right mx-2" aria-hidden="true"></span> About </li>
			</ul>
		</div>
	</div>
	<!--//breadcrumb-bg-->
	<!-- banner bottom shape -->
	<div class="position-relative">
		<div class="shape overflow-hidden">
			<svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
			</svg>
		</div>
	</div>
	<!-- banner bottom shape -->

	<!-- //w3l-inner-page-breadcrumb-->
	<section class="w3l-about-ab" id="about">
		<div class="midd-w3 py-5">
			<div class="container py-lg-5 py-md-4 py-2">
				<div class="imgw3l-ab mb-md-5 mb-3">
					<img style="height:350px;" src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt=""
						class="radius-image img-fluid">
				</div>
				<div class="row">
					<div class="col-lg-5 left-wthree-img">
						<h6 class="title-subhny">About Us</h6>
						<h3 class="title-w3l mb-4"> <?php echo $wsubtitle; ?></h3>

					</div>
					<div class="col-lg-7 pl-lg-5 align-self">
						<?php echo $wdetails; ?>
						 
					</div>

				</div>
			</div>
		</div>
	</section>
	<!-- /w3l-content-2-->
	<!-- /bottom-grids-->
	<section class="w3l-bottom-grids-6 py-5" id="services1">
		<div class="container py-lg-5 py-md-4 py-2">
			<div class="title-content text-center">
				<h6 class="title-subhny text-center">Motivation is easy</h6>
				<h3 class="title-w3l mb-sm-5 mb-4 pb-sm-o pb-2 text-center">Our Core Values</h3>
			</div>
			<div class="grids-area-hny text-center row mt-lg-4">
				<?php foreach($web_serviceData->getResult() as  $value){ ?>
				<div class="col-lg-4 col-md-6 grids-feature">
					<div class="area-box icon-blue">
						<span class="fa fa-lightbulb-o"></span>
						<h4><a href="#feature" class="title-head"><?php echo $value->title;?></a></h4>
						<p> <?php echo $value->details;?></p>

					</div>
				</div>
				<?php } ?>
			</div>
		</div>
	</section>
	<!-- //bottom-grids-->
 
 
	
	<!--/team-sec-->
	<section class="w3l-team">
		<div class="team py-5">
			<div class="container py-lg-5 py-md-4">
				<div class="title-content text-center">
					<h6 class="title-subhny text-center">Leading Team</h6>
					<h3 class="title-w3l mb-sm-3 text-center">Meet Our Team</h3>
				</div>
				<div class="row team-row">
					<?php foreach($web_expertData->getResult() as  $value){ ?>
						<div class="col-lg-3 col-6 team-wrap mt-4 pt-lg-2">
							<div class="team-info">
								<div class="column position-relative img-circle">
									<a href="#url"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
											alt="" class="img-fluid" /></a>
								</div>
								<div class="column-btm">
									<h3 class="name-pos"><a href="#url"><?php echo $value->title;?>
										</a></h3>
									<p><?php echo $value->designation;?></p>
									<div class="social">
										<a href="#facebook" class="facebook"><span class="fa fa-facebook"
												aria-hidden="true"></span></a>
										<a href="#twitter" class="twitter"><span class="fa fa-twitter"
												aria-hidden="true"></span></a>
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
 
