 

	<!-- inner page banner -->
	<section class="innerpage_banner py-5">
		<div class="dot1">
		</div>
	</section>
	<!-- //inner page banner -->

	<!-- about properties -->
	<section class="banner_bottom py-5">
		<div class="container">
			<div class="heading">
				<h2 class="heading text-capitalize mb-5 pb-5"><span>About</span> Our Properties</h2>
				<h4 class="position cont">PROPERTIES</h4>
			</div>
			<div class="inner_sec_info_agile_w3_info">
				<div class="help_full">
					<ul class="rslides" id="slider4">
					
					<?php foreach($bannerslider->getResult() as  $value){ ?>
						<li>
							<div class="respon_info_img">
								<img style="height:300px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-responsive" alt="Estate Land">
							</div>
							<div class="banner_bottom_left">								 
								<p> <?php echo $value->details;?></p>							 
							</div>
						</li>
						<?php } ?>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- //about properties -->

	<!-- house plan -->
	<section class="plan py-5">
		<div class="container-fluid">
			<div class="row plan-grids">
				<div class="col-lg-6 plan-left">
					<img src="<?php echo base_url('uploads/images/website/'.$wimage);?>" alt="" class="img-fluid">
				</div>
				<div class="col-lg-6 plan-right p-sm-5 px-4 pt-4 pb-0">
					<h3 class="floor mb-3 pb-3"><?php echo $wtitle; ?></h3>
					<p><?php echo $wdetails;?></p>
				</div>
			</div>

		</div>
	</section>
	<!-- //house plan -->
 
 
  
