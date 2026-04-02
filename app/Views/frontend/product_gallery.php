  <!-- section start -->
    <section class="section-b-space ratio_asos">
        <div class="collection-wrapper">
            <div class="container">
                <div class="row">
                    <div class="collection-content col">
                        <div class="page-main-content">
                            
                            <div class="collection-product-wrapper">
                                <div class="product-top-filter">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="product-filter-content">
                                                <div class="search-count">
                                                    <h5>Showing Products 1-24 of 10 Result</h5>
                                                </div>
                                                <div class="collection-view">
                                                    <ul>
                                                        <li><i class="fa fa-th grid-layout-view"></i></li>
                                                        <li><i class="fa fa-list-ul list-layout-view"></i></li>
                                                    </ul>
                                                </div>
                                                <div class="collection-grid-view">
                                                    <ul>
                                                        <li><img src="<?php echo base_url();?>multikart/assets/images/icon/2.png" alt="" class="product-2-layout-view"></li>
                                                        <li><img src="<?php echo base_url();?>multikart/assets/images/icon/3.png" alt="" class="product-3-layout-view"></li>
                                                        <li><img src="<?php echo base_url();?>multikart/assets/images/icon/4.png" alt="" class="product-4-layout-view"></li>
                                                        <li><img src="<?php echo base_url();?>multikart/assets/images/icon/6.png" alt="" class="product-6-layout-view"></li>
                                                    </ul>
                                                </div>
                                                <div class="product-page-per-view">
                                                    <select>
                                                        <option value="High to low">24 Products Par Page</option>
                                                        <option value="Low to High">50 Products Par Page</option>
                                                        <option value="Low to High">100 Products Par Page</option>
                                                    </select>
                                                </div>
                                                <div class="product-page-filter">
                                                    <select>
                                                        <option value="High to low">Sorting items</option>
                                                        <option value="Low to High">50 Products</option>
                                                        <option value="Low to High">100 Products</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-wrapper-grid">
                                    <div class="row margin-res">
										
                                        <?php
											foreach($productgallery->getResult() as $value){ 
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
                                        <div class="col-lg-4 col-6 col-grid-box">
                                            <input type="hidden"  id="id_<?php echo $value->product_id; ?>" value="<?php echo $nproduct_id; ?>" name="id" />
											<input type="hidden"  id="name_<?php echo $value->product_id; ?>" value="<?php echo $value->product_name; ?>" name="name" />
											<input type="hidden"  id="price_<?php echo $value->product_id; ?>" value="<?php echo $pro_price; ?>" name="price" />												
												
                                            <div class="product-box">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="<?php echo base_url('products/'.$nslug); ?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                                    </div>
                                                    <div class="back">
                                                        <a href="<?php echo base_url('products/'.$nslug); ?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>" class="img-fluid blur-up lazyload bg-img" alt=""></a>
                                                    </div>
                                                    <div class="cart-info cart-wrap">
                                                         <a href="javascript:void(0)" class="swin-btn btn-add-to-card cardadd"  onclick="myFunction(<?php echo $value->product_id; ?>)"> <i class="fa ti-shopping-cart"></i> </a>													 
																										 
													</div>
                                                </div>
                                                <div class="product-detail">
												 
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
                                              

                                        </div>
										<?php }?>
                                       
                                    </div>
                                </div>

                                <?php echo $pagination; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- section End -->
 
 
