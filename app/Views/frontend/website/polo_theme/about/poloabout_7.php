    <p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
    
    <!-- Template CSS Style link -->
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/7/assets/css/style-starter.css">
    <link rel="stylesheet" href="<?php echo base_url()?>web_asset/7/assets/css/sr-custom.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

    <!-- inner banner -->
    <div class="inner-banner">
        <div class="w3l-breadcrumb">
            <div class="container">
                <h4 class="inner-text-title font-weight-bold">About Us</h4>
                <ul class="breadcrumbs-custom-path">
                    <li><a href="<?php  echo base_url('/')?>">Home</a></li>
                    <li class="active"><i class="fas fa-angle-right mx-2"></i>About Us</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- //inner banner -->


    <!-- About -->
	<section class="about-section">
    	<div class="container">
			<?php if($sesiondata) {?>
				<div class="edit-icon-about">
					<a href="#aboutsection" id="about-custom"
						onclick="aboutDataEditFunc(<?php echo $web_aboutData->id?>);openNavAbout();">
						<i class="fa fa-pencil"></i></a>
				</div>
			<?php } ?>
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
                
            </div>
        </div>
    </section>
	<!-- //About -->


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
			<!-- <div class="view-process-btn"><a href="<?php echo base_url('WebsiteTheme/about')?>" class="btn-blue" style="width: 170px; height:46px; background-color:#134978;" >View More <svg width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M10.8953 4.22932C11.0349 4.11877 11.0349 3.88135 10.8953 3.77081L6.84048 0.562436C6.7533 0.49331 6.63484 0.480476 6.53492 0.529477C6.435 0.578478 6.37186 0.679979 6.37186 0.791689L6.37186 3.41672L0.28963 3.41672C0.129754 3.41672 -1.33206e-07 3.54739 -1.40243e-07 3.70839L-1.65742e-07 4.29173C-1.7278e-07 4.45274 0.129754 4.5834 0.28963 4.5834L6.37186 4.5834L6.37186 7.20844C6.37186 7.32015 6.43529 7.42194 6.53492 7.47065C6.63455 7.51936 6.7533 7.50682 6.84048 7.43769L10.8953 4.22932Z" fill="white"></path> </svg></a></div>	 -->
        </div>

    </section>
	<!-- //Our Expert -->

	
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

 



    

   
