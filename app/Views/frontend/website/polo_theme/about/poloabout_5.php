<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>

<!-- inner banner -->
<div class="  d-flex flex-column justify-content-center align-items-center">
    <div class="page-banner-wrapper">
     <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>"
         alt="Los Angeles">
    </div>
 </div>
 <!-- //inner banner -->

 <!-- breadcrumbs -->
 <nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex justify-content-center">
            <li class="breadcrumb-item">
                <a href="<?php echo base_url();?>" class="m-0">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Blog post</li>
        </ol>
    </nav>
    <!-- //breadcrumbs -->

	<!-- About -->
	<section class="page-section" id="about">
		<div class="container">
			<?php if($sesiondata) {?>
				<div class="edit-icon-about">
					<a href="#aboutsection" id="about-custom"
						onclick="aboutDataEditFunc(<?php echo $web_aboutData->id?>);openNavAbout();"><i
							class="fa fa-pencil"></i></a>
				</div>
            <?php } ?>
			<div class="text-center">
				<h2 class="section-heading text-uppercase">About</h2>
				<h3 class="section-subheading text-muted"><?php echo $web_aboutData->title?></h3>
			</div>
			<ul class="timeline">
				<li>
					<div class="timeline-image">
						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image);?>" style="max-width:100%; height:auto; border-radius: 50%;">
						<!-- <img src="<?php echo base_url('uploads/images/website/website_1601708195');?>"/> -->
					</div>
					<div class="timeline-panel">
						<!-- <div class="timeline-heading">
							<h4>2009-2011</h4>
							<h4 class="subheading">Our Humble Beginnings</h4>
						</div> -->
						<div class="timeline-body"><p class="text-muted"><?php echo $web_aboutData->details?></p></div>
					</div>
				</li>
				<li class="timeline-inverted">
					<div class="timeline-image">
						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image_two);?>" style="max-width:100%; height:auto; border-radius: 50%;">
						<!-- <img src="<?php echo base_url('web_asset/polo_theme/images/sr/soft.jpg');?>" style="max-width:100%; height:auto; border-radius: 50%;"> -->
					</div>
					<div class="timeline-panel">
						<!-- <div class="timeline-heading">
							<h4>March 2011</h4>
							<h4 class="subheading">An Agency is Born</h4>
						</div> -->
						<div class="timeline-body"><p class="text-muted"><?php echo $web_aboutData->details_two?></p></div>
					</div>
				</li>
				<li>
					<div class="timeline-image">
						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image_three);?>" style="max-width:100%; height:auto; border-radius: 50%;">
						<!-- <img src="<?php echo base_url('web_asset/polo_theme/images/sr/soft.jpg');?>" style="max-width:100%; height:auto; border-radius: 50%;"> -->
					</div>
					<div class="timeline-panel">
						<!-- <div class="timeline-heading">
							<h4>December 2015</h4>
							<h4 class="subheading">Transition to Full Service</h4>
						</div> -->
						<div class="timeline-body"><p class="text-muted"><?php echo $web_aboutData->details_three?></p></div>
					</div>
				</li>
				<li class="timeline-inverted">
					<div class="timeline-image">
						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image_four);?>" style="max-width:100%; height:auto; border-radius: 50%;">
						<!-- <img src="<?php echo base_url('web_asset/polo_theme/images/sr/soft.jpg');?>" style="max-width:100%; height:auto; border-radius: 50%;"> -->
					</div>
					<div class="timeline-panel">
						<!-- <div class="timeline-heading">
							<h4>July 2020</h4>
							<h4 class="subheading">Phase Two Expansion</h4>
						</div> -->
						<div class="timeline-body"><p class="text-muted"><?php echo $web_aboutData->details_four?></p></div>
					</div>
				</li>
				<li class="timeline-inverted">
					<div class="timeline-image">
						<h4>
							Be Part
							<br>
							Of Our
							<br>
							Story!
						</h4>
					</div>
				</li>
			</ul>
		</div>
    </section>
	<!-- //About -->


 
 <section class="background-grey">
     	<!-- <div class="container">
     		<div class="heading-text heading-section text-center">
     			<h2>OUR TEAM</h2>
     			<span class="lead">Create amaThe most happiest time of the day!.</span>
     		</div>
     		<div class="row team-members team-members-shadow m-b-40">
			 <?php foreach($web_expertData->getResult() as $value){?>
     			<div class="col-lg-3">
     				<div class="team-member">
     					<div class="team-image">
     						<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"  >
     					</div>
     					<div class="team-desc">
     						<h3><?php echo $value->title;?></h3>
     						<span><?php echo $value->designation;?></span>
     						<p><?php echo    substr($value->details,0,40);?></p>
     						 
     					</div>
     				</div>
     			</div>
				 <?php } ?>
     		</div>
     	</div> -->


		 <!-- Creative Team Area -->
		 <div class="creative-team-area inner-padding" id="team">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="section-title-1 way" data-os-animation="fadeIn" data-os-animation-delay="0s">
                        <h2><span class="thin">CREATIVE</span> TEAM</h2>
                    </div>
                </div>
            </div>
            <div class="row">
				<?php foreach($web_expertData->getResult() as $value)
				{?>
					<div class="col-xs-12 col-sm-4">
						<?php if($sesiondata) {?>
                            <div class="edit-icon-wrapper">
                                <a href="#portfolio"  id="ourExpert-custom" onclick="ourExpertDataEditFunc(<?php echo $value->id?>);openOurExpertNav();"><i
                                        class="fa fa-pencil"></i></a>

                            </div>
                        <?php } ?>
						<div class="team-member way" data-os-animation="fadeIn" data-os-animation-delay="0.2s">
							<div class="team-member-header header-1">
							<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="width:100%; height:auto;">
							</div>
							<div class="team-member-pic">
								<div class="team-member-pic-inner">
								<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="max-width:100%; height:auto;">
									<!-- <img src="img/team-1.jpg" alt="Team Member"> -->
								</div>
							</div>
							<div class="team-member-content">
								<h3><?php echo $value->title;?></h3>
								<span><?php echo $value->designation;?></span>
								<!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing do eiusmod tempor Lorem ipsum</p> -->
								<ul class="team-social" style="margin: 86px;">
									<li><a href="#"><i class="fa fa-facebook"></i></a></li>
									<li><a href="#"><i class="fa fa-twitter"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
				<?php } ?>
                
                </div>
            </div>
        </div>
    </div>
    <!-- Creative Team Area Ends -->


</section>

 <section>
 	<div class="container">
 		<div class="heading-text text-center">
 			<h2>What people are saying!</h2>
 		 
 		</div>
 		<!-- Testimonials -->
 		<div class="carousel arrows-visibile testimonial testimonial-single testimonial-left" data-items="1">
        
 			<!-- Testimonials item -->
             <?php foreach($web_testimonialData->getResult() as $value){?>
 			<div class="testimonial-item">
			 <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">
                            <a href="#portfolio" id="testimonial-custom"
                                onclick="testimonialDataEditFunc(<?php echo $value->id?>);openTestimonialNav();"><i
                                    class="fa fa-pencil"></i></a>
                        </div>
                        <?php } ?>
 				<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="">
 				<p><?php echo $value->details;?></p>
 				<h3><?php echo $value->title;?></h3>
 			 
 			</div>
 			<!-- end: Testimonials item-->
             <?php } ?>

 		</div>
 		<!-- end: Testimonials -->
 	</div>
 </section>
