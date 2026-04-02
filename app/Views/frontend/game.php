

    <!-- Home slider -->
    <section class="p-0 effect-cls ">
        <div class="slide-1 home-slider">
        <?php foreach($bannerslider->getResult() as $value){  ?>
            <div>
                <div class="home text-center p-center">
                    <img  src="<?php echo base_url('uploads/images/banner/'.$value->image);?>" style="width:1920px !important;height:1080px !important;"  alt="" class="bg-img blur-up lazyload">
                </div>
            </div>
            <?php }?>	
        </div>
    </section>
    <!-- Home slider end -->


    <!-- category section -->
    <section class="pb-0  banner-text-white ratio_45">
        <div class="container">
            <div class="row partition2">
             <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-6">
                
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-left text-left">
                            <div class="img-part">
                                <img style="width:705px !important;height:250px !important;"  src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" class="img-fluid bg-img blur-up lazyload"
                                    alt="">
                            </div>
                            <div class="contain-banner">
                                <div>
                                    <h4><?php echo $value->cat_name; ?></h4>
                                     
                                </div>
                            </div>
                        </div>
                    </a>
                   
                </div>
                <?php }?>
                 
            </div>
        </div>
    </section>
    <!-- category section end -->


    <!-- Product tab slider -->
    <div class="title1  section-t-space">
        <h4>special offer</h4>
        <h2 class="title-inner1">top collection</h2>
    </div>
    <section class="game-product ratio_asos pt-0">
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
                                <div class=" no-slider five-product row">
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
                                                        class="img-fluid bg-img blur-up lazyload" alt=""></a>
                                            </div>
                                    
                                                <a href="javascript:void(0)" class="add-button"  onclick="myFunction(<?php echo $value->product_id; ?>)"> add to
                                                cart  </a>													  
									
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
                                <div class=" no-slider five-product row">
                                <?php
                                        foreach($featuredwproduct as $value){
                                            // echo "<pre>";
                                            // print_r($value);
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
                                                <a href="<?php echo base_url('products/'.$nslug) ;?>"><img
                                                src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid bg-img blur-up lazyload" alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <a href="javascript:void(0)" class="add-button"  onclick="myFunction(<?php echo $value->product_id; ?>)"> add to
                                                cart  </a>	
                                        </div>
                                        <div class="product-detail">
                                            
                                            <a href="<?php echo base_url('products/'.$nslug) ;?>">
                                                <h6><?php echo $value->product_name; ?></h6>
                                            </a>
                                            <h4><?php if ($prodiscount != "") { ?>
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
                                <div class=" no-slider five-product row">
                                     <?php
                                        foreach($top_sale_product->getResult() as $value){ 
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
                                                <a href="<?php echo base_url('products/'.$nslug) ;?>"><img
                                                src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                                        class="img-fluid bg-img blur-up lazyload" alt="<?php echo $value->product_name; ?>"></a>
                                            </div>
                                            <a href="javascript:void(0)" class="add-button"  onclick="myFunction(<?php echo $value->product_id; ?>)"> add to
                                                cart  </a>	
                                        </div>
                                        <div class="product-detail">
                                            
                                            <a href="<?php echo base_url('products/'.$nslug) ;?>">
                                                <h6><?php echo $value->product_name; ?></h6>
                                            </a>
                                            <h4><?php if ($prodiscount != "") { ?>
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
    <!-- Product slider end -->


    <!-- timer banner start -->
    <section class="game-banner">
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
    <!-- timer banner end-->


    <!-- product slider -->
    <section class="section-b-space">
        <div class="container">
            <div class="row multiple-slider">
                <div class="col-lg-4 col-sm-6">
                    <div class="theme-card">
                        <h5 class="title-border">new products</h5>
                        <div class="offer-slider slide-1">
                         	
                            <div>
                                <?php
                                    foreach($topproductextra as $value){ 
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
                                <div class="media">
                                    <a href="<?php echo base_url('products/'.$nslug); ?>"><img style="width:150px!important" class="img-fluid blur-up lazyload" 
                                    src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"  alt="<?php echo $value->product_name; ?>"></a>
                                    <div class="media-body align-self-center">
                                         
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
                <div class="col-lg-4 col-sm-6">
                    <div class="theme-card">
                        <h5 class="title-border">feature product</h5>
                        <div class="offer-slider slide-1">
                            <div>
                                    <?php
                                        foreach($featuredwproductextra as $value){
                                            // echo "<pre>";
                                            // print_r($value);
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
                                 <div class="media">
                                    <a href="<?php echo base_url('products/'.$nslug); ?>"><img style="width:150px!important" class="img-fluid blur-up lazyload" 
                                    src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"  alt="<?php echo $value->product_name; ?>"></a>
                                    <div class="media-body align-self-center">
                                         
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
                                <?php }?>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="theme-card">
                        <h5 class="title-border">best seller</h5>
                        <div class="offer-slider slide-1">
                            <div>
                                <?php
                                    foreach($top_sale_productextra->getResult() as $value){ 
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
                                 <div class="media">
                                    <a href="<?php echo base_url('products/'.$nslug); ?>"><img style="width:150px!important" class="img-fluid blur-up lazyload" 
                                    src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"  alt="<?php echo $value->product_name; ?>"></a>
                                    <div class="media-body align-self-center">
                                         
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
                                <?php }?>
                            </div>
                             
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    <!-- product slider end -->


    <!-- Parallax section start -->
    <section class="p-0 game-parallax effect-cls ">
        <div class="full-banner parallax text-center p-center text-center">
             
            <img style="width:1920px !important;height:1200px!important;" src="<?php echo base_url('uploads/images/offer/'.$centeroffer['image']);?>" alt="<?php echo $centeroffer['offer_name'];?>" class="bg-img blur-up lazyload">
			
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
    <!-- Parallax section end -->
    

	<!-- service layout -->
	<div class="container">
		<section class="service border-section small-section">
			<div class="row">
				<div class="col-md-6 service-block">
					<div class="media">
						<svg xmlns=" " viewBox="0 -117 679.99892 679">
							<path
								d="m12.347656 378.382812h37.390625c4.371094 37.714844 36.316407 66.164063 74.277344 66.164063 37.96875 0 69.90625-28.449219 74.28125-66.164063h241.789063c4.382812 37.714844 36.316406 66.164063 74.277343 66.164063 37.96875 0 69.902344-28.449219 74.285157-66.164063h78.890624c6.882813 0 12.460938-5.578124 12.460938-12.460937v-352.957031c0-6.882813-5.578125-12.464844-12.460938-12.464844h-432.476562c-6.875 0-12.457031 5.582031-12.457031 12.464844v69.914062h-105.570313c-4.074218.011719-7.890625 2.007813-10.21875 5.363282l-68.171875 97.582031-26.667969 37.390625-9.722656 13.835937c-1.457031 2.082031-2.2421872 4.558594-2.24999975 7.101563v121.398437c-.09765625 3.34375 1.15624975 6.589844 3.47656275 9.003907 2.320312 2.417968 5.519531 3.796874 8.867187 3.828124zm111.417969 37.386719c-27.527344 0-49.851563-22.320312-49.851563-49.847656 0-27.535156 22.324219-49.855469 49.851563-49.855469 27.535156 0 49.855469 22.320313 49.855469 49.855469 0 27.632813-22.21875 50.132813-49.855469 50.472656zm390.347656 0c-27.53125 0-49.855469-22.320312-49.855469-49.847656 0-27.535156 22.324219-49.855469 49.855469-49.855469 27.539063 0 49.855469 22.320313 49.855469 49.855469.003906 27.632813-22.21875 50.132813-49.855469 50.472656zm140.710938-390.34375v223.34375h-338.375c-6.882813 0-12.464844 5.578125-12.464844 12.460938 0 6.882812 5.582031 12.464843 12.464844 12.464843h338.375v79.761719h-66.421875c-4.382813-37.710937-36.320313-66.15625-74.289063-66.15625-37.960937 0-69.898437 28.445313-74.277343 66.15625h-192.308594v-271.324219h89.980468c6.882813 0 12.464844-5.582031 12.464844-12.464843 0-6.882813-5.582031-12.464844-12.464844-12.464844h-89.980468v-31.777344zm-531.304688 82.382813h99.703125v245.648437h-24.925781c-4.375-37.710937-36.3125-66.15625-74.28125-66.15625-37.960937 0-69.90625 28.445313-74.277344 66.15625h-24.929687v-105.316406l3.738281-5.359375h152.054687c6.882813 0 12.460938-5.574219 12.460938-12.457031v-92.226563c0-6.882812-5.578125-12.464844-12.460938-12.464844h-69.796874zm-30.160156 43h74.777344v67.296875h-122.265625zm0 0"
								fill="#ff4c3b" /> </svg>
						<div class="media-body">
							<h4>free shipping</h4>
							<p>free shipping nation wide</p>
						</div>
					</div>
				</div>
		 
				<div class="col-md-6 service-block">
					<div class="media">
						<svg xmlns=" " viewBox="0 -14 512.00001 512">
							<path
								d="m136.964844 308.234375c4.78125-2.757813 6.417968-8.878906 3.660156-13.660156-2.761719-4.777344-8.878906-6.417969-13.660156-3.660157-4.78125 2.761719-6.421875 8.882813-3.660156 13.660157 2.757812 4.78125 8.878906 6.421875 13.660156 3.660156zm0 0"
								fill="#ff4c3b" />
							<path
								d="m95.984375 377.253906 50.359375 87.230469c10.867188 18.84375 35.3125 25.820313 54.644531 14.644531 19.128907-11.054687 25.703125-35.496094 14.636719-54.640625l-30-51.96875 25.980469-15c4.78125-2.765625 6.421875-8.878906 3.660156-13.660156l-13.003906-22.523437c1.550781-.300782 11.746093-2.300782 191.539062-37.570313 22.226563-1.207031 35.542969-25.515625 24.316407-44.949219l-33.234376-57.5625 21.238282-32.167968c2.085937-3.164063 2.210937-7.230469.316406-10.511719l-20-34.640625c-1.894531-3.28125-5.492188-5.203125-9.261719-4.980469l-38.472656 2.308594-36.894531-63.90625c-5.34375-9.257813-14.917969-14.863281-25.605469-14.996094-.128906-.003906-.253906-.003906-.382813-.003906-10.328124 0-19.703124 5.140625-25.257812 13.832031l-130.632812 166.414062-84.925782 49.03125c-33.402344 19.277344-44.972656 62.128907-25.621094 95.621094 17.679688 30.625 54.953126 42.671875 86.601563 30zm102.324219 57.238282c5.523437 9.554687 2.253906 21.78125-7.328125 27.316406-9.613281 5.558594-21.855469 2.144531-27.316407-7.320313l-50-86.613281 34.640626-20c57.867187 100.242188 49.074218 85.011719 50.003906 86.617188zm-22.683594-79.296876-10-17.320312 17.320312-10 10 17.320312zm196.582031-235.910156 13.820313 23.9375-12.324219 18.664063-23.820313-41.261719zm-104.917969-72.132812c2.683594-4.390625 6.941407-4.84375 8.667969-4.796875 1.707031.019531 5.960938.550781 8.527344 4.996093l116.3125 201.464844c3.789063 6.558594-.816406 14.804688-8.414063 14.992188-1.363281.03125-1.992187.277344-5.484374.929687l-123.035157-213.105469c2.582031-3.320312 2.914063-3.640624 3.425781-4.480468zm-16.734374 21.433594 115.597656 200.222656-174.460938 34.21875-53.046875-91.878906zm-223.851563 268.667968c-4.390625-7.597656-6.710937-16.222656-6.710937-24.949218 0-17.835938 9.585937-34.445313 25.011718-43.351563l77.941406-45 50 86.601563-77.941406 45.003906c-23.878906 13.78125-54.515625 5.570312-68.300781-18.304688zm0 0"
								fill="#ff4c3b" />
							<path
								d="m105.984375 314.574219c-2.761719-4.78125-8.878906-6.421875-13.660156-3.660157l-17.320313 10c-4.773437 2.757813-10.902344 1.113282-13.660156-3.660156-2.761719-4.78125-8.878906-6.421875-13.660156-3.660156s-6.421875 8.878906-3.660156 13.660156c8.230468 14.257813 26.589843 19.285156 40.980468 10.980469l17.320313-10c4.78125-2.761719 6.421875-8.875 3.660156-13.660156zm0 0"
								fill="#ff4c3b" />
							<path
								d="m497.136719 43.746094-55.722657 31.007812c-4.824218 2.6875-6.5625 8.777344-3.875 13.601563 2.679688 4.820312 8.765626 6.566406 13.601563 3.875l55.71875-31.007813c4.828125-2.6875 6.5625-8.777344 3.875-13.601562-2.683594-4.828125-8.773437-6.5625-13.597656-3.875zm0 0"
								fill="#ff4c3b" />
							<path
								d="m491.292969 147.316406-38.636719-10.351562c-5.335938-1.429688-10.820312 1.734375-12.25 7.070312-1.429688 5.335938 1.738281 10.816406 7.074219 12.246094l38.640625 10.351562c5.367187 1.441407 10.824218-1.773437 12.246094-7.070312 1.429687-5.335938-1.738282-10.820312-7.074219-12.246094zm0 0"
								fill="#ff4c3b" />
							<path
								d="m394.199219 7.414062-10.363281 38.640626c-1.429688 5.335937 1.734374 10.816406 7.070312 12.25 5.332031 1.425781 10.816406-1.730469 12.25-7.070313l10.359375-38.640625c1.429687-5.335938-1.734375-10.820312-7.070313-12.25-5.332031-1.429688-10.816406 1.734375-12.246093 7.070312zm0 0"
								fill="#ff4c3b" /> </svg>
						<div class="media-body">
							<h4>keep festival offer</h4>
						 
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<!-- service layout  end --> 
 
 <br>
