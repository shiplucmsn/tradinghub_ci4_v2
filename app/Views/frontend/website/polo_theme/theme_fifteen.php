<!--Slider-->
<div class="slider">
	<div class="callbacks_container">
		<ul class="rslides callbacks callbacks1" id="slider4">
			
			<li>
				<div class="slider-img1">
					<div class="dot">
						<div class="container">
							<div class="slider_banner_info_w3ls">
								<h1 class="text-uppercase mb-5">A new way to explore <br><?php echo $bannerbackground->title;?></h1>
								<a href="<?php echo base_url('WebsiteTheme/about')?>" class="read" 
									role="button">Read more </a>
							</div>
						</div>
					</div>
				</div>
			</li>
 
		</ul>
	</div>
	<div class="clearfix"></div>
</div>
<style>
	.slider-img1 {
		background: url(<?php echo base_url('uploads/images/website/'.$bannerbackground->image)?>) no-repeat 0px 0px;
	}
</style>
<!--//Slider-->

<!-- about -->
<section class="about py-5 my-md-5">
	<div class="container">
		<div class="row about_grids">
			<div class="col-lg-5 mb-lg-0 mb-5 left-grid">
				<div class="heading">
					<h3 class="heading text-uppercase mb-5 pb-3"><span>About</span> us </h3>
					<h4 class="position">HISTORY</h4>
				</div>
				<?php echo substr($web_aboutData->title, 0, 200);?>
				<p class="mb-4">  <?php echo substr($web_aboutData->details, 0, 400);?></p>
				<img src="<?php echo base_url()?>web_asset/15/images/certificate.png" alt="" class="img-fluid">
				<strong>Certified Company</strong>
			</div>
			<div class="col-lg-7 right-grid">
				<div class="row right_inner_grids">
				<?php foreach($web_serviceDataDeal->getResult() as $key=>$value){     ?>
					<div class="col-sm-6 icon1">
						<span class="fas fa-users"></span>
						<h4 class="text-uppercase my-3"><?php echo substr($value->title, 0, 300);?></h4>
						<p class="mb-4"> <?php echo substr($value->details, 0, 300);?></p>
					</div>
					<?php }?>	 
				</div>
			</div>
		</div>
	</div>
</section>
<!-- //about -->
 

<!-- services -->
<section class="services py-5 my-5">
	<div class="container">
		<div class="heading">
			<h3 class="heading text-uppercase mb-5 pb-3"><span>Quality</span> Services </h3>
			<h4 class="position cont">SERVICES</h4>
		</div>
		<div class="row service-grids">
			<?php foreach($web_workprocess->getResult() as $key=>$value){     ?>
				<div class="col-md-4 mb-md-0 mb-5 service-grid1">
			 
					<h3 class="text-uppercase my-4"> <?php echo substr($value->title, 0, 300);?></h3>
					<p class="mb-4"> <?php echo substr($value->details, 0, 300);?></p>
					<a href="<?php echo base_url('WebsiteTheme/workprocessdetails/'.$value->id)?>"> Read more </a>
				</div>
			<?php }?>	
		</div>
	</div>
</section>
<!-- services -->

<!-- estate -->
<section class="estate">
	<div class="container-fluid">
		<div class="row">
		<?php foreach($web_blogData->getResult() as $key=>$value){     ?>
			<div class="col-md-3 col-sm-6 grid1"> 
				<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" style="height:150px" alt="" class="img-fluid" />
				<h3 class="text-uppercase mt-4"><?php echo substr($value->title, 0, 300);?></h3>
			</div>
			<?php }?>	
		</div>
	</div>
</section>
<!-- estate -->

<!-- team -->
<section class="team py-5 my-md-5 my-3">
	<div class="container">
		<div class="heading">
			<h3 class="heading text-uppercase mb-5 pb-3"><span>Quality</span> Team </h3>
			<h4 class="position cont">TEAM</h4>
		</div>
		<div class="row text-center">
			<?php foreach($web_expertData->getResult() as $key=>$value){     ?>
			<div class=" col-md-3 col-sm-6 col-6 mb-md-0 mb-5 profile">
				<div class="img-box">
					<img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="">
					<ul class="text-center">
						<li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
						<li><a href="#"><span class="fab fa-twitter"></span></a></li>
						<li><a href="#"><span class="fa fa-rss"></span></a></li>
					</ul>
				</div>
				<h4 class="mt-3"><?php echo substr($value->title, 0, 300);?></h4>
				<p class="mt-2"><?php echo substr($value->designation, 0, 300);?></p>
			</div>
			<?php }?>
		</div>
	</div>
</section>
<!--//team -->

<!-- /newsletter-->
<section class="newsletter py-5">
	<div class="container">
		<div class="newslettergrids row">
			<div class="col-md-6 mb-md-0 mb-4 newsleft">
				<h3>Sign up for Newsletter !</h3>
			</div>
			<div class="col-md-6 newsright">
				<form action="#" method="post">
					<input type="email" placeholder="Enter your email..." name="email" required="">
					<input type="submit" value="Submit">
				</form>
			</div>
		</div>
	</div>
</section>
<!-- //newsletter-->
