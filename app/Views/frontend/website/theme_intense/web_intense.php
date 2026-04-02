<p style="color:red"><?php
$db = \Config\Database::connect();   $sesiondata= session()->get('AdminAccessName');?></p>

<!-- banner -->
 

<section  style="margin-top:100px">
    <div id="demo" class="carousel slide" data-ride="carousel" data-pause="hover">
        <!-- Indicators -->
        <ul class="carousel-indicators">
            <?php foreach($bannerslider->getResult() as $key=> $value){ ?>
            <li data-target="#demo" data-slide-to="<?php echo $key; ?>" class="<?php if($key==0){echo 'active';} ?>">
            </li>
            <?php } ?>
        </ul>
        <!-- The slideshow -->
        <div class="carousel-inner">
            <?php foreach($bannerslider->getResult() as $key=> $value){    ?>

            <div class="carousel-item <?php if($key==0){echo 'active';} ?>">
                <?php if($sesiondata) {?>
                <div class="edit-icon-banner">
                    <a href="#" id="banner-custom" onclick="bannerDataEdiFunc(<?php echo $value->id?>);openNav();"><i
                            class="fa fa-pencil"></i></a>
                </div>
                <?php } ?>
                <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="Los Angeles">

                <div class="carousel-caption">
                    <h3 style="font-size:<?php echo $value->titleFontSize;?>px;color:<?php echo $value->title_color;?>">

                        <?php     echo implode(' ', array_slice(explode(' ', $value->title), 0, 10))."\n";   ?>
                    </h3>
                    <div
                        style="font-size:<?php echo $value->descriptionFontSize;?>px;color:<?php echo $value->descriptionColor;?> !important">


                        <?php     echo implode(' ', array_slice(explode(' ', $value->details), 0, 15))."\n";   ?>
                    </div>
                </div>
            </div>

            <?php } ?>


        </div>
        <!-- Left and right controls -->

        <?php if($sesiondata){ ?>
        <a class="carousel-control-prev" style="z-index:-1;" href="#demo" data-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" style="z-index:-1;" href="#demo" data-slide="next">
            <span class="carousel-control-next-icon"></span>
        </a>
        <?php }else{?>

        <a class="carousel-control-prev" href="#demo" data-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#demo" data-slide="next">
            <span class="carousel-control-next-icon"></span>
        </a>

        <?php } ?>

    </div>
</section>
<!-- //banner -->


<br>
<!-- about -->
<section class="bg-services position-relative align-w3" id="aboutsection">
    <div class="container-fluid">
        <div class="row">
            <?php if($sesiondata) {?>
            <div class="edit-icon-banner">
                <a href="#aboutsection" id="about-custom"
                    onclick="aboutDataEditFunc(<?php echo $web_aboutData->id ?? ''?>);openNavAbout();"><i
                        class="fa fa-pencil"></i></a>
            </div>
            <?php } ?>
            <div class="col-12 col-md-7 col-lg-7">
                <div class="services-bg-color">
                    <div class="wthree_pvt_title mb-3">
                        <h4 class="content-heading-title wow fadeInLeft" data-wow-delay="0.2s">About
                        </h4>
                        <h5 class="sub-title wow fadeInRight" data-wow-delay="0.6s">
                            <?php echo $web_aboutData->title ?? ''; ?>.
                        </h5>
                    </div>
                    <div class="row">
                        <div class="col-md-12 service-title my-4 wow fadeIn" data-wow-delay="0.8s">
                            <p class="sec-4 text-justify">
                                <?php     echo implode(' ', array_slice(explode(' ', $web_aboutData->details ?? ''), 0, 150))."\n";   ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
            $imageURL = $web_aboutData->image?? '';
            ?>
            <div class="col-6 col-md-5">
                <div class="about-img-wrapper wow fadeInUp" data-wow-delay="1s">
                    <img src="<?php echo base_url('uploads/images/website/'.$imageURL);?>" alt="">
                </div>

            </div>

        </div>
    </div>
</section>
<!-- //about -->

