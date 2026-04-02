<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
    
    <!-- breadcrumbs -->
    <section aria-label="breadcrumb" style="margin-top: 100px;">
        <ol class="breadcrumb d-flex justify-content-center">
            <li class="breadcrumb-item">
                <a href="<?php echo base_url('/')?>" class="m-0">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Vision</li>
        </ol>
    </section>
    <!-- //breadcrumbs -->


    <!-- Start Our Vision Module Sr -->
    <section id="page-content visionSection" class="sidebar-right">
      	<div class="container">
      		<div class="row blog-details">    			
				<div class="col-lg-12 col-md-12 mb-30">
                    <?php foreach($web_vision->getResult() as $key=>$visionValue)
                    {
                    ?>
                    <?php if($sesiondata) {?>
                    <div class="edit-icon-banner">
                        <a href="#visionsection" id="vision-custom"
                            onclick="visionDataEditFunc(<?php echo $visionValue->id?>);openNavVision();"><i
                                class="fa fa-pencil"></i></a>
                    </div>
                    <?php }?>
                    <div class="news-details-layout1">
                        <div class="position-relative mb-30">
                            <img src="<?php echo base_url('uploads/images/website/'.$visionValue->visionimage);?>" alt="news-details" class="img-fluid">
                            <div class="topic-box-top-sm">
                                <div class="topic-box-sm color-cinnabar mb-20">Business</div>
                            </div>
                        </div>
                        <h2 class="title-semibold-dark size-c30"><?php echo $visionValue->vision_title?></h2>
						<p><?php echo $visionValue->vision?></p>
                       
					</div>
                    <?php 
                    }?>
                </div>
                

      		</div>
      	</div>
    </section>
    <!-- End Our Vision Module Sr -->
 
