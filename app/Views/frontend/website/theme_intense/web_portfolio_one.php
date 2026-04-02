<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>

<!-- inner banner -->
<div class=" d-flex flex-column justify-content-center align-items-center">
    <div class="page-banner-wrapper">
        <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
    </div>
</div>
<!-- //inner banner -->
<!-- breadcrumbs -->
<nav class="servicess-breadcumb" aria-label="breadcrumb">
    <ol class="breadcrumb d-flex justify-content-center">
        <li class="breadcrumb-item">
            <a href="<?php echo base_url('/')?>" class="m-0">Home</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
    </ol>
</nav>
<!-- //breadcrumbs -->

<!-- portfolio -->
<section class="portfolio-wthree align-w3" id="portfolio">
    <div class="container-fluid">
        <div class="pb-lg-5 pb-sm-4">
            <div class="demo row">

                <div class="col-lg-12 col-md-12">
                    <div class="row mr-3">
                        <?php 
					foreach($all_portfolio_data as $value)
					{
					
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
                                        <h4><a
                                                href="<?php echo $value->link; ?>"><?php echo $value->title; ?></a>
                                        </h4>

										<div class="read-more">
											<a class="btn btn-primary " href="<?php echo base_url('WebsiteTheme/portfoliodetails/'.$value->id);?>">Details</a>
										</div>
										

                                    </div>
                                </div>
                            </a>


                        </div>

                        <?php 
					} 
					?>
                    </div>
                </div>
            </div>
</section>
<!-- //portfolio -->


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
