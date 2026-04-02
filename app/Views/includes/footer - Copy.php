 	<!-- footer -->
 	<footer class="footer-light">
 		<?php
$db = \Config\Database::connect();  
		$db->select("*");
				$db->from("category");
				$db->limit(6);
				$db->order_by('cid',"DESC");
				$query = $db->get();
				$catresult = $query->getResult();
		
		?>
 		<section class="section-b-space light-layout">
 			<div class="container">
 				<div class="row footer-theme partition-f">
 					<div class="col-lg-4 col-md-6">
 						<div class="footer-title footer-mobile-title">
 							<h4>about</h4>
 						</div>
 						<div class="footer-contant">
 							<div class="footer-logo">
 								<img style="height:60px;"
 									src="<?php  echo base_url('uploads/images/company/'.Companydata()->logo);?>"
 									alt="<?php echo Companydata()->company_name; ?>"></div>
 							<p><?php echo Companydata()->about; ?> </p>
 							<div class="footer-social">
 								<ul>
 									<li><a href="<?php echo Companydata()->facebook; ?>" target="_blank"><i
 												class="fa fa-facebook" aria-hidden="true"></i></a></li>
 									<li><a href="<?php echo Companydata()->googleplus; ?>" target="_blank"><i
 												class="fa fa-google-plus" aria-hidden="true"></i></a></li>
 									<li><a href="<?php echo Companydata()->twitter; ?>" target="_blank"><i
 												class="fa fa-twitter" aria-hidden="true"></i></a></li>
 									<li><a href="<?php echo Companydata()->instagram; ?>" target="_blank"><i
 												class="fa fa-instagram" aria-hidden="true"></i></a></li>
 									<li><a href="<?php echo Companydata()->linkedin; ?>" target="_blank"><i
 												class="fa fa-linkedin" aria-hidden="true"></i></a></li>
 									<li><a href="<?php echo Companydata()->youtube; ?>" target="_blank"><i
 												class="fa fa-youtube" aria-hidden="true"></i></a></li>

 								</ul>
 							</div>
 						</div>
 					</div>
 					<div class="col offset-xl-1">
 						<div class="sub-title">
 							<div class="footer-title">
 								<h4><a href="<?php echo base_url('login');?>" style="color: #222222;">my account</a></h4>
 							</div>
 							<div class="footer-contant">
 								<ul>
 									<?php foreach ($catresult as $row_cat) { ?>
 									<li><a
 											href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>"><?php echo $row_cat->cat_name ?></a>
 									</li>
 									<?php } ?>
 								</ul>
 							</div>
 						</div>
 					</div>
 					<div class="col">
 						<div class="sub-title">
 							<div class="footer-title">
 								<h4>why we choose</h4>
 							</div>
 							<div class="footer-contant">
 								<ul>
 									<li><a href="">shipping & return</a></li>
 									<li><a href="">contacts</a></li>
 								</ul>
 							</div>
 						</div>
 					</div>
 					<div class="col">
 						<div class="sub-title">
 							<div class="footer-title">
 								<h4>store information</h4>
 							</div>
 							<div class="footer-contant">
 								<ul class="contact-list">
 									<li><i class="fa fa-map-marker"></i><?php echo Companydata()->address; ?>
 									</li>
 									<li><i class="fa fa-phone"></i>Call Us: <?php echo Companydata()->contact; ?>
 									</li>
 									<li><i class="fa fa-envelope-o"></i>Email Us: <a
 											href="#"><?php echo Companydata()->email; ?></a></li>

 								</ul>
 							</div>
 						</div>
 					</div>
 				</div>
 			</div>
 		</section>
 		<div class="sub-footer">
 			<div class="container">
 				<div class="row">
 					<div class="col-xl-6 col-md-6 col-sm-12">
 						<div class="footer-end">
 							<p><i class="fa fa-copyright" aria-hidden="true"></i> All Data Reserve in <a
 									href="http://ecommrs.com/">ecommrs.com</a></p>
 						</div>
 					</div>
 					<div class="col-xl-6 col-md-6 col-sm-12">
 						<div class="payment-card-bottom">
 							<ul>
 								<li>
 									<a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/visa.png"
 											alt=""></a>
 								</li>
 								<li>
 									<a href="#"><img
 											src="<?php echo base_url();?>multikart/assets/images/icon/mastercard.png"
 											alt=""></a>
 								</li>
 								<li>
 									<a href="#"><img src="<?php echo base_url();?>multikart/assets/images/icon/paypal.png"
 											alt=""></a>
 								</li>
 								<li>
 									<a href="#"><img
 											src="<?php echo base_url();?>multikart/assets/images/icon/american-express.png"
 											alt=""></a>
 								</li>
 								<li>
 									<a href="#"><img
 											src="<?php echo base_url();?>multikart/assets/images/icon/discover.png"
 											alt=""></a>
 								</li>
 							</ul>
 						</div>
 					</div>
 				</div>
 			</div>
 		</div>
 	</footer>
 	<!-- footer end -->

 	<!-- cart start -->
 	<div class="addcart_btm_popup" id="fixed_cart_icon">
 		<a href="#" class="fixed_cart">
 			<i class="ti-shopping-cart"></i>
 		</a>
 	</div>
 	<!-- cart end -->
 	<div class="itemsCart off-canvas-cart-wrapper open">
 		<div class="off-canvas-cart-box">
 			<div class="col-md-8" style="width:50% !important; float:left;">
 				<h4><span class="cartItems">4</span> Items</h4>
 			</div>
 			<div class="col-md-4"  style="width:50% !important; float:left;">
 				<button class="btn btn-danger pull-right itemsCartClose">X Close</button>
			 </div>
			 
 			<div class="off-canvas-cart-content"> 
 				<div class="cart-product-widget" style="clear:both;padding-top: 10px;">					 
					<div  style="height:315px">

					
					 

					</div>

 					<div class="cart-product-total">
 						<p class="col-md-8" style="width:50% !important; float:left;">Subtotal</p>
 						<p class="col-md-4" style="width:50% !important; float:left;" id="subTotaShow">470</p>
 					</div>
 					<div class="cart-product-btn">
 						<a href="http://localhost/cmsnrestaurant/cart/shopping_cart" class="main-btn btn-block">View
 							cart</a>
 						<a href="http://localhost/cmsnrestaurant/cart/checkout" class="main-btn btn-block">Checkout</a>
 					</div>
 				</div>

 			</div>
 		</div>
 	</div>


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


 	<!-- latest jquery-->
 	<script src="<?php echo base_url()?>multikart/assets/js/jquery-3.3.1.min.js"></script>

 	<!-- fly cart ui jquery-->
 	<script src="<?php echo base_url();?>multikart/assets/js/jquery-ui.min.js"></script>

 	<!-- exitintent jquery-->
 	<script src="<?php echo base_url();?>multikart/assets/js/jquery.exitintent.js"></script>
 	<script src="<?php echo base_url();?>multikart/assets/js/exit.js"></script>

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

 	<!-- Theme js-->
 	<script src="<?php echo base_url();?>multikart/assets/js/script.js"></script>


 	<!-- Zoom js-->
 	<script src="<?php echo base_url();?>multikart/assets/js/jquery.elevatezoom.js"></script>




 	<script>
 		$(window).on('load', function () {
 			setTimeout(function () {
 				$('#exampleModal').modal('show');
 			}, 2500);
 		});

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

		$('.cardadd').on('click', function () {
			var cart = $('.shopping-cart');
			var imgtodrag = $(this).closest('.item').find("img").eq(0);
			if (imgtodrag) {
				var imgclone = imgtodrag.clone()
					.offset({
						top: imgtodrag.offset().top,
						left: imgtodrag.offset().left
					})
					.css({
						'opacity': '0.5',
						'position': 'absolute',
						'height': '150px',
						'width': '150px',
						'z-index': '100'
					})
					.appendTo($('body'))
					.animate({
						'top': cart.offset().top + 10,
						'left': cart.offset().left + 10,
						'width': 75,
						'height': 75
					}, 1000, 'easeInOutExpo');

				setTimeout(function () {
					cart.effect("shake", {
						times: 2
					}, 200);
				}, 1500);

				imgclone.animate({
					'width': 0,
					'height': 0
				}, function () {
					$(this).detach()
				});
			}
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
 					copy.push(`
					<li >
						<input type="hidden" id="id_${value.id}" value="${value.id}" name="id">
						<input type="hidden" id="name_${value.id}" value="${value.name}" name="name">
						<input type="hidden" id="price_${value.id}" value="${value.price}" name="price">
						<input type="hidden" id="rowid${value.id}" value="${value.rowid}" >
						<input type="hidden" id="price${value.id}" value="${value.price}">
						<input type="hidden" id="proQuantity${value.id}" value="${value.qty}" >
						
						<div class="media">
							<a href="#">

								<img alt="" class="mr-3" style="height:80px;width:50px" src="${baseurl}uploads/images/product/main_img/${value.image}">
							</a>
							<div class="media-body">
								<a href="#">
									<h4>${value.name}</h4>
								</a>
								<h4><span>${value.qty} x ${value.price} </span></h4>
							</div>
						</div>
						<div class="close-circle">
							<a href="#" onclick="myFunctionDel('${value.rowid}',${value.qty},${value.price})" id="${value.rowid}">
								<i class="fa fa-times" aria-hidden="true"></i> </a>
						</div>
						<input type="hidden" name="cart[${value.id}][id]" value="${value.id}">
						<input type="hidden" name="cart[${value.id}][rowid]" value="${value.rowid}">
						<input type="hidden" name="cart[${value.id}][name]" value="${value.name}">
						<input type="hidden" name="cart[${value.id}][price]" value="${value.price}">
						<input type="hidden" name="cart[${value.id}][qty]" value="${value.qty}">
						<input type="hidden" name="cart[${value.id}][color]" value="">
						<input type="hidden" name="cart[${value.id}][size]" value="">
					</li >`);
 				});

 				$("#detailQty" + pid).val(qtyD);
 				$("#tableRowData").html(copy);
 				$("#subTotaShow").html(subtotal.toFixed(2));
 			});
 		}

 		function myFunctionDel(pid, val, qty) {
 			//   alert(pid);
 			eql = (val * qty);
 			//  console.log(eql);

 			value = $("#subTotaShow").html();
 			subt = (value - eql)
 			//  alert(subt);	

 			$.post("<?php echo base_url('cart/remove/'); ?>" + pid, function (d) {
 				var rowCount = $('#tableRowData li').length;
 				// alert(rowCount);

 				$("#cartNumber").html(rowCount - 1);
 				$(".cartItems").html(rowCount - 1);
 				$("#subTotaShow").html(subt.toFixed(2));
 				$("#" + pid).closest('li ').remove();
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
			height: 80px;
		}
		.itemsize{
			height:50px !important;
			width:50px !important;
			
		}
		.itemsize_1{
			width:40% !important; 
			float:left;
			padding:0;
		}
    
    </style>


 	</body>

 	</html>
