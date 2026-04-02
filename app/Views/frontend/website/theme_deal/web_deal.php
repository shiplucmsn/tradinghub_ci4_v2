<?php
$db = \Config\Database::connect();  

	$uri3 = $this->uri->segment('3'); 
	$businessData =$db->query("SELECT * FROM cld_businesses where id =$uri3" )->getFirstRow();
	$subcatId=$businessData->b_s_cat_id;
	$subcatData =$db->query("SELECT * FROM cld_business_sub_category where id =$subcatId" )->getFirstRow();

	$aboutLong=$businessData->clongdetails;
	$aboutShort=$businessData->cshortdetails;
	$subgallery=$subcatData->gallery; 
	// echo "<pre>";
	// print_r($businessData);
	if(!empty($subcatData )){
		$SubThumbnail =	$subcatData->thumbnail;
		$backgroundImage =$subcatData->backgroundImage;
		$aboutimage =$subcatData->aboutimage;
		
	}
 
?>
<?php if($busi_id){?>
<!-- business fixed banner  -->
<style>
	.w3l-banner .banner-image {
		position: absolute;
		overflow: hidden;

		<?php if( !empty($bannerDataSingle->image)) {
			?>background-image: url(<?php echo base_url('uploads/images/website/'.$bannerDataSingle->image)?>);
			<?php
		}

		else {
			?>background-image: url(<?php echo base_url('uploads/images/business/backgroundImage/'.$backgroundImage)?>);
			<?php
		}

		?>background-size: cover;
		background-position: center;
		top: 0;
		width: 100%;
		height: 450px;
		z-index: -1;
		transform: scale(1.1);
		/* min-height: 450px; */
	}

	/*-- stats --*/
	.w3l-empty-bg {
		background: url(<?php echo base_url('uploads/images/offer/'.$bannerDataSingle->image)?>) no-repeat center;
		background-size: cover;
		min-height: 100vh;
	}

	.text-height {
		min-height: 100px;
	}

	.cutomMore {
		color: #ff532b;
		background-color: #ffffff;
		border-color: #ff532b;
	}

	.service-header a {
		text-transform: uppercase !important;
		color: #3d9ea0 !important;
		font-weight: 600 !important;
		text-align: center;

	}

	.w3l-services1 .grids5-info h4 a {
		font-size: 20px;
		line-height: 25px;
	}

	.header-section h3 {
		color: #3d9ea0;
		font-size: 26px;
		line-height: 55px;
		font-weight: 600;
		text-transform: uppercase;
	}

	.aboutText {
		margin: 20px 0;
		font-size: 20px;
		color: var(--text-color);
		line-height: 30.4px;
	}

	.w3l-services1 .grids5-info p {
		font-size: 18px;
   		 line-height: 34.4px;
	}

	.btn-secondary {
		color: #fff;
		background-color: #3d9ea0;
		border-color: #3d9ea0;
	}

	.btn-outline-secondary {
		color: #3d9ea0;
		border-color: #3d9ea0;
	}

	.btn-outline-secondary:hover {
		color: #fff;
		background-color: #3d9ea0;
		border-color: #3d9ea0;
	}

	.btn-outline-primary {
		color: #3d9ea0;
		border-color: #3d9ea0;
	}

	.btn-outline-primary:hover {
		background-color: #3d9ea0;
		border-color: #fff;
		border-color: #3d9ea0;
	}

	.w3l-index6 .name {
		color: #3d9ea0;
	}

	.header-section p {
		color: var(--text-color);
		font-size: 18px;
		line-height: 34px;
	}

	.w3l-index6 .testimonials {
		background-image: linear-gradient(to right, #f8f9fa, #f8f9fa), url(../images/about.jpg);

	}

	.header-section.white h3 {
		color: #4ba2a4;
	}

	.w3l-index6 .slider-info {
		background: rgb(61 158 160);
	}

	.w3l-index6 .message {
		font-size: 18px;     
		text-align: justify;
	}
</style>

<script>
	$(document).ready(function () {
		$("#before").click(function () {
			$(".serviceTextShow").hide();
			$(".serviceText").show();

		});
		$(".serviceTextShow").hide();
		$(".more").click(function () {
			$(".serviceText").hide();
			$(".serviceTextShow").show();


		});
	});

	function getserviceID(id) {
		var html = '';
		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('WebsiteTheme/getserviceDataSingle');?>/" + id,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				// console.log(data);
				$("#serviceDetails").html(data.details);
			},
			failure: function (data) {
				alert(data.d);
			}
		});
	}
</script>

<div class="w3l-banner">
	<div class="banner-image">
	</div>
	<div class="banner-content">
		<div class="container">
			<a href="<?php echo base_url('WebsiteTheme/about/'.$uri3 )?>"
				class="btn btn-outline-primary theme-button">Learn
				More</a>
		</div>
	</div>
</div>

<!-- //business fixed banner  -->


