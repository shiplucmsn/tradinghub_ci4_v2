<!-- banner section -->
<section id="home" class="banner">
 
	<div id="banner-bg-effect" class="banner-effect"></div>
	<div class="container">
		<div class="row align-items-center">
		 
			<div class="col-lg-7 col-md-12 col-sm-12 order-lg-first mt-lg-0 mt-4">
				<h1 class="mb-4 title"><strong>Doing </strong>the right thing, <br>at the <strong>right time.</strong>
				</h1>
				<p> <?php echo $bannerbackground->details;?></p>
				<div class="mt-5">
					<a class="btn btn-primary btn-style mr-2" href="about.html">Read More </a>
					<a class="btn btn-outline btn-outline-style" href="<?php echo base_url('WebsiteTheme/services')?>">Our Services </a>
				</div>
			</div>
			<div class="col-lg-5 col-md-12 col-sm-12 order-first text-lg-left text-center">
				<div>
					
					<img src="<?php echo base_url('uploads/images/website/'. $bannerbackground->image)?>" alt=""
						class="rounded-circle img-fluid">
				
				</div>
			</div>
			 
		</div>
	</div>
</section>
<!-- //banner section -->

<!-- home page about -->
<section class="w3l-about">
	<div class="container">
		<div class="row about-content">
			<div class="col-lg-6 info mb-lg-0 mb-sm-5 mb-4 align-center">
				<h3 class="title">About Us</h3>
				<h6>  <?php echo $wsubtitle;?></h6>
				<p class="mt-md-4 mt-3 mb-0"> <?php echo $wdetails;?></p>
			</div>
			<div class="col-lg-6">
				<img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage)?>" style="height:350px;" class="img-fluid img-shadow"
					alt="about">
			</div>
		</div>
	</div>
</section>
<!-- //home page about -->

<!-- home page service grids -->
<section id="services" class="bg-light">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12">
				<h4 class="section-title">Meet Our Solution For You</h4>
			 
			</div>
		</div>
		<div class="row mt-lg-5">
			<?php foreach($web_workprocess->getResult() as  $value){ ?>
				<div class="col-lg-4 col-md-6 col-sm-12">
					<div class="box-wrap">
						<div class="icon">
							<?php if($value->image){?>
							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
								 style="height:50px;width:100px" alt="Los Angeles">
							<?php }else{?>
							<img src="<?php echo base_url('asset/images/noimage.png');?>"
								 style="height:50px;width:100px" alt="Los Angeles">
							<?php }?>
						</div>
						<h4><a href="<?php echo base_url('WebsiteTheme/services')?>"><?php echo $value->title;?></a></h4>
						<p><?php echo $value->details;?></p>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
</section>
<!-- //home page service grids -->

<!-- testimonials section -->
<section id="slider" class="testimonials">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12">
				<h4 class="section-title">What they said about us</h4>
			 
			</div>
		</div>
		<div class="large-12 columns mt-5">
			<div class="owl-carousel owl-theme">
			<?php foreach($web_testimonialData->getResult() as  $value){ ?>
				<div class="item">
					<div class="w3l-customers-7">
						<div class="customers_sur">
							<div class="customers-left_sur">
								<div class="customers_grid">
									<div class="custo-img-res">
										<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
											alt=" " class="">
									</div>
									 
									<p><?php echo $value->details;?></p>
									<div class="customers-bottom_sur">
										<div class="custo_grid">
											<h5><?php echo $value->title;?></h5>
										 
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php } ?>
			</div>
		</div>
	</div>
</section>
<!--//testimonials section -->

<!-- stats section -->
<section id="stats" class="stats">
	<div class="container">
		<div class="row">
			<div class="col-lg-5 margin-md-60">
				<h2 class="left-title">Some of Our Company Real Facts.</h2>
				<p class="white"><?php echo strip_tags($wdetails); ?> 
			</div>
			<div class="col-lg-7 mt-lg-0 mt-5">
				<div class="d-sm-flex justify-content-lg-around justify-content-between counter-main">
					<div class="counter">
						<div class="icon">
							<span class="fa fa-folder-open-o"></span>
						</div>
						<p class="value">385</p>
						<p class="title white">Projects</p>
					</div>
					<div class="counter">
						<div class="icon">
							<span class="fa fa-headphones"></span>
						</div>
						<p class="value">260</p>
						<p class="title white">Consultant</p>
					</div>
					<div class="counter">
						<div class="icon">
							<span class="fa fa-trophy"></span>
						</div>
						<p class="value">150</p>
						<p class="title white">Awards</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- //stats section -->

<!-- homepage blog grids -->
<section id="blog">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12">
				<h4 class="section-title">Company News</h4>
			 
			</div>
		</div>
		<div class="blog-grids row mt-5">
			<?php foreach($web_blogData->getResult() as $key=>$value){?>
			<div class="col-lg-4 col-md-6 col-sm-12 blog-grid" id="zoomIn">
				<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>">
					<figure><img style="height:300px;width:100%;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid"
							alt=""></figure>
				</a>
				<div class="blog-info">
					<h3><a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"> <?php echo $value->details;?></a> </h3>
					<ul>
						<li><a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"><span class="fa fa-user-o mr-2"></span> <?php echo $value->title;?></a></li>
						<li><span class="fa fa-calendar mr-2"></span> <?php echo $value->date;?></li>
					</ul>
				</div>
			</div>
			<?php } ?> 
		</div>
	</div>
</section>
<!-- //homepage blog grids -->
