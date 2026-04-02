 
	<!-- about2 section -->
	<section class="w3l-about2">
		<div class="content-with-photo4-block">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 about-2-secs-right">
						<img src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt="" class="img-fluid img-responsive" />
					</div>
					<div class="col-lg-6 about-2-secs py-lg-5 pt-lg-0 pt-5">
						<h3 class="title-big"><?php echo $wtitle; ?></h3>
						<?php echo $wdetails; ?>						 
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- //about2 section -->
 
	<!-- team with grids section -->
	<section class="w3l-content-11-main">
		<div class="content-design-11 py-5">
			<div class="container py-md-4 py-3">
				<div class="row align-items-center">
				 
					<div class="col-lg-12 mt-lg-0 mt-sm-5 mt-4">
						<div class="row">
						<?php foreach($web_expertData->getResult() as  $value){ ?>
							<div class="col-sm-4">
								<div class="position-relative">
									<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-responsive" alt="content-photo">
									<div class="text-position">
										<h4><a href=""><?php echo $value->title;?></a></h4>
										<p><?php echo $value->designation;?></p>
									</div>
								</div>
							</div>							
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- //team with grids section -->

 
	<!-- big video about -->
	<section class="w3l-big-video-about video-section pb-md-5 pb-2 pt-md-4 pt-2">
	<iframe src="<?php echo $videobannerdata->iframe;?>" width="<?php  echo $videobannerdata->width?>" height="<?php  echo $videobannerdata->height?>" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>
	</section>
	<!-- big video about -->
	 
 
