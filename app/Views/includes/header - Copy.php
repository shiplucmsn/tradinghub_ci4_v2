<?php
$db = \Config\Database::connect(); include("tophead.php"); ?>
<body>
<!-- loader start --> 
<div class="loader_skeleton">
	<div class="top-header">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="header-contact">
						<ul>
							<li>Welcome to Our store <?php echo Companydata()->company_name; ?></li>
							<li><i class="fa fa-phone" aria-hidden="true"></i>Call Us:
								<?php echo Companydata()->contact;?> </li>
						</ul>
					</div>
				</div>
				<div class="col-lg-6 text-right">
					<ul class="header-contact">
						<?php  if (session()->get('userAccessId')) : ?>
						<li><a style="color:#999999" href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
								<i class="fa fa-user" aria-hidden="true"></i>
								<?php echo session()->get('customername');?></a></li>
						<li><a href="<?php echo base_url('login/logout'); ?>" style="color:#999999"
								data-lng="es">Logout</a></li>
						<?php else : ?>
						<li><a style="color:#999999" href="<?php echo base_url('login')?>" data-lng="en"> <i
									class="fa fa-user" aria-hidden="true"></i> Login</a></li>
						<li><a href="<?php echo base_url('registration'); ?>" style="color:#999999" data-lng="es">Create
								a Account</a></li>
						<?php endif; ?>

					</ul>
				</div>
			</div>
		</div>
	</div>
	<header>
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div class="main-menu">
						<div class="menu-left">
							<div class="navbar">
								<a href="javascript:void(0)">
									<div class="bar-style"><i class="fa fa-bars sidebar-bar" aria-hidden="true"></i>
									</div>
								</a>
							</div>
							<div class="brand-logo">
								<a href="<?php echo base_url()?>">
									<img src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>"
										class="img-fluid blur-up lazyload" style="height:60px;width:120px;"
										alt="<?php echo Companydata()->company_name; ?>"></a>
							</div>
						</div>
						<div class="menu-right pull-right">
							<div>
								<nav>
									<div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
									<ul class="sm pixelstrap sm-horizontal">
										<li>
											<div class="mobile-back text-right">Back<i class="fa fa-angle-right pl-2"
													aria-hidden="true"></i></div>
										</li>
										<li>
											<a href="<?php echo base_url('/');?>">Home</a>
										</li>
										<li>
											<a href="#">shop</a>
										</li>

									</ul>
								</nav>
							</div>
							<div>
								<div class="icon-nav d-none d-sm-block">
									<ul>
										<li class="onhover-div mobile-search">
											<div>
												<img src="<?php echo base_url();?>multikart/assets/images/icon/search.png" onclick="openSearch()" class="img-fluid blur-up lazyload" alt="">
													<i class="ti-search" onclick="openSearch()"></i>
											</div>
										</li>

										<li class="onhover-div mobile-cart">
											<div>
												<img src="<?php echo base_url();?>multikart/assets/images/icon/shopping-cart.png" class="img-fluid blur-up lazyload" alt=""> 
													<i 	class="ti-shopping-cart"></i>
											</div>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<div class="home-slider">
		<div class="home"></div>
	</div>

</div>
<!-- loader end -->


