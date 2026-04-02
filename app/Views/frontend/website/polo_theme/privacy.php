<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>
		
		<!-- inner banner -->
		<div class="flex-column justify-content-center align-items-center" >
		<?php foreach($web_privacy->getResult() as $key=>$privacyBannerValue)
        {
        ?>
			<div class="page-banner-wrapper">
			<img src="<?php echo base_url('uploads/images/website/'.$privacyBannerValue->backgroundimage);?>"
				alt="Los Angeles">
			</div>
		<?php 
        }?>
		</div>
		<!-- //inner banner -->

		<!-- breadcrumbs -->
		<section aria-label="breadcrumb">
			<ol class="breadcrumb d-flex justify-content-center">
				<li class="breadcrumb-item">
					<a href="<?php echo base_url('/')?>" class="m-0">Home</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Privacy</li>
			</ol>
		</section>
		<!-- //breadcrumbs -->


		<!-- Start Privacy Module Sr -->
		<section id="page-content privacySection" class="sidebar-right">
      	<div class="container">
      		<div class="row blog-details">    			
				<div class="col-lg-12 col-md-12 mb-30">
                    <?php foreach($web_privacy->getResult() as $key=>$privacyValue)
                    {
                    ?>
					<?php if($sesiondata) {?>
                    <div class="edit-icon-banner">
                        <a href="#privacysection" id="privacy-custom"
                            onclick="privacyDataEditFunc(<?php echo $privacyValue->id?>);openNavPrivacy();"><i
                                class="fa fa-pencil"></i></a>
                    </div>
                    <?php }?>
                    <div class="news-details-layout1">
                        <div class="position-relative mb-30">
                            <img src="<?php echo base_url('uploads/images/website/'.$privacyValue->image);?>" alt="news-details" class="img-fluid">
                            <div class="topic-box-top-sm">
                                <div class="topic-box-sm color-cinnabar mb-20"> </div>
                            </div>
                        </div>
                        <h2 class="title-semibold-dark size-c30"><?php echo $privacyValue->title?></h2>
						<p><?php echo $privacyValue->details?></p>
                       
					</div>
                    <?php 
                    }?>
                </div>
                

      		</div>
      	</div>
    </section>
    <!-- End Privacy Module Sr -->


	<style>

		.page-banner-wrapper  img{
			width:100%
		}
	</style>
