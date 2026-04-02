 <?php
	$bannerslider	= $this->Index_model->getDataById('banner', '', '', 'b_id', 'desc', 10);
	// echo "<pre>";
	// print_r($bannerslider->getResult());
	?>

 <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
 	<!-- Indicators -->
 	<ol class="carousel-indicators">
 		<?php
			foreach ($bannerslider->getResult() as $keyv => $slider) {
				?>
 			<li data-target="#carousel-example-generic" data-slide-to="<?php echo $keyv; ?>" class=" <?php echo (($keyv == 0) ? 'active' : '') ?> "></li>
 		<?php
		} ?>
 	</ol>

 	<!-- Wrapper for slides -->
 	<div class="carousel-inner" role="listbox">
 		<?php
			foreach ($bannerslider->getResult() as $key => $slider) {
				$bannerimage = $slider->image;
				$banner_name = $slider->banner_name;
				?>
 			<div class="item <?php echo (($key == 0) ? 'active' : ' ') ?>">
 				<img src="<?php echo base_url('uploads/images/banner/' . $bannerimage) ?>" alt="<?php echo $banner_name = $slider->banner_name; ?>" style="width:100%;">

 				<div style="text-align:center">
 					<?php
						if (!empty($slider->url)) {
							?>
 						<a href="<?php echo base_url() . $slider->url ?>" type="submit" class="btn btn-primary" target="_blank"> Join Now </a>
 					<?php
					} ?>
 				</div>
 			</div>
 		<?php
		} ?>
 	</div>
 	<!-- Controls -->
 	<a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
 		<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
 		<span class="sr-only">Previous</span>
 	</a>
 	<a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
 		<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
 		<span class="sr-only">Next</span>
 	</a>
 </div>

 <style>
 	.btn-primary {
 		background: #952c64;
 	}
 </style>
