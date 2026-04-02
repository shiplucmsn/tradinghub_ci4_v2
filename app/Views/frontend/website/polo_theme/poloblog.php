 <p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>


 <!-- inner banner -->
 <div class="d-flex flex-column justify-content-center align-items-center">
     <div class="page-banner-wrapper">
         <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
     </div>
 </div>
 <!-- //inner banner -->


 <!-- breadcrumbs -->
 <!-- banner -->
 <!-- <div class="banner inner-banner" id="home">
		<div class="container">

		</div>
	</div> -->
 <!-- //banner -->

 <!-- breadcumb Navbar -->
 <div class="breadcumb-menu-wrap">
     <ul class="breadcumb-menu">
         <li>
             <a href="<?php echo base_url();?>">Home</a>
         </li>
         <li>&nbsp;&nbsp;blog</li>
     </ul>
 </div>
 <!-- //breadcrumbs -->



 <!-- Blog Post Html Code Start  -->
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
                                         <li><a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>">Eva
                                                 Green</a></li>
                                         <li>April 18, 2020</li>
                                     </ul>
                                     <p><?php echo implode(' ', array_slice(explode(' ', $value->details), 0, 40))."\n";   ?></p>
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
