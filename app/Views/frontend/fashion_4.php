

    <!-- Home slider -->
    <section class="p-0">
        <div class="slide-1 home-slider">
         <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-center">
                    <img   style="width:100% !important; height:690px !important" src="<?php echo base_url('uploads/images/banner/'.$value->image);?>"  alt="" class="bg-img blur-up lazyload">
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


    <!-- box layout start -->
    <div class="container box-layout bg-image">


        <!-- Product slider -->
        <section class="section-b-space ratio_asos">
            <div class="container">
                <div class="title1">
                    <h4>special offer</h4>
                    <h2 class="title-inner1">top collection</h2>
                </div>
                
                <div class="row">
                    <div class="col">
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
                            <div class="product-box">
                                <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
								<input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
								<input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                <div class="img-wrapper">
                                <div class="front"> 
										<a href="<?php echo base_url('products/'.$nslug)?>">
											<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
												alt="<?php echo $value->product_name; ?>"></a>
									</div>
									<div class="back">
										<a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
												class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
									</div>
                                    <div class="cart-info cart-wrap">
                                        <button data-toggle="modal"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                                class="ti-shopping-cart"></i></button>  </div>
                                </div>
                                <div class="product-detail">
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
                            <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Product slider end -->


        <!-- Parallax banner -->
        <section class="p-0">
            <div class="full-banner parallax p-left text-center">
                <img  style="width:1920px !important;height:1080px!important;" src="<?php echo base_url('uploads/images/offer/'.$centeroffer['image']);?>"  alt="" class="bg-img blur-up lazyload">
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
        <!-- Parallax banner end -->


        <!-- Tab product -->
        <div class="title1 section-t-space">
            <h4>exclusive products</h4>
            <h2 class="title-inner1">special products</h2>
        </div>
        <section class="section-b-space p-t-0 ratio_asos">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="theme-tab">
                            <ul class="tabs tab-title">
                                <li class="current"><a href="tab-4">New Products</a></li>
                                <li class=""><a href="tab-5">Featured Products</a></li>
                                <li class=""><a href="tab-6">Best Sellers</a></li>
                            </ul>
                            <div class="tab-content-cls">
                                <div id="tab-4" class="tab-content active default">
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
                                        <div class="product-box">
                                            <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                            <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                            <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                            <div class="img-wrapper">
                                            <div class="front"> 
                                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                                        <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
                                                            alt="<?php echo $value->product_name; ?>"></a>
                                                </div>
                                                <div class="back">
                                                    <a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                            class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                                </div>
                                                <div class="cart-info cart-wrap">
                                                    <button data-toggle="modal"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                                            class="ti-shopping-cart"></i></button>  </div>
                                            </div>
                                            <div class="product-detail">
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
                                        <?php }?>
                                    </div>
                                </div>
                                <div id="tab-5" class="tab-content">
                                    <div class="product-4 product-m no-arrow">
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
                                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                                        <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
                                                            alt="<?php echo $value->product_name; ?>"></a>
                                                </div>
                                                <div class="back">
                                                    <a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                            class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                                </div>
                                                <div class="cart-info cart-wrap">
                                                    <button data-toggle="modal"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                                            class="ti-shopping-cart"></i></button>  </div>
                                            </div>
                                            <div class="product-detail">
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
                                        <?php }?>
                                    </div>
                                </div>
                                <div id="tab-6" class="tab-content">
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
                                        <div class="product-box">
                                            <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                            <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                            <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                            <div class="img-wrapper">
                                            <div class="front"> 
                                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                                        <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
                                                            alt="<?php echo $value->product_name; ?>"></a>
                                                </div>
                                                <div class="back">
                                                    <a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                            class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                                </div>
                                                <div class="cart-info cart-wrap">
                                                    <button data-toggle="modal"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                                            class="ti-shopping-cart"></i></button>  </div>
                                            </div>
                                            <div class="product-detail">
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
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Tab product end -->


    </div>
    <!-- box layout end -->