<!-- header start -->
<header>
	<div class="mobile-fix-option"></div>
	<div class="top-header">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="header-contact">
						<ul>
							<li>Welcome to Our store <?php echo Companydata()->company_name; ?></li>
							<li><i class="fa fa-phone" aria-hidden="true"></i>Call Us:
								<?php echo Companydata()->contact;?></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-6 text-right">
					<ul class="header-contact">
						<?php  if (session()->get('userAccessId')) : ?>
						<li><a style="color:#999999" href="<?php echo base_url('Customer/profile/'); ?>" data-lng="en">
								<i class="fa fa-user" aria-hidden="true"></i>
								<?php echo session()->get('customername');?></a></li>
						<li><a href="<?php echo base_url('login/logout'); ?>" style="color:#999999"
								data-lng="es">Logout</a></li>
						<?php else : ?>
						<li><a style="color:#999999" href="<?php echo base_url('login')?>" data-lng="en"> <i
									class="fa fa-user" aria-hidden="true"></i> Login</a></li>
						<li><a href="<?php echo base_url('registration'); ?>" style="color:#999999" data-lng="es">Create
								a Account</a></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<?php
		//get category
		$query_cat = $db->query("select * from category where status=1 order by cat_name asc ");	 
	?>
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="main-menu">
					<div class="menu-left">
						<div class="navbar">
							<a href="javascript:void(0)" onclick="openNav()">
								<div class="bar-style"><i class="fa fa-bars sidebar-bar" aria-hidden="true"></i>
								</div>
							</a>
							<div id="mySidenav" class="sidenav">
								<a href="javascript:void(0)" class="sidebar-overlay" onclick="closeNav()"></a>
								<nav>
									<div onclick="closeNav()">
										<div class="sidebar-back text-left"><i class="fa fa-angle-left pr-2" aria-hidden="true"></i> Back</div>
									</div>
									<ul id="sub-menu" class="sm pixelstrap sm-vertical">
										<?php
											foreach ($query_cat->getResult() as $row_cat) { 
											$cid =  $row_cat->cid; 
											$cat_id = $row_cat->caegory_title;
											$cat_name = $row_cat->cat_name; 
											$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
											$countdata = count($sub_cat->getResult());
											if ($countdata > 0) {
										?>
										<li><a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
											<ul>
												<?php foreach ($sub_cat->getResult() as $key => $value) { ?>
												<li><a
														href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>"><?php echo $value->sub_cat_name; ?></a>
												</li>
												<?php }?>
											</ul>

										</li>
										<?php } else{ ?>
										<li><a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
										</li>
										<?php } }?>
									</ul>
								</nav>
							</div>
						</div>
						<div class="brand-logo">
							<a href="<?php echo base_url()?>"><img style="height:60px;width:120px;" src="<?php echo base_url('uploads/images/company/'.Companydata()->logo);?>"
									class="img-fluid blur-up lazyload" alt=""></a>
						</div>
					</div>
					<div class="menu-right pull-right">
						<div>
							<nav id="main-nav">
								<div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
								<ul id="main-menu" class="sm pixelstrap sm-horizontal">
									<li>
										<div class="mobile-back text-right">Back<i class="fa fa-angle-right pl-2"
												aria-hidden="true"></i></div>
									</li>
									<li>
										<a href="<?php echo base_url('/');?>">Home</a>

									</li>
									<li>
										<a href="#">shop</a>
										<ul>
											<?php
												foreach ($query_cat->getResult() as $row_cat) { 
												$cid =  $row_cat->cid; 
												$cat_id = $row_cat->caegory_title;
												$cat_name = $row_cat->cat_name; 

												$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
												// echo "<pre>";
												// print_r($sub_cat->getResult());
												$countdata = count($sub_cat->getResult());
												if ($countdata > 0) {
											?>
											<li>
												<a
													href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
												<ul>
													<?php foreach ($sub_cat->getResult() as $key => $value) { ?>
													<li><a
															href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>"><?php echo $value->sub_cat_name; ?></a>
													</li>
													<?php }?>
												</ul>
											</li>
											<?php } else{ ?>
											<li><a
													href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
											</li>
											<?php } }?>
										</ul>
									</li>

								</ul>
							</nav>
						</div>
						<div>
							<div class="icon-nav">
								<ul>
									<li class="onhover-div mobile-search">
										<div>
											<img src="<?php echo base_url();?>multikart/assets/images/icon/search.png" onclick="openSearch()" class="img-fluid blur-up lazyload" alt=""> 
												<i class="ti-search" onclick="openSearch()"></i>
										</div>
										<div id="search-overlay" class="search-overlay">
											<div> <span class="closebtn" onclick="closeSearch()" title="Close Overlay">×</span>
												<div class="overlay-content">
													<div class="container">
														<div class="row">
															<div class="col-xl-12">
																<form action="<?php echo base_url('index/search_data');?>" method="post" accept-charset="utf-8">
					 
																	<div class="form-group">
																		<input type="text" name="keyword"  class="form-control" id="keyword" placeholder="Search a Product">
																	</div>
																	<button type="submit" class="btn btn-solid"><img src="<?php echo base_url();?>multikart/assets/images/icon/search.png"> </button>
																</form>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</li>

									<?php ?>
									<li class="onhover-div mobile-cart">
										<?php if ($cart = cart_contents()) {
											foreach ($cart as $item) :
												$totalItem = count($cart);											 
											endforeach;
										?>
										
										<div>
											<img src="<?php echo base_url();?>multikart/assets/images/icon/shopping-cart.png"
												class="img-fluid blur-up lazyload" alt="">
											<i class="ti-shopping-cart"></i> 
											<span class="cart-count" id="cartNumber"> <?php echo $totalItem; ?></span>
										</div>
										 
										<ul class="show-div shopping-cart">
											<?php 
												$grand_total = 0;
												$i = 1; 
												$totalGstValue = 0;
												foreach ($cart as $item) :
												echo form_hidden('cart[' . $item['id'] . '][id]', $item['id']);
												echo form_hidden('cart[' . $item['id'] . '][rowid]', $item['rowid']);
												echo form_hidden('cart[' . $item['id'] . '][name]', $item['name']);
												echo form_hidden('cart[' . $item['id'] . '][price]', $item['price']);
												echo form_hidden('cart[' . $item['id'] . '][qty]', $item['qty']); 

												$pro_id = $item['id'];
												$result = $db->query("select * from product where product_id='$pro_id'");
												$resPro = $result->getResult();
												foreach ($resPro as $pro);

												$product_id = $pro->product_id;
												$main_image = $pro->main_image;
												$pro_price = $item['price'];

												$salegst = $pro->salegst;
												$gstorvatname= commonsetting()->gstorvatname;
											  	$gstorvatvalue=commonsetting()->gstorvatvalue;
												
												if($salegst == 0){
													$totalGstValue +=($item['subtotal']*$gstorvatvalue)/100; 
												}else{
													$totalGstValue += 0;
												} 
												$grand_total = $grand_total + $item['subtotal'];


											?>
											<li id="tableRowData">
												<div class="media">
													<a href="#">
														<img alt="" class="mr-3" style="height:80px;width:50px"
															src="<?php echo base_url('uploads/images/product/main_img/'.$main_image);?>">
													</a>
													<div class="media-body">
														<a href="#">
															<h4><?php echo $item['name']; ?></h4>
														</a>
														<h4><span><?php echo $item['qty']; ?> x
																<?php echo commonsetting()->currency . $pro_price; ?>
															</span></h4>
													</div>
												</div>
												<div class="close-circle">
													<a href="#" onclick="window.location.href='<?php echo base_url('cart/remove/' . $item['rowid']); ?>'">
														<i class="fa fa-times" aria-hidden="true"></i></a>
												</div>
											</li>
											<?php endforeach; ?>

											<li>
												<div class="total">
													<h5><?php echo $gstorvatname;?> :
														<span><?php   echo commonsetting()->currency . $totalGstValue; ?></span>
													</h5>
												</div>
											</li>
											<li>
												<div class="total">
													<h5>subtotal :
														<span id="subTotaShow"><?php   echo commonsetting()->currency . ($grand_total+ $totalGstValue); ?></span>
													</h5>
												</div>
											</li>

											<li>
												<div class="buttons">
													<a href="<?php echo base_url('cart/shopping_cart'); ?>" class="view-cart btn btn-solid" style="padding: 13px 13px;">view cart</a>
													<?php 
														$customerid = session()->get('userAccessId');
														if($customerid){								
													?>
													<a class="checkout btn btn-solid" style="padding: 13px 13px;" href="<?php echo base_url('cart/checkout'); ?>">check out</a>
													<?php }else{?>
													<a class="checkout btn btn-solid" style="padding: 13px 13px;" data-toggle="modal" data-target="#orderplacemodal">check out</a>
													<?php }?>
												</div>
											</li>
										</ul>
										<?php }else{ $totalItem = 0; ?>
											<div>
												<img src="<?php echo base_url();?>multikart/assets/images/icon/shopping-cart.png"
													class="img-fluid blur-up lazyload" alt="">
												<i class="ti-shopping-cart"></i> 
												<span class="cart-count" id="cartNumber"> <?php echo $totalItem; ?></span>
											</div>
											<ul class="show-div shopping-cart">
											<?php 
												$grand_total = 0;
												$i = 1; 
												$totalGstValue = 0;
												foreach ($cart as $item) :
												echo form_hidden('cart[' . $item['id'] . '][id]', $item['id']);
												echo form_hidden('cart[' . $item['id'] . '][rowid]', $item['rowid']);
												echo form_hidden('cart[' . $item['id'] . '][name]', $item['name']);
												echo form_hidden('cart[' . $item['id'] . '][price]', $item['price']);
												echo form_hidden('cart[' . $item['id'] . '][qty]', $item['qty']); 

												$pro_id = $item['id'];
												$result = $db->query("select * from product where product_id='$pro_id'");
												$resPro = $result->getResult();
												foreach ($resPro as $pro);

												$product_id = $pro->product_id;
												$main_image = $pro->main_image;
												$pro_price = $item['price'];

												$salegst = $pro->salegst;
												$gstorvatname= commonsetting()->gstorvatname;
											  	$gstorvatvalue=commonsetting()->gstorvatvalue;
												
												if($salegst == 0){
													$totalGstValue +=($item['subtotal']*$gstorvatvalue)/100; 
												}else{
													$totalGstValue += 0;
												} 
												$grand_total = $grand_total + $item['subtotal'];


											?>
											<li>
												<div class="media">
													<a href="#">
														<img alt="" class="mr-3" style="height:80px;width:50px"
															src="<?php echo base_url('uploads/images/product/main_img/'.$main_image);?>">
													</a>
													<div class="media-body">
														<a href="#">
															<h4><?php echo $item['name']; ?></h4>
														</a>
														<h4><span><?php echo $item['qty']; ?> x
																<?php echo commonsetting()->currency . $pro_price; ?>
															</span></h4>
													</div>
												</div>
												<div class="close-circle">
													<a href="#" onclick="window.location.href='<?php echo base_url('cart/remove/' . $item['rowid']); ?>'">
														<i class="fa fa-times" aria-hidden="true"></i></a>
												</div>
											</li>
											<?php endforeach; ?>

											 
											<li>
												<div class="total">
													<h5>subtotal :
														<span id="subTotaShow"><?php   echo commonsetting()->currency . ($grand_total+ $totalGstValue); ?></span>
													</h5>
												</div>
											</li>

											<li>
												<div class="buttons">
													<a href="<?php echo base_url('cart/shopping_cart'); ?>" class="view-cart btn btn-solid" style="padding: 13px 13px;">view cart</a>
													<?php 
														$customerid = session()->get('userAccessId');
														if($customerid){								
													?>
													<a class="checkout btn btn-solid" style="padding: 13px 13px;" href="<?php echo base_url('cart/checkout'); ?>">check out</a>
													<?php }else{?>
													<a class="checkout btn btn-solid" style="padding: 13px 13px;" data-toggle="modal" data-target="#orderplacemodal">check out</a>
													<?php }?>
												</div>
											</li>
										</ul>
										<?php 	} ?>
									</li>

								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