<!-- business about  -->
<section class="w3l-index2 py-5">
	<div class="container py-lg-3">
		<?php if(!empty($about_single)){ ?>
		<div class="row">
			<div class="col-lg-6 about-left mb-lg-0 mb-5">
				<div class="header-section">
					<h3>Start your business easily with Deal</h3>
					<p class="mt-3 text-justify">
						<?php echo  word_limiter(strip_tags($about_single->details), 90) ?>
					</p>
				</div>
				<a href="<?php echo base_url('WebsiteTheme/contact/'.$uri3)?>"
					class="btn theme-button btn-secondary mt-lg-5 mt-4 mr-2">Start a Project</a>
				<a href="<?php echo base_url('WebsiteTheme/about/'.$uri3)?>"
					class="btn theme-button btn-outline-secondary mt-lg-5 mt-4">Learn More</a>
			</div>
			<div class="col-lg-6 about-right position-relative mt-lg-0 mt-2 pl-lg-5">
				<img src="<?php echo base_url('uploads/images/website/'.$about_single->image);?>" alt=""
					class="img-fluid img-curve" />
			</div>
		</div>
		<?php }else{?>
		<div class="row">
			<div class="col-lg-6 about-left mb-lg-0 mb-5">
				<div class="header-section">
					<h3>Start your business easily with Deal</h3>
					<p class="mt-3 text-justify aboutText">
						<?php echo  word_limiter(strip_tags($aboutLong), 90) ?>
					</p>
				</div>
				<a href="<?php echo base_url('WebsiteTheme/contact/'.$uri3)?>"
					class="btn theme-button btn-secondary mt-lg-5 mt-4 mr-2">Start a Project</a>
				<a href="<?php echo base_url('WebsiteTheme/about/'.$uri3)?>"
					class="btn theme-button btn-outline-secondary mt-lg-5 mt-4">Learn More</a>
			</div>
			<div class="col-lg-6 about-right position-relative mt-lg-0 mt-2 pl-lg-5">
				<img src="<?php echo base_url('uploads/images/business/aboutimage/'.$aboutimage);?>" alt=""
					class="img-fluid img-curve" />
			</div>
		</div>
		<?php }?>
	</div>
</section>
<!-- //business about  -->


<!-- business service  -->
<section class="w3l-index1">
	<div class="w3l-services1">
		<div class="container py-lg-3">
			<div class="header-section mb-5">
				<h3>Our Services</h3>
			</div>
			<div class="row serviceText">
				<?php foreach($serviceData as $key=>$value){?>
				<div class="col-lg-4 col-md-6 mt-0 grids5-info">
					<?php if(!empty($value->image)){?>
					<a href=""><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
							style="height:200px;width:300px;" class="img-fluid img-curve" alt="" /></a>
					<?php }else{?>
					<a href="#"><img src="<?php echo base_url('asset/images/design/services/service.jpg');?>"
							style="height:200px;width:300px" class="img-fluid img-curve" alt="" /></a>
					<?php }?>
					<h4 class="service-header"><a href="#"><?php echo $value->title;?> </a></h4>
					<?php if(!empty($value->details)){?>
					<div class="col-md-12 col-xs-12 ">
						<p style="text-align: justify;">
						
							<?php echo  word_limiter(strip_tags($value->details), 25) ?>
							<button class="btn cutomMore btn-sm more"
								onclick="getserviceID('<?php echo $value->id;?>')">More</button>
						</p>
					</div>
					<?php } ?>
				</div>
				<?php } ?>
			</div>
		</div>
	</div>
</section>

<!-- service details by jequry  -->
<div class="container serviceTextShow">
	<div class="row">
		<div class="col-lg-4"></div>
		<div class="col-lg-8">
			<img src="<?php echo base_url('asset/images/design/services/service.jpg');?>" class="img-fluid img-curve"
				alt="" />
		</div>
		<div class="col-lg-12" style="text-align:justify;" id="serviceDetails"> </div>
		<button class="btn cutomMore btn-sm" id="before">Back to Services</button>
	</div>
</div>

<!-- //business service  -->

