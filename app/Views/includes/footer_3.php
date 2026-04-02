 
   
	<?php
$db = \Config\Database::connect(); if ($cart = cart_contents()) {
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
   <!-- footer -->
    <footer class="bg-img-gym overlay-cls effect-cls footer-effect">
        
        <div class="dark-layout">
            <div class="container">
                <section class="section-b-space border-b">
                    <div class="row footer-theme2">
                        <div class="col-lg-6">
                            <div class="footer-title footer-mobile-title">
                                <h4>about</h4>
                            </div>
                            <div class="footer-contant">
                            <div class="footer-logo">
							 <img  style="height:60px;"	src="<?php  echo base_url('uploads/images/company/'.Companydata()->logo);?>" alt="<?php echo Companydata()->company_name; ?>"></div>
 							<p><?php echo Companydata()->about; ?> </p>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="footer-title">
                                <h4>store information</h4>
                            </div>
                            <div class="footer-contant">
                                <ul class="contact-details">
                                  <li><i class="fa fa-map-marker"></i><?php echo Companydata()->address; ?>
 									</li>
 									<li><i class="fa fa-phone"></i>Call Us: <?php echo Companydata()->contact; ?></li>
 									<li><i class="fa fa-envelope-o"></i>Email Us: <a href="#"><?php echo Companydata()->email; ?></a></li>
 									 
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <div class="dark-layout">
            <div class="container">
                <section class="small-section">
                    <div class="row footer-theme2">
                        <div class="col p-set">
                            <div class="footer-link">
                                <div class="footer-title">
                                    <h4>category</h4>
                                </div>
                                <div class="footer-contant">
                                    <ul>
                                        <?php
                                            foreach (querycatdata() as $row_cat) { 
                                            $cid =  $row_cat->cid; 
                                            $cat_id = $row_cat->caegory_title;
                                            $cat_name = $row_cat->cat_name; 

                                            
                                        ?>
                                    <li><a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $cat_name ?></a>
                                    <?php } ?> 
                                    </ul>
                                </div>
                            </div>
                             
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <div class="sub-footer darker-subfooter">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="footer-end">
                        <p><i class="fa fa-copyright" aria-hidden="true"></i> All Data Reserve in <a href="http://ecommrs.com/">ecommrs.com</a></p>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 col-sm-12">
                        <div class="payment-card-bottom">
                            <ul>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/visa.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/mastercard.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/paypal.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/american-express.png" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/discover.png" alt=""></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- end footer -->


    <!--modal popup start-->
    <div class="modal fade bd-example-modal-lg theme-modal" id="exampleModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body modal1">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="modal-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="offer-content">
                                        <img src="<?php echo base_url();?>multikart/assets/images/Offer-banner.png" class="img-fluid blur-up lazyload"
                                            alt="">
                                        <h2>newsletter</h2>
                                        <form>
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="exampleFormControlInput2"
                                                    placeholder="Enter your email">
                                                <button type="submit" class="btn btn-solid ">subscribe</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--modal popup end-->


    <!-- Quick-view modal popup start-->
    <div class="modal fade bd-example-modal-lg theme-modal" id="quick-view" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content quick-view-modal">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="row">
                        <div class="col-lg-6  col-xs-12">
                            <div class="quick-view-img">
                                <img src="<?php echo base_url();?>multikart/assets/images/pro3/1.jpg" alt="" class="img-fluid blur-up lazyload">
                            </div>
                        </div>
                        <div class="col-lg-6 rtl-text">
                            <div class="product-right">
                                <h2> Women Pink Shirt </h2>
                                <h3>$32.96 </h3>
                                <ul class="color-variant">
                                    <li class="bg-light0"></li>
                                    <li class="bg-light1"></li>
                                    <li class="bg-light2"></li>
                                </ul>
                                <div class="border-product">
                                    <h6 class="product-title">product details</h6>
                                    <p>Sed ut perspiciatis, unde omnis iste natus error sit voluptatem accusantium
                                        doloremque laudantium</p>
                                </div>
                                <div class="product-description border-product">
                                    <div class="size-box">
                                        <ul>
                                            <li class="active"><a href="#">s</a></li>
                                            <li><a href="#">m</a></li>
                                            <li><a href="#">l</a></li>
                                            <li><a href="#">xl</a></li>
                                        </ul>
                                    </div>
                                    <h6 class="product-title">quantity</h6>
                                    <div class="qty-box">
                                        <div class="input-group">
                                            <span class="input-group-prepend">
                                                <button type="button" class="btn quantity-left-minus" data-type="minus"
                                                    data-field="">
                                                    <i class="ti-angle-left"></i>
                                                </button>
                                            </span>
                                            <input type="text" name="quantity" class="form-control input-number"
                                                value="1">
                                            <span class="input-group-prepend">
                                                <button type="button" class="btn quantity-right-plus" data-type="plus"
                                                    data-field="">
                                                    <i class="ti-angle-right"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-buttons">
                                    <a href="#" class="btn btn-solid">add to cart</a>
                                    <a href="#" class="btn btn-solid">view detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quick-view modal popup end-->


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

    	<!-- cart start -->
 	<div class="addcart_btm_popup" id="fixed_cart_icon">
 		<a href="#" class="fixed_cart">
		 	<span id="cartNumber" style="font-size:16px;color:#ff4400;"><?php echo $totalItem; ?></span>
 			<i class="ti-shopping-cart"></i>
 		</a>
 	</div>
 	<!-- cart end -->
 	<div class="itemsCart off-canvas-cart-wrapper open">
 		<div class="off-canvas-cart-box">
 			<div class="col-md-8" style="width:50% !important; float:left;">
				 <h4><span class="cartItems"><?php echo $totalItem; ?></span> Items</h4>
 			</div>
 			<div class="col-md-4"  style="width:50% !important; float:left;">
 				<button class="btn btn-danger pull-right itemsCartClose">X Close</button>
			 </div>
			 
 			<div class="off-canvas-cart-content"> 
 				<div class="cart-product-widget" style="clear:both;padding-top: 10px;">					 
					<!-- <div id="cartdatashow">					
					</div> -->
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

										<div class="col-md-12" style="width:100%;clear:both">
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
										<div class="col-md-12" style="width:100%; clear:both">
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

 					<div class="cart-product-total">
 						<p class="col-md-8" style="width:60% !important; float:left;">Subtotal</p>
 						<p class="col-md-4" style="width:40% !important; float:left;" ><?php echo commonsetting()->currency ?> <span id="subTotaShows"><?php echo $grand_total; ?></span></p>
 					</div>
 					<div class="cart-product-btn">
 						<a href="<?php echo base_url('cart/shopping_cart'); ?>" class="main-btn btn-block">View cart</a>
 						<a href="<?php echo base_url('cart/checkout'); ?>" class="main-btn btn-block">Checkout</a>
 					</div>
 				</div>

 			</div>
 		</div>
 	</div>  
    <!-- Add to cart modal popup start-->
    <div class="modal fade bd-example-modal-lg theme-modal cart-modal" id="addtocart" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body modal1">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="modal-bg addtocart">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="media">
                                        <a href="#">
                                            <img class="img-fluid blur-up lazyload pro-img"
                                                src="<?php echo base_url();?>multikart/assets/images/fashion/product/43.jpg" alt="">
                                        </a>
                                        <div class="media-body align-self-center text-center">
                                            <a href="#">
                                                <h6>
                                                    <i class="fa fa-check"></i>Item
                                                    <span>men full sleeves</span>
                                                    <span> successfully added to your Cart</span>
                                                </h6>
                                            </a>
                                            <div class="buttons">
                                                <a href="#" class="view-cart btn btn-solid">Your cart</a>
                                                <a href="#" class="checkout btn btn-solid">Check out</a>
                                                <a href="#" class="continue btn btn-solid">Continue shopping</a>
                                            </div>

                                            <div class="upsell_payment">
                                                <img src="<?php echo base_url();?>multikart/assets/images/payment_cart.png"
                                                    class="img-fluid blur-up lazyload" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-section">
                                        <div class="col-12 product-upsell text-center">
                                            <h4>Customers who bought this item also.</h4>
                                        </div>
                                        <div class="row" id="upsell_product">
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/1.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/34.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/13.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-box col-sm-3 col-6">
                                                <div class="img-wrapper">
                                                    <div class="front">
                                                        <a href="#">
                                                            <img src="<?php echo base_url();?>multikart/assets/images/fashion/product/19.jpg"
                                                                class="img-fluid blur-up lazyload mb-1"
                                                                alt="cotton top">
                                                        </a>
                                                    </div>
                                                    <div class="product-detail">
                                                        <h6><a href="#"><span>cotton top</span></a></h6>
                                                        <h4><span>$25</span></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add to cart modal popup end-->


    <!-- tap to top -->
    <div class="tap-top">
        <div>
            <i class="fa fa-angle-double-up"></i>
        </div>
    </div>
    <!-- tap to top end -->


    <!-- latest jquery-->
    <script src="<?php echo base_url();?>multikart/assets/js/jquery-3.3.1.min.js"></script>

    <!-- fly cart ui jquery-->
    <script src="<?php echo base_url();?>multikart/assets/js/jquery-ui.min.js"></script>

    <!-- popper js-->
    <script src="<?php echo base_url();?>multikart/assets/js/popper.min.js"></script>

    <!-- slick js-->
    <script src="<?php echo base_url();?>multikart/assets/js/slick.js"></script>

    <!-- menu js-->
    <script src="<?php echo base_url();?>multikart/assets/js/menu.js"></script>

    <!-- lazyload js-->
    <script src="<?php echo base_url();?>multikart/assets/js/lazysizes.min.js"></script>

    <!-- Bootstrap js-->
    <script src="<?php echo base_url();?>multikart/assets/js/bootstrap.js"></script>

    <!-- Bootstrap Notification js-->
    <script src="<?php echo base_url();?>multikart/assets/js/bootstrap-notify.min.js"></script>

    <!-- Fly cart js-->
    <script src="<?php echo base_url();?>multikart/assets/js/fly-cart.js"></script>

    <!-- Timer js-->
    <script src="<?php echo base_url();?>multikart/assets/js/timer.js"></script>

    <!-- Theme js-->
    <script src="<?php echo base_url();?>multikart/assets/js/script.js"></script>



    <script>       
        function openSearch() {
            document.getElementById("search-overlay").style.display = "block";
        }

        function closeSearch() {
            document.getElementById("search-overlay").style.display = "none";
        }
    </script>

    <script>
 		$(document).ready(function () {
 			$('#fixed_cart_icon').click(function () {
 				$(".itemsCart").toggle();
 			});
 			$('.itemsCartClose').click(function () {
 				$(".itemsCart").toggle(200);
 			});
 		});

 		function myFunction(pid) {
 			nm = $("#name_" + pid).val();
 			pr = $("#price_" + pid).val();
 			var data = {
 				id: pid,
 				name: nm,
 				price: pr,
 				size: "",
 				submit_type: 'addcart'
 			};
 			$.post("<?php echo base_url('cart/add'); ?>", data, function (d) {
 				var baseurl = "<?php echo base_url(); ?>";
 				var obj = JSON.parse(d);
 				var size = Object.keys(obj).length;
 				$("#cartNumber").html(size);
 				$(".cartItems").html(size);
 				// console.log(obj.length);
 				var subtotal = 0;
 				var qtyD = 0;
 				const copy = [];
 				Object.entries(obj).forEach(([key, value]) => {
 					console.log(value);
 					subtotal += value.subtotal;
 					qtyD = value.qty;
 					copy.push(`<tr>
					 <td>
					 	<div class="cartitmsize">
							<input type="hidden" id="id_${value.id}" value="${value.id}" name="id">
							<input type="hidden" id="name_${value.id}" value="${value.name}" name="name">
							<input type="hidden" id="price_${value.id}" value="${value.price}" name="price">
					 
							<input type="hidden" value="${value.rowid}" id="rowid${value.id}">
							<input type="hidden" value="${value.price}" id="price${value.id}">
							<input type="hidden" value="${value.qty}" id="proQuantity${value.id}">

							<div class="col-md-12" style="width:100%;clear:both">
								<div class="col-md-2 itemsize_1">
									<img class="itemsize"  src="${baseurl}uploads/images/product/main_img/${value.image}" alt="">
								</div>
								<div class="col-md-8 text-center" style="width:70% !important; float:left;">
									<a href="#" style="color:#000;" >${value.name}</a>
								</div>
								<div class="col-md-2" style="width:10% !important; float:left;">
									<a href="#" style="color:#000;" onclick="myFunctionDel('${value.rowid}',${value.qty},${value.price})" id="${value.rowid}">
									<i class="fa fa-times" aria-hidden="true"></i> </a>
								</div>	
							</div>
							<div class="col-md-12" style="width:100%; clear:both">
								<div class="col-md-2" style="width:20% !important; float:left;"></div>
								<div class="col-md-6" style="width:50% !important; float:left;">
									<div class="cart_quantity">
										<div class="qty_area_c">													
											<a onclick="updateProductQtyDec(${value.id})"  href="javascript:void()" class="qty_minus"> <i class="fa fa-minus"></i></a>
											<input type="number" value="${value.qty}" name="qty"  id="qtyIn${value.id}" class="qty_cont_c" maxlength="5" size="1" />											 												
											<a onclick="updateProductQty(${value.id})" href="javascript:void()" class="qty_plus" ><i class="fa fa-plus"></i></a>
										</div>
									</div>
								</div>
								<div class="col-md-4" style="width:30% !important; float:left;">
									<a href="#" style="color:#000;" ><?php echo commonsetting()->currency; ?> <span id="sprice_${value.id}">${value.price}</span>	 </a>
								</div>	
							</div>	
							<input type="hidden" name="cart[${value.id}][id]" value="${value.id}">
							<input type="hidden" name="cart[${value.id}][rowid]" value="${value.rowid}">
							<input type="hidden" name="cart[${value.id}][name]" value="${value.name}">
							<input type="hidden" name="cart[${value.id}][price]" value="${value.price}">
							<input type="hidden" name="cart[${value.id}][qty]" value="${value.qty}">
							<input type="hidden" name="cart[${value.id}][color]" value="">
							<input type="hidden" name="cart[${value.id}][size]" value="">				
						</div>
						</td> 
					</tr>	`);
 				});
				//  alert(subtotal);
 				$("#detailQty" + pid).val(qtyD);
 				$("#cartdatashow").html(copy);
 				$("#subTotaShows").html(subtotal.toFixed(2));
 			});
 		}

 		function myFunctionDel(pid, val, qty) {
 			eql = (val * qty); 
 			value = $("#subTotaShows").html();
 			subt = (value - eql) 
 			$.post("<?php echo base_url('cart/remove/'); ?>" + pid, function (d) {
 				var rowCount = $('#myTable tr').length; 
 				$("#cartNumber").html(rowCount - 1);
 				$(".cartItems").html(rowCount - 1);
 				$("#subTotaShows").html(subt.toFixed(2));
 				$("#" + pid).closest('tr ').remove();
 			});
 		}
		 function updateProductQty(id) {
			// alert(id);
			let rowid = $("#rowid" + id).val();
			let price = $("#price" + id).val();
			let qtyM = $("#proQuantity" + id).val();
			let qty = parseInt(qtyM);
			let singleprice=(qtyM*price);
			$("#sprice_"+id).html(singleprice.toFixed(2));
			// alert(singleprice);
			$.post("<?php echo base_url('cart/update_cart/'); ?>", {
				'rowid': rowid,
				'qty': qty,
				'price': parseInt(price)
			}, function (d) {
				$("#qtyIn" + id).html(qty);				
				$("#proQuantity" + id).val(qty);
				myFunction(id);
				//console.log(d);
			});
		}

		 function updateProductQtyDec(id) {
			//  console.log(id);
			
			let rowid = $("#rowid" + id).val();
			let price = $("#price" + id).val();
			let qtyQu = $("#proQuantity" + id).val();
			let qtyM = parseInt(qtyQu);
			 
			if (qtyM == 1) {
				return false;
			} else {
				qty = (qtyM - 2);
			}

			$.post("<?php echo base_url('cart/update_cart/'); ?>", {
				'rowid': rowid,
				'qty': qty,
				'price': parseInt(price)
			}, function (d) {
				$("#qtyIn" + id).html(qty);
				$("#proQuantity" + id).val(qty);
				$("#detailQty" + id).val(qty);
				myFunction(id);
				//console.log(d);
			});
		}
 	</script>
	<style>
		.cart_quantity .qty_plus {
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
		.cart_quantity .qty_minus {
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
        .cart_quantity .qty_cont_c {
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
    
    </style>
    
		 

</body>

</html>