<!-- header end -->

<!-- The Modal orderplacemodal -->
<div class="modal" id="orderplacemodal">
	<div class="modal-dialog">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<div class="col-md-6">
					<h4 class="modal-title">Log In</h4>
				</div>
				<div class="col-md-6"><a href="<?php echo base_url('registration'); ?>" style="color: #999999;" class="pull-right">Create an Account?</a></div>

				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<!-- Modal body -->
			<div class="modal-body">
				<div class="theme-card">
					<form class="theme-form" action="<?php echo base_url('cart/cartlogin'); ?>" method="post"
						accept-charset="utf-8">
						<div class="form-group">
							<label for="email">Email</label>
							<input type="text" name="email" class="form-control" id="email" placeholder="Email"
								required>
						</div>
						<div class="form-group">
							<label for="review">Password</label>
							<input type="password" name="password" class="form-control" id="review"
								placeholder="Enter your password" required="">
						</div>
						<button class="btn btn-solid" name="userlogin">Login</button>
						<a class="btn btn-solid pull-right" href="<?php echo base_url('cart/checkout'); ?>" class="pull-right">Guest</a>
					</form>

				</div>
			</div>

		</div>
	</div>
</div>

<style>
.cart-count{
	font-size: 11px;
    font-weight: 700;
    padding: 2px 2px;
    z-index: 10000;
    color: #fff;
    position: absolute;
    right: 3px;
    top: 35px;
    background: #245702;
    line-height: 10px;
    border-radius: 10px;
}
.search-overlay{
	height:100px;
}
 
.search-overlay > div .overlay-content button {   background-color: #418017; }
.search-overlay > div .overlay-content input {  padding: 17px 0; }
</style>