<!-- services -->
<section class="portfolio-wthree align-w3" id="portfolio">
    <div class="container">
        <div class="wthree_pvt_title text-center">
            <h4 class="section-heading-title wow fadeInLeft" data-wow-delay="0.2s">Services</h4>
        </div>
        <ul class="demo row">
            <div class="col-lg-12 col-md-12">
                <div class="row mr-3">
                    <?php 
					foreach($web_serviceData->getResult() as $key=>$value)                
					{
                    //    echo "<pre>";
                    //    print_r($value);
                        if($value->servicetype){
                            $cat_type=$value->servicetype;
                        }else{
                            $cat_type=0; 
                        }
                        $serviceresult = $db->query("select * from web_servicetype where id='{$cat_type}' ")->getResult();
    
                        foreach($serviceresult as $cat_data){
    
                            $cat_name=$cat_data->name;
                        }
					if($key<3)                    
					{
                        
					?>
                    <div class="col-md-4">
                        <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">
                            <a href="#portfolio" id="service-custom"
                                onclick="serviceDataEditFunc(<?php echo $value->id?>);openServiceNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                        <?php } ?>
                        <div class="feature-3 text-center service-feature">
                            <div class="category_name wow fadeInLeft"
                                style=" animation-duration: 1s; animation-delay: 1s; animation-name: fadeInLeft;">
                                <!-- <h6><?php  	echo $cat_name;  ?></h6> -->
                            </div>

                            <!-- <i class="icon-layers"></i> -->
                            <?php if($value->icon){ ?>
                            <i class="<?php echo $value->icon;?> fadeInDown" data-wow-delay="1s"></i>
                            <?php }else{?>
                            <i class="fa fa-info-circle fadeInDown" data-wow-delay="1s"></i>
                            <?php } ?>
                            <h4 class=" fadeInLeft" data-wow-delay="2s"><?php echo $value->title;?></h4>
                            
                            <?php     echo implode(' ', array_slice(explode(' ', $value->details), 0, 100))."\n";   ?>
                           
                            <p class="mt25 fadeInUp" data-wow-delay="4s"><a
                                    href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id);?>"
                                    class="btn btn-primary btn_bg">Read More</a></p>
                        </div>

                    </div>

                    <?php 
					} }
					?>


                </div>
            </div>
        </ul>
        <div class="d-flex justify-content-center" id="viewMoreServices">
            <a href="<?php echo base_url('WebsiteTheme/services')?>" class="btn w3ls-btn">View more</a>
        </div>
    </div>
</section>
<!-- //services -->



<section class="service-section-app work-category pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <h2>Industries We Serve</h2>
                    <p>Successfully delivered digital products</p>
                </div>
            </div>
        </div>
        <div class="row mt30">

		<?php 
			foreach($all_work_data as $value){
		 ?>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.1s"
                style="visibility: visible; animation-delay: 0.1s;">
				

                <div class="industry-workfor hoshd">
				<?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#portfolio" id="work-custom"
                        onclick="workDataEditFunc(<?php echo $value->id?>);openWorkNav();"><i
                            class="fa fa-pencil"></i></a>

                </div>
                <?php } ?>
					<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                        alt="img">
                    <h6><?php echo $value->title; ?></h6>
                </div>

            </div> 

			<?php } ?>
			
			
        </div>
    </div>
</section>


<section id="work" class="portfolio-section pad-tb">
    <div class="container">
        <div class="row justify-content-center ">
            <div class="col-lg-8">
                <div class="common-heading">
                    <!-- <span>Our Work</span> -->
                    <h2 class="mb20 text-w">Our Latest Creative Work</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php 
				foreach($web_portfolioData->getResult() as $key=>$value) {  
			?>
            <div class="col-lg-4 col-sm-6 col mt40 wow fadeIn" data-wow-delay="0.2s"
                style="visibility: visible; animation-delay: 0.2s;">
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#portfolio" id="portfolio-custom"
                        onclick="portfolioDataEditFunc(<?php echo $value->id?>);openPortfolioNav();"><i
                            class="fa fa-pencil"></i></a>

                </div>
                <?php } ?>

                <a>
                    <div class="isotope_item up-hor">
                        <div class="item-image">
                            <img src="<?php echo base_url();?>uploads/images/website/<?php echo $value->image; ?>"
                                alt="image" class="img-fluid">
                        </div>
                        <div class="item-info-div shdo">
                            <h4><a href="<?php echo $value->link; ?>"><?php echo $value->title; ?></a>
                            </h4>

                            <div class="read-more">
                                <a class="btn btn-primary "
                                    href="<?php echo base_url('WebsiteTheme/portfoliodetails/'.$value->id);?>">Details</a>
                            </div>

                        </div>
                    </div>
                </a>


            </div>
            <?php } ?>

        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-center" id="viewMoreServices">
                    <a href="<?php echo base_url('WebsiteTheme/portfolio')?>" class="btn w3ls-btn">View more</a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- blog post-->
