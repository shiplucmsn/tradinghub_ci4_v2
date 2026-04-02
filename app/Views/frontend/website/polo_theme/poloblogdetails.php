<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>






<!-- inner banner -->
<div class="d-flex flex-column justify-content-center align-items-center">
    <div class="page-banner-wrapper">
        <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
    </div>
</div>
<!-- //inner banner -->
<!-- breadcrumbs -->
<!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex justify-content-center">
            <li class="breadcrumb-item">
                <a href="<?php echo base_url();?>" class="m-0">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page" class="m-0 px-0" > <a class="m-0 px-0" href="http://localhost/corporatemultitheme/WebsiteTheme/blog"> Blog post</a></li>
			<li class="breadcrumb-item active" aria-current="page" class="m-0" >BLOG DETAILS</li>

        </ol>
    </nav> -->
<div class="breadcumb-menu-wrap">
    <ul class="breadcumb-menu">
        <li>
            <a href="<?php echo base_url();?>">Home</a>
        </li>
        <li><a href="http://localhost/corporatemultitheme/WebsiteTheme/blog">&nbsp;&nbsp;Blog&nbsp;&nbsp;/</a></li>
        <li>Blog Details</li>
    </ul>
</div>
<!-- //breadcrumbs -->

<!-- Page Content -->
<section id="blog-area" class="blog-single-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-7">
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#portfolio" id="blog-custom"
                        onclick="blogDataEditFunc(<?php echo $blogdetails->id?>);openBlogNav();"><i
                            class="fa fa-pencil"></i></a>

                </div>
                <?php } ?>
                <div class="blog-post">
                    <!--Start single blog post-->
                    <div class="single-blog-posts">
                        <div class="img-holder">
                            <div class="inners">
                                <img src="<?php echo base_url('uploads/images/website/blog-v4-1.jpg');?>"
                                    alt="Awesome Image">
                            </div>

                        </div>
                        <div class="text-holder">
                            <ul class="meta-info">
                                <li><i class="fa fa-calendar thm-clr1" aria-hidden="true"></i><a
                                        href="#"><?php echo $blogdetails->date;?></a></li>
                                <li><i class="fa fa-user thm-clr1" aria-hidden="true"></i><a href="#">Admin</a></li>
                            </ul>
                            <h3 class="blog-title"><?php echo $blogdetails->title;?></h3>
                            <div class="text-box">
							<?php echo $blogdetails->details;?> 
                            </div>

                            <!--Start tag box-->
                            <div class="tag-box">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="tag pull-left">
                                            <p>Tags:</p>
                                            <ul>
                                                <li><a href="#">advisor,</a></li>
                                                <li><a href="#">Growth,</a></li>
                                                <li><a href="#">Marketing,</a></li>
                                                <li><a href="#">Planning</a></li>
                                            </ul>
                                        </div>
                                        <div class="right pull-right">
                                            <p>Share:</p>
                                            <ul class="sociallinks-style-two float-left fix">
                                                <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                                </li>
                                                <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                                </li>
                                                <li><a href="#"><i class="fa fa-skype" aria-hidden="true"></i></a></li>
                                                <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--End tag box-->
                            <div class="blog-single-prev-next-button">
                                <div class="prev">
                                    <div class="img-box">
                                        <img src="<?php echo base_url('uploads/images/website/website_1662362389.jpg');?>"
                                            alt="Awesome Image">
                                    </div>
                                    <div class="title-box">
                                        <h3><a href="#">Friendly Horses Are<br> Born This Way</a></h3>
                                        <div class="button">
                                            <a href="#">Prev</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="next">
                                    <div class="title-box">
                                        <h3><a href="#">How to Introduce<br> New Horses</a></h3>
                                        <div class="button">
                                            <a href="#">Next</a>
                                        </div>
                                    </div>
                                    <div class="img-box">
                                        <img src="<?php echo base_url('uploads/images/website/website_1662362389.jpg');?>"
                                            alt="Awesome Image">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!--End single blog post-->


                    <!--Start comment box-->

                    <!--End comment box-->

                    <!--Start add comment box-->

                    <!--End add comment box-->

                </div>
            </div>

            <!--Start sidebar Wrapper-->
            <div class="col-xl-4 col-lg-5 col-md-9 col-sm-12">
                <div class="sidebar-wrapper">
                    <!--Start sidebar categories Box-->
                    <div class="single-sidebar wow fadeInUp animated animated" data-wow-delay="0.1s"
                        data-wow-duration="1200ms"
                        style="visibility: visible; animation-duration: 1200ms; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <div class="title">
                            <h3>Categories</h3>
                        </div>
                        <div class="categories-box">
                            <ul class="categories clearfix">
                                <li><a href="#">Business plans <span>05</span></a></li>
                                <li><a href="#">Consultation <span>06</span></a></li>
                                <li class="active"><a href="#">Economics <span>07</span></a></li>
                                <li><a href="#">Funding trends <span>02</span></a></li>
                                <li><a href="#">Innovation <span>08</span></a></li>
                                <li><a href="#">Project <span>10</span></a></li>
                            </ul>
                        </div>
                    </div>
                    <!--End sidebar categories Box-->
                    <!--Start single sidebar-->
                    <div class="single-sidebar wow fadeInUp animated animated" data-wow-delay="0.2s"
                        data-wow-duration="1200ms"
                        style="visibility: visible; animation-duration: 1200ms; animation-delay: 0.2s; animation-name: fadeInUp;">
                        <div class="title">
                            <h3>Searching</h3>
                        </div>
                        <div class="sidebar-search-box">
                            <form class="search-form" action="#">
                                <input placeholder="Search Now...." type="text">
                                <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
                            </form>
                        </div>
                    </div>
                    <!--End single sidebar-->
                    <!--Start single sidebar-->
                    <div class="single-sidebar wow fadeInUp animated animated" data-wow-delay="0.3s"
                        data-wow-duration="1200ms"
                        style="visibility: visible; animation-duration: 1200ms; animation-delay: 0.3s; animation-name: fadeInUp;">
                        <div class="title">
                            <h3>Recent Post</h3>
                        </div>
                        <div class="sidebar-recent-post-box">
                            <ul class="recent-posts">
                                <li>
                                    <div class="img-box">
                                        <img src="<?php echo base_url('uploads/images/website/website_1662362389.jpg');?>"
                                            alt="Awesome Image">
                                        <div class="overlay-content">
                                            <a href="#"><i class="fa fa-link" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="title-box">
                                        <h4><a href="#">We Offers Successful<br> Business Plans</a></h4>
                                        <p>September 23, 2019</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="img-box">
                                        <img src="<?php echo base_url('uploads/images/website/website_1662362389.jpg');?>"
                                            alt="Awesome Image">
                                        <div class="overlay-content">
                                            <a href="#"><i class="fa fa-link" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="title-box">
                                        <h4><a href="#">Great ideas From Your<br> Company’s Assets</a></h4>
                                        <p>September 23, 2019</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="img-box">
                                        <img src="<?php echo base_url('uploads/images/website/website_1662362389.jpg');?>"
                                            alt="Awesome Image">
                                        <div class="overlay-content">
                                            <a href="#"><i class="fa fa-link" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="title-box">
                                        <h4><a href="#">Collaboration Bringing<br> Business Review</a></h4>
                                        <p>September 23, 2019</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!--End single sidebar-->
                    <!--Start single sidebar-->
                    <div class="single-sidebar wow fadeInUp animated animated" data-wow-delay="0.4s"
                        data-wow-duration="1200ms"
                        style="visibility: visible; animation-duration: 1200ms; animation-delay: 0.4s; animation-name: fadeInUp;">
                        <div class="title">
                            <h3>Could Tags</h3>
                        </div>
                        <div class="sidebar-popular-tag-box">
                            <ul class="popular-tag">
                                <li><a href="#">Marketing</a></li>
                                <li><a href="#">BUSINESS</a></li>
                                <li><a href="#">TRAINING</a></li>
                                <li><a href="#">CONSULTING</a></li>
                                <li><a href="#">dEEDS</a></li>
                                <li><a href="#">STARTEGY</a></li>
                                <li><a href="#">sme</a></li>
                                <li><a href="#">TIPS</a></li>
                                <li><a href="#">FINANCIAL</a></li>
                            </ul>
                        </div>
                    </div>
                    <!--End single sidebar-->
                </div>
            </div>
            <!--End Sidebar Wrapper-->

        </div>
    </div>
</section>
<!-- end: Page Content -->
