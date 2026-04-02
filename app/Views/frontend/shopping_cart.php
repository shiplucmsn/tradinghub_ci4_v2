 <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="page-title">
                        <h2>cart</h2>
                    </div>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Home</a></li>
                            <li class="breadcrumb-item active">cart</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb End -->
    <script>
    
        function productINcDec(si, pid) {
            var proQuantity = document.getElementById('proQuantity' + si).value;
            if (pid == "Plus") {
                document.getElementById('proQuantity' + si).value = parseInt(proQuantity) + 1;
                updateProductQty(si);
            } else if (pid == "Minus") {
                if (document.getElementById('proQuantity' + si).value != 1) {
                    document.getElementById('proQuantity' + si).value = parseInt(proQuantity) - 1;
                    updateProductQty(si);
                } else {
                    alert('Minimum Quantity is Selected');
                }
            }
        }
        function updateProductQty(id) {
            var rowid = $("#rowid" + id).val();
            var price = $("#price" + id).val();
            var qty = $("#proQuantity" + id).val();
            var cart = $("#cart").val();
            //alert(price);
            var surl = '<?php
$db = \Config\Database::connect(); echo base_url('cart/update_cart'); ?>';
            $.ajax({
                type: "POST",
                url: surl,
                data: {
                    'rowid': rowid,
                    'qty': qty,
                    'price': price
                },
                success: function(response) {
                    // $("#userstatus").html(response.jsonmsg);
                    //$("#userstatus").css('color',response.color);
                    // alert(response);
                    window.location.reload();
                },
                error: function(xhr, status) {
                    alert('Unknown error ' + status);
                }
            });
        }
    </script>
    
    <?php if ($cart = cart_contents()) { ?>

    <!--section start-->
    <section class="cart-section section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table cart-table table-responsive-xs">
                        <thead>
                            <tr class="table-head">
                                <th scope="col">image</th>
                                <th scope="col">product name</th>
                                <th scope="col">Size</th>   
                                <th scope="col">price</th>
                                <th scope="col">quantity</th>
                                <th scope="col">action</th>
                                <th scope="col">total</th>
                            </tr>
                        </thead>
                        <?php
                        $grand_total = 0;
                        $i = 0; 
                        $totalGstValue = 0;
                        foreach ($cart as $item) : 
                            $bounusid = ($item['bonus_id']) ? $item['bonus_id'] : 0;
                            $querdata =	$db->query("SELECT * from product where product_id = {$bounusid}");
                            $bonusdvalue = $querdata->getRow();

                            echo form_hidden('cart[' . $item['id'] . '][id]', $item['id']);
                            echo form_hidden('cart[' . $item['id'] . '][rowid]', $item['rowid']);
                            echo form_hidden('cart[' . $item['id'] . '][name]', $item['name']);
                            echo form_hidden('cart[' . $item['id'] . '][price]', $item['price']);
                            echo form_hidden('cart[' . $item['id'] . '][qty]', $item['qty']);
                            echo form_hidden('cart[' . $item['id'] . '][color]', $item['options']['color']);
                            echo form_hidden('cart[' . $item['id'] . '][size]', $item['options']['size']);
                            echo form_hidden('cart[' . $item['id'] . '][bonus_id]', $bounusid); 
                            $productAllId[] = $item['id'];
                            $qty[] = $item['qty'];
                            $unitPrice[] = number_format($item['price'], 2);
                            $subtotal[] = $item['subtotal'];    
                            
                            $prosize = $item['options']['size'];
                            $procolor = $item['options']['color'];
                            

                            $pro_id = $item['id'];
                            $result = $db->query("select * from product where product_id='$pro_id'");
                            $resPro = $result->getResult(); 
                            foreach ($resPro as $pro); 
                            $product_id = $pro->product_id;
                            $main_image = $pro->main_image; 

                            $salegst = $pro->salegst;
                            $gstorvatname= commonsetting()->gstorvatname;
                            $gstorvatvalue=commonsetting()->gstorvatvalue;

                            if($salegst == 0){
                                $totalGstValue +=($item['subtotal']*$gstorvatvalue)/100; 
                            }else{
                                $totalGstValue += 0;
                            } 

                            $grand_total = $grand_total + $item['subtotal'];
                            $i++;
                        ?>
                        <tbody>
                            <tr>
                                <td>
                                    <a href="#"><img style="height:80px;width:50px" src="<?php echo base_url('uploads/images/product/main_img/'.$main_image);?>" alt=""></a>
                                </td>
                                
                                <td> <a href="#"> <?php echo $item['name']; ?> </a>
                                    <div class="mobile-cart-content row">
                                        <div class="col-xs-3">
                                            <div class="qty-box">
                                                <div class="input-group">
                                                    <input type="text" name="quantity" class="form-control input-number" value="<?php echo  $item['qty']; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-xs-3">
                                            <h2 class="td-color"><?php echo commonsetting()->currency ." ". number_format($item['price'], 2); ?></h2>
                                        </div>
                                        
                                        <div class="col-xs-3">
                                            <h2 class="td-color"><a href="#" onclick="window.location.href='<?php echo base_url('cart/remove/' . $item['rowid']); ?>'" class="icon"><i class="ti-close"></i></a>
                                            </h2>
                                        </div>
                                    </div>
                                </td> 
                                <td><?php echo $prosize; ?> </td>
                                 
                                <td>
                                    <h2><?php echo commonsetting()->currency ." ". number_format($item['price'], 2); ?></h2>
                                    <input type="hidden" value="<?php echo number_format($item['price'], 2); ?>" name="price" id="price<?php echo $i; ?>" />
                                </td>
                                <td> 
                                    <div class="cart_quantity">
                                        <div class="qty_area_c">													
                                            <a href="javascript:void()" class="qty_minus" onclick="productINcDec('<?php echo $i; ?>','Minus')"> <i class="fa fa-minus"></i></a>
                                            <input type="text" value="<?php echo  $item['qty']; ?>" name="qty" id="proQuantity<?php echo $i; ?>" class="qty_cont_c" maxlength="5" size="1" />
                                            <input type="hidden" value="<?php echo  $item['rowid']; ?>" name="rowid" id="rowid<?php echo $i; ?>" />												
                                            <a href="javascript:void()" class="qty_plus" onclick="productINcDec('<?php echo $i; ?>','Plus')"><i class="fa fa-plus"></i></a>
                                        </div>
                                    </div>
									 
                                </td>
                                <td><a href="#" onclick="window.location.href='<?php echo base_url('cart/remove/' . $item['rowid']); ?>'"  class="icon"><i class="ti-close"></i></a></td>
                                <td>
                                    <h2 class="td-color">	
                                        <?php echo commonsetting()->currency ."". number_format($item['subtotal'], 2); ?>
                                    </h2>
                                </td>
                            </tr>
                        </tbody>                        
                        <?php endforeach; ?>
                      
                    </table>
                    <table class="table cart-table table-responsive-md">
                        <tfoot>
                            <tr>
                                <td><?php echo $gstorvatname;?> :</td>
                                <td>
                                    <h4>    
                                      <?php   echo commonsetting()->currency . $totalGstValue; ?>
                                    </h4>
                                </td>
                            </tr>
                            <tr>
                                <td>total price :</td>
                                <td>
                                    <h2>    
                                    <?php   echo commonsetting()->currency . ($grand_total+ $totalGstValue); ?>	
                                    </h2>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="row cart-buttons">
                <div class="col-6"><a  href="javascript:void();" onclick="history.back(-1);" class="btn btn-solid">continue shopping</a></div>
                <div class="col-6"> 
                    <?php 
						$customerid = session()->get('userAccessId');
						if($customerid){								
					?>
						<a  class="btn btn-solid" role="button" href="<?php echo base_url('cart/checkout'); ?>">check out</a> 	
						<?php }else{?>				
						<a class="btn btn-solid"  role="button" data-toggle="modal" data-target="#orderplacemodal">check out</a>
					<?php }?>

                </div>
            </div>
        </div>
    </section>
    <!--section end-->
  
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

   	<?php } else {?>
  	<div> <h2 style="text-align:center;color:red" > Your shopping cart is Empty</h2>  		 
  	</div>
  	<?php }?>

     
 
