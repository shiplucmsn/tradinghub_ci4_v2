	<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>

	<!-- banner slider section -->
	<section class="halfscreen" data-bg-parallax="<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>">
		<?php if($sesiondata) {?>
			<div class="edit-icon-banner" id="editIconBanner">
				<a href="#" id="banner-custom" onclick="bannerDataEdiFunc(<?php echo $bannerbackground->id?>);openNav();"><i
						class="fa fa-pencil"></i></a>
			</div>
        <?php } ?>
		<div class="bg-overlay">
			<div class="container container-fullscreen text-light">
				<div class="text-middle text-center">
					<h1 class="text-uppercase text-medium"><?php echo $bannerbackground->title;?></h1>
					<p class="lead"><?php echo $bannerbackground->details;?></p>
				</div>	
			</div>
		</div>
	</section>
	<!-- //banner slider section -->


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
				<h2 class="section-heading text-uppercase" style="color: #762727; font-weight:700;">About</h2>
				<h3 class="section-subheading text-muted"><?php echo $web_aboutData->title?></h3>
			</div>
			<ul class="timeline">
				<li>
					<div class="timeline-image">
						<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image);?>" style="max-width:100%; height:auto; border-radius: 50%;">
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

	<!-- Services -->
	<section>		
		<h1 style="padding-bottom:130px;">What We Do?</h1>
			<div class="container">
				<div class="row" style="margin-bottom: -70px;">
					<?php foreach($web_serviceData->getResult() as $key=>$value)
					if($key<6){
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
										<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
										style="height:100px; width:100px; border-radius: 50%; " alt="Los Angeles">
									</div>
									<h4><?php echo $value->title;?></h4>
									<p><?php echo $value->details;?></p>
									<p class="mt25 fadeInUp" data-wow-delay="4s" style="text-align: center"><a
												href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id);?>"
												class="btn btn-primary btn_bg">Read More</a></p>
								</div>
							</div>
						</div>
					<?php }}?>
				</div>
			</div>
			<div class="d-flex justify-content-center" id="viewMoreServices">
            	<a href="<?php echo base_url('WebsiteTheme/services')?>" class="btn w3ls-btn">View more</a>
       		</div>

	</section>
	<!-- //Services -->

	<!-- Statistical Count -->
	<section class="background-grey text-dark">
		<div class="container">
			<?php foreach($statisticalGrowthData->getResult() as  $statisticalValue)
            { 
            ?>
				<div class="heading-text heading-section" id="statisticalGroTitle">
					<?php if($sesiondata) {?>
						<div class="edit-icon-wrapper" id="statisticalFab">
							<a href="#portfolio" id="statisticalTitle-custom"
								onclick="statisticalTitleDataEditFunc();openStatisticalTitleNav();"><i
									class="fa fa-pencil" ></i></a>
						</div>
					<?php } ?>
					<h2><?php echo $statisticalValue->statistical_title; ?></h2>		 
				</div>
				<?php
            }
            ?>
			<div class="row">
				<?php foreach($statisticalGrowthData->getResult() as  $statisticalValue)
				{ 
				?>	
					<div class="col-lg-3">
					<?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper" id="commonStatis">
                            <a href="#portfolio" id="staProject-custom"
                                onclick="statisticalProjectDataEditFunc();openStaProjectNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
						<div class="text-center">
							<div class="icon" id="statisProject">
								<!-- <i class="fa fa-3x fa-code"></i> -->
								<img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->project_img);?>" alt="Los Angeles" style="width: 50px;height: 50px;border-radius">
							</div>
							<div class="counter"> <span data-speed="3000" data-refresh-interval="50" data-to="<?php echo $statisticalValue->project_count; ?>"
									data-from="600" data-seperator="true"></span> </div>
							<div class="seperator seperator-small"></div>
							<p><?php echo $statisticalValue->project; ?></p>
						</div>
					</div>
					<div class="col-lg-3">
					<?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper" id="commonStatis">
                            <a href="#portfolio" id="staClient-custom"
                                onclick="statisticalClientDataEditFunc();openStaClientNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
						<div class="text-center">
							<div class="icon" id="statisClients" >
								<!-- <i class="fa fa-3x fa-coffee"></i> -->
								<img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->satisfied_clients_img);?>" alt="Los Angeles" style="width: 50px;height: 50px;border-radius">
							</div>
							<div class="counter"> <span data-speed="4500" data-refresh-interval="23" data-to="<?php echo $statisticalValue->satisfied_clients_count; ?>"
									data-from="100" data-seperator="true"></span> </div>
							<div class="seperator seperator-small"></div>
							<p><?php echo $statisticalValue->satisfied_clients; ?></p>
						</div>
					</div>
					<div class="col-lg-3">
					<?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper" id="commonStatis">
                            <a href="#portfolio" id="staAward-custom"
                                onclick="statisticalAwardDataEditFunc();openStaAwardNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
						<div class="text-center">
							<div class="icon" id="statisAward">
								<!-- <i class="fa fa-3x fa-rocket"></i> -->
								<img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->award_img);?>" alt="Los Angeles" style="width: 50px;height: 50px;border-radius">
							</div>
							<div class="counter"> <span data-speed="3000" data-refresh-interval="12" data-to="<?php echo $statisticalValue->award_count; ?>"
									data-from="50" data-seperator="true"></span> </div>
							<div class="seperator seperator-small"></div>
							<p><?php echo $statisticalValue->award; ?></p>
						</div>
					</div>
					<div class="col-lg-3">
					<?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper"  id="commonStatis">
                            <a href="#portfolio" id="staCoffeCups-custom"
                                onclick="staCoffeeCupsDataEditFunc();openStaCoffeeCupNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
						<div class="text-center">
							<div class="icon" id="statisProject">
								<!-- <i class="fa fa-3x fa-smile-o"></i> -->
								<img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->coffee_cups_img);?>" alt="Los Angeles" style="width: 50px;height: 50px;border-radius">
							</div>
							<div class="counter"> <span data-speed="4550" data-refresh-interval="50" data-to="<?php echo $statisticalValue->coffee_cups_count; ?>"
									data-from="48" data-seperator="true"></span> </div>
							<div class="seperator seperator-small"></div>
							<p><?php echo $statisticalValue->coffee_cups; ?></p>
						</div>
					</div>
				<?php
                }?>
			</div>
		</div>
	</section>
    <!-- //Statistical Count -->

	
	<!-- We Serve -->
	<section class="service-section-app work-category pad-tb">
		<div class="about-area inner-padding about-blue" id="about">
			<div class="container">
				<div class="heading-text heading-section">
					<h2>We Serve</h2>		 
				</div>
				<div class="row">
					<?php foreach($all_work_data as $value)
					{
					?>
						<div class="col-xs-12 col-12-sm-3 col-md-3">
							<div class="about-caption way" data-os-animation="fadeIn" data-os-animation-delay="0s">
								<div class="about-caption-inner">
									<div class="about-caption-icon">
									<?php if($sesiondata) {?>
										<div class="edit-icon-wrapper" id="weServe">
											<a href="#portfolio" id="work-custom"
												onclick="workDataEditFunc(<?php echo $value->id?>);openWorkNav();"><i
													class="fa fa-pencil"></i></a>

										</div>
									<?php } ?>
										<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="max-width: 100%; height:50px; ">
									</div>
									<h6><?php echo $value->title; ?></h6>
								</div>
							</div>	
						</div>
					<?php 
					} ?>
				</div>
			</div>
		</div>
	</section>
	<!-- //We Serve -->

	<!-- News Section -->
	<section class="w3l-news" id="news" style="background-color: #100F0F;">
		<div class="blog-area inner-padding" id="blog">
			<div class="container">
				<div class="row">
					<div class="col-xs-12">
						<div class="section-title-1">
							<h2 class="title-1"><span>Blog</span>Post</h2>
							<h4>Our Latest Blog Post</h4>
						</div>
					</div>
				</div>
				<div class="row">
					<?php foreach($web_blogData->getResult() as $key=>$value){ 
                        
					if($key<4)                    
					{
					
					?>
						<div class="col-sm-12 col-md-6" style="padding-bottom: 100px">
						<?php if($sesiondata) {?>
                            <div class="edit-icon-wrapper">
                                <a href="#portfolio" id="blog-custom"
                                    onclick="blogDataEditFunc(<?php echo $value->id?>);openBlogNav();"><i
                                        class="fa fa-pencil"></i></a>

                            </div>
                            <?php } ?>
							<div class="post-row">
								<div class="post-left">
									<div class="post-header">
										<div class="post-feature">
										<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
                                 class="d-block zoom"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                     style="height:400px;width:100%;" alt="" class="img-fluid news-image" /></a>
										</div>
										<div class="post-sticker">
											<p class="date" style="color:#1609e1;"> <?php echo $value->date;?></p>
										</div>
									</div>
								</div>
								<div class="post-right">
									<div class="post-body">
										<div class="post-caption">
											<h2 class="post-heading"><a href="#"><?php echo $value->title;?></a></h2>
										</div>
										<p class="post-text"><?php echo $value->details;?></p>
									</div>
									<div class="post-footer">
										<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id)?>" class="btn btn-default btn-post" role="button">Read More<i class="fa fa-angle-double-right"></i></a>
									</div>
								</div>
							</div>
						</div>
					<?php } } ?>
					
				</div>
			</div>
			<div class="d-flex justify-content-center" id="viewMoreServices">
            	<a href="<?php echo base_url('WebsiteTheme/blog')?>" class="btn w3ls-btn">More Blog</a>
       		</div>
		</div>
 	</section>
	<!-- //News Section -->

	<!-- Latest Work -->
	<section id="work" class="portfolio-section pad-tb" style="background-color: #000000;">
		<div id="blog-section">
			<div class="container">
					<div class="col-xs-12 col-sm-6 col-md-4">
						<?php if($sesiondata) {?>
							<div class="edit-icon-wrapper">
								<a href="#portfolio" id="customTitle-custom"
									onclick="customTitleDataEditFunc(<?php echo $value->id?>);openCustomTitleNav();"><i
										class="fa fa-pencil"></i></a>

							</div>
						<?php } ?>
						<div class="blog-section-intro">
							<h2><?php echo $custom_title->latest_work_title;?></h2>
							<p><?php echo $custom_title->latest_work_description;?></p>
						</div>
					</div>
					
					<div class="row">
					<?php 
						foreach($web_portfolioData->getResult() as $key=>$value) 
						
						if($key<4){

						{  
					?>
					<div class="col-xs-12 col-sm-6 col-md-6">
						<?php if($sesiondata) {?>
							<div class="edit-icon-wrapper">
								<a href="#portfolio" id="portfolio-custom"
									onclick="portfolioDataEditFunc(<?php echo $value->id?>);openPortfolioNav();"><i
										class="fa fa-pencil"></i></a>

							</div>
						<?php } ?>

						<a class="blog-item first" href="#" title="Suspendisse potenti">
							<div class="blog-item-img">
								<img src="<?php echo base_url();?>uploads/images/website/<?php echo $value->image; ?>"
									alt="image" class="img-fluid">
							</div>
							<div class="blog-item-content">
								<span class="blog-item-label"><?php echo $value->link; ?></span>
								<!-- <span class="blog-item-date">
									<span class="blog-item-date-day">30</span>
									<span class="blog-item-date-month">Sept</span>
								</span> -->
								<h3><?php echo $value->title; ?></h3>
								<p><?php echo $value->details; ?></p>
							</div>
						</a>

					</div>
				<?php } } ?>
				</div>		
		</div>
	</section>
	<!-- //Latest Work -->

	<!-- Video Section -->
	<section class="w3l-news" id="news" style="background-color: #000000;">
		<div class="video-area inner-padding" style="background-color: #000000;">
			<div class="container">
				<div class="row">
					<div class="col-xs-12">
						<div class="section-title-1">
							<h2 class="title-1"><span>Video</span>PROMO</h2>
							<h4>make life with enjoy</h4>
						</div>
					</div>
				</div>
				<div class="row">
				<?php foreach($web_video->getResult() as $key=>$videoValue)
				{
				?>
					<div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
					<?php if($sesiondata) {?>
						<div class="edit-icon-wrapper">
							<a href="#portfolio" id="video-custom"
								onclick="homeVideoDataEditFunc(<?php echo $videoValue->id?>);openHomeVidoNav();"><i
									class="fa fa-pencil"></i></a>

						</div>
					<?php } ?>
						<div class="video-inner">
							<img src="<?php echo base_url('web_asset/polo_theme/images/sr/ipad-dark.png');?>" style="max-width:100%; height:auto;">
							<!-- <img src="img/ipad-dark.png" alt="responsive img"> -->
							<div class="play-area">
								<a class="popup-youtube" >
									<div class="vedio-btn">
										<div class="post-video-player embed-responsive embed-responsive-16by9">
											
											<?php echo $videoValue->video_link;?>
											
										</div>
									</div>
								</a>
							</div>
						</div>
					</div>
				<?php
				}
				?>
				</div>
			</div>
		</div>
	</section>
	<!-- //Video Section -->


	<!-- Clients -->
	<section>
		<div class="heading-text heading-section text-center">
			<h2>OUR CLIENTS</h2>      		
		</div>
		<div class="client-logo-bar-alt">
			<div class="client-cards-container">
				<?php foreach($web_clientData->getResult() as $value)
				{?>
					<div class="client-card">
						<?php if($sesiondata) {?>
                            <div class="edit-icon-Client">
                                <a href="#clientssection" id="clients-custom"
                                    onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
                                        class="fa fa-pencil"></i></a>
                            </div>
                        <?php }?>	
						<div class="client-card-logo">	
							<a href="#">	
								<img   src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="height:80px"  alt="">
							</a>	
						</div>
					</div>
				<?php 
				} ?> 
				
			</div>
			<div class="client-logo-bar-alt-cta">
				<a href="<?php echo base_url('WebsiteTheme/ourclients')?>" class="client-logo-bar-alt-cta">View more 
					<i class="far fa-arrow-alt-circle-right">
					</i>
				</a>
			</div>
		</div>
					
	</section>
	<!-- //Clients -->



	   
