  

    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="page-title">
                        <h2>product</h2>
                    </div>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php
$db = \Config\Database::connect(); echo base_url('/');?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">product</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb End -->


    <!-- section start -->
    <section> 
        
        
        <div class="collection-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-1 col-sm-2 col-xs-12">
                        <div class="row">
                            <div class="col-12 p-0">
                                <div class="slider-right-nav">

                                    <div><img src="<?php echo base_url('uploads/images/product/main_img/'.$productdetails->main_image);?>" alt="<?php echo $productdetails->product_name ?>"
                                            class="img-fluid blur-up lazyload"></div>
                                    <?php  if($productdetails->photo1){   ?>
                                    <div><img src="<?php echo base_url('uploads/images/product/photo1/'.$productdetails->photo1);?>" alt="<?php echo $productdetails->product_name ?>"
                                            class="img-fluid blur-up lazyload"></div>
                                     <?php } ?>
                                    <?php  if($productdetails->photo1){   ?>
                                    <div><img src="<?php echo base_url('uploads/images/product/photo2/'.$productdetails->photo2);?>" alt="<?php echo $productdetails->product_name ?>"
                                            class="img-fluid blur-up lazyload"></div>
                                     <?php } ?>
                                    <?php  if($productdetails->photo1){   ?>
                                    <div><img src="<?php echo base_url('uploads/images/product/photo3/'.$productdetails->photo3);?>" alt="<?php echo $productdetails->product_name ?>"
                                            class="img-fluid blur-up lazyload"></div>
                                    <?php } ?>      
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-sm-10 col-xs-12 order-up">
                        <div class="product-right-slick">
                            <div><img  src="<?php echo base_url('uploads/images/product/main_img/'.$productdetails->main_image);?>" alt="<?php echo $productdetails->product_name ?>"
                                    class="img-fluid blur-up lazyload image_zoom_cls-0"></div>
                            <?php  if($productdetails->photo1){   ?>
                            <div><img src="<?php echo base_url('uploads/images/product/photo1/'.$productdetails->photo1);?>" alt="<?php echo $productdetails->product_name ?>"
                                    class="img-fluid blur-up lazyload image_zoom_cls-1"></div>
                            <?php } ?>
                            <?php  if($productdetails->photo1){   ?>
                            <div><img src="<?php echo base_url('uploads/images/product/photo2/'.$productdetails->photo2);?>" alt="<?php echo $productdetails->product_name ?>"
                                    class="img-fluid blur-up lazyload image_zoom_cls-2"></div>
                            <?php } ?>
                            <?php  if($productdetails->photo1){   ?>
                            <div><img src="<?php echo base_url('uploads/images/product/photo3/'.$productdetails->photo3);?>" alt="<?php echo $productdetails->product_name ?>"
                                    class="img-fluid blur-up lazyload image_zoom_cls-3"></div>
                            <?php } ?>
                        </div>
                    </div>
                    <?php   
                        $nproduct_id =$productdetails->product_id;
                        $discount=$productdetails->discount;
                        $dis_type=$productdetails->dis_type;
                        $ptotalprice=$productdetails->price; 
                        $nslug = $productdetails->slug; 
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
                        //    product size
                        $size= $productdetails->size;
                        $prosize = $db->query("select * from size where FIND_IN_SET(size_id, '$size')");
                     
                    ?>
                    <input type="hidden" value="<?php echo $nproduct_id; ?>" name="id" />
                    <input type="hidden" value="<?php echo $productdetails->product_name; ?>" name="name" />
                    <input type="hidden" value="<?php echo $pro_price; ?>" name="price" />	
                    <input type="hidden" name="size" id="getSize" />
                    <input type="hidden" value="1" name="productdetails" />

                    <div class="col-lg-6 rtl-text">
                        <div class="product-right">
                            <h2><?php echo $productdetails->product_name ?></h2> 
                            <h4> 
                                <?php if ($prodiscount != "") { ?>
                                    <div class="pro_price" style="float:left">
                                        <?php if ($pro_price != "") {
                                        echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                    }; ?>
                                    </div> 
                                    <div style="color:#FF0000; text-decoration:line-through;">
                                        <?php echo " ".Companydata()->currency ." ".  $ptotalprice; ?> off
                                    </div>
                                    <?php 
                                    } else {
                                    ?>
                                    <div class="pro_price" style="float:left">
                                        <?php if ($pro_price != "") {
                                        echo Companydata()->currency ."  ".  number_format($pro_price, 2, '.', ',');
                                    }; ?>
                                    </div>
                                    <?php   }  ?>
                            </h4>
                            <script> 
                                function getSizeValue(thisvalue, id) {
                                    $('.thissizeclass').css('opacity', '1');
                                    $('#getSize').val(thisvalue);
                                    $("#thissize" + id).css('opacity', '0.2');

                                }   
                            </script>

                            <div class="product-description border-product">
                                <?php if($productdetails->measurement_type ===3){?>
                                <h6 class="product-title size-text">select size <span> </h6>
                                     <!-- size -->
                                    <?php  if ($size != "") { ?>                              
                                    <div class="size-box">
                                        <ul>
                                            <?php 
                                                $j = 0; 
                                                foreach ($prosize->getResultArray() as $proSz) :
                                                $j++;
                                            ?>
                                            <li class="">
                                                <a href="#"  onclick="getSizeValue('<?php echo $proSz['size']; ?>','<?php echo $j; ?>')"  class="thissizeclass" id="thissize<?php echo $j; ?>" ><?php echo $proSz['size']; ?></a>
                                            </li> 
                                            <?php endforeach; ?>
                                            
                                        </ul>
                                    </div>
                                   <?php   } }?>
                                <?php if ($cart = cart_contents()) {
                                    $grand_total1 = 0;
                                    $qty = 1;
                                    foreach ($cart as $item) :
                                        $id = $item['id'];
                                        if($productdetails->product_id == $id){
                                            $qty = $item['qty'];
                                        }
                                        
                                        $totalItem = count($cart);
                                        $grand_total1 = $grand_total1 + $item['subtotal'];
                                    endforeach;
                                    $grandTotalPrice1 = $grand_total1;
                                        
                                }else{
                                    $totalItem = 0;
                                    $qty = 1;
                                }
                                //    print "<pre>";
                                // 	print_r($cart);
                                ?>
                                <h6 class="product-title">quantity</h6>
                                <div class="qty-box">
                                    <div class="input-group">
                                        <span class="input-group-prepend"> 
                                            <button type="button"  onclick="updateProductQtyDec(<?php echo $productdetails->product_id; ?>)"  class="btn quantity-left-minus" data-type="minus" data-field="">  <i class="ti-angle-left"></i></button> 
                                        </span>
                                        <input type="text" id="detailQty<?php echo $productdetails->product_id; ?>" value="<?php echo $qty; ?>" name="productQuantity" class="form-control input-number" value="1">
                                        <span class="input-group-prepend">
                                            <button type="button" class="btn quantity-right-plus"  onclick="updateProductQty(<?php echo $productdetails->product_id; ?>)"   data-type="plus" data-field="">
                                            <i class="ti-angle-right"></i></button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="product-buttons">
                                <!-- <a href="#" data-toggle="modal" data-target="#addtocart" class="btn btn-solid">add to cart</a>  -->
                           
                                <a href="javascript:void(0)" class="btn btn-solid" onclick="myFunction(<?php echo $productdetails->product_id; ?>)">
                                 <span>Add To Cart</span></a>
                                 <input type="hidden" id="id_<?php echo $productdetails->product_id; ?>" value="<?php echo $productdetails->product_id; ?>" name="id">
                                 <input type="hidden" id="name_<?php echo $productdetails->product_id; ?>" value="<?php echo $productdetails->product_name; ?>" name="name">
                                 <input type="hidden" id="price_<?php echo $productdetails->product_id; ?>" value="<?php echo $pro_price; ?>" name="price">
                            </div>
                            <div class="border-product">
                                <h6 class="product-title">product details</h6>
                                <p><?php  echo $productdetails->details; ?></p>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
         
    </section>
    <!-- Section ends -->


    <!-- product-tab starts -->
    <section class="tab-product m-0">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-lg-12">
                    <ul class="nav nav-tabs nav-material" id="top-tab" role="tablist">
                        <li class="nav-item"><a class="nav-link active" id="top-home-tab" data-toggle="tab"
                                href="#top-home" role="tab" aria-selected="true">Description</a>
                            <div class="material-border"></div>
                        </li>
                         
                        <li class="nav-item"><a class="nav-link" id="contact-top-tab" data-toggle="tab"
                                href="#top-contact" role="tab" aria-selected="false">Video</a>
                            <div class="material-border"></div>
                        </li>
                        <li class="nav-item"><a class="nav-link" id="review-top-tab" data-toggle="tab"
                                href="#top-review" role="tab" aria-selected="false">Write Review</a>
                            <div class="material-border"></div>
                        </li>
                    </ul>
                    <div class="tab-content nav-material" id="top-tabContent">
                        <div class="tab-pane fade show active" id="top-home" role="tabpanel"
                            aria-labelledby="top-home-tab">
                            <p><?php  echo $productdetails->details; ?></p>
                        </div>
                        
                        <div class="tab-pane fade" id="top-contact" role="tabpanel" aria-labelledby="contact-top-tab">
                              <div class="mt-4 text-center">
                                <iframe width="560" height="315" src=" <?php if($productdetails->product_video) {echo $productdetails->product_video;}else{ echo "https://www.youtube.com/embed/BUWzX78Ye_8";} ?> "
                                    allow="autoplay; encrypted-media" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="top-review" role="tabpanel" aria-labelledby="review-top-tab">
                            <form class="theme-form">
                                <div class="form-row">
                                    <div class="col-md-12">
                                        <div class="media">
                                            <label>Rating</label>
                                            <div class="media-body ml-3">
                                                <div class="rating three-star"><i class="fa fa-star"></i> <i
                                                        class="fa fa-star"></i> <i class="fa fa-star"></i> <i
                                                        class="fa fa-star"></i> <i class="fa fa-star"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control" id="name" placeholder="Enter Your name"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email">Email</label>
                                        <input type="text" class="form-control" id="email" placeholder="Email" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="review">Review Title</label>
                                        <input type="text" class="form-control" id="review"
                                            placeholder="Enter your Review Subjects" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="review">Review Title</label>
                                        <textarea class="form-control" placeholder="Wrire Your Testimonial Here"
                                            id="exampleFormControlTextarea1" rows="6"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <button class="btn btn-solid" type="submit">Submit YOur Review</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product-tab ends -->


    <!-- product section start -->
    <section class="section-b-space ratio_asos">
        <div class="container">
            <div class="row">
                <div class="col-12 product-related">
                    <h2>related products</h2>
                </div>
            </div>
            <div class="row search-product">
                <?php 
                    foreach($relatedproducts as $value){   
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

                
                    <div class="col-xl-2 col-md-4 col-sm-6"> <div class="product-box">
                        <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
						<input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
						<input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												
                        <div class="img-wrapper">
                            <div class="front">
                                <a href="<?php echo base_url('products/'.$nslug); ?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="back">
                                <a href="<?php echo base_url('products/'.$nslug); ?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="cart-info cart-wrap">
                                <a href="javascript:void(0)" class="swin-btn btn-add-to-card cardadd"  onclick="myFunction(<?php echo $value->product_id; ?>)">
								 <i class="ti-shopping-cart "></i> </a>	 
                             </div>
                        </div>
                        <div class="product-detail">                     
                            <a href="<?php echo base_url('products/'.$nslug); ?>">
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
                                <?php  	} ?>
                            </h4>                             
                        </div>
                        
                    </div> 
                </div>
                <?php }?>
            </div>
        </div>
    </section>
    <!-- product section end -->
 

	<!-- theme setting -->
	<div id="setting_box" class="setting-box">
		<a href="javascript:void(0)" class="overlay" onclick="closeSetting()"></a>
		<div class="setting_box_body">
			
			<div class="setting-body">
			 
				<div class="setting-contant">
					<ul class="color-box">
						<li>
							<input id="ColorPicker1" type="color" value="#ff4c3b" name="Background">
							<span>theme deafult color</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!-- theme setting -->

    <!-- tap to top start -->
    <div class="tap-top">
        <div><i class="fa fa-angle-double-up"></i></div>
    </div>
    <!-- tap to top end -->

 
