

    <!-- Home Slider -->
    <section class="p-0">
        <div class="slide-1 home-slider">
        <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-left p-left">
                    <img style="width:100% !important; height:686px !important" src="<?php echo base_url('uploads/images/banner/'.$value->image);?>"  alt="" class="bg-img blur-up lazyload">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="slider-contain">
                                    <div>
                                              <h4><?php echo $value->banner_name;?></h4>
                                            <a href="<?php echo base_url();?>" class="btn btn-solid">shop now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php }?>
        </div>
    </section>
    <!-- Home slider end -->
 

    <!-- timer banner -->
    <section>
        <div class="container">
            <div class="row banner-timer">
                <div class="col-md-6">
                    <div class="banner-text">
                        <h2>Save <span>30% off</span> Digital Watch</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="timer-box">
                        <div class="timer">
                            <p id="demo"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- timer banner end -->


    <!-- category -->
    <section class="section-b-space ratio_portrait">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="slide-4 category-m no-arrow">
                        <?php foreach($homepagecategory as $value){ ?>
                        <div>
                            <div class="category-wrapper">
                                <div>
                                    <div>
                                        <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>"
                                            class="img-fluid blur-up lazyload bg-img" alt="">
                                    </div>
                                    <h4><?php echo $value->cat_name; ?></h4>
                                     
                                    </ul><a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>" class="btn btn-outline">view more</a>
                                </div>
                            </div>
                        </div>
                        <?php }?>	
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- category end -->


    <!--  tab section  -->
    <section class="p-0">
        <div class="tab-bg">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="title4">
                            <h2 class="title-inner4">trending products</h2>
                            <div class="line"><span></span></div>
                        </div>
                        <div class="theme-tab">
                            <ul class="tabs tab-title">
                                <li class="current"><a href="tab-7">unisex watches</a></li>
                                <li class=""><a href="tab-8">couple watches</a></li>
                                <li class=""><a href="tab-9">titanium watches</a></li>
                                 
                            </ul>
                            <div class="tab-content-cls">
                                <div id="tab-7" class="tab-content active default">
                                    <div class="row product-tab">
                                        <?php
                                            foreach($topproduct as $value){ 
                                            $nproduct_id = $value->product_id;
                                            $discount=$value->discount;
                                            $dis_type=$value->dis_type;
                                            $ptotalprice=$value->price;
                                            $nslug = $value->slug; 
                                            if (isset($discount) && $discount > 0) {
                                                if (isset($dis_type) && $dis_type == '%') {
                                                    $disamount = ($ptotalprice * $discount) / 100;
                                                    $pro_price = $ptotalprice - $disamount;
                                                    $prodiscount = $discount . '' . $dis_type . ' ( ' . $disamount . ' tk )';
                                                } elseif (isset($dis_type) && $dis_type == 'Tk') {
                                                    $pro_price = $ptotalprice - $discount;
                                                    $prodiscount = $discount . '' . $dis_type;
                                                }  elseif (isset($dis_type) && $dis_type == '$') {
                                                    $pro_price = $ptotalprice - $discount;
                                                    $prodiscount = $discount . '' . $dis_type;
                                                } else {
                                                    $pro_price = $ptotalprice;
                                                    $prodiscount = '';
                                                }
                                            } else {
                                                $pro_price = $ptotalprice;
                                                $prodiscount = '';
                                            }
                                                
                                        ?>
                                        <div class="tab-box">
                                            <div class="product-box2">
                                                <div class="media">
                                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img style="width:100px;heigth:100px;" class="img-fluid blur-up lazyload"
                                                            src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" alt=""></a>
                                                    <div class="media-body align-self-center">
                                                            <a href="<?php echo base_url('products/'.$nslug) ;?>">
                                                                <h6><?php echo $value->product_name; ?></h6>
                                                            </a>

                                                            <h4> 
                                                                <?php if ($prodiscount != "") { ?>
                                                                <div class="pro_price" style="float:left">
                                                                    <?php if ($pro_price != "") {
                                                                    echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                                                }; ?>
                                                                </div> 
                                                                <div style="color:#FF0000; text-decoration:line-through;">
                                                                    <?php echo Companydata()->currency ." ".  $ptotalprice; ?>
                                                                </div>
                                                                <?php 
                                                                } else {
                                                                ?>
                                                                <div class="pro_price" style="float:left">
                                                                    <?php if ($pro_price != "") {
                                                                    echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                                                }; ?>
                                                                </div>
                                                                <?php  } ?>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                                <div id="tab-8" class="tab-content">
                                    <div class="row product-tab">
                                    <?php
                                            foreach($featuredwproduct as $value){ 
                                            $nproduct_id = $value->product_id;
                                            $discount=$value->discount;
                                            $dis_type=$value->dis_type;
                                            $ptotalprice=$value->price;
                                            $nslug = $value->slug; 
                                            if (isset($discount) && $discount > 0) {
                                                if (isset($dis_type) && $dis_type == '%') {
                                                    $disamount = ($ptotalprice * $discount) / 100;
                                                    $pro_price = $ptotalprice - $disamount;
                                                    $prodiscount = $discount . '' . $dis_type . ' ( ' . $disamount . ' tk )';
                                                } elseif (isset($dis_type) && $dis_type == 'Tk') {
                                                    $pro_price = $ptotalprice - $discount;
                                                    $prodiscount = $discount . '' . $dis_type;
                                                }  elseif (isset($dis_type) && $dis_type == '$') {
                                                    $pro_price = $ptotalprice - $discount;
                                                    $prodiscount = $discount . '' . $dis_type;
                                                } else {
                                                    $pro_price = $ptotalprice;
                                                    $prodiscount = '';
                                                }
                                            } else {
                                                $pro_price = $ptotalprice;
                                                $prodiscount = '';
                                            }
                                                
                                        ?>
                                        <div class="tab-box">
                                            <div class="product-box2">
                                                <div class="media">
                                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img style="width:100px;heigth:100px;" class="img-fluid blur-up lazyload"
                                                            src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" alt=""></a>
                                                    <div class="media-body align-self-center">
                                                            <a href="<?php echo base_url('products/'.$nslug) ;?>">
                                                                <h6><?php echo $value->product_name; ?></h6>
                                                            </a>

                                                            <h4> 
                                                                <?php if ($prodiscount != "") { ?>
                                                                <div class="pro_price" style="float:left">
                                                                    <?php if ($pro_price != "") {
                                                                    echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                                                }; ?>
                                                                </div> 
                                                                <div style="color:#FF0000; text-decoration:line-through;">
                                                                    <?php echo Companydata()->currency ." ".  $ptotalprice; ?>
                                                                </div>
                                                                <?php 
                                                                } else {
                                                                ?>
                                                                <div class="pro_price" style="float:left">
                                                                    <?php if ($pro_price != "") {
                                                                    echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                                                }; ?>
                                                                </div>
                                                                <?php  } ?>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                                <div id="tab-9" class="tab-content">
                                    <div class="row product-tab">
                                    <?php
                                            foreach($topproduct as $value){ 
                                            $nproduct_id = $value->product_id;
                                            $discount=$value->discount;
                                            $dis_type=$value->dis_type;
                                            $ptotalprice=$value->price;
                                            $nslug = $value->slug; 
                                            if (isset($discount) && $discount > 0) {
                                                if (isset($dis_type) && $dis_type == '%') {
                                                    $disamount = ($ptotalprice * $discount) / 100;
                                                    $pro_price = $ptotalprice - $disamount;
                                                    $prodiscount = $discount . '' . $dis_type . ' ( ' . $disamount . ' tk )';
                                                } elseif (isset($dis_type) && $dis_type == 'Tk') {
                                                    $pro_price = $ptotalprice - $discount;
                                                    $prodiscount = $discount . '' . $dis_type;
                                                }  elseif (isset($dis_type) && $dis_type == '$') {
                                                    $pro_price = $ptotalprice - $discount;
                                                    $prodiscount = $discount . '' . $dis_type;
                                                } else {
                                                    $pro_price = $ptotalprice;
                                                    $prodiscount = '';
                                                }
                                            } else {
                                                $pro_price = $ptotalprice;
                                                $prodiscount = '';
                                            }
                                                
                                        ?>
                                        <div class="tab-box">
                                            <div class="product-box2">
                                                <div class="media">
                                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img style="width:100px;heigth:100px;" class="img-fluid blur-up lazyload"
                                                            src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" alt=""></a>
                                                    <div class="media-body align-self-center">
                                                            <a href="<?php echo base_url('products/'.$nslug) ;?>">
                                                                <h6><?php echo $value->product_name; ?></h6>
                                                            </a>

                                                            <h4> 
                                                                <?php if ($prodiscount != "") { ?>
                                                                <div class="pro_price" style="float:left">
                                                                    <?php if ($pro_price != "") {
                                                                    echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                                                }; ?>
                                                                </div> 
                                                                <div style="color:#FF0000; text-decoration:line-through;">
                                                                    <?php echo Companydata()->currency ." ".  $ptotalprice; ?>
                                                                </div>
                                                                <?php 
                                                                } else {
                                                                ?>
                                                                <div class="pro_price" style="float:left">
                                                                    <?php if ($pro_price != "") {
                                                                    echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                                                }; ?>
                                                                </div>
                                                                <?php  } ?>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  tab section end -->


    <!-- product section -->
    <section class="ratio_square">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title4">
                        <h2 class="title-inner4">trending products</h2>
                        <div class="line"><span></span></div>
                    </div>
                    <div class="product-4 product-m no-arrow">
                    <?php
                            foreach($topproduct as $value){ 
                            $nproduct_id = $value->product_id;
                            $discount=$value->discount;
                            $dis_type=$value->dis_type;
                            $ptotalprice=$value->price;
                            $nslug = $value->slug; 
                            if (isset($discount) && $discount > 0) {
                                if (isset($dis_type) && $dis_type == '%') {
                                    $disamount = ($ptotalprice * $discount) / 100;
                                    $pro_price = $ptotalprice - $disamount;
                                    $prodiscount = $discount . '' . $dis_type . ' ( ' . $disamount . ' tk )';
                                } elseif (isset($dis_type) && $dis_type == 'Tk') {
                                    $pro_price = $ptotalprice - $discount;
                                    $prodiscount = $discount . '' . $dis_type;
                                }  elseif (isset($dis_type) && $dis_type == '$') {
                                    $pro_price = $ptotalprice - $discount;
                                    $prodiscount = $discount . '' . $dis_type;
                                } else {
                                    $pro_price = $ptotalprice;
                                    $prodiscount = '';
                                }
                            } else {
                                $pro_price = $ptotalprice;
                                $prodiscount = '';
                            }
                        ?>	
                        <div class="product-box product-wrap">
                            <div class="img-wrapper">
                                    <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                    <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                    <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												
                                        
                                    <div class="front">
                                    <a href="<?php echo base_url('products/'.$nslug); ?>">
                                    <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                </div>
                                <div class="back">
                                    <a href="<?php echo base_url('products/'.$nslug); ?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                            class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                </div>
                                <div class="cart-box">
                                    <button   onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                            class="ti-shopping-cart"></i></button> 
                                </div>
                            </div>
                            <div class="product-detail text-center">
                                    <a href="<?php echo base_url('products/'.$nslug) ;?>">
                                        <h6><?php echo $value->product_name; ?></h6>
                                    </a> 
                                    <?php if ($prodiscount != "") { ?>
                                        <div class="pro_price" style="float:left">
                                            <?php if ($pro_price != "") {
                                            echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                        }; ?>
                                        </div> 
                                        <div style="color:#FF0000; text-decoration:line-through;">
                                            <?php echo Companydata()->currency ." ".  $ptotalprice; ?>
                                        </div>
                                        <?php 
                                        } else {
                                        ?>
                                        <div class="pro_price" style="float:left">
                                            <?php if ($pro_price != "") {
                                            echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                        }; ?>
                                        </div>
                                        <?php } ?>
                                 
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product section end -->

 
