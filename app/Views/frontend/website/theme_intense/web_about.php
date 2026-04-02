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
             <a href="<?php echo base_url('/')?>" class="m-0">Home</a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">About Us</li>
     </ol>
 </nav>
 <!-- //breadcrumbs -->
 

<!-- Start About Sr -->
<section class="bg-services position-relative align-w3" id="aboutsection">
	<div class="container-fluid">
		<?php foreach($webAboutData->getResult() as $key=> $aboutValue)
		{
			// echo "<pre>";
			// print_r($aboutValue);
		?>
			<div class="row">
				<div class="col-12 col-md-7 col-lg-7">
					<div class="services-bg-color">
						<div class="wthree_pvt_title mb-3">
							<h4 class="content-heading-title">About</h4>
							<span class="sub-title"><?php echo $aboutValue->title; ?>.</span>
						</div>
						<div class="row">
							<div class="col-md-12 service-title my-4">							 
								<p class="sec-4 text-justify"> <?php echo $aboutValue->details; ?></p>
							</div>						 
						</div>				 
					</div>
				</div>
				<div class="col-6 col-md-5">
                    <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">
                            <a onclick="aboutDataEditFunc(<?php echo $aboutValue->id?>);openNavAbout();" ><i class="fa fa-pencil" ></i>
                            </a>
                        </div>
                    <?php } ?>
					
					<div class="about-img-wrapper">
						<img src="<?php echo base_url('uploads/images/website/'.$aboutValue->image);?>" alt="">	
					</div>
				</div>
				
			</div>
		<?php 
		}?>
	</div>
</section>
<!-- End About -->


<!-- Start Our Expert Team -->
<section class="w3layouts_hubits-services align-w3" id="ourExpertSection">
     <div class="container-fluid">
         <div class="wthree_pvt_title text-center">
             <h4 class="section-heading-title">our experts
             </h4>

         </div>
         <div class="row  team-grid">
            <?php foreach($web_expertData->getResult() as $value)
            {
            ?>
             <div class="col-md-3 col-sm-6">
                <?php if($sesiondata) {?>
                    <div class="edit-icon-wrapper">
                        <a href="#portfolio"  id="ourExpert-custom" onclick="ourExpertDataEditFunc(<?php echo $value->id?>);openOurExpertNav();"><i
                                class="fa fa-pencil"></i></a>

                    </div>
                <?php } ?>
                <div class="box13BeforeAfter">
                 <div class="box13">
                     <div class="team_image_wrapper">
                         <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" style=""
                             class="img-fluid" alt="" />
                     </div>
                     <div class="box-content">
                         <h3 class="title"><?php echo $value->title;?></h3>
                         <span class="post"><?php echo $value->designation;?></span>
                         <ul class="social-links">
                             <li class="facebook"><a href="#"><i class="fa fa-facebook-f"></i></a></li>
                             <li class="twitter"><a href="#"><i class="fa fa-twitter"></i></a></li>
                             <li class="youtube"><a href="#"><i class="fa fa-youtube"></i></a></li>
                             <li class="behance"><a href="#"><i class="fa fa-behance"></i></a></li>
                         </ul>
                     </div>
                 </div>
                 </div>
             </div>
            <?php 
            } 
            ?>
         </div>
     </div>
 </section>
 <!-- End Our Expert Team -->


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
                                    <a href="#portfolio"  id="testimonial-custom" onclick="testimonialDataEditFunc(<?php echo $value->id?>);openTestimonialNav();"><i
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
