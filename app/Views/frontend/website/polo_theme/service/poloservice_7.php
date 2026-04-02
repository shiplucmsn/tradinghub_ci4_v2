<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
 <!-- inner banner -->
 <div class="inner-banner">
 	<div class="w3l-breadcrumb">
 		<div class="container">
 			<h4 class="inner-text-title font-weight-bold">Services</h4>
 			<ul class="breadcrumbs-custom-path">
 				<li><a href="<?php echo base_url('/')?>">Home</a></li>
 				<li class="active"><i class="fas fa-angle-right mx-2"></i>Services</li>
 			</ul>
 		</div>
 	</div>
 </div>
 <!-- //inner banner -->

 
  <!-- Services -->
	<div class='information-container'>
		<div class='inner-container'>
			<h1 class='section-title'>Our Services</h1>
			<div class='border'></div>
			<div class='service-container'>
				<?php foreach($web_serviceData->getResult() as $key=>$value)
				if($key<6){
				{ ?>		
					<div class='service-box'>
						<?php if($sesiondata) {?>
							<div class="edit-icon-wrapper" >
								<a href="#portfolio" id="service-custom"
									onclick="serviceDataEditFunc(<?php echo $value->id?>);openServiceNav();">
									<i	class="fa fa-pencil"></i></a>

							</div>
						<?php } ?>
						<div class='service-icon'>
							<?php echo $value->icon;?>
						</div>
						<div class='service-title'><?php echo $value->title;?></div>
						<div class='description' style="text-align:justyfy"><?php echo $value->details;?></div>
					</div>
				<?php }}?>
				<!-- <a href="<?php echo base_url('WebsiteTheme/services')?>" class="custom-btn btn-5">View More +</a> -->
			</div>
		</div>
  	</div>
	<!-- //Services -->
