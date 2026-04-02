<!-- inner banner -->
<script>
$('.list-unstyled').each(function(li) {
    var index = li + 1;
    var $item = $(this);
    var isEven = index % 2 == 0;
    var fadeClass = isEven ? 'fadeInRight' : 'fadeInLeft';

    $item.css('opacity', 0);
    $item.waypoint(function() {
        $item.addClass(fadeClass);
    }, {
        offset: '70%'
    });
});
</script>

<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
 
 <div class=" d-flex flex-column justify-content-center align-items-center">
     <div class="page-banner-wrapper">
         <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
     </div>
 </div>
 <!-- //inner banner -->
 <!-- breadcrumbs -->
 <!-- <nav class="servicess-breadcumb" aria-label="breadcrumb">
     <ol class="breadcrumb d-flex justify-content-center">
         <li class="breadcrumb-item">
             <a href="<?php echo base_url('/')?>" class="m-0 text-primary p-0">Home</a>
         </li>
         <li class="breadcrumb-item m-0" aria-current="page"> <a  class="m-0 text-primary p-0 " href="http://localhost/corporatemultitheme/WebsiteTheme/services">Services/</a></li>
         <li class="breadcrumb-item m-0" aria-current="page"> <a  class="m-0 text-primary p-0" href="http://localhost/corporatemultitheme/WebsiteTheme/servicesdetails">ServicesDetails</a></li>
     </ol>
 </nav> -->
 <div class="breadcumb-menu-wrap">
		<ul class="breadcumb-menu">
			<li>
				<a href="<?php echo base_url();?>">Home</a>
			</li>
			<li><a href="http://localhost/corporatemultitheme/WebsiteTheme/services">&nbsp;&nbsp;Services&nbsp;&nbsp;/</a></li>
			<li>Service Details</li>
		</ul>
	</div>
 <!-- //breadcrumbs -->

<section class="portfolio-wthree align-w3" id="portfolio">
    <div class="container">
        <div class="pb-lg-5 pb-sm-4">
            <div class="row">
                <!-- Start Single Service Area -->
                <div class="col-md-3 hidden-sm hidden-xs">
                    <div class="right-sidebar">
                        <!-- Start Other Services -->
                        <div class="widget widget-archive ">
                            <div class="widget-title wow fadeInRight" data-wow-delay=".5s"
                                style="visibility: visible; animation-name: fadeInRight;">
                                <div class="category_titles">
                                    <h3> Services Categories</h3>
                                </div>

                            </div>
                            <ul class="list-unstyled list-style-4">

                                <?php foreach($all_service_cat as $c_data){ ?>
                                <li><a href="<?php echo base_url('WebsiteTheme/servicescategorywise/'.$c_data->id); ?>"
                                                class="drop-text"><?php echo $c_data->name; ?></a>

                                    <?php if($sesiondata) {?>


                                    <a class="modal-icon" onclick="serviceCatModelFunc(<?php echo $c_data->id?>)"
                                        data-toggle="modal" data-target="#categoryModel"><i
                                            class="fa fa-pencil"></i></a>


                                    <?php } ?>
                                </li>

                                <?php } ?>

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">


                    <?php if($sesiondata) {?>
                    <div class="edit-icon-wrapper">
                        <a href="#portfolio" id="service-custom"
                            onclick="serviceDataEditFunc(<?php echo $web_serviceindvData->id?>);openServiceNav();"><i
                                class="fa fa-pencil"></i></a>

                    </div>
                    <?php } ?>

				
                    <div class="single-blog-post wow fadeInUp"
                        style="visibility: visible; animation-name: fadeInUp; animation-duration: 3s;">
                        <div class="blog-img">
                            <img src="<?php echo base_url('uploads/images/website/'.$web_serviceindvData->image);?>"
                                alt=" " class="img-fluid img-thumbnail" />
                            <!-- <img src="assets/images/blog/blog-large-3.jpg" class="img-responsive" alt="Blog Image"> -->
                        </div>
                    </div>

                </div>

				
                <div class="col-md-12 text-justify">
                    <div class="servicesTitleAndDescription">
                        <h4 class="wow fadeInLeft" data-wow-duration=".5s" data-wow-delay=".5s"
                            style="visibility: hidden; animation-duration: 1s; animation-delay: .5s; animation-name: fadeInLeft;">
                            <?php echo $web_serviceindvData->title;?></h4>
                        <p class="wow fadeInUp" data-wow-duration=".8s" data-wow-delay="1s"
                            style="visibility: hidden; animation-duration: 1s; animation-delay: 1s; animation-name: fadeInUp;">
                            <?php echo $web_serviceindvData->details;?>
                        </p>
                    </div>
                </div>

			

                <!-- End Related Services Area -->
            </div>
        </div>
    </div>
</section>


<!-- end Modal services -->

<div id="categoryModel" class="modal fade" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center">Service Category Editable</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form method="post" id="categoryUpdateForm">
                    <input type="hidden" name="servicecat_h_id" id="servicecat_h_id">
                    <div class="form-group">
                        <label class="control-label" for="name">Name<span style="color:red;">*</span> </label>
                        <input type="text" name="catname" id="catname" required class="form-control"
                            placeholder="Category Name">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- end Modal services -->
