 
<!-- service page breadcrumns -->
<section class="inner-banner">

</section>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-padding">
        <li class="breadcrumb-item"><a href="<?php echo base_url('/');?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Services</li>
    </ol>
</nav>
<!-- service page breadcrumns -->

<!-- services page block 1 -->
<section class="w3l-features">
    <div class="call-w3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12">
                    <h4 class="section-title">What we provide</h4>
                     
                </div>
            </div>
            <?php foreach($serviceTechnologyOne as $key=>$value){
                  if($key==0){
                ?>
            <div class="row main-cont-wthree-2 mt-5">
                <div class="col-lg-6 feature-grid-left order2 mt-lg-0 mt-sm-5 mt-4">
                    <h4 class="title-left"><?php echo $value->title;?> </h4>
                    <p class="text-para"><?php echo $value->details;?> </p>
                    <a href="" class="btn btn-primary btn-style mt-4">Read More</a>
                </div>
                <div class="col-lg-6 feature-grid-right order1">
                    <img   src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid img-shadow" alt="services">
                </div>
            </div>
            <?php }elseif($key==1){?>
            <div class="row main-cont-wthree-2 mt-5">
                <div class="col-lg-6 feature-grid-right">
                    <img  src="<?php echo base_url('uploads/images/website/'.$value->image);?>"  class="img-fluid img-shadow" alt="services">
                </div>
                <div class="col-lg-6 feature-grid-left mt-lg-0 mt-sm-5 mt-4">
                    <h4 class="title-left"><?php echo $value->title;?> </h4>
                    <p class="text-para"><?php echo $value->details;?></p>
                    <a href="" class="btn btn-primary btn-style mt-4">Read More</a>
                </div>
            </div>
            <?php }}?>
        </div>
    </div>
</section>
<!-- services page block 1 -->

<!-- services page block 2 -->
<section class="w3l-features bg-light">
    <div class="call-w3">
        <div class="container">
            <div class="row main-cont-wthree-2">
                <div class="col-lg-6 feature-grid-left">
                    <h4 class="section-title-left">Learn the features of our Beautiful lifestyle Business!</h4>
                     
                    <?php echo $wdetails;?>
                    <a href="<?php echo base_url('WebsiteTheme/contact')?>" class="btn btn-primary btn-style mt-4">Contact us</a>
                </div>
                <div class="col-lg-6 feature-grid-right mt-lg-0 mt-5">
                
                    <div class="call-grids-w3 d-grid">
                    <?php foreach($web_workprocess->getResult() as  $value){ ?>
                        <div class="grids-1 box-wrap">                            
                            <a href="#more" class="icon">
                                <?php if($value->image){?>
                                <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                    style="height:50px;width:100px" alt="Los Angeles">
                                <?php }else{?>
                                <img src="<?php echo base_url('asset/images/noimage.png');?>"
                                    style="height:50px;width:100px" alt="Los Angeles">
                                <?php }?>
                            </a>
                            <h4><a href="" class="title-head"><?php echo $value->title;?></a></h4>
                            <p><?php echo $value->details;?></p>
                        </div>      
                        <?php } ?>                
                    </div>
                  
                </div>
            </div>
        </div>
    </div>
</section>
<!-- //services page block 2 -->
 
