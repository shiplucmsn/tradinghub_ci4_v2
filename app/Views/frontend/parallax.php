

    <!-- parallax section start -->
    <div class="parallax-cls">
    <?php foreach($homepagecategory as $value){ ?>
        <section class="p-0">
            <div class="full-banner parallax-layout parallax text-center p-left">
                <img  src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="banner-contain">
                                
                                <h3><?php echo $value->cat_name; ?></h3>
                                 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php }?>	
    </div>
    <!-- parallax section end -->

