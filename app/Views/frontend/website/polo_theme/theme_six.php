<p style="color:red"><?php $sesiondata= session()->get('AdminAccessName');?></p>

<!-- banner -->
<?php //echo "<pre>";
//print_r($web_aboutData);?>
<div class="banner" id="home">
    <div class="container">
        <div class="row banner-text">

            <div class="slider-info col-lg-6">

                <div class="banner-info-grid mt-lg-5">
                    <h2><?php echo $bannerbackground->title;?></h2>
                    <p><?php echo substr($bannerbackground->details, 0, 200);?></p>
                </div>
                <a class="btn mr-2 text-capitalize" href="<?php echo base_url('WebsiteTheme/about')?>">read more </a>

            </div>
            <div class="col-lg-6 col-md-8 mt-lg-0 mt-sm-5 mt-3 banner-image text-lg-center">

                <!-- <img src="<?php echo base_url()?>web_asset/6/images/bannerpng.png" alt="" class="img-fluid" /> -->
                <img src="<?php echo base_url('uploads/images/website/'. $bannerbackground->image)?>" alt=""
                    class="img-fluid">
                <?php if($sesiondata) {?>
                <div class="edit-icon-banner">
                    <a href="#slidersection" id="slider-custom"
                        onclick="sliderEditFunc(<?php echo $bannerbackground->id?>);openSliderNav();"><i
                            class="fa fa-pencil"></i></a>
                </div>
                <?php } ?>
            </div>

        </div>
    </div>
</div>
<!-- //banner -->

<!-- =============================kamrul================================= -->

<section class="about-us-section about-style-form-mobile ptb-100">
    <div class="container">

        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-us-img me-15 wow fadeInLeft delay-0-8s"
                    style="visibility: visible; animation-name: fadeInLeft;">
                    <img src="<?php echo base_url('uploads/images/website/'.$web_aboutData->image);?>" alt="Image">

                    <div class="experience">
                        <div class="experience-bg">
                            <span>7+ Experience</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#aboutsection" id="about-custom"
                        onclick="aboutDataEditFunc(<?php echo $web_aboutData->id?>);openNavAbout();"><i
                            class="fa fa-pencil"></i></a>
                </div>
                <?php } ?>
                <div class="about-content ms-15 wow fadeInRight delay-0-8s"
                    style="visibility: visible; animation-name: fadeInRight;">
                    <span class="up-title">Our About Us</span>
                    <h2><?php echo $web_aboutData->title; ?></h2>
                    <p>
                        <?php echo implode(' ', array_slice(explode(' ', $web_aboutData->details), 0, 40))."\n";   ?>
                    </p>


                    <a href="<?php echo base_url('WebsiteTheme/about')?>" class="main-btn">
                        <span>
                            Read More
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- //stats -->
<section class="w3l-index2 py-5">
    <div class="container py-lg-3">
        <div class="row">
            <div class="col-lg-6 mb-lg-0 mb-5">
                <div class="header-section">
                    <h3><?php echo $web_chooseData->title;?></h3>

                    <div class="choose-content">
                        <?php echo $web_chooseData->details;?>
                    </div>
                </div>
                <a href="<?php echo base_url('WebsiteTheme/contact')?>" class="main-btn">Start a Project</a>

            </div>
            <div class="col-lg-6 mt-lg-0 mt-2 pl-lg-5">
                <div class="choose-us-img-wrapper">
                    <?php if($sesiondata) {?>
                    <div class="edit-icon-wrapper">
                        <a href="#aboutsection" id="choose-custom"
                            onclick="chooseDataEditFunc(<?php echo $web_chooseData->id?>);openNavChoose();"><i
                                class="fa fa-pencil"></i></a>
                    </div>
                    <?php } ?>
                    <img src="<?php echo base_url('uploads/images/website/'.$web_chooseData->image);?>" alt="image">
                </div>
            </div>
        </div>
    </div>
</section>


<section class="w3l-index5 py-3">
    <!-- <h3 class="text-center">Services</h3> -->
    <h4 class="section-heading-title wow fadeInLeft" data-wow-delay="0.2s"
        style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">Services</h4>
    <div class="container py-lg-3 py-md-3">
        <div class="row">
            <?php foreach($web_serviceData->getResult() as $key=>$value){?>
            <div class="col-lg-4 col-md-6 mt-4">
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper" style="z-index:1000;">
                    <a href="#portfolio" id="service-custom"
                        onclick="serviceDataEditFunc(<?php echo $value->id?>);openServiceNav();"><i
                            class="fa fa-pencil"></i></a>

                </div>
                <?php } ?>
                <div class="main-services-item style-two wow fadeInUp delay-0-4s"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <i class="fa fa-user"></i>
                    <h3>
                        <a
                            href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id);?>"><?php echo $value->title;?></a>
                    </h3>
                    <p><?php echo  substr($value->details,0,100);?></p>

                    <a href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id);?>"
                        class="main-detail-btn">
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        Read More
                    </a>
                    <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                        class="services-card-shape" alt="Image">
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="row justify-content-center">
            <div class="d-flex justify-content-center" id="viewMoreServices">
                <a href="http://localhost/corporatemultitheme/WebsiteTheme/services" class="btn w3ls-btn">View more</a>
            </div>
        </div>
    </div>
