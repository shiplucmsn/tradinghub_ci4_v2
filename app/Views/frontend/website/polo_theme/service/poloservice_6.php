<p style="color:red"><?php $sesiondata= session()->get('AdminAccessName');?></p>
<div class="d-flex flex-column justify-content-center align-items-center">
    <div class="page-banner-wrapper">
        <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
    </div>
</div>
<!-- banner -->
<!-- <div class="banner inner-banner" id="home">
		<div class="container">

		</div>
	</div> -->

<div class="breadcumb-menu-wrap">
    <ul class="breadcumb-menu">
        <li>
            <a href="<?php echo base_url();?>">Home</a>
        </li>
        <li>&nbsp;&nbsp;Services</li>

    </ul>
</div>


<section class="w3l-index5 py-2">
    <div class="container py-lg-5 py-md-3">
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
    </div>
</section>
