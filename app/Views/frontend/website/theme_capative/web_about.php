 

<!-- about page breadcrumns -->
<section class="inner-banner">

</section>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-padding">
        <li class="breadcrumb-item"><a href="<?php echo base_url('/')?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">About us</li>
    </ol>
</nav>
<!-- //about page breadcrumns -->

<!-- about page section1-->
<section class="w3l-about">
    <div class="container">
        <div class="row about-content">
            <div class="col-lg-6 info mb-lg-0 mb-5 align-center">
                <span class="title">Technology</span>
                <h6><?php echo $wsubtitle; ?></h6>
                <p class="mt-md-4 mt-3"> <?php echo $wdetails; ?></p>                 
            </div>
            <div class="col-lg-6">
                <img   src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" style="height:300px;width:100%"  class="img-fluid img-shadow" alt="about">
            </div>
        </div>
    </div>
</section>
<!-- //about page section1-->

<!-- /mobile section --->
<section class="w3l-mobile-content-6">
    <div class="mobile-info">
        <!-- /mobile-info-->
        <div class="container">
            <div class="row mobile-info-inn mx-lg-0">
				<?php foreach($web_workprocess->getResult() as $value){?>
                <div class="col-lg-4 mobile-right">
                    <div class="row mobile-right-grids mb-lg-5 mb-4">
                        <div class="col-2 mobile-right-icon">
                            <div class="mobile-icon">
								<?php if($value->image){?>
								<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
									style="height:50px;width:50px" alt="Los Angeles">
								<?php }else{?>
								<img src="<?php echo base_url('asset/images/noimage.png');?>"
									style="height:50px;width:50px" alt="Los Angeles">
								<?php }?>
							</div>
                        </div>
                        <div class="col-10 mobile-right-info">
                            <h6><a href="#url"><?php echo $value->title;?></a></h6>
                            <p><?php echo substr($value->details,10);?></p>
                        </div>
                    </div>                    
                </div>
                <?php } ?>

            </div>
        </div>
        <!-- //mobile-info-->
    </div>
</section>
<!-- //mobile section --->

<!-- about page team section -->
<section class="w3l-team-main-6">
    <!-- /team-grids -->
    <div class="team-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12">
                    <h4 class="section-title">We have an expert team</h4>                  
                </div>
            </div>
            <div class="row grid-col-4 text-center mt-5">
				<?php foreach($web_expertData->getResult() as $value){?>
                <div class="team-colomn col-lg-4 col-md-6 col-sm-6">
                    <div class="team-main-6">
                        <a href="#team-single.html">
							<img class="img-fluid" src="<?php echo base_url('uploads/images/website/'.$value->image);?>"  style="height:300px;width:100%;"  alt=" "></a>
                        <h6><a href="#team-single.html" class="title-team-32"><?php echo $value->title;?></a></h6>
                        <p class="sm-text-32"><?php echo $value->title;?></p>
                        <div class="social-teams mt-2">
                            <a class="facebook" href="#url"><span class="fa fa-facebook" aria-hidden="true"></span></a>
                            <a class="twitter" href="#url"><span class="fa fa-twitter" aria-hidden="true"></span></a>
                            <a class="insta" href="#url"><span class="fa fa-instagram" aria-hidden="true"></span></a>
                        </div>
                    </div>
                </div>
				<?php } ?>
            </div>
        </div>
    </div>
    <!-- /team-grids -->
</section>
<!-- //about page team section -->
 
 
