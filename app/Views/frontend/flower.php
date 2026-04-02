

    <!-- Home flower/insta -->
    <section class="p-0">
        <div class="slide-1 home-slider">
            <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-center">
                    <img src="<?php echo base_url('uploads/images/banner/'.$value->image);?>" alt="" class="bg-img">
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="slider-contain">
                                    <div>
                                         <h1><?php echo $value->banner_name;?></h1>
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
    <!-- Home flower/insta end -->


    <!-- collection banner -->
    <section class="banner-padding pb-0">
        <div class="container">
            <div class="row partition2">
             <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-4">
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-left text-center">
                            <div class="img-part">
                                <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" class="img-fluid blur-up lazyload"
                                    alt="">
                            </div>
                        </div>
                    </a>
                </div>
                <?php }?>		
            </div>
        </div>
    </section>
    <!-- collection banner end -->


    <!-- product-box slider -->
    <section class="section-b-space">
        <div class="full-box">
            <div class="container">
                <div class="title4">
                    <h2 class="title-inner4">best selling products</h2>
                    <div class="line"><span></span></div>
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
                    <div class="col-md-4 center-slider">
                        <div>
                            <div class="offer-slider">
                                <div>
                                    <div class="product-box product-wrap">
                                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                        <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                        <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                        <div class="img-wrapper">
                                            <div class="front text-center">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload" alt=""></a>
                                            </div>
                                            <div class="cart-box">
                                                <button data-toggle="modal" onclick="myFunction(<?php echo $value->product_id; ?>)"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button> </div>
                                        </div>
                                        <div class="product-detail text-center">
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
    <!-- product-box slider end -->


    <!--  tab section  -->
    <div class="bg-block">
        <section class="p-0">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="title4">
                            <h2 class="title-inner4">trending products</h2>
                            <div class="line"><span></span></div>
                        </div>
                        <div class="theme-tab">
                            <ul class="tabs tab-title">
                                <li class="current"><a href="tab-7">Top</a></li>
                                <li class=""><a href="tab-8">Feature</a></li>
                                <li class=""><a href="tab-9">various</a></li>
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
                                                    <img style="height:100px; width:100px"  class="img-fluid blur-up lazyload"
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
                                                            </h4>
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
                                                    <img style="height:100px; width:100px"  class="img-fluid blur-up lazyload"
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
                                                            </h4>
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
                                                    <img style="height:100px; width:100px"  class="img-fluid blur-up lazyload"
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
                                                            </h4>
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
        </section>
    </div>
    <!--  tab section end -->


    <!-- product section -->
    <section class="section-b-space ratio_square">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="title4">
                        <h2 class="title-inner4">trending items</h2>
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
                                <div class="front">
                                    <a href="<?php echo base_url('products/'.$nslug) ;?>"><img
                                            src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                            class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                </div>
                                <div class="back">
                                    <a href="<?php echo base_url('products/'.$nslug) ;?>"><img
                                            src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                            class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                </div>
                                <div class="cart-box">
                                    <button data-toggle="modal"   onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                            class="ti-shopping-cart"></i></button></div>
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
                                    <?php  } ?>
                            </div>
                        </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product section end -->

 
