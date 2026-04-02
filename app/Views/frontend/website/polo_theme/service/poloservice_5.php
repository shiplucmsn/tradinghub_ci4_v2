<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>

 <!-- breadcrumbs -->
 	<nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex justify-content-center">
            <li class="breadcrumb-item">
                <a href="<?php echo base_url();?>" class="m-0">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Services</li>
        </ol>
    </nav>
    <!-- //breadcrumbs -->

 <!-- Services -->
 <section>		
		<h1 style="padding-bottom:150px;">What We Do?</h1>
			<div class="container">
				<div class="row">
					<?php foreach($web_serviceData->getResult() as $key=>$value)
				
					{ ?>
					
						<div class="col-md-4" style="padding-bottom: 120px;">
							<div class="main">
								<div class="service">
								<?php if($sesiondata) {?>
									<div class="edit-icon-service">
										<a href="#portfolio" id="service-custom"
											onclick="serviceDataEditFunc(<?php echo $value->id?>);openServiceNav();"><i
												class="fa fa-pencil"></i></a>

									</div>
								<?php } ?>
									<div class="service-logo">
										<img src="https://fadzrinmadu.github.io/hosted-assets/website-design-service-section/icon-apple.png">
									</div>
									<h4><?php echo $value->title;?></h4>
									<p><?php echo $value->details;?></p>
									<p class="mt25 fadeInUp" data-wow-delay="4s" style="text-align: center"><a
												href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id);?>"
												class="btn btn-primary btn_bg">Read More</a></p>
								</div>
							</div>
						</div>
					<?php }?>
				</div>
			</div>

	</section>
	<!-- //Services -->
