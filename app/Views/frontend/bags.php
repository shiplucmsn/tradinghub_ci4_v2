<?php
$db = \Config\Database::connect(); 

      
$db->select("*");
$db->from("category");
$db->limit(6);
$db->order_by('cid',"DESC");
$query = $db->get();
$catresult = $query->getResult();
?>

    <!-- Home Slider -->
    <section class="p-0">
        <div class="slide-1 home-slider">
        <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-center p-center">
                    <img style="width:100% !important; height:718px !important" src="<?php echo base_url('uploads/images/banner/'.$value->image);?>"  alt="" class="bg-img blur-up lazyload">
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


    <!-- slider tab  -->
    <section class="section-b-space ratio_square bag-product">
        <div class="container">
            <div class="title2">
                <h4>new collection</h4>
                <h2 class="title-inner2">trending products</h2>
            </div>
            <div class="row">
                <div class="col">
                    <div class="theme-tab">
                        <ul class="tabs tab-title">
                            <li class="current"><a href="tab-1">new arrival</a></li>
                            <li class=""><a href="tab-2">Feature</a></li>
                            <li class=""><a href="tab-3">Top sell</a></li>
                           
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
                                    <div class="product-box product-wrap">
                                        <div class="img-wrapper">
                                              <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                              <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                               <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												
                                     
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img alt="" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img">
                                                </a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img alt="" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img">
                                                </a>
                                            </div>
                                            <div class="cart-detail">
                                              
                                                <a href="#" data-toggle="modal"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Quick View">
                                                    <i class="ti-search" aria-hidden="true"></i>
                                                </a>
                                               
                                            </div>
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
                                            
                                            <div class="add-btn">
                                                <a href="javascript:void(0)" onclick="openCart()" class="btn btn-outline">
                                                    <i class="ti-shopping-cart"></i> add to cart
                                                </a>
                                            </div>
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
                                    <div class="product-box product-wrap">
                                        <div class="img-wrapper">
                                                <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                            <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                            <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												
                                     
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img alt="" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img">
                                                </a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img alt="" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img">
                                                </a>
                                            </div>
                                            <div class="cart-detail">
                                              
                                                <a href="#" data-toggle="modal"  onclick="myFunction(<?php echo $value->product_id; ?>)" title="Quick View">
                                                    <i class="ti-search" aria-hidden="true"></i>
                                                </a>
                                               
                                            </div>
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
                                            
                                            <div class="add-btn">
                                                <a href="javascript:void(0)" onclick="openCart()" class="btn btn-outline">
                                                    <i class="ti-shopping-cart"></i> add to cart
                                                </a>
                                            </div>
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
                                    <div class="product-box product-wrap">
                                        <div class="img-wrapper">
                                             <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                                            <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                                            <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												
                                     
                                            <div class="front">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img alt="" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img">
                                                </a>
                                            </div>
                                            <div class="back">
                                                <a href="<?php echo base_url('products/'.$nslug)?>">
                                                    <img alt="" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img">
                                                </a>
                                            </div>
                                            <div class="cart-detail">
                                              
                                                <a href="#" data-toggle="modal"   onclick="myFunction(<?php echo $value->product_id; ?>)" title="Quick View">
                                                    <i class="ti-search" aria-hidden="true"></i>
                                                </a>
                                               
                                            </div>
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
                                            
                                            <div class="add-btn">
                                                <a href="javascript:void(0)" onclick="openCart()" class="btn btn-outline">
                                                    <i class="ti-shopping-cart"></i> add to cart
                                                </a>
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
    <!-- slider tab end -->


    <!-- category  -->
    <div class="container category-button">
        <section class="section-b-space border-section border-bottom-0">
            <div class="row partition1">
             <?php foreach ($catresult as $row_cat) { ?>
                <div class="col"><a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"
                 class="btn btn-outline btn-block"><?php echo $row_cat->cat_name ?></a></div>
                <?php } ?>
            </div>
        </section>
    </div>
    <!-- category end -->


    <!-- parallax banner -->
    <section class="p-0">
        <div class="full-banner banner-layout-3 parallax text-center p-center">
            <img style="width:1920px !important;height:1080px!important;" src="<?php echo base_url('uploads/images/offer/'.$centeroffer['image']);?>" alt="" class="bg-img blur-up lazyload">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="banner-contain">
                          <h3><?php echo $centeroffer['offer_name'];?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- parallax banner end -->
  
