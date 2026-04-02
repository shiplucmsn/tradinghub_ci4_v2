<?php    $uri3 = $this->uri->segment('3');    ?>
<?php if($busi_id){?>
<!-- business services  -->
<!-- breadcrum -->
<section class="w3l-deal-breadcrum">
	<div class="breadcrum">
		<div class="container">
			<p><a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">Home</a> &nbsp; / &nbsp; Services</p>
		</div>
	</div>
</section>
<!-- //breadcrum -->
<div class="w3l-services1">
	<section id="grids5-block" class="py-5">
		<div class="container py-lg-3">
			<div class="header-section mb-5">
				<h3>What we provide</h3>
			</div>
			<div class="row">
				<?php foreach($web_serviceData as $key=>$value){?>
				<div class="col-lg-4 col-md-6 mt-0 grids5-info">
				<?php if(!empty($value->image)){?>
					<a href=""><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
							style="height:200px;width:300px;" class="img-fluid img-curve" alt="" /></a>
				<?php }else{?>
					<a href=""><img src="<?php echo base_url('asset/images/design/services/service.jpg');?>"
							style="height:200px;width:300px" class="img-fluid img-curve" alt="" /></a>
				<?php }?>
				 
					<h4><a href=""><?php echo $value->title;?> </a></h4>
					<p><?php echo $value->details;?></p>
				</div>
				<?php } ?>
			</div>
		</div>
</div>
<!-- //business services  -->
<!-- business workprocess  -->

<section class="w3l-services2" id="services">
	<div class="mobile-info py-5">
		<div class="container py-lg-3">
			<div class="header-section mb-5 text-center">
				<h3>Make Your Beautiful Sites</h3>
			</div>
			<div class="row mobile-info-inn mx-lg-0">
				<?php foreach($web_workprocess as $value){?>
				<div class="col-lg-4 mobile-right">
					<div class="row mobile-right-grids mb-lg-5 mb-4">
						<div class="col-2 mobile-right-icon">
							<div class="mobile-icon">

							</div>
						</div>
						<div class="col-10 mobile-right-info">
							<h6><a href=""><?php echo $value->title;?></a></h6>
							<p><?php echo $value->details;?></p>
						</div>
					</div>
				</div>
				<?php } ?>


			</div>
		</div>
	</div>
</section>


<!-- //learn2 -->
<section class="w3l-services4 py-5">
	<div class="container py-lg-3">
		<h3>Ready to start a project ?</h3>
		<p>Build an online presence with this professional Website Template.</p>
		<a href="<?php echo base_url('WebsiteTheme/contact/'.$uri3)?>" class="theme-button btn-primary btn">Get
			Started</a>
	</div>
</section>

<style>
	.w3l-services4 {
		text-align: center;
		background-image: linear-gradient(to right, rgba(0, 0, 0, 0.74), rgba(0, 0, 0, 0.67)),
		 url(<?php echo base_url('uploads/images/website/'.$bannerDataSingle->image)?>);
		background-size: cover;
		background-repeat: no-repeat, no-repeat, no-repeat;
		background-position: bottom right, left, right;
	}

</style>
 
<?php }?>
