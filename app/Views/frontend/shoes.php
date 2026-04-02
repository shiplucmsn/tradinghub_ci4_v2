

    <!-- Home slider -->
    <section class="p-0">
        <div class="slide-1 home-slider">
        <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-center">
                    <img  style="width:100% !important; height:718px !important" src="<?php echo base_url('uploads/images/banner/'.$value->image);?>" alt="" class="bg-img blur-up lazyload">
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


    <!-- category -->
    <div class="container">
        <section class="section-b-space border-section border-top-0">
            <div class="row">
                <div class="col">
                    <div class="slide-6 no-arrow">
                      <?php foreach($homepagecategory as $value){ ?>
                        <div class="category-block">
                            <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                                <div class="category-image">
                                <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" alt=""></div>
                            </a>
                            <div class="category-details">
                                <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                                    <h5><?php echo $value->cat_name; ?></h5>
                                </a>
                            </div>
                        </div>
                      
						<?php }?>	
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- category end -->


    <!-- about section-->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="title3">
                        <h4>about us</h4>
                        <h2 class="title-inner3">welcome to multi store</h2>
                        <div class="line"></div>
                    </div>
                    <div class="about-text">
                         <p><?php echo Companydata()->about; ?> </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about section end -->


    <!-- collection banner -->
    <section class="section-b-space p-t-0 ratio_40">
        <div class="container">
            <div class="row partition2">
                 <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-6">
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-right text-center">
                            <div class="img-part">
                                <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" class="img-fluid blur-up lazyload bg-img"
                                    alt="">
                            </div>
                            <div class="contain-banner">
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


    <!-- product-box 1 -->
    <section class="section-b-space p-t-0 ratio_asos">
        <div class="container">
            <div class="title3">
                <h4>our collection</h4>
                <h2 class="title-inner3">special products</h2>
                <div class="line"></div>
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

                            <div class="img-block">
                                 <div class="front"> 
										<a href="<?php echo base_url('products/'.$nslug)?>">
											<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
												alt="<?php echo $value->product_name; ?>"></a>
									</div>
									<div class="back">
										<a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
												class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
									</div>
                                <div class="cart-info">
                                    <button tabindex="0"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart">
                                        <i class="ti-shopping-cart"></i>
                                    </button>
                                   
                                </div>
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
    <!-- product-box 1 end -->


    <!-- category 2 -->
    <section class="p-0 ratio2_1">
        <div class="container-fluid">
            <div class="row category-border">
                <?php foreach($homepagecategory as $value){ ?>
                <div class="col-sm-4 border-padding">
                    <div class="category-banner">
                        <div>
                            <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" class="img-fluid blur-up lazyload bg-img" alt="">
                        </div>
                        <div class="category-box">
                            <a href="<?php echo base_url('products/gallery/'.$value->caegory_title) ;?>">
                                <h2><?php echo $value->cat_name; ?></h2>
                            </a>
                        </div>
                    </div>
                </div>
                <?php }?>	
            </div>
        </div>
    </section>
    <!-- category 2 end -->
  

    <!-- slider tab  -->
    <section class="section-b-space ratio_asos">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="theme-tab">
                        <ul class="tabs tab-title2">
                            <li class="current"><a href="tab-1">fast moving products</a></li>
                            <li class=""><a href="tab-2">special deal</a></li>
                            <li class=""><a href="tab-3">trends of week</a></li>
                        </ul>
                        <div class="tab-content-cls">
                            <div id="tab-1" class="tab-content active default">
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

                                        <div class="img-block">
                                            <div class="front"> 
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
                                                        alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="cart-info">
                                                <button tabindex="0"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart">
                                                    <i class="ti-shopping-cart"></i>
                                                </button>
                                                 
                                            </div>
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
                            <div id="tab-2" class="tab-content">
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

                                        <div class="img-block">
                                            <div class="front"> 
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
                                                        alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="cart-info">
                                                <button tabindex="0"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart">
                                                    <i class="ti-shopping-cart"></i>
                                                </button>
                                                 
                                            </div>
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
                            <div id="tab-3" class="tab-content">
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

                                        <div class="img-block">
                                            <div class="front"> 
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img"
                                                        alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug) ;?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <div class="cart-info">
                                                <button tabindex="0"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart">
                                                    <i class="ti-shopping-cart"></i>
                                                </button>
                                                 
                                            </div>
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
    <!-- slider tab end -->
   
