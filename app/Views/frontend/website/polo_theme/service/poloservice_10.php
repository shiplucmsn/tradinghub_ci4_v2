 
  
	<!-- //author section -->
	<section class="w3l-authors" id="testimonials">
		<div class="testimonials pb-5">
			<div class="container py-lg-3">
				<div class="row">
					<?php foreach($web_serviceData->getResult() as $value){?>
					<div class="col-lg-6">
						<div class="slider-info">
							<div class="img-circle">
								<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid"
										alt="author image"></a>
							</div>
							<div class="message">
								 
								<a class="author-book-title"  href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>"><?php echo $value->title;?></a>
								<?php echo  substr($value->details,0,100);?> 	<a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id)?>" >Read more »</a>
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</section>
	  