<section class="post-wthree align-w3" id="blog">
    <div class="container">
        <div class="wthree_pvt_title text-center">
            <h4 class="section-heading-title wow fadeInLeft" data-wow-delay="0.2s">Latest News</h4>
        </div>
        <div class="row justify-content-center">
            <?php foreach($web_blogData->getResult() as $key=>$value){
           
            ?>

            <div class="col-md-6">
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#portfolio" id="blog-custom"
                        onclick="blogDataEditFunc(<?php echo $value->id?>);openBlogNav();"><i
                            class="fa fa-pencil"></i></a>

                </div>
                <?php } ?>

                <div class="media media-none--lg mb-30">
                    <div class="position-relative width-40">
                        <a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
                            class="img-opacity-hover img-overlay-70">
                            <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="news"
                                class="img-fluid">
                        </a>
                        <div class="topic-box-top-xs">
                            <div class="topic-box-sm color-cod-gray mb-20">Latest Post</div>
                        </div>
                    </div>
                    <div class="media-body p-mb-none-child media-margin30">
                        <div class="post-date-dark">
                            <ul>

                                <li>
                                    <span>
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </span><?php echo $value->date; ?>
                                </li>
                            </ul>
                        </div>
                        <h3 class="title-semibold-dark size-lg mb-15">
                            <a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>">
                                <?php echo $value->title;?></a>
                        </h3>
                        <p class="blog-p"> <?php echo $value->details;?></p>


                    </div>
                </div>
            </div>

            <?php } ?>

        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-center" id="viewMoreServices">
                    <a href="<?php echo base_url('WebsiteTheme/blog')?>" class="btn w3ls-btn">View more</a>
                </div>
            </div>
        </div>
</section>
<!-- //blog post -->


<!-- Video Section -->
<div class="video-area">
    <div class="video-inner">
        <div class="video-caption">
            <?php foreach($web_video->getResult() as $key=>$videoValue)
            {
            ?>
            <?php if($sesiondata) {?>
            <div class="edit-icon-wrapper">
                <a href="#portfolio" id="video-custom"
                    onclick="homeVideoDataEditFunc(<?php echo $videoValue->id?>);openHomeVidoNav();"><i
                        class="fa fa-pencil"></i></a>

            </div>
            <?php } ?>
            <div class="video-caption-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="section-title-4 way" data-os-animation="fadeIn" data-os-animation-delay="0s">
                                <button type="button" data-toggle="modal" data-target="#myModal"
                                    class="btn btn-default btn-video"></button>
                                <h2>watch video</h2>
                            </div>
                            <div class="modal fade" id="myModal" role="dialog">
                                <div class="modal-dialog  modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="post-video-player embed-responsive embed-responsive-16by9">
                                        
                                            <?php echo $videoValue->video_link;?>
                                                   
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default"
                                                data-dismiss="modal">Close</button>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>
<!-- End Video Section -->



<!-- Start Testimonial Section -->
<div class="full-wrap user-wrap user-orange" id="testimonialSection">
    <div class="wthree_pvt_title text-center">
        <h4 class="section-heading-title">Great Reviews</h4>

    </div>
    <div class="user-slider">
        <div class="container way" data-os-animation="zoomIn" data-os-animation-delay="0s">

            <div class="user-pull hidden-xs ">
                <a class="btn team-prev pull-left"><img
                        src="<?php echo base_url();?>uploads/images/website/pull-left.png" alt="responsive img"></a>
                <a class="btn team-next pull-right"><img
                        src="<?php echo base_url();?>uploads/images/website/pull-right.png" alt="responsive img"></a>
            </div>
            <div class="owl-carousel owl-theme user-slider-inside" style="opacity: 1; display: block;">

                <?php
					foreach($web_testimonialData->getResult() as $value)
                    {
					?>

                <div class="item">
                    <div class="user-contain">
                        <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">
                            <a href="#portfolio" id="testimonial-custom"
                                onclick="testimonialDataEditFunc(<?php echo $value->id?>);openTestimonialNav();"><i
                                    class="fa fa-pencil"></i></a>
                        </div>
                        <?php } ?>
                        <div class="user-img">

                            <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                alt="Los Angeles">

                        </div>
                        <h1><?php echo $value->title;?></h1>
                        <p><?php echo $value->details;?></p>
                        <!-- <div class="user-sign"><img src="<?php echo base_url();?>uploads/images/website/user-sign.png"
                                        alt="responsive img"></div> -->
                    </div>
                </div>
                <?php 
                    } 
                    ?>
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<!-- End Testimonial Section -->




<section id="clients" class="service-section-app _clients-section-app pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading text-b">
                    <!-- <span>Our happy customers</span> -->
                    <h2 class="mb30">Some of our Clients</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="client-logoset">
                    <ul class="row text-center clearfix apppg">
                        <?php foreach($web_clientData->getResult() as  $value){?>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay=".2s">
                            <?php if($sesiondata) {?>
                            <div class="edit-icon-banner">
                                <a href="#clientssection" id="clients-custom"
                                    onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
                                        class="fa fa-pencil"></i></a>
                            </div>
                            <?php }?>
                            <div class="brand-logo hoshd"><img
                                    src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="clients"
                                    class="img-fluid"></div>
                            <!-- <p>Shutter, USA</p> -->
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>



<script>
$(".user-slider-inside").owlCarousel({
    navigation: false, // Show next and prev buttons
    slideSpeed: 350,
    paginationSpeed: 400,
    singleItem: true,
    autoPlay: true,
    pagination: false
});

$(".team-prev").click(function() {
    $(".user-slider-inside").trigger('owl.next');
});
$(".team-next").click(function() {
    $(".user-slider-inside").trigger('owl.prev');
});
</script>
