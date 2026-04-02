<!-- Home slider -->
<section class="p-0 small-slider">
	<div class="slide-1 home-slider">
		<?php foreach($bannerslider->getResult() as $value){  ?>
		<div>
			<div class="home ">
				<img src="<?php echo base_url('uploads/images/banner/'.$value->image);?>" style="width:1920px;height:600px;" alt=""
					class="bg-img blur-up lazyload">
				<div class="container">
					<div class="row">
						<div class="col">
							<div class="slider-contain">
								<div>
                                <h4><?php echo $value->banner_name;?></h4>
									<h1>let's shop</h1>
									<a href="#" class="btn btn-solid">shop now</a>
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


<!-- logo section -->
<section class="section-b-space">
	 
</section>
<!-- logo section end -->


<!-- Banner section -->
<section class="pt-0 banner-6 ratio2_1">
	<div class="container">
		<div class="row partition3">
            <?php foreach($homepagecategory as $value){ ?>
                <div class="col-md-4">
                    <a href="<?php echo base_url('products/gallery/'.$value->caegory_title)?>">
                        <div class="collection-banner p-left">
                            <div class="img-part">
                                <img  style="width:4400px;height:219px;" src="<?php echo base_url('uploads/images/product_category/category/'.$value->image);?>" 
                                    class="img-fluid blur-up lazyload bg-img" alt="">
                            </div>
                            <div class="contain-banner banner-3">
                                <div>
                                <a href="<?php echo base_url('products/gallery/'.$value->caegory_title) ;?>">
										<h2><?php echo $value->cat_name; ?></h2>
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
<!-- banner section End -->


<!-- Product slider -->
<section class="section-b-space j-box pets-box ratio_square">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="title1 title5">
					<h4>special offer</h4>
					<h2 class="title-inner1">top collection</h2>
					<hr role="tournament6">
				</div>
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
									<img src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
										class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>">
								</a>
							</div>
							<div class="cart-info cart-wrap">							 
								<a href="javascript:void(0)" class="swin-btn btn-add-to-card cardadd"  onclick="myFunction(<?php echo $value->product_id; ?>)">
								 <i class="ti-shopping-cart "></i> </a>		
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
<!-- Product slider end -->


<!-- Parallax banner -->
<section class="p-0 pet-parallax">
	<div class="full-banner parallax  text-center p-center">
		<img style="width:1920px  !important;height:600px !important;" src="<?php echo base_url('uploads/images/offer/'.$centeroffer['image']);?>" alt="<?php echo $centeroffer['offer_name'];?>"
			class="bg-img blur-up lazyload">
		<div class="container">
			<div class="row">
				<div class="col">
					<div class="banner-contain">						 
						<p><?php echo $centeroffer['offer_name'];?> </p>
						<a href="<?php echo base_url('');?>" class="btn btn-solid black-btn" tabindex="0">shop now</a>
					</div>
				</div>
			</div>
		</div>
		 
	</div>
</section>
<!-- Parallax banner end -->


<!-- product end -->
<section class="section-b-space j-box pets-box ratio_square">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="title1 title5">
					<h2 class="title-inner1">save and extra</h2>
					<hr role="tournament6">
				</div>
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
								<a href="<?php echo base_url('products/'.$nslug); ?>"><img
										src="<?php echo base_url('uploads/images/product/main_img/'.$value->main_image);?>"
										class="img-fluid blur-up lazyload bg-img" alt="<?php echo $value->product_name; ?>">
								</a>
							</div>
							<div class="cart-info cart-wrap">
								<a href="javascript:void(0)" class="swin-btn btn-add-to-card cardadd"  onclick="myFunction(<?php echo $value->product_id; ?>)"> <i class="fa fa-shopping-cart "></i> </a>													 
													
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
								<?php } ?>
							</h4>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- product end -->

 
