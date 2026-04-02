

    <!-- Home slider -->
    <section class="p-0 ">
        <div class="slide-1 home-slider">
            <div>
                <div class="home  p-center  text-center">
                    <div class="slider-contain" id="block" style="width: 100%; "
                        data-vide-bg="<?php echo base_url();?>multikart/assets/video/video.mp4" data-vide-options="position: 0% 50%">
                    </div>
                </div>
            </div>
            <div>
                <div class="home  text-center">
                    <img src="<?php echo base_url();?>multikart/assets/images/home-banner/1.jpg" alt="" class="bg-img blur-up lazyload">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="slider-contain">
                                    <div>
                                        <h4>welcome to fashion</h4>
                                        <h1>men fashion</h1>
                                        <a href="#" class="btn btn-solid">shop now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Home slider end -->


    <!-- banner section start -->
    <section class="banner-padding banner-furniture absolute_banner ratio3_2">
        <div class="container">
            <div class="row partition3">
            <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-4">
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-left text-left">
                            <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" alt=""
                                class="img-fluid blur-up lazyload bg-img">
                            <div class="absolute-contain">
                                <h3><?php echo $value->cat_name; ?></h3>
                                 
                            </div>
                        </div>
                    </a>
                </div>
                <?php }?>	
            </div>
        </div>
    </section>
    <!-- banner section end -->



    <!-- Product tab slider -->
    <div class="title4  section-t-space">
        <h4>special offer</h4>
        <h2 class="title-inner4">top collection</h2>
        <div class="line">
            <span></span>
        </div>
    </div>
    <section class="section-b-space p-t-0 absolute-product ratio_asos">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="theme-tab">
                        <ul class="tabs tab-title">
                            <li class="current">
                                <a href="tab-4">New Products</a>
                            </li>
                            <li class="">
                                <a href="tab-5">Featured Products</a>
                            </li>
                            <li class="">
                                <a href="tab-6">Best Sellers</a>
                            </li>
                        </ul>
                        <div class="tab-content-cls">
                            <div id="tab-4" class="tab-content active default">

                                <div class="no-slider row">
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
                                    <div class="product-box">
                                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                        <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                        <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                        <div class="img-wrapper">
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                            </div>
                                        </div>
                                        <div class="product-detail">
                                             
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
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
                                            </h4>
                                            
                                            <div class="cart-bottom">
                                                <button data-toggle="modal" data-target="#addtocart"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button>
                                                 
                                            </div>
                                        </div>
                                    </div>
                                    <?php }?>                                    
                                </div>
                            </div>
                            <div id="tab-5" class="tab-content">
                                 <div class="no-slider row">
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
                                    <div class="product-box">
                                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                        <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                        <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                        <div class="img-wrapper">
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                            </div>
                                        </div>
                                        <div class="product-detail">
                                             
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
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
                                            </h4>
                                            
                                            <div class="cart-bottom">
                                                <button data-toggle="modal" data-target="#addtocart"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button>
                                                 
                                            </div>
                                        </div>
                                    </div>
                                    <?php }?>                                  
                                </div>
                            </div>
                            <div id="tab-6" class="tab-content">
                                <div class="no-slider row">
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
                                    <div class="product-box">
                                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                        <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                        <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                        <div class="img-wrapper">
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                            </div>
                                        </div>
                                        <div class="product-detail">
                                             
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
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
                                            </h4>
                                            
                                            <div class="cart-bottom">
                                                <button data-toggle="modal" data-target="#addtocart"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button>
                                                 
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
    </section>
    <!-- Product slider end -->


    <!-- full banner section start -->
    <section class="p-0 advertise-section">
        <div class="full-banner parallax text-center p-center">
            <img  style="width:1200px !important;height:630px!important;" src="<?php echo base_url('uploads/images/offer/'.$centeroffer['image']);?>" alt="" class="bg-img blur-up lazyload">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="banner-contain">
                            <h3><?php echo $centeroffer['offer_name'];?></h3>
							<h4>special offer</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- full banner section end -->


    <!-- product section start -->
    <section class="section-b-space box-product">
        <div class="full-box">
            <div class="container">
                <div class="title4">
                    <h2 class="title-inner4">special products</h2>
                    <div class="line">
                        <span></span>
                    </div>
                </div>
                <div class="row">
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
                    <div class="col-xl-3 col-md-6 col-sm-12" style="padding-bottom: 20px;">
                        <div class="theme-card">
                            <div class="offer-slider">
                                <div class="">
                                    
                                    <div class="product-box2 product-box">
                                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                        <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                        <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                        <div class="media img-wrapper">
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload" alt=""></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>"><img
                                                        src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload" alt=""></a>
                                            </div>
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
                                                </h4>
                                                <div class="cart-bottom">
                                                    <button data-toggle="modal" data-target="#addtocart"
                                                        title="Add to cart"><i class="ti-shopping-cart"></i></button>
                                                     
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>
        </div>
    </section>
    <!-- product section end -->

 
