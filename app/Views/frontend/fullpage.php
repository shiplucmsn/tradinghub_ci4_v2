
    <!-- home slider start -->
    <div class="home-slider fullpage full-slider">
        <?php foreach($homepagecategory as $value){ ?>
        <div>
            <div class="home text-left p-left">
                <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="slider-contain">
                                <div>
                                    <h1><?php echo $value->cat_name; ?></h1>
                                   <a  href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>" class="btn btn-solid">view collection</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <?php }?>	   

    </div>
    <!-- home slider end -->

