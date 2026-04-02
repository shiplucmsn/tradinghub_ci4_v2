 
    <div class="d-flex flex-column justify-content-center align-items-center">
        <div class="page-banner-wrapper">
        <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>"
 		alt="Los Angeles">
         </div>
    </div>
	<!-- breadcumb Navbar -->
	<nav aria-label="breadcrumb">
     <ol class="breadcrumb d-flex justify-content-center">
         <li class="breadcrumb-item">
             <a href="<?php echo base_url('/')?>" class="m-0">Home</a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">Gallery</li>
     </ol>
 </nav>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>

  
 

<!-- My Portfolio Section -->
<div class="portfolio-area inner-padding">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 text-center mt-4">
                <div class="portfolio-filter">
                    <ul>
                        <li class="active" data-filter="*"><span>Show All</span></li>
                        <?php foreach($web_albumData as $album_data){ ?>
                        <li data-filter=".album<?php echo $album_data->id; ?>">
                            <span><?php echo $album_data->title; ?>
                            </span>


                        </li>
                        <?php if($sesiondata) {?>

                        <a class="album-icon" onclick="albumModelFunc(<?php echo $album_data->id?>)" data-toggle="modal"
                            data-target="#albumModel"><i class="fa fa-pencil"></i></a>


                        <?php } ?>

                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row way" data-os-animation="fadeIn" data-os-animation-delay="0s">
            <div class="portfolio-items">
                <div class="row">

                    <?php foreach($web_galleryData as $talbum_data){ ?>

                    <div class="col-md-4 col-sm-4 isotope album<?php echo $talbum_data->album_id; ?>"
                        data-category="<?php echo $talbum_data->album_id; ?>">

                        <?php if($sesiondata) {?>
                        <div class="edit-icon-wrapper">

						<a href="#portfolio" id="gallery-custom"
                                onclick="galleryDataEditFunc(<?php echo $talbum_data->id?>);openGalleryNav();"><i
                                    class="fa fa-pencil"></i></a>

                        </div>
                        <?php } ?>
                        <div class="portfolio-items-inner">
                            <img src="<?php echo base_url('uploads/images/website/');?><?php echo $talbum_data->image; ?>"
                                class="img-responsive" alt="Responsive image">

                            <?php if($sesiondata) {?>


                            <?php }else{ ?>
                            <div class="item-caption">
                                <div class="item-caption-inner">
                                    <div class="item-caption-content">
                                        <ul>
                                            <li><a href="<?php echo base_url('uploads/images/website/');?><?php echo $talbum_data->image; ?>"
                                                    data-popup="prettyPhoto[<?php echo $talbum_data->album_id; ?>]"><i class="fa fa-search-plus"
                                                        aria-hidden="true"></i></a></li>
                                            <li><a href="#">
                                                    <p><?php echo $talbum_data->album_title; ?></p>
                                                </a> </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- End My Portfolio Section -->


<!-- end Modal services -->





<div id="albumModel" class="modal fade" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center">Album Editable</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form method="post" id="albumUpdateForm">
                    <input type="hidden" name="albumname_h_id" id="albumname_h_id">
                    <div class="form-group">
                        <label class="control-label" for="name">Name<span style="color:red;">*</span> </label>
                        <input type="text" name="albumname" id="albumname" required class="form-control"
                            placeholder="Category Name">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- end Modal services -->





<script>
$(document).ready(function() {
	$("a[data-popup^='prettyPhoto']").prettyPhoto();
    $(".portfolio-items").isotope({
        itemSelector: '.isotope',
        layoutMode: 'fitRows'
    });

    //add isotope click function

    $('.portfolio-filter li').click(function() {
        $(".portfolio-filter li").removeClass("active");
        $(this).addClass("active");

        var selector = $(this).attr("data-filter");
        $(".portfolio-items").isotope({
            filter: selector,
            animationOptions: {
                duration: 750,
                easing: 'linear',
                queue: false
            }
        });
        return false;
    });



});
// Activate isotope in container
</script>

<script>
(function($) {
    "use strict";
   
}(jQuery));
</script>
