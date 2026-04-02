
    <!-- Home slider -->
    <section class="p-0">
        <div class="slide-1 home-slider">
        <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-center p-right">
                    <img style="width:100% !important; height:718px !important" src="<?php echo base_url('uploads/images/banner/'.$value->image);?>" alt="" class="bg-img blur-up lazyload">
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
    <!-- Home slider end -->


    <!-- collection banner -->
    <section class="banner-padding absolute-banner pb-0 ratio2_1">
        <div class="container absolute-bg">
            <div class="row partition2">
                <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-6">
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-right text-center">
                            <div>
                                <img src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" class="img-fluid blur-up lazyload bg-img" alt="">
                            </div>
                            <div class="contain-banner">
                                <div>
                                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title) ;?>">
                                            <h6><?php echo $value->cat_name; ?></h6>
                                    </a> 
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


    <!-- Paragraph-->
    <div class="title1 section-t-space">
        <h4>special offer</h4>
        <h2 class="title-inner1">top collection</h2>
    </div>
   
    <!-- Paragraph end -->


    <!-- Product slider -->
    <section class="section-b-space p-t-0 ratio_asos">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="product-5 product-m no-arrow">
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
                                        <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                            class="img-fluid blur-up lazyload bg-img" alt="">
                                    </a>
                                </div>
                                <div class="back">
                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                        <img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                            class="img-fluid blur-up lazyload bg-img" alt="">
                                    </a>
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
        <div class="full-banner parallax text-center p-left">
            <img  style="width:1920px !important;height:591px!important;" src="<?php echo base_url('uploads/images/offer/'.$centeroffer['image']);?>" alt="" class="bg-img blur-up lazyload">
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
 

