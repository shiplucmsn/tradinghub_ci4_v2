<p style="color:red"><?php
$db = \Config\Database::connect();   $sesiondata= session()->get('AdminAccessName');?></p>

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
        <li class="breadcrumb-item active" aria-current="page">Services</li>
    </ol>
</nav>
<!-- //breadcrumbs -->

<?php  $bus_id = $this->uri->segment('3'); 
?>

<!-- portfolio -->
<section class="portfolio-wthree align-w3" id="portfolio">
    <div class="container-fluid">
        <div class="pb-lg-5 pb-sm-4">
            <ul class="demo row">
                <div class="col-lg-3 col_md-3 pl-3">
                    <div class="widget widget-archive wow fadeInDown"
                        style="visibility: visible; animation-name: fadeInDown;">
                        <div class="widget-title">
                            <h3>Services Categories</h3>
                        </div>
                        <ul class="list-unstyled list-style-4">

                            <?php foreach($all_service_cat as $c_data){ ?>
                            <li><a
                                    href="<?php echo base_url('WebsiteTheme/servicescategorywise/'.$c_data->id.'-'.$bus_id); ?>"><?php echo $c_data->name; ?></a>

                                <?php if($sesiondata) {?>


                                <a class="modal-icon" onclick="serviceCatModelFunc(<?php echo $c_data->id?>)"
                                    data-toggle="modal" data-target="#categoryModel"><i class="fa fa-pencil"></i></a>


                                <?php } ?>
                            </li>

                            <?php } ?>

                        </ul>
                    </div>
                </div>
                <div class="col-lg-9 col-md-9">
                    <div class="row mr-3">
                        <?php 
					foreach($web_serviceallData->getResult() as $value)
					{

						$cat_type=$value->servicetype;
						$serviceresult = $db->query("select * from web_servicetype where id='{$cat_type}' ")->getResult();

						foreach($serviceresult as $cat_data){

							$cat_name=$cat_data->name;
						}
					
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
                                    <h6><?php 
									 
									echo $cat_name;
									 
									 ?></h6>
                                </div>
                                <!-- <i class="icon-layers"></i> -->
                                <?php if($value->icon){ ?>
                                <i class="<?php echo $value->icon;?> fadeInDown" data-wow-delay="1s"></i>
                                <?php }else{?>
                                <i class="fa fa-info-circle fadeInDown" data-wow-delay="1s"></i>
                                <?php } ?>
                                <h4 class=" fadeInLeft" data-wow-delay="2s"><?php echo $value->title;?></h4>
                                <p> <?php echo $value->details;?>
                                </p>
                                <p class="mt25 fadeInUp" data-wow-delay="4s"><a
                                        href="<?php echo base_url('WebsiteTheme/servicesdetails/'.$value->id);?>"
                                        class="btn btn-primary btn_bg">Read More</a></p>
                            </div>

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