</section>


<!-- scripts -->


<!-- News Section -->

<!-- Blog Post Html Code Start  -->
<section class="w3l-news" id="news">
    <div id="grids5-block" class="py-3">
        <div class="container py-lg-3">
            <div class="header-section mb-4">
                <!-- <h3>Latest News</h3> -->
                <h4 class="section-heading-title-left wow fadeInLeft text-align-left" data-wow-delay="0.2s"
                    style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">Latest News</h4>
            </div>
            <div class="grid-view">
                <div class="row ">

                    <?php foreach($web_blogData->getResult() as $key=>$value){
                // echo "<pre>";
                // print_r($value);
                ?>
                    <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                        <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">
                            <a href="#portfolio" id="blog-custom"
                                onclick="blogDataEditFunc(<?php echo $value->id?>);openBlogNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                        <?php } ?>
                        <div class="news-block-one wow fadeInUp animated animated animated" data-wow-delay="00ms"
                            data-wow-duration="1500ms"
                            style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                            <div class="inner-box">
                                <figure class="image-box">
                                    <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="">
                                    <a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"><i
                                            class="fas fa-link"></i></a>
                                </figure>
                                <div class="lower-content">
                                    <span class="category">Featured</span>
                                    <h3><a
                                            href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"><?php echo $value->title;?></a>
                                    </h3>
                                    <ul class="post-info clearfix">
                                        <li><a
                                                href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>">Admin</a>
                                        </li>
                                        <li><?php echo $value->date;?></li>
                                    </ul>
                                    <p><?php echo implode(' ', array_slice(explode(' ', $value->details), 0, 40))."\n";   ?>
                                    </p>
                                    <div class="btn-box"><a
                                            href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"
                                            class="theme-btn-one">Read more</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Exparties html code start  -->
<section class="w3l-news" id="news">
    <div id="grids5-block" class="py-3">
        <div class="container py-lg-3">
            <div class="header-section mb-4">
                <!-- <h3>Meet Our Experts</h3> -->
                <h4 class="section-heading-title-left wow fadeInLeft text-align-left" data-wow-delay="0.2s"
                    style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">Meet Our Experts
                </h4>
            </div>
            <div class="grid-view">
                <div class="row owl-carousel owl-theme">
                    <?php foreach($web_expertData->getResult() as $value)
           				 { ?>
                    <div class="col-md-12 col-lg-12 slick-slide " data-slick-index="1" aria-hidden="true" tabindex="-1">



                        <div class="item theme-1">
                            <?php if($sesiondata) {?>
                            <div class="edit-icon-wrapper">
                                <a href="#portfolio" id="ourExpert-custom"
                                    onclick="ourExpertDataEditFunc(<?php echo $value->id?>);openOurExpertNav();"><i
                                        class="fa fa-pencil"></i></a>

                            </div>
                            <?php } ?>
                            <div class="team-box">
                                <div class="team-img">
                                    <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                        alt="Team">
                                    <div class="team-content">
                                        <h3 class="team-title">
                                            <a href="team-details.html" tabindex="-1"><?php echo $value->title;?></a>
                                        </h3>
                                        <span class="team-desig"><?php echo $value->designation;?></span>
                                    </div>
                                </div>
                                <div class="as-social background-image"
                                    style="background-image: url(&quot;assets/img/bg/pattern_bg_2.png&quot;);">
                                    <a target="_blank" href="https://facebook.com/" tabindex="-1"><i
                                            class="fa fa-facebook-f"></i></a>
                                    <a target="_blank" href="https://twitter.com/" tabindex="-1"><i
                                            class="fa fa-twitter"></i></a>
                                    <a target="_blank" href="https://instagram.com/" tabindex="-1"><i
                                            class="fa fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
    integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
    integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
$('.owl-carousel').owlCarousel({
    loop: true,
    margin: 10,
    nav: true,
    autoplay: true,
    responsive: {
        0: {
            items: 3
        },
        600: {
            items: 3
        },
        1000: {
            items: 3
        }
    }
})
</script>
<!-- =============================kamrul================================= -->



<!-- Service Offer -->
<!-- <section id="our-feature" class="padding single-feature">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-7 text-md-start text-center wow fadeInLeft" data-wow-delay="300ms"
                style="visibility: visible; animation-delay: 300ms; animation-name: fadeInLeft;">
                <div class="heading-title heading_space">
                    <span>Service We Offer</span>
                    <h2 class="darkcolor bottom30">Awesome Features</h2>
                </div>
                <p class="bottom35">Curabitur mollis bibendum luctus. Duis suscipit vitae dui sed suscipit. Vestibulum
                    auctor nunc vitae diam eleifend, in maximus metus sollicitudin. Quisque vitae sodales lectus. Nam
                    porttitor justo sed mi finibus, vel tristique risus faucibus. </p>
             
            </div>
            <div class="col-md-6 col-sm-5 wow fadeInRight" data-wow-delay="350ms"
                style="visibility: visible; animation-delay: 350ms; animation-name: fadeInRight;">
                <div class="image top50"><img alt="SEO"
                        src="<?php echo base_url('uploads/images/website/website_1617454039.jpg')?>"></div>
            </div>
        </div>
    </div>
</section> -->


<!-- Stategic section Start  -->

<section id="funfacts" class="padding bg-counter-light parallaxie"
    style="background-image: url(&quot;http://templates.acrothemes.com/xeone/images/bg-counter-light.jpg&quot;); background-size: cover; background-repeat: no-repeat; background-attachment: fixed; background-position: center 26.9789px;">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 col-sm-6 icon-counters darkcolor margin_half wow fadeInUp"
                data-wow-delay="300ms" style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                <div class="img-icon bottom15">
                    <i class="fa fa-smile-o"></i>
                </div>
                <div class="counters">
                    <span class="count_nums" data-to="309" data-speed="2500">309</span> <i class="fa fa-plus"></i>
                </div>
                <h4>Satisfied customers</h4>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 icon-counters darkcolor margin_half wow fadeInUp"
                data-wow-delay="350ms" style="visibility: visible; animation-delay: 350ms; animation-name: fadeInUp;">
                <div class="img-icon bottom15">
                    <i class="fa fa-language"> </i>
                </div>
                <div class="counters">
                    <span class="count_nums" data-to="9500" data-speed="2500">9500</span> <i class="fa fa-plus"></i>
                </div>
                <h4>Completed consultations</h4>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 icon-counters darkcolor margin_half wow fadeInUp"
                data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInUp;">
                <div class="img-icon bottom15">
                    <i class="fa fa-desktop"></i>
                </div>
                <div class="counters">
                    <span class="count_nums" data-to="6000" data-speed="2500">6000</span> <i class="fa fa-plus"></i>
                </div>
                <h4>Carried out training</h4>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 icon-counters darkcolor margin_half wow fadeInUp"
                data-wow-delay="450ms" style="visibility: visible; animation-delay: 450ms; animation-name: fadeInUp;">
                <div class="img-icon bottom15">
                    <i class="fa fa-camera-retro"></i>
                </div>
                <div class="counters">
                    <span class="count_nums" data-to="73" data-speed="2500">73</span> <i class="fa fa-plus"></i>
                </div>
                <h4>Digital design Awards </h4>
            </div>
        </div>
    </div>
</section>

<!-- Excilent Watch our Video  -->
<section id="video-bg" class="video-parallax padding_top">
    <div class="container">
        <div class="row">
            <div class="col-md-7 col-sm-7">
                <div class="heading-title text-md-start text-center padding_bottom wow fadeInLeft "
                    data-wow-delay="300ms"
                    style="visibility: visible; animation-delay: 300ms; animation-name: fadeInLeft;">
                    <span>We have an excellent story</span>
                    <h2 class="fontregular bottom20 darkcolor">Watch Our Video</h2>
                    <p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt
                        ut laboret dolore magna aliquyam erat, sed diam voluptua laboret dolore magna.</p>
                    <a href="#contactus" class="button btnprimary fontmedium top20 pagescroll">Buy Now</a>
                </div>
            </div>

            <?php foreach($web_video->getResult() as $key=>$videoValue)
            {
            ?>

            <div class="col-md-5 col-sm-5 padding_bottom wow fadeInRight" data-wow-delay="350ms"
                style="visibility: visible; animation-delay: 350ms; animation-name: fadeInRight;">
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#portfolio" id="video-custom"
                        onclick="homeVideoDataEditFunc(<?php echo $videoValue->id?>);openHomeVidoNav();"><i
                            class="fa fa-pencil"></i></a>

                </div>
                <?php } ?>
                <div class="video-wrapper">
                    <?php echo $videoValue->video_link;?>
                </div>
            </div>
            <?php
            }
            ?>

        </div>
    </div>
</section>

<!--/Partners-->
<section class="partners py-5" id="partners">
    <div class="container py-md-3">
        <h3 class="heading mb-5">Our Marketing Partners</h3>
        <div class="inner-sec-w3ls">
            <div class="sponsers-icon text-center">
                <ul class="list-unstyled partners-icon row">
                    <?php foreach($web_clientData->getResult() as $key=>$value){ ?>
                    <li class="col-md-2 col-4">
                        <?php if($sesiondata) {?>
                        <div class="edit-icon-banner">
                            <a href="#clientssection" id="clients-custom"
                                onclick="clientsDataEditFunc(<?php echo $value->id?>);openNavClients();"><i
                                    class="fa fa-pencil"></i></a>
                        </div>
                        <?php }?>
                        <img src="<?php echo base_url('uploads/images/website/'.$value->image)?>" alt="portfolio image"
                            class="img-fluid">
                    </li>
                    <?php }?>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- //Partners -->



<!-- move top -->
<div class="move-top text-right">
    <a href="#home" class="move-top">
        <span class="fa fa-angle-up  mb-3" aria-hidden="true"></span>
    </a>
</div>
<!-- move top -->
