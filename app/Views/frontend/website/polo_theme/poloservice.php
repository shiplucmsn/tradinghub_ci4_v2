        <!-- Page title -->
        <section id="page-title" class="text-light"
            data-bg-parallax="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image);?>">
            <div class="container">
                <div class="page-title">
                    <h1>Services</h1>
                </div>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="<?php echo base_url('/');?>">Home</a>
                        </li>

                        <li class="active"><a href="<?php echo base_url('WebsiteTheme/services');?>">Services</a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end: Page title -->
        <section>
            <div class="container">
                <div class="heading-text heading-section text-center">
                    <h2>What we do</h2>
                </div>
                <div class="row">
                    <?php foreach($web_workprocess->getResult() as  $value){ ?>
                    <div class="col-lg-4">
                        <div class="icon-box effect medium border center">
                            <div class="icon">
                                <a href="#"> <?php if($value->image){?>
                                    <img src="<?php echo base_url('uploads/images/website/'.$value->image);?>"
                                        style="height:58px;width:58px;border-radius: 50%;" alt="Los Angeles">
                                    <?php }else{?>
                                    <img src="<?php echo base_url('asset/images/noimage.png');?>"
                                        style="height:58px;width:58px;border-radius: 50%;" alt="Los Angeles">
                                    <?php }?></a>
                            </div>
                            <h3><?php echo $value->title;?></h3>
                            <p><?php echo $value->details;?></p>
                        </div>
                    </div>
                    <?php } ?>

                </div>
            </div>
        </section>
