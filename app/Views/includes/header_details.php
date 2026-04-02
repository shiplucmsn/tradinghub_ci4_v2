 <?php
$db = \Config\Database::connect(); include("tophead.php"); ?>
 <script type="text/javascript">
     $(document).ready(function() {
         $(window).scroll(function() {
             if ($(window).width() > 1024) {
                 if ($(this).scrollTop() > 100) {
                     //$("#headerarea").addClass("fixed-header");
                     $("#headerarea").addClass("fixed-header", {
                         duration: 500
                     });
                 } else {
                     //$("#headerarea").removeClass("fixed-header");
                     $("#headerarea").removeClass("fixed-header", {
                         duration: 500
                     });
                 }
             }
         });

     });
 </script>
 <header>
     <nav class="navbar header">
         <div class="container-fluid">
             <!-- Brand and toggle get grouped for better mobile display -->
             <div class="navbar-header col-md-3">
                 <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                     <img src="<?php echo base_url('/asset/images/navigationbar.png') ?>" alt=" navigationbar" style="height: 30px;">
                 </button>
                 <a class="navbar-brand" href="<?php echo base_url(); ?>">
                     <h2 style="margin-top: 1px; font-size: 22px; font-weight: 700; font-family: unset; color:#fff;"><?php echo $cname; ?></h2>
                 </a>
                 <a class="resposivemobilecart">
                     <div class="pull-right">
                         <!--  =======================end responsive cart for mobile ====================== -->
                         <?php
							if ($cart = cart_contents()) {
								$grand_total1 = 0;
								foreach ($cart as $item) :
									$totalItem = count($cart);
									$grand_total1 = $grand_total1 + $item['subtotal'];
								endforeach;
								$grandTotalPrice1 = $grand_total1;
								?>
                         <button type="button" class="dropdown-toggle cart-dropdown-button cart-button">
                             <span id="cart-total" style="margin:0; padding:0">
                                 <i class="fa fa-shopping-cart icondefault" aria-hidden="true" style="margin-top:0; font-size:30px"></i><span class="cart-title">
                                     <?php echo $totalItem; ?></span>
                             </span>
                         </button>
                         <ul class="dropdown-menu pull-right cart-dropdown-menu cartheaderoption">
                             <li>
                                 <table class="table carttableheader">
                                     <tbody>
                                         <tr class="cartheader">
                                             <td class="cart-header">Image</td>
                                             <td class="cart-header">Name</td>
                                             <td class="cart-header">Price</td>
                                             <td class="cart-header">Qty</td>
                                             <td class="cart-header" title="Remove">Remove  </td>
                                         </tr>
                                     </tbody>
                                 </table>
                             </li>
                             <?php
								$grand_total = 0;
								$i = 1;
								//print_r($cart);
								foreach ($cart as $item) :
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
									$pro_price = $item['price'];

									$grand_total = $grand_total + $item['subtotal'];
									?>
                             <li>
                                 <table class="table" width="100%" style="margin:0; padding:0;">
                                     <tbody>
                                         <tr>
                                             <td width="4%">
                                                 <a href="<?php echo base_url(); ?>products/<?php echo $pro->slug; ?>" style="padding:0; margin:0;">
                                                     <?php 
														$source = $main_image;
														if (strpos($source, 'http') === 0) {
															?>
                                                     <img src="<?php echo $main_image; ?>" style="width:40px; height:auto" alt="<?php echo $item['name']; ?>" title="<?php echo $item['name']; ?>">
                                                     <?php

													} else {
														?>
                                                     <img style="width:40px; height:auto" alt="<?php echo $item['name']; ?>" title="<?php echo $item['name']; ?>" src="<?php echo base_url() ?>uploads/images/product/main_img/<?php echo $main_image; ?>">
                                                     <?php

													} ?>
                                                 </a>
                                             </td>
                                             <td width="43%" class="text-left" style="padding:0; margin:0;">
                                                 <a href="<?php echo base_url(); ?>products/<?php echo $pro->slug; ?>" style="font-size:12px;">
                                                     <?php echo $item['name']; ?>
                                                 </a></td>
                                             <td width="17%" class="text-right" style="padding:0; margin:0;">
                                                 <?php echo commonsetting()->currency . $pro_price; ?>
                                             </td>
                                             <td width="24%" class="text-right" style="padding:0; margin:0;"><i class="fa fa-times" aria-hidden="true"></i>
                                                 <?php echo $item['qty']; ?>
                                             </td>
                                             <td width="12%" class="text-right">
                                                 <button title="Remove" type="button" style="padding:3px 5px; border-radius:10px; color:#de5347; background:none; border:none; font-size:15px;" onclick="window.location.href='<?php echo base_url('cart/remove/' . $item['rowid']); ?>'"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                             </td>
                                         </tr>
                                     </tbody>
                                 </table>
                             </li>
                             <?php endforeach; ?>
                             <li style="border-top:1px solid #ccc; padding:10px 0">
                                 <table width="100%" class="table" style="margin:0; padding:0;">
                                     <tr>
                                         <td style="padding:0 10px; margin:0;">Subtotal</td>
                                         <td style="padding:0 10px; margin:0;">
                                             <?php echo commonsetting()->currency . $grand_total; ?>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td style="padding:0 10px; margin:0;">Total</td>
                                         <td style="padding:0 10px; margin:0;">
                                             <?php 
												$grandTotalPrice = $grand_total;
												echo commonsetting()->currency . $grandTotalPrice; ?>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td colspan="2">&nbsp;</td>
                                     </tr>
                                     <tr>
                                         <td><a href="<?php echo base_url('cart/shopping_cart'); ?>" class="btn" style="font-size:16px; text-align:left; background:#de5347;border-radius:5px;">View
                                                 Cart</a></td>
                                         <td><a href="<?php echo base_url('checkout'); ?>" class="btn" style="font-size:16px; text-align:right; background:#2d2d2d; border-radius:5px;">Checkout</a></td>
                                     </tr>
                                 </table>
                             </li>
                         </ul>
                         <?php

						} else {
							$totalItem = 0;
							?>
                         <button type="button" class="dropdown-toggle cart-dropdown-button cart-button">
                             <span id="cart-total"><span class="cart-title">
                                     <?php echo $totalItem; ?></span>
                             </span>
                         </button>
                         <?php

						}
						?>
                     </div>
                 </a>
                 <!--  =======================end responsive cart for mobile ====================== -->
                 <div style="clear:both;"></div>
             </div>
             <!-- Collect the nav links, forms, and other content for toggling -->
             <div class="col-md-9 col-xs-12" style="padding:0">
                 <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1" style="overflow: hidden;">
                     <div class="categorydesktoview" style="overflow-y: scroll;height:350px">
                         <?php include('categorymobileview.php') ?>
                     </div>

                     <div class="col-md-8 col-xs-12 searchmobiledisplay">
                         <?php echo form_open('index/search_data'); ?>
                         <div class="">
                             <div class="input-group" style="margin-top:7px">
                                 <input type="text" class="form-control" name="keyword" placeholder="Search" style="height:32px" id="txtSearch" />
                                 <div class="input-group-btn">
                                     <button class="btn btn-default" type="submit">
                                         <i class="fa fa-search icondefault" aria-hidden="true"></i>
                                     </button>
                                 </div>
                             </div>
                         </div>
                         <?php echo form_close(); ?>
                     </div>

                     <div class="col-md-4 cartmobiledisplay">
                         <div class="pull-right">
                             <ul class="nav navbar-nav ">
                                 <?php if (session()->get('userAccessMail') && session()->get('userAccessType') == 'customer') : ?>
                                 <li class="col-xs-6" style="padding:0">
                                     <a href="<?php echo base_url('profile'); ?>" class="accounts" title="My Accounts" style="color:#fff;">My Accounts</a>
                                 </li>
                                 <li class="col-xs-3" style="padding:0">
                                     <a class="login" href="<?php echo base_url('login/logout'); ?>" style="color:#fff;" title="Sign Out">Logout</a>
                                 </li>
                                 <?php elseif (session()->get('userAccessMail') && session()->get('userAccessType') == 'guest') : ?>
                                 <li class="col-xs-6">
                                     <a class="login" href="<?php echo base_url('login/logout'); ?>" title="Sign Out icondefault">Logout</a>
                                 </li>
                                 <?php else : ?>
                                 <li class="col-xs-9">
                                     <a class="login" href="<?php echo base_url('login'); ?>" style="color:#fff; display:none" title="Sign in">Sign in</a>
                                 </li>
                                 <?php endif; ?>
                                 <li class="cartmobiledisplay" style="padding:0">
                                     <?php
										if ($cart = cart_contents()) {
											$grand_total1 = 0;
											foreach ($cart as $item) :
												$totalItem = count($cart);
												$grand_total1 = $grand_total1 + $item['subtotal'];
											endforeach;
											$grandTotalPrice1 = $grand_total1;
											?>
                                     <button type="button" class="dropdown-toggle cart-dropdown-button cart-button">
                                         <span id="cart-total" style="margin:0; padding:0">
                                             <i class="fa fa-shopping-cart icondefault" aria-hidden="true" style="margin-top:0; font-size:30px"></i><span class="cart-title">
                                                 <?php echo $totalItem; ?></span>
                                         </span>
                                     </button>
                                     <ul class="dropdown-menu pull-right cart-dropdown-menu cartheaderoption">
                                         <li>
                                             <table class="table" style="margin:0; padding:0;width:375px">
                                                 <tbody>
                                                     <tr class="cartheader">
                                                         <td class="cart-header">Image</td>
                                                         <td class="cart-header">Name</td>
                                                         <td class="cart-header">Price</td>
                                                         <td class="cart-header">Qty</td>
                                                         <td class="cart-header" title="Remove">
                                                             <i class="fa fa-times" aria-hidden="true" title="Remove"></i>
                                                         </td>
                                                     </tr>
                                                 </tbody>
                                             </table>
                                         </li>
                                         <?php
											$grand_total = 0;
											$i = 1;
											//print_r($cart);
											foreach ($cart as $item) :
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
												$pro_price = $item['price'];

												$grand_total = $grand_total + $item['subtotal'];
												?>
                                         <li>
                                             <table class="table" width="100%" style="margin:0; padding:0;">
                                                 <tbody>
                                                     <tr>
                                                         <td width="4%">
                                                             <a href="<?php echo base_url(); ?>products/<?php echo $pro->slug; ?>" style="padding:0; margin:0;">
                                                                 <?php 
																	$source = $main_image;
																	if (strpos($source, 'http') === 0) {
																		?>
                                                                 <img src="<?php echo $main_image; ?>" style="width:40px; height:auto" alt="<?php echo $item['name']; ?>" title="<?php echo $item['name']; ?>">
                                                                 <?php

																} else {
																	?>
                                                                 <img style="width:40px; height:auto" alt="<?php echo $item['name']; ?>" title="<?php echo $item['name']; ?>" src="<?php echo base_url() ?>uploads/images/product/main_img/<?php echo $main_image; ?>">
                                                                 <?php

																} ?>
                                                             </a>
                                                         </td>
                                                         <td width="43%" class="text-left" style="padding:0; margin:0;">
                                                             <a href="<?php echo base_url(); ?>products/<?php echo $pro->slug; ?>" style="font-size:12px;">
                                                                 <?php echo $item['name']; ?>
                                                             </a></td>
                                                         <td width="17%" class="text-right" style="padding:0; margin:0;">
                                                             <?php echo commonsetting()->currency . $pro_price; ?>
                                                         </td>
                                                         <td width="24%" class="text-right" style="padding:0; margin:0;"><i class="fa fa-times" aria-hidden="true"></i>
                                                             <?php echo $item['qty']; ?>
                                                         </td>

                                                         <td width="12%" class="text-right">
                                                             <button title="Remove" type="button" style="padding:3px 5px; border-radius:10px; color:#de5347; background:none; border:none; font-size:15px;" onclick="window.location.href='<?php echo base_url('cart/remove/' . $item['rowid']); ?>'"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                         </td>
                                                     </tr>
                                                 </tbody>
                                             </table>
                                         </li>
                                         <?php endforeach; ?>
                                         <li style="border-top:1px solid #ccc; padding:10px 0">
                                             <table width="100%" class="table" style="margin:0; padding:0;">
                                                 <tr>
                                                     <td style="padding:0 10px; margin:0;">Subtotal</td>
                                                     <td style="padding:0 10px; margin:0;">
                                                         <?php echo commonsetting()->currency . $grand_total; ?>
                                                     </td>
                                                 </tr>
                                                 <tr>
                                                     <td style="padding:0 10px; margin:0;">Total</td>
                                                     <td style="padding:0 10px; margin:0;">
                                                         <?php 
															$grandTotalPrice = $grand_total;
															echo commonsetting()->currency . $grandTotalPrice; ?>
                                                     </td>
                                                 </tr>
                                                 <tr>
                                                     <td colspan="2">&nbsp;</td>
                                                 </tr>
                                                 <tr>
                                                     <td><a href="<?php echo base_url('cart/shopping_cart'); ?>" class="btn" style="font-size:16px; text-align:left; background:#de5347;border-radius:5px;">View
                                                             Cart</a></td>
                                                     <td><a href="<?php echo base_url('checkout'); ?>" class="btn" style="font-size:16px; text-align:right; background:#2d2d2d; border-radius:5px;">Checkout</a></td>
                                                 </tr>
                                             </table>
                                         </li>
                                     </ul>
                                     <?php

									} else {
										$totalItem = 0;
										?>
                                     <button type="button" class="dropdown-toggle cart-dropdown-button cart-button">
                                         <span id="cart-total"><span class="cart-title">
                                                 <?php echo $totalItem; ?></span>
                                         </span>
                                     </button>
                                     <?php

									}
									?>
                                 </li>

                             </ul>
                         </div>
                     </div>
                 </div><!-- /.navbar-collapse -->
             </div>
         </div>
     </nav>
     <br /> <br /> <br />
     <style>
         .navbar {
             min-height: 50px;
             margin-bottom: 15px;
             border-radius: 0px !important;
             position: fixed;
             z-index: 19999;
             width: 100%;
         }

         .header {
             background: #952c64;
         }

         .btn-default {
             background: #9c336b;
         }

         .carttableheader {
             margin: 0;
             padding: 0;
             width: 375px
         }
     </style>
     <script>
     /* for message timeout */
			$(document).ready(function(){	
				$(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function(){
				$(".alertDismissible").slideUp(1000);
				});
			});
     </script>

 </header> 
