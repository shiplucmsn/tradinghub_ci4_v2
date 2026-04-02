<?php
$db = \Config\Database::connect(); include("tophead.php"); ?>
<style>
 	 .qty_plus {
			width: 25%;
			padding: 4px;
			cursor: pointer;
			font-size: 13px;
			float: left;
			text-align: center;
			background: #008000a6;
			color: white;
			border-radius: 0px 10px 10px 0px;
		}
  	.qty_minus {
			width: 25%;
			padding: 4px;
			cursor: pointer;
			font-size: 13px;
			float: left;
			background: #ff000091;
			color: white;
			text-align: center;
			border-radius: 10px 0px 0px 10px;
	}
 	.qty_cont_c {
		width: 50%;
		height: auto;
		padding: 1px;
		cursor: pointer;
		font-size: 16px;
		float: left;
		background: none;
		border: 1px solid #dacece75;
		text-align: center;
	}
	.cartitmsize{
		width: 100%;
		clear: both;
		border: 1px solid #d8c9c9;
		height: 95px;
	}
	.itemsize{
		height:50px !important;
		width:50px !important;
		
	}
	.itemsize_1{
		width:20% !important; 
		float:left;
		padding:5px 0px	;
	}

	#cartdatashow{
		height: 387px;
		overflow-y: auto;
		overflow-x: hidden;
	}

	.fa {
		display: inline-block !important;
		font: normal normal normal 14px/1 FontAwesome;
		font-size: inherit;
		text-rendering: auto;
		-webkit-font-smoothing: antialiased;
		-moz-osx-font-smoothing: grayscale;
	}

</style>
<body>
	
<?php if ($cart = cart_contents()) {
		$grand_total1 = 0;
		foreach ($cart as $item) :
			$totalItem = count($cart);
			$grand_total1 = $grand_total1 + $item['subtotal'];
		endforeach;
		$grandTotalPrice1 = $grand_total1;
				
		}else{
			$totalItem = 0;
		}
	 
	?>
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
                                                <div><img src="<?php echo base_url();?>multikart/assets/images/icon/cart.png"
                                                        class="img-fluid blur-up lazyload" alt=""> <i
                                                        class="ti-shopping-cart"></i></div>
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

								  <li class="onhover-div mobile-cart">
									<div>
										<img src="<?php echo base_url();?>multikart/assets/images/icon/cart.png" class="img-fluid blur-up lazyload" alt=""> <i class="ti-shopping-cart"></i>
									</div>
									<ul class="show-div shopping-cart" style="min-width: 400px;">
										<table id="myTable">
											<tbody id="cartdatashow">
												<?php
													$grand_total = 0;
													$i = 1;
													//print_r($cart);
													foreach ($cart as $item){
													echo form_hidden('cart[' . $item['id'] . '][id]', $item['id']);
													echo form_hidden('cart[' . $item['id'] . '][rowid]', $item['rowid']);
													echo form_hidden('cart[' . $item['id'] . '][name]', $item['name']);
													echo form_hidden('cart[' . $item['id'] . '][price]', $item['price']);
													echo form_hidden('cart[' . $item['id'] . '][qty]', $item['qty']);
													echo form_hidden('cart[' . $item['id'] . '][color]', $item['options']['color']);
													echo form_hidden('cart[' . $item['id'] . '][size]', $item['options']['size']);
													$pro_id = $item['id'];
													$result = $db->query("select * from product where product_id='$pro_id'");
													$resPro = $result->getResult();
													foreach ($resPro as $pro);
													$product_id = $pro->product_id;
													$main_image = $pro->main_image;
													$proName = $pro->product_name;
													$pro_price = $item['price'];

													$grand_total = $grand_total + $item['subtotal'];

												?>
												<tr>
													<td>
														<div class="cartitmsize">
															<input type="hidden" value="<?php echo $item['rowid']; ?>" id="rowid<?php echo $product_id; ?>">
															<input type="hidden" value="<?php echo $pro_price; ?>" id="price<?php echo $product_id; ?>">
															<input type="hidden" value="<?php echo $item['qty']; ?>" id="proQuantity<?php echo $product_id; ?>">

															<div class="col-md-12" style="width:100%;">
																<div class="col-md-2 itemsize_1">
																	<img class="itemsize"  src="<?php echo base_url() ?>uploads/images/product/main_img/<?php echo $main_image; ?>" alt="">
																</div>
																<div class="col-md-8 text-center" style="width:70% !important; float:left;">
																	<a href="#" style="color:#000;" > <?php echo $proName; ?></a>
																</div>
																<div class="col-md-2" style="width:10% !important; float:left;">
																	<a href="#" style="color:#000;" 	id="<?php echo $item['rowid']; ?>" onclick="myFunctionDel('<?php echo $item['rowid']; ?>',<?php echo $item['qty']; ?>,<?php echo $pro_price; ?>)">
																	<i class="fa fa-times" aria-hidden="true"></i> </a>
																</div>	
															</div>
															<div class="col-md-12" style="width:100%;">
																<div class="col-md-2" style="width:20% !important; float:left;"></div>
																<div class="col-md-6" style="width:50% !important; float:left;">
																	<div class="cart_quantity">
																		<div class="qty_area_c">													
																			<a onclick="updateProductQtyDec(<?php echo $product_id; ?>)"  href="javascript:void()" class="qty_minus"> <i class="fa fa-minus"></i></a>
																			<input type="number" value="<?php echo $item['qty']; ?>" name="qty"  id="qtyIn<?php echo $product_id; ?>" class="qty_cont_c" maxlength="5" size="1" />											 												
																			<a onclick="updateProductQty(<?php echo $product_id; ?>)" href="javascript:void()" class="qty_plus" ><i class="fa fa-plus"></i></a>
																		</div>
																	</div>
																</div>
																<div class="col-md-4" style="width:30% !important; float:left;">
																	<a href="#" style="color:#000;" id="sprice_<?php echo $product_id; ?>"><?php echo commonsetting()->currency; ?>  <?php echo $pro_price; ?></a>
																</div>	
															</div>			
														</div>
													</td>
												</tr>
												<?php }?>			
											</tbody>
										</table>		
										<li>
											<div class="total">
												<h5>subtotal : <?php echo commonsetting()->currency ?>  <span id="subTotaShows"><?php echo $grand_total; ?></span></h5>
											</div>
										</li>
										<li>
											<div class="buttons"><a href="<?php echo base_url('cart/shopping_cart'); ?>" class="view-cart">view
													cart</a> <a href="<?php echo base_url('cart/checkout'); ?>" class="checkout">checkout</a></div>
										</li>
									</ul>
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
