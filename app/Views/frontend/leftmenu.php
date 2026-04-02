

    <div class="left-sidebar_space">

        <!-- Home slider -->
        <section class="p-0 ">
            <div class="slide-1 home-slider">
                  <?php foreach($bannerslider->getResult() as $value){  ?>
                <div>
                    <div class="home text-center">
                        <img  style="width:1920px !important; height:1280px !important" src="<?php echo base_url('uploads/images/banner/'.$value->image);?>"  alt="" class="bg-img blur-up lazyload">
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


        <!-- section start -->
        <section class="portfolio-section portfolio-padding metro-section port-col">
            <div class="container">
                <div class="isotopeContainer row">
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
                    <div class="col-lg-3 col-sm-6 isotopeSelector">
                              <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
                            <input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
                            <input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												

                        <div class="product-box">
                            <div class="img-wrapper">
                                <div class="front">
                                    <a href="<?php echo base_url('products/'.$nslug)?>">
                                    <img style="height:300px" src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                            class="img-fluid blur-up lazyload" alt=""></a>
                                </div>
                                <div class="cart-info cart-wrap">
                                    <button data-toggle="modal"   onclick="myFunction(<?php echo $value->product_id; ?>)" title="Add to cart"><i
                                            class="ti-shopping-cart"></i></button> 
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
                            </div>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>
        </section>
        <!-- Section ends -->

  
