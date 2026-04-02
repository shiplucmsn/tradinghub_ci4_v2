 
	<!--//Header-->
	<!--Breadcrumb-->
	<div class="services-breadcrumb">
		<div class="inner_breadcrumb">
			<ul class="short_ls">
				<li>
					<a href="<?php  echo base_url('/')?>">Home</a>
					<span>| |</span>
				</li>
				<li>About</li>
			</ul>
		</div>
	</div>
	<!--//Breadcrumb-->
	<!-- Choose Us -->
	<div class="advantages">
		<div class="container">
			<h3 class="tittle-w3layouts">Why choose us</h3>
		</div>
		<div class="advntge-main">
			<div class=" ">	

				<div class="advntge-inner-info">
					<h6><?php echo $wsubtitle; ?></h6>
					<p class="paragraph-w3-agile"><?php echo $wdetails; ?></p>
				</div>
			 
			</div>
		</div>
	</div>
	<!--// Choose Us -->
	<!-- What-we-do -->
	<div class="what-wedo-w3ls">
		<div class="container">
			<h3 class="tittle-w3layouts">What We Do</h3>
			<div class="wedo-main">
				<div class="wedo-left">
					<h4 class="sub-hdng">Our Collections</h4>
					<?php foreach($web_serviceData->getResult() as $value){?>
					<p class="paragraph-w3-agile">
						<span class="fa fa-check" aria-hidden="true"></span><?php echo $value->title;?></p>
						<?php } ?>
					<h4 class="sub-hdng top-mrgn"><?php echo $web_serviceDataDealBackground->title;?></h4>
					<p class="paragraph-w3-agile"><?php echo    substr($web_serviceDataDealBackground->details,0,200);?></p>
				</div>
				<div class="wedo-right inn-img-margn">
					<img src="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image);?>" alt=" " class="img-responsive second-img">
				</div>
			</div>
		</div>
	</div>
	<!--// What-we-do -->
 
	<!-- Team -->
	<div class="team" id="team">
		<div class="container">
			<h3 class="tittle-w3layouts">Meet our Team</h3>
			<div class="col-md-6 team-left">
			<?php foreach($web_expertData->getResult() as  $value){ ?>
				<div class="team1">
						<div class="col-md-4 team-img1">
							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="">
						</div>
						<div class="col-md-4 team-info">
							<h4><?php echo $value->title;?></h4>
							<p>  <?php echo    substr($value->details,0,100);?></p>
							<div class="social-icons">
								 
							</div>
						</div>
						<div class="clearfix"></div>
					</div>
				
				</div>
			<?php } ?>
		 
		</div>
	</div>
	<!--// Team -->

 
 
