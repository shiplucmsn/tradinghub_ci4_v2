

<!-- banner -->
<section class="container-fluid" style="padding:0">
	<div id="demo" class="carousel slide" data-ride="carousel">

		<!-- Indicators -->
		<ul class="carousel-indicators">
		<?php foreach($bannerslider->getResult() as $key=> $value){ ?>
			<li data-target="#demo" data-slide-to="<?php echo $key; ?>" class="<?php if($key==0){echo 'active';} ?>"></li>
			 
			<?php } ?>
		</ul>

		<!-- The slideshow -->
		<div class="carousel-inner">
			<?php foreach($bannerslider->getResult() as $key=> $value){
				// echo "<pre>";
				// print_r($value);
				?>
			<div class="carousel-item <?php if($key==0){echo 'active';} ?>">
				<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="height:550px;width:100%" alt="Los Angeles">
				<div class="carousel-caption">
					<h3 style="color:black"><?php echo $value->title;?></h3>
					<p><?php echo $value->details;?></p>
				</div>
			</div>
			
			<?php } ?>

		
		</div>
		<!-- Left and right controls -->
		<a class="carousel-control-prev" href="#demo" data-slide="prev">
			<span class="carousel-control-prev-icon"></span>
		</a>
		<a class="carousel-control-next" href="#demo" data-slide="next">
			<span class="carousel-control-next-icon"></span>
		</a>
	</div>
</section>
<!-- //banner --> 
<br> 
<!-- services -->
<section class="bg-services position-relative align-w3" id="services">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12" style="position:relative">
				<img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" style="height:300px;width:100%" alt="">
			</div>
			<div class="col-lg-6" style="position:absolute">
				<div class="services-bg-color">
					<div class="wthree_pvt_title mb-3">
						<h4 class="w3pvt-title">About
						</h4>
						<span class="sub-title"><?php echo $title; ?>.</span>
					</div>
					<div class="row">
						<div class="col-md-12 service-title my-4">							 
							<p class="sec-4 text-justify"> <?php echo $wdetails; ?></p>
						</div>						 
					</div>				 
				</div>
			</div>
			<div class="offset-lg-2"></div>
		</div>
	</div>
</section>
<!-- //services -->

<!-- Portfolio -->
<div class="wthree_pvtits-services align-w3" id="portfolio">
	<div class="container">
		<div class="wthree_pvt_title text-center">
			<h4 class="w3pvt-title">Services
			</h4>
		 
		</div>
		<ul class="demo row">
				<?php foreach($web_serviceData->getResult() as $key=>$value){?>
			<li class="col-lg-4">
				<div class="img-grid">
					<div class="Portfolio-grid1">
						<a href="#<?php echo $key;?>">
							<img   src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="height:300px;width:100%;" alt="<?php echo $value->title;?>"
								class="img-fluid" />
						</a>
					</div>
					<div class="port-desc text-center">
						<h6 class="main-title-w3pvt text-center"> <?php echo $value->title;?> </h6>
						<p> <?php echo $value->details;?>
						</p>
					</div>
				</div>
			</li>
				<?php } ?>
		</ul>
		<div class="d-flex justify-content-center">
			<a href="<?php echo base_url('WebsiteTheme/services')?>" class="btn w3ls-btn">view more</a>
		</div>

		<!-- popup-->
		<?php foreach($web_serviceData->getResult() as $key=>$value){?>
		<div id="<?php echo $key;?>" class="popup-effect animate">
			<div class="popup">
				<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="Popup Image"
					class="img-fluid" />
				<p class="editContent mt-4"> <?php echo $value->details;?></p>
				<a class="close" href="#gallery">&times;</a>
			</div>
		</div>
		<!-- //popup -->
		<?php } ?>
		 
	</div>
</div>
<!-- //Portfolio -->
 

<!-- blog -->
<section class="blog_w3ls align-w3" id="posts">
	<div class="container">
		<div class="wthree_pvt_title tex t-center">
			<h4 class="w3pvt-title">latest posts
			</h4>
		 
		</div>
		<div class="row space-sec">
		<?php foreach($web_blogData->getResult() as $key=>$value){
			// echo "<pre>";
			// print_r($value);
			?>

			<!-- blog grid -->
			<div class="col-lg-4 col-md-6 mt-sm-0 mt-4">
				<div class="card">
					<div class="card-header p-0 position-relative">
						<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>">
							<img class="card-img-bottom"
							src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="height:300px;width:100%;" alt="Card image cap">
							<span class="post-icon">blog post</span>
						</a>
					</div>
					<div class="card-body">
						<h5 class="blog-title card-title font-weight-bold">
							<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"> <?php echo $value->title;?></a>
						</h5>
						<p> <?php echo $value->details;?></p>
						<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>" class="blog_link">Read more</a>
					</div>
				</div>
			</div>
			<?php } ?>
		 
		</div>
	</div>
</section>
<!-- //blog -->
