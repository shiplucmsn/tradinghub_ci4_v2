<section class="section-b-space p-t-0 ratio_asos">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="theme-tab"> 
					<div class="tab-content-cls">
						<div id="tab-4" class="tab-content active default">
							<div class="no-slider row">	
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
								<div class="product-box">
									<?php echo form_open(base_url('cart/add')); ?>
									<input type="hidden" value="<?php echo $nproduct_id; ?>" name="id" />
									<input type="hidden" value="<?php echo $value->product_name; ?>" name="name" />
									<input type="hidden" value="<?php echo $pro_price; ?>" name="price" />												
										<div class="img-wrapper">
											<div class="lable-block"><span class="lable3">new</span> <span
													class="lable4">on sale</span></div>
											<div class="front">
												<a href="<?php echo base_url('products/'.$nslug); ?>"><img
														src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
														class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
											</div>
											<div class="back">
												<a href="<?php echo base_url('products/'.$nslug); ?>"><img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
														class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>"></a>
											</div>
											<div class="cart-info cart-wrap">
												<button type="submit" data-toggle="modal" data-target="#addtocart" title="Add to cart">
													<i class="ti-shopping-cart"></i>
												</button>														 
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
									</form> 
								</div>  						 
								<?php } ?>
								
							</div>
						</div>
						
					</div> 
				</div>
			</div>
		</div>
	</div>
</section>
 
