<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>


<!-- inner banner -->
<div class="d-flex flex-column justify-content-center align-items-center">
    <div class="page-banner-wrapper">
        <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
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

<!-- blog post-->
<section class="post-wthree align-w3" id="blog">
    <div class="container">
        <!-- <div class="wthree_pvt_title text-center">
            <h4 class="section-heading-title wow fadeInLeft" data-wow-delay="0.2s">Latest News</h4>
        </div> -->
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
        <!-- <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-center" id="viewMoreServices">
                    <a href="<?php echo base_url('WebsiteTheme/blog')?>" class="btn w3ls-btn">View more</a>
                </div>
            </div>
        </div> -->
</section>
<!-- //blog post -->