<!-- //business Service  -->
<?php if($web_testimonialData){?>
<!-- //News Section -->
<section class="w3l-index6" id="testimonials">
	<div class="testimonials py-5">
		<div class="container text-center py-lg-3">
			<div class="header-section white text-center mx-auto">
				<h3>What they said
					about us </h3>
			</div>
			<div class="row">
				<div class="col-md-10 mx-auto">
					<div class="owl-one owl-carousel owl-theme">
						<?php foreach($web_testimonialData->getResult() as $value){?>
						<div class="item">
							<div class="slider-info mt-lg-4 mt-3">
								<div class="img-circle">
									<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
										class="img-fluid rounded" alt="client image">
								</div>
								<div class="message" style="color:#fff;"><?php echo $value->details;?></div>
								<div class="name"><?php echo $value->title;?></div>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php }else{ ?>
<section class="w3l-index6" id="testimonials">
	<div class="testimonials py-5">
		<div class="container text-center py-lg-3">
			<div class="header-section white text-center mx-auto">
				<h3>What they said
					about us </h3>
			</div>
			<div class="row">
				<div class="col-md-10 mx-auto">
					<div class="owl-one owl-carousel owl-theme">
						<div class="item">
							<div class="slider-info mt-lg-4 mt-3">
								<div class="img-circle">
									<img src="<?php echo base_url('asset/images/expert/6.jpg');?>"
										class="img-fluid rounded" alt="client image">
								</div>
								<div class="message" style="color:#fff;">I have recently had KLS Property Maintanence
									paint my lounge and kitchen , Kyle did an amazing job and nothing was too much to
									ask of him. Kyle helped us choose the right paint and did it quickly ,as I work from
									this was much appreciated . I cannot recommend KLS highly enough, my kitchen and
									lounge room now look amazing and fresh</div>
								<div class="name">Md.Haidar Ali</div>
							</div>
						</div>
						<div class="item">
							<div class="slider-info mt-lg-4 mt-3">
								<div class="img-circle">
									<img src="<?php echo base_url('asset/images/expert/3.jpg');?>"
										class="img-fluid rounded" alt="client image">
								</div>
								<div class="message" style="color:#fff;">Outstanding service from the entire Fawcett
									team, from reception to professional tradesman. I have used Fawcett Plumbing both
									for personal & professional work. Highly recommend their services. THANKS</div>
								<div class="name">Johon</div>
							</div>
						</div>


					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php }?>
<!-- //business testimonial  -->
<!-- business experts  -->

<section class="w3l-team" id="team">
	<div class="teams1 py-5">
		<div class="container py-lg-3">
			<div class="teams1-content">
				<div class="header-section">
					<h3 class="head">Meet our Experts </h3>
				</div>
				<div class="text-center">
					<div class="row align-team-items">
						<?php  if(!empty($web_expertData)){  foreach($web_expertData as $value){?>
						<div class="item col-sm-6 col-md-4">
							<div class="team-info">
								<div class="column">
									<a href=""><img
											src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""
											class="img-fluid" /></a>
								</div>
								<div class="team-member">
									<h3 class="name-pos"><a href=""><?php echo $value->title;?></a></h3>
									<p><?php echo $value->designation;?></p>

								</div>
							</div>
						</div>
						<?php }}else{ ?>
						<div class="col-md-3 col-sm-6">
							<div class="box13">
								<a href="#" class="d-block zoom">
									<img src="<?php echo base_url('asset/images/expert/4.jpg'); ?>" style="height:300px"
										class="img-fluid" alt="">
								</a>
								<div class="box-content">
									<h3 class="title">John</h3>
									<span class="post"></span>

								</div>
							</div>
						</div>
						<div class="col-md-3 col-sm-6">
							<div class="box13">
								<img src="<?php echo base_url('asset/images/expert/3.jpg'); ?>" style="height:300px"
									class="img-fluid" alt="">
								<div class="box-content">
									<h3 class="title">Micheal </h3>
									<span class="post"></span>
								</div>
							</div>
						</div>
						<div class="col-md-3 col-sm-6">
							<div class="box13">
								<img src="<?php echo base_url('asset/images/expert/6.jpg'); ?>" style="height:300px"
									class="img-fluid" alt="">
								<div class="box-content">
									<h3 class="title">Md.Haidar Ali</h3>
									<span class="post"></span>
								</div>
							</div>
						</div>
						<div class="col-md-3 col-sm-6">
							<div class="box13">
								<img src="<?php echo base_url('asset/images/expert/5.jpg'); ?>" style="height:300px"
									class="img-fluid" alt="">
								<div class="box-content">
									<h3 class="title">Thomas</h3>
									<span class="post"></span>
								</div>
							</div>
						</div>
						<?php }?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if(!empty($web_galleryData)){?>
<!-- start bussiness gallery  -->
<section class="w3l-news" id="news">
	<section id="grids5-block" class="py-5">
		<div class="container py-lg-3">
			<div class="header-section mb-4">
				<h3>Gallery List</h3>
			</div>
			<div class="grid-view">
				<div class="row">
					 
					<?php foreach($web_galleryData as $key=>$value){ 	?>
					<div class="col-lg-4 col-md-6 mt-md-4 mt-4">
						<div class="grids5-info">
							<a href="#" class="d-block zoom"><img
									src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
									style="height:300px;width:100%;" alt="" class="img-fluid news-image" /></a>
							<div class="blog-info">

							</div>
						</div>
					</div>
					<?php }?>					 
				</div>
			</div>
		</div>
	</section>
</section>
<?php }else{?>
<section class="w3l-news" id="news">
	<section id="grids5-block" class="py-5">
		<?php   $subGallerySlice= explode(',',$subgallery); 
			if(!empty($subGallerySlice)){
		?>
		<div class="container py-lg-3">
			<div class="header-section mb-4">
				<h3>Gallery List</h3>
			</div>
			<div class="grid-view">
				<div class="row"> 
				
					<?php  foreach($subGallerySlice as $value){?>
					<div class="col-lg-4 col-md-6 mt-md-4 mt-4">
						<div class="grids5-info">
							<a href="#" class="d-block zoom">
								<img src="<?php echo base_url('uploads/images/business/gallery/'.$value); ?>"
									style="height:300px;width:100%;" alt="" class="img-fluid news-image" /></a>

						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
		<?php } ?>
	</section>
</section>
<?php }?>
<?php }?>
