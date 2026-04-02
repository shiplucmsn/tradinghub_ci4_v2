	
	<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
 	
	<!-- banner section -->
 	<section class="w3l-banner d-flex">
 		<div class="container">
			<div class="row align-items-center mt-md-0 mt-sm-4">
				<?php if($sesiondata) {?>
					<div class="edit-icon-banner">
						<a href="#" id="banner-custom" onclick="bannerDataEdiFunc(<?php echo $bannerbackground->id?>); openNav();">
						<i	class="fa fa-pencil"></i></a>
					</div>
				<?php } ?>
				<div class="col-md-6 banner-content mt-md-0 mt-5 pt-md-0 pt-5">	
				<h1 class="text-uppercase text-medium"><?php echo $bannerbackground->title;?></h1>
					<p class="lead"><?php echo $bannerbackground->details;?></p>
					<div class="mt-5 pt-sm-2">
						<a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn btn-style">Get Started</a>
						<a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn btn-style btn-style-normal ml-2"> Contact Us</a>
					</div>
				</div>
				<div class="col-md-6 banner-img">
					<!-- <img src="<?php echo base_url()?>web_asset/7/assets/images/banner1.png" alt="" class="img-fluid" />	 -->
					<img src="<?php echo base_url('uploads/images/website/').$bannerbackground->image;?>" alt="" class="img-fluid" />
				</div>
			</div>	
 		</div>
 	</section>
 	<!-- //banner section -->


	<!-- About -->
	<section class="about-section">
    	<div class="container">
        	<div class="row clearfix"> 	
                <!--Content Column-->
                <div class="content-column col-md-6 col-sm-12 col-xs-12">
                	<div class="inner-column">
                    	<div class="sec-title">
                    		<div class="title">About Us</div>
                        	<h2><?php echo $web_aboutData->title?></h2>
                        </div>
                        <div class="text"><?php echo $web_aboutData->details?></div>
                        <a href="<?php echo base_url('WebsiteTheme/about')?>" class="theme-btn btn-style-three">More Queries</a>
                    </div>
                </div>   
                <!--Image Column-->
                <div class="image-column col-md-6 col-sm-12 col-xs-12">
                	<div class="inner-column " data-wow-delay="0ms" data-wow-duration="1500ms">
                    	<div class="image">
                        	<img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image);?>" alt="">
                            <div class="overlay-box">
                            	<div class="year-box" style="color:#ddd;"><span class="number"><?php echo $web_aboutData->years_experience?></span>Years <br> Experience <br> Working</div>
                            </div>
                        </div>
                    </div>
                </div>
				<?php if($sesiondata) {?>
				<div class="edit-icon-about">
					<a href="#aboutsection" id="about-custom"
						onclick="aboutDataEditFunc(<?php echo $web_aboutData->id?>);openNavAbout();">
						<i class="fa fa-pencil"></i></a>
				</div>
			<?php } ?>
                
            </div>
        </div>
    </section>
	<!-- //About -->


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
				<a href="<?php echo base_url('WebsiteTheme/services')?>" class="custom-btn btn-5">View More +</a>
			</div>
		</div>
  	</div>
	<!-- //Services -->


	<!-- Our Expert -->
	<section class="our-team-section">
		<h1 class='section-title' style="color: black;">Meet The Professionals!</h1>
    	<div class='border'></div>
        <div class="container">
            <div class="row">
				<?php foreach($web_expertData->getResult() as $key=>$value)
				if($key<4){	 
				{?>
				
					<div class="col-lg-3 col-md-6 col-sm-6">
						<?php if($sesiondata) {?>
							<div class="edit-icon-wrapper">
								<a href="#portfolio"  id="ourExpert-custom" onclick="ourExpertDataEditFunc(<?php echo $value->id?>);openOurExpertNav();"><i
										class="fa fa-pencil"></i></a>

							</div>
						<?php } ?>	
						<div class="our-team">
							
							<div class="pic">
								<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style="max-width: 100%;  height: 100%;">
							</div>
							<div class="team-content">
								<h3 class="title"><?php echo $value->title;?></h3>
								<span class="post"><?php echo $value->designation;?></span>
							</div>
							<ul class="social">
								<li>
									<a href="#"  target="_blank"class="fa fa-facebook"></a>
								</li>
								<li>
									<a href="#" class="fa fa-twitter"></a>
								</li>
								<li>
									<a href="#" class="fa fa-google-plus"></a>
								</li>
								<li>
									<a href="#" class="fa fa-linkedin"></a>
								</li>
							</ul>
						</div>
					</div>
				<?php 
				}}?>
            </div>
			<div class="view-process-btn"><a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn-blue" style="width: 170px; height:46px; background-color:#134978;" >View More <svg width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M10.8953 4.22932C11.0349 4.11877 11.0349 3.88135 10.8953 3.77081L6.84048 0.562436C6.7533 0.49331 6.63484 0.480476 6.53492 0.529477C6.435 0.578478 6.37186 0.679979 6.37186 0.791689L6.37186 3.41672L0.28963 3.41672C0.129754 3.41672 -1.33206e-07 3.54739 -1.40243e-07 3.70839L-1.65742e-07 4.29173C-1.7278e-07 4.45274 0.129754 4.5834 0.28963 4.5834L6.37186 4.5834L6.37186 7.20844C6.37186 7.32015 6.43529 7.42194 6.53492 7.47065C6.63455 7.51936 6.7533 7.50682 6.84048 7.43769L10.8953 4.22932Z" fill="white"></path> </svg></a></div>	
        </div>

    </section>
	<!-- //Our Expert -->

 	
 	<!-- Statistical Count -->
 	<section class="w3_stats py-5" id="stats">
	 	<?php foreach($statisticalGrowthData->getResult() as  $statisticalValue)
		{ 
		?>
			<?php if($sesiondata) {?>
				<div class="edit-icon-wrapper" id="statisticalFab">
					<a href="#portfolio" id="statisticalTitle-custom"
						onclick="statisticalTitleDataEditFunc();openStatisticalTitleNav();"><i
							class="fa fa-pencil" ></i></a>
				</div>
			<?php } ?>
			<h1 class='section-title' style="color: black;"><?php echo $statisticalValue->statistical_title; ?>!</h1>
			<div class='border'></div>
		<?php
		}?>
 		<div class="container py-md-5 py-4">
 			<div class="w3-stats">
 				<div class="row text-center">
				<?php foreach($statisticalGrowthData->getResult() as  $statisticalValue)
				{ 
				?>
 					<div class="col-md-3 col-6">
					 <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper" id="commonStatis">
                            <a href="#portfolio" id="staProject-custom"
                                onclick="statisticalProjectDataEditFunc();openStaProjectNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
 						<div class="counter">
						 <img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->project_img);?>" alt="Los Angeles" >
 							<div class="timer count-title count-number" data-to="<?php echo $statisticalValue->project_count; ?>" data-speed="1500"></div>
 							<p class="count-text"><?php echo $statisticalValue->project; ?></p>
 						</div>
 					</div>
 					<div class="col-md-3 col-6">
					 <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper" id="commonStatis">
                            <a href="#portfolio" id="staClient-custom"
                                onclick="statisticalClientDataEditFunc();openStaClientNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
 						<div class="counter">
						 <img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->satisfied_clients_img);?>" alt="Los Angeles" >
 							<div class="timer count-title count-number" data-to="<?php echo $statisticalValue->satisfied_clients_count; ?>" data-speed="1500"></div>
 							<p class="count-text"><?php echo $statisticalValue->satisfied_clients; ?></p>
 						</div>
 					</div>
 					<div class="col-md-3 col-6 mt-md-0 mt-4">
					 <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper" id="commonStatis">
                            <a href="#portfolio" id="staAward-custom"
                                onclick="statisticalAwardDataEditFunc();openStaAwardNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
 						<div class="counter">
						 <img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->award_img);?>" alt="Los Angeles" >
 							<div class="timer count-title count-number" data-to="<?php echo $statisticalValue->award_count; ?>" data-speed="1500"></div>
 							<p class="count-text"><?php echo $statisticalValue->award; ?></p>
 						</div>
 					</div>
 					<div class="col-md-3 col-6 mt-md-0 mt-4">
					 <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper"  id="commonStatis">
                            <a href="#portfolio" id="staCoffeCups-custom"
                                onclick="staCoffeeCupsDataEditFunc();openStaCoffeeCupNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                    <?php } ?>
 						<div class="counter border-right-0">
						 <img src="<?php echo base_url('uploads/images/website/'.$statisticalValue->coffee_cups_img);?>" alt="Los Angeles" >
 							<div class="timer count-title count-number" data-to="<?php echo $statisticalValue->coffee_cups_count; ?>" data-speed="1500"></div>
 							<p class="count-text"><?php echo $statisticalValue->coffee_cups; ?></p>
 						</div>
 					</div>
				<?php
				}?>
 				</div>
 			</div>
 		</div>
 	</section>
 	<!-- //Statistical Count -->



	<!-- Latest Work -->
	<section class="section-agile-process">
				<div class="container">
				<?php if($sesiondata) {?>
					<div class="edit-icon-wrapper" id="lastestWork">
						<a href="#portfolio" id="customTitle-custom"
							onclick="customTitleDataEditFunc(<?php echo $custom_title->id?>);openCustomTitleNav();"><i
								class="fa fa-pencil"></i></a>

					</div>
				<?php } ?>
		<h1 class='section-title' style="color: black;"><?php echo $custom_title->latest_work_title;?></h1>
			<div class='border'></div>
			<p class="ver-p"><?php echo $custom_title->latest_work_description;?></p>
			<ul class="ul-list-agile-step flex">
				<?php foreach($web_portfolioData->getResult() as $key=>$value) 
				if($key<5){
				{  
				?>
				<li>
				<?php if($sesiondata) {?>
							<div class="edit-icon-wrapper" id="lastestWorkView">
								<a href="#portfolio" id="portfolio-custom"
									onclick="portfolioDataEditFunc(<?php echo $value->id?>);openPortfolioNav();"><i
										class="fa fa-pencil"></i></a>

							</div>
						<?php } ?>
					<div class="agile-steps-inner">
					
						<span class="step-num bg-green"><img src="<?php echo base_url();?>uploads/images/website/<?php echo $value->image; ?>"
									alt="image" class="img-fluid"></span>
						<h4><?php echo $value->title; ?></h4>
						<div class="agile-box-hover">
							<span class="step-num bg-blue"><img src="<?php echo base_url();?>uploads/images/website/<?php echo $value->image; ?>"
									alt="image" class="img-fluid"></span>
							<h4><?php echo $value->title; ?></h4>
							<p><?php echo $value->details; ?></p>
						</div>
					</div>
				</li>
				<?php
				}}?>
			</ul>
		</div>
	</section>
	<!-- //Latest Work -->

		
	<!-- Start Blog -->
	<section class="w3_stats py-5" id="stats">
		<h1 class='section-title' style="color: black;">Latest News</h1>
		<div class='border'></div>
		<div class="container-fluid">
			<div class="row">
				<?php foreach($web_blogData->getResult() as $key=>$value){         
				if($key<4)                    
				{
				?>
				<div class="col-6">
					<div class="blog-card">
						<?php if($sesiondata) {?>
                            <div class="edit-icon-wrapper" id="blogCard">
                                <a href="#portfolio" id="blog-custom"
                                    onclick="blogDataEditFunc(<?php echo $value->id?>);openBlogNav();"><i
                                        class="fa fa-pencil"></i></a>

                            </div>
                            <?php } ?>
						<div class="meta">
						<div class="post-feature">
										<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
                                 class="d-block zoom"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                     style="height:268px;width:100%;" alt="" class="img-fluid news-image" /></a>
										</div>
							<!-- <div class="photo" style="background-image: url(<?php echo base_url('uploads/images/website/'.$value->image);?>)"></div> -->
							<ul class="details">
								<!-- <li class="author"><a href="#">John Doe</a></li> -->
								<li class="date" style="color:white;"><?php echo $value->date;?></li>
								<!-- <li class="tags">
								<ul>
									<li><a href="#">Learn</a></li>
									<li><a href="#">Code</a></li>
									<li><a href="#">HTML</a></li>
									<li><a href="#">CSS</a></li>
								</ul>
								</li> -->
							</ul>
						</div>
						<div class="description">
							<h1><?php echo $value->title;?></h1>
							<!-- <h2>Opening a door to the future</h2> -->
							<p><?php echo $value->details;?></p>
							<p class="read-more">
								<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id)?>">Read More</a>
							</p>
						</div>
					</div>
				</div>
				<?php
				}}?>
			</div>
		</div>	

		<div class="view-process-btn"><a href="<?php echo base_url('WebsiteTheme/blog')?>" class="btn-blue" style="width: 170px; height:46px; background-color:#134978;" >View More <svg width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M10.8953 4.22932C11.0349 4.11877 11.0349 3.88135 10.8953 3.77081L6.84048 0.562436C6.7533 0.49331 6.63484 0.480476 6.53492 0.529477C6.435 0.578478 6.37186 0.679979 6.37186 0.791689L6.37186 3.41672L0.28963 3.41672C0.129754 3.41672 -1.33206e-07 3.54739 -1.40243e-07 3.70839L-1.65742e-07 4.29173C-1.7278e-07 4.45274 0.129754 4.5834 0.28963 4.5834L6.37186 4.5834L6.37186 7.20844C6.37186 7.32015 6.43529 7.42194 6.53492 7.47065C6.63455 7.51936 6.7533 7.50682 6.84048 7.43769L10.8953 4.22932Z" fill="white"></path> </svg></a>
		</div>
	</section>
	<!-- End Blog -->
	


	<!-- We Serve -->
	<section class="sec-process">
		<div class="container">
			<h1 class='section-title' style="color: black; margin-top: 35px;">Industries We Serve</h1>
			<div class='border'></div>
			<div class="process-row flex">
				<?php foreach($all_work_dataSr->getResult() as $key=>$value)
				if($key<8)                    
				{
				{
				?>
					<div class="col-md-2 research">
					<?php if($sesiondata) {?>
										<div class="edit-icon-wrapper" id="weServe">
											<a href="#portfolio" id="work-custom"
												onclick="workDataEditFunc(<?php echo $value->id?>);openWorkNav();"><i
													class="fa fa-pencil"></i></a>

										</div>
									<?php } ?>
						<div class="process-box-inner" style="padding-top:20px; height:200px;">
							<div class="p-img"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""></div>
							<h6><?php echo $value->title; ?></h6>
							<!-- <p>A proficient team understanding the client’s problem statement &amp; Mapping Workflow.</p> -->
						</div>
					</div>
				<?php
				}}?>
			</div>
		</div>
	</section>
	<!-- //We Serve -->


	<!-- Video Section -->
	<section class="w3_stats py-5" id="stats">
		<h1 class='section-title' style="color: black;">Video Play</h1>
		<div class='border'></div>
		<?php foreach($web_video->getResult() as $key=>$videoValue)
		{
		?>
				<div class="video-wrapper">
				<?php if($sesiondata) {?>
						<div class="edit-icon-wrapper" id="videoSection">
							<a href="#portfolio" id="video-custom"
								onclick="homeVideoDataEditFunc(<?php echo $videoValue->id?>);openHomeVidoNav();"><i
									class="fa fa-pencil"></i></a>

						</div>
					<?php } ?>
				
					<?php echo $videoValue->video_link;?>
					
				</div>
		<?php
				}
				?>
	</section>
	<!-- //Video Section -->


	<!-- testimonials -->
	<section>
		<div class="application">
		<h1 class='section-title' style="color: black; margin-top: 46px;"> What people are saying!</h1>
		<div class='border'></div>
			<div class="container py-5">
				<div class="row">
					<?php foreach($web_testimonialData->getResult() as $key=>$value)
					{
					if($key<4){	   
					?>
						<div class="col-xl-3">
						<?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">
                            <a href="#portfolio" id="testimonial-custom"
                                onclick="testimonialDataEditFunc(<?php echo $value->id?>);openTestimonialNav();"><i
                                    class="fa fa-pencil"></i></a>
                        </div>
                        <?php } ?>
						<div class="about-time pb-4">
							<img class="img-tek w-25 rounded-circle shadow" src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="" style="max-width: 100%;  height: 62px;">
							<h4 class="ml-4"><?php echo substr($value->title, 0, 200);?></h4>
							<p style="padding:5px;"><?php echo $value->details;?></p>
						</div>
						</div>
					<?php 
					}}?>

				</div>
			</div>
      	</div>
    </section>
	<!--//testimonials-->



	<!-- Clients -->
	<section class="sec-process">
		<div class="container">
			<h1 class='section-title' style="color: black; margin-top: 35px;">Our Partners</h1>
			<div class='border'></div>
			<div class="process-rows flex">
			<?php foreach($web_clientData->getResult() as $value)
			{?>
				<div class="col-md-3 research">
					<?php if($sesiondata) {?>
						<div class="edit-icon-Client">
							<a href="#clientssection" id="clients-custom"
								onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
									class="fa fa-pencil"></i></a>
						</div>
					<?php }?>	
					<div class="process-box-inner">
						<div class="p-img"><img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt=""></div>
					</div>
				</div>	
				<?php 
			}?> 
			</div>
			
			
			<div class="view-process-btn"><a href="<?php echo base_url('WebsiteTheme/ourclients')?>" class="btn-blue">VIEW PROCESS <svg width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M10.8953 4.22932C11.0349 4.11877 11.0349 3.88135 10.8953 3.77081L6.84048 0.562436C6.7533 0.49331 6.63484 0.480476 6.53492 0.529477C6.435 0.578478 6.37186 0.679979 6.37186 0.791689L6.37186 3.41672L0.28963 3.41672C0.129754 3.41672 -1.33206e-07 3.54739 -1.40243e-07 3.70839L-1.65742e-07 4.29173C-1.7278e-07 4.45274 0.129754 4.5834 0.28963 4.5834L6.37186 4.5834L6.37186 7.20844C6.37186 7.32015 6.43529 7.42194 6.53492 7.47065C6.63455 7.51936 6.7533 7.50682 6.84048 7.43769L10.8953 4.22932Z" fill="white"></path> </svg></a></div>
		</div>
	</section>
					
	<!-- //Clients -->
 
