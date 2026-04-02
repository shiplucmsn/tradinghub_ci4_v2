

    <!-- home banner start -->
    <div class="container banner-slider">
        <div class="row">
        <?php foreach($bannerslider->getResult() as $value){  ?>
            <div class="col-md-12">
                <img  src="<?php echo base_url('uploads/images/banner/'.$value->image);?>"
                    class="img-fluid blur-up lazyload height-banner" alt="">
            </div>
            <?php }?>	 
             
             
            </div>
        </div>
    </div>
    <!-- home banner end  -->


    <!-- collection banner -->
    <section class="banner-padding banner-goggles ratio2_1">
        <div class="container">
            <div class="row partition3">
            <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-4">
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-right text-right">
                            <div class="img-part">
                                <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" class="img-fluid blur-up lazyload bg-img"
                                    alt="">
                            </div>
                            <div class="contain-banner banner-3">
                                <div>
                                     <h2><?php echo $value->cat_name; ?></h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php }?>	
            </div>
        </div>
    </section>
    <!-- collection banner end -->


    <!-- slider tab  -->
    <section class="section-b-space ratio_asos">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="theme-tab">
                        <ul class="tabs tab-title2">
                            <li class="current"><a href="tab-1">new arrival</a></li>
                            <li class=""><a href="tab-2">top sell</a></li>
                            <li class=""><a href="tab-3">featured</a></li>
                        </ul>
                        <div class="tab-content-cls no-color-varient">
                            <div id="tab-1" class="tab-content active default">
                                <div class="row no-slider">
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
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
											<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
												alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="cart-detail">
                                                <button data-toggle="modal"    onclick="myFunction(<?php echo $value->product_id; ?>)"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button>  </div>
                                        </div>
                                        <div class="product-info">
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
                            <div id="tab-2" class="tab-content">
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
                                    <div class="product-box product-wrap">
                                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                        <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                        <inpu`t type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                                        <div class="img-wrapper">
                                            <div class="front">
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
											<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
												alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="back">
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
											<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
												alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="cart-detail">
                                                <button data-toggle="modal"    onclick="myFunction(<?php echo $value->product_id; ?>)"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button>  </div>
                                        </div>
                                        <div class="product-info">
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
                            <div id="tab-3" class="tab-content">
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
                                    <div class="product-box product-wrap">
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
                                            <a href="<?php echo base_url('products/'.$nslug)?>">
											<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
												alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="cart-detail">
                                                <button data-toggle="modal"    onclick="myFunction(<?php echo $value->product_id; ?>)"
                                                    title="Add to cart"><i class="ti-shopping-cart"></i></button>  </div>
                                        </div>
                                        <div class="product-info">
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
    <!-- slider tab end -->


  
