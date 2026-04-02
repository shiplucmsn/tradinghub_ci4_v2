   <!--------------------------- Start Stripe -------------------->
  <link href="<?php
$db = \Config\Database::connect(); echo base_url(); ?>assets_stripe/css/vendor/sweet-alert.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>assets_stripe/css/helpers.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>assets_stripe/css/app.css" rel="stylesheet">
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/bootstrap.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/bootstrap-datepicker.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/bootstrap-maxlength.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/stripe.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/sweet-alert.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/jquery.form.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/jquery.jGet.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/jquery.validate.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/vendor/jquery.validate.additional-methods.min.js"></script>
  <script src="<?php echo base_url(); ?>assets_stripe/js/app.js"></script>

  <!--------------------------- End Stripe -------------------->
<?php
    $userTable = company_information();
    $companyinfo = $userTable->getFirstRow();
    if ($companyinfo) {
        $paypalID = $companyinfo->paypal_email;
        $paypalURL = $companyinfo->paypal_url;
    } else {
        $paypalID = "";
        $paypalURL = "";
    }

        /* for Stripe configuration */
        require_once(APPPATH.'libraries/lib/init.php');
        $total = '';
        $invoice_action = '';
        $allow_submit = true;
        if ( isset($_GET['invoice_id']) ) {
            $invoice = Model::factory('Invoice')->where('unique_id', $_GET['invoice_id'])->find_one();
            if ( !$invoice ) {
                $invoice_action = 'not found';
                $error = 'Sorry, but we can\'t seem to find that particular invoice.';
            } elseif ( $invoice->status == 'Paid' ) {
                $invoice_action = 'already paid';
                $allow_submit = false;
            } else {
                $invoice_action = 'valid';
                $total = $invoice->amount;
            }
        }
        $config_collection = $db->get('config'); 
        //print_r($query);
        $config_arr = array();
        //print "<pre>";
        //print_r($config_collection->getResult());
        
        foreach ( $config_collection->getResult() as $config_obj ) {			
            $config_arr[$config_obj->key] = $config_obj->value;
        }
        $config = $config_arr;
        // do some error checking first
        if ( empty($config['name']) || empty($config['email']) ) {
            $error = 'You need to enter your name and email in the <a href="admin.php#tab=settings" target="_blank">admin settings</a> area before you can accept payments.';
        }
        if ( $config['enable_paypal'] && empty($config['paypal_email']) ) {
            $error = 'You need to enter your PayPal email address in the <a href="admin.php#tab=settings" target="_blank">admin settings</a> area before you can accept PayPal payments.';
        }
        if ( empty($config['stripe_secret_key']) || empty($config['stripe_publishable_key']) ) {
            $error = 'You need to enter your Stripe API details in the <a href="admin.php#tab=settings" target="_blank">admin settings</a> area before you can accept credit card payments.';
        }
        
        if ( isset($error) ) {
            $allow_submit = false;
        }
    ?>
   
    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="page-title">
                        <h2>Check-out</h2>
                    </div>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Check-out</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb End -->
    <?php
     $customerid=session()->get('userAccessId');
     $countryid=session()->get('country');
     $cityid=session()->get('city');
    
    ?>
    <!-- section start -->
    <?php if ($cart = cart_contents()) { ?>
    <section class="section-b-space">
        <div class="container">
            <div class="checkout-page">
                <div class="checkout-form">
                    <form action="<?php echo base_url('Payment/cashonpayment'); ?>"  method="post" class="order_formclass <?php echo !$allow_submit ? 'disabled' : ''; ?>"   id="">	
                        <div class="row">
                            <div class="col-lg-6 col-sm-12 col-xs-12">
                                <div class="checkout-title">
                                    <h3>Billing Details</h3>
                                </div>
                                <div class="row check-out">
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <div class="field-label">First Name</div>
                                        <input required type="text"  name="fname" value="<?php if($customerid){ echo session()->get('customername');}?>" placeholder="">
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <div class="field-label">Last Name</div>
                                        <input required type="text" name="lname" value="<?php if($customerid){ echo session()->get('lname');}?>" placeholder="">
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <div class="field-label">Mobile</div>
                                        <input required type="text" name="mobile_phone" value="<?php if($customerid){ echo session()->get('customermobile');}?>" placeholder="">
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <div class="field-label">Email Address</div>
                                        <input required type="text" name="email_address" value="<?php if($customerid){ echo session()->get('userAccessMail');}?>" placeholder="">
                                    </div>
                                    <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                        <div class="field-label">Country</div>
                                        <select class="form-control" name="country"  id="country_id"  onchange="getcity(this.value);">
                                            <?php foreach($allcountry as $value):                                            
                                                if($countryid){
                                            ?>
                                            <option <?php if($value->location_id==$countryid  ) echo 'selected="selected"'; ?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                                <?php }else{?>
                                            <option <?php if($value->location_id==22  ) echo 'selected="selected"'; ?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                        
                                            <?php } endforeach; ?>                                       
                                        </select>
                                    </div> 
                                    <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                        <div class="field-label">Town/City</div>
                                        <select class="form-control" name="city" id="cityshow" onchange="cityvaluecalculation(this.value);">
                                        <?php if($cityid ){ foreach($allcountry as $value){  ?>
                                        <option <?php if($value->location_id===$cityid ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option>
                                        <?php }}else {  foreach($allcity as $value){?> 
                                        <option <?php if($value->location_id==316 ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option>  
                                        <?php }} ?>   
                                                                                
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                        <div class="field-label">Address</div>
                                        <input type="text" name="address" value="<?php if($customerid){ echo session()->get('customeraddress');}?>" placeholder="Street address">
                                    </div>
                                
                                
                                    <div class="form-group col-md-12 col-sm-6 col-xs-12">
                                        <div class="field-label">Postal Code</div>
                                        <input type="text" name="post_code" value="<?php if($customerid){ echo session()->get('zipcode');}?>" placeholder="">
                                    </div>
                                    
                                </div> 
                                <br>
                                <div  ><a  href="<?php echo base_url(); ?>"  class="btn btn-solid">continue shopping</a></div>
                            </div>

                            
                            <div class="col-lg-6 col-sm-12 col-xs-12">
                                <div class="checkout-details">
                                    <div class="order-box">
                                        <div class="title-box">
                                            <div>Product <span>Total</span></div>
                                        </div>

                                        <ul class="qty">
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

                                                //gst none gst 
                                                $salegst = $pro->salegst;
                                                if($salegst == 0){
                                                    $totalGstValue +=($item['subtotal']*$gstorvatvalue)/100; 
                                                }else{
                                                    $totalGstValue += 0;
                                                }                                                
                                                $grand_total = $grand_total + $item['subtotal'];

                                                $i++;
                                            ?>
                                            <li><?php echo $item['name'];?> × <?php echo  $item['qty']; ?> <span><?php echo commonsetting()->currency ."". number_format($item['subtotal'], 2); ?></span></li>
                                            <?php endforeach; ?>
                                        </ul>

                                        <ul class="sub-total">
                                            <li>Subtotal 
                                                <span class="count">
                                                <?php $grandtotal = (floatval($grand_total));  echo commonsetting()->currency . number_format($grandtotal, 2);?>	</span>
                                            </li>
                                            <li>Shipping
                                                <div class="shipping">
                                                    <div class="shopping-option">
                                                    <?php 
                                                            $customerid= session()->get('userAccessId');
                                                            if($customerid){ echo commonsetting()->currency.$shippingcharge;}else{
                                                                echo commonsetting()->currency.$shippingcharge ;  
                                                            }	 
                                                        ?>
                                                    </div> 
                                                </div>
                                            </li>
                                            <li><?php echo  $gstorvatname;   ?>  
                                                <div class="shipping">
                                                    <div class="shopping-option"> 
                                                    <?php echo commonsetting()->currency." ".$totalGstValue;   ?>
                                                    </div> 
                                                </div>
                                            </li>
                                        </ul>
                                    
                                        <ul class="total">
                                            <li>Total <span class="count"><?php echo commonsetting()->currency ." ". (number_format($grandtotal) + number_format($shippingcharge) + number_format($totalGstValue) );?></span></li>
                                        </ul>
                                    </div>
                                    <div class="payment-box">
                                            <!-- cash on start  -->
                                        <div class="col-md-12">
                                            <?php
                                                $grand_total = 0; $i = 1; $totaldiscount = 0;
                                                foreach ($cart as $item):					
                                                echo form_hidden('cart['. $item['id'] .'][id]', $item['id']);
                                                echo form_hidden('cart['. $item['id'] .'][rowid]', $item['rowid']);
                                                echo form_hidden('cart['. $item['id'] .'][bonus_id]', $item['bonus_id']);
                                                echo form_hidden('cart['. $item['id'] .'][name]', $item['name']);
                                                echo form_hidden('cart['. $item['id'] .'][price]', $item['price']);
                                                echo form_hidden('cart['. $item['id'] .'][qty]', $item['qty']);
                                                echo form_hidden('cart['. $item['id'] .'][color]', $item['options']['color']);
                                                echo form_hidden('cart['. $item['id'] .'][size]', $item['options']['size']);
                                                
                                                $grand_total = $grand_total + $item['subtotal'];
                                                $productAllId[] = $item['id'];
                                                $prosize = $item['options']['size'];
                                                $procolor = $item['options']['color'];
                                                $pro_id=$item['id'];
                                                $result=$db->query("select * from product where product_id='$pro_id'");
                                                $resPro=$result->getResult();
                                                foreach($resPro as $pro);
                                                $product_id=$pro->product_id;
                                                $main_image=$pro->main_image;
                                                $pro_price=$pro->price;
                                                $pro_code=$pro->pro_code;
                                                $main_image=$pro->main_image;
                                                $discount=$pro->discount;
                                                $dis_type=$pro->dis_type;
                                                $ptotalprice=$pro->price;
                                        
                                                if(isset($discount) && $discount > 0){
                                                    if(isset($dis_type) && $dis_type=='%'){
                                                        $disamount = ($ptotalprice*$discount)/100;
                                                        $pro_price = $ptotalprice - $disamount;
                                                        //$prodiscount = $discount.''.$dis_type.' ( '.$disamount.' Tk )';
                                                        $prodiscount = $disamount;
                                                    }
                                                    elseif(isset($dis_type) && $dis_type=='Tk'){
                                                        $pro_price = $ptotalprice - $discount;
                                                        //$prodiscount = $discount.''.$dis_type;
                                                        $prodiscount = $discount;
                                                    }
                                                }
                                                else{
                                                    $pro_price=$pro->price;
                                                    $prodiscount = 0;
                                                }
                                            ?>

                                            <input type="hidden" value="<?php echo $main_image;?>" name="mainimg<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $pro_code;?>" name="pro_code<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $item['name'];?>" name="pro_name<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $item['id'];?>" name="product_id<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $item['bonus_id'];?>" name="bonus_id<?php echo $i;?>" />
                                            
                                            <input type="hidden" value="<?php echo $item['qty'];?>" name="qty<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $item['price'];?>" name="unit_price<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $item['subtotal'];?>" name="sub_total<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $prosize;?>" name="prosize<?php echo $i;?>" />
                                            <input type="hidden" value="<?php echo $procolor;?>" name="procolor<?php echo $i;?>" />
                                            <?php 
                                                $i++;
                                                if(!empty($prodiscount)){
                                                    $totaldiscount = $totaldiscount + $prodiscount; 

                                                    
                                                }				
                                                endforeach; 
                                        
                                            $pro_array = join(',', $productAllId);
                                            // echo "<pre>";
                                            // print_r($pro_array);
                                            $grandTotalPrice = $grand_total;
                                            ?>
                                            
                                            <input type="hidden" value="<?php echo $pro_array;?>" name="product_Id" />
                                            <input type="hidden" value="<?php echo $totaldiscount;?>" name="totaldiscount" />
                                            <input type="hidden" name="subTotalVal" value="<?php echo $grandTotalPrice?>" />					 
                                            <input type="hidden" name="shipVal" id="shipVal" value="<?php echo $shippingcharge;?>" />
                                            <input type="hidden" name="gstvalue" value="<?php echo $totalGstValue?>" />									 
                                            <input type="hidden" name="total_price" id="total_price" value="<?php echo number_format((float)$grandTotalPrice + $totalGstValue + intval($shippingcharge), 2, '.', '');?>">
                                        
                                            <div class="panel panel-default" >
                                                <div class="panel-heading"> 
                                                    <input checked  type="radio" class="payment" name="payment" value="3"> 
                                                    <img height="30px" src="<?php echo base_url(); ?>asset/images/cash.jpg" />
                                                </div>
                                                <div class="panel-body" id="cashon">
                                                Cash On Payment
                                                </div>
                                                <button type="submit" name="confirmorder" class="btn btn-success btn-sm" id="cashpay" value="paynowcredit"  data-loading-text='<i class="fa fa-spinner fa-spin"></i> Submitting...' data-complete-text='<i class="fa fa-check"></i> Payment Complete!' <?php echo $allow_submit ? '' : 'disabled'; ?>>
                                                        <i class="fa fa-check"></i>  Submit
                                                </button>
                                        
                                            </div>
                                        </div>
                                        <!-- cash on end  -->
                                        
                                        <!-- paypal start  -->
                                        <div class="col-md-12">
                                            <div class="panel panel-default">
                                                <div class="panel-heading"> 
                                                    <input type="radio" class="payment" name="payment" value="2"> 
                                                    <img height="30px" src="<?php echo base_url(); ?>asset/images/paypal3.png" />
                                                </div>
                                                <div class="panel-body" id="paypal">
                                                    <h3>After clicking “Pay Now”, you will be redirected to PayPal to complete your purchase securely.</h3>
                                                    <!---------------- Paypal Form ----------------->
                                                    <input type="hidden" name="cmd" value="_cart">
                                                    <input type="hidden" name="upload" value="1">
                                                    <input type="hidden" name="gst" value="<?php echo $totalGstValue; ?>" />
                                                    <input type="hidden" name="custom" value="<?php echo session()->get('userAccessId'); ?>" />
                                                    <input type="hidden" name="business" value="<?php echo $paypalID; ?>" />
                                                    <?php
                                                        $j = 1;
                                                        $totalprice = 0;
                                                        $totalrow = count($cart);
                                                        foreach ($cart as $item1) :
                                                        $grand_total = $grand_total + $item['subtotal'];
                                                        $productAllId[] = $item['id'];
                                                        $bonusproductid = $item['bonus_id'];

                                                        $prosize = $item['options']['size'];
                                                        $procolor = $item['options']['color'];
                                                        $custom_order_text = (isset($item['custom_order_text'])) ? $item['custom_order_text'] : null;
                                                        $custom_order_images = (isset($item['custom_order_images'])) ? $item['custom_order_images'] : null;

                                                        $pro_id = $item['id'];

                                                        $resultCode = $db->query("select pro_code from product where product_id='" . $item1['id'] . "'")->row_array();

                                                        $pro_code = $resultCode['pro_code'];
                                                        foreach ($resPro as $pro); 
                                                        $product_id = $pro->product_id;
                                                        $main_image = $pro->main_image;

                                                        //gst none gst 
                                                        $salegst = $pro->salegst;
                                                        if($salegst == 0){
                                                            $totalGstValue +=($item['subtotal']*$gstorvatvalue)/100; 
                                                        }else{
                                                            $totalGstValue += 0;
                                                        }                                                
                                                        $grand_total = $grand_total + $item['subtotal'];
                                                    ?>
                                                    <input type="hidden" id="item_name_<?php echo $j; ?>" name="item_name_<?php echo $j; ?>"   value="<?php echo $item1['name']; ?>" />
                                                    <input type="hidden" id="item_number_<?php echo $j; ?>" name="item_number_<?php echo $j; ?>"   value="<?php echo $item1['id']; ?>" />
                                                    <input type="hidden" id="item_id_<?php echo $j; ?>" name="item_id_<?php echo $j; ?>"   value="<?php echo $item1['id']; ?>" />
                                                    <input type="hidden" id="amount_<?php echo $j; ?>" name="amount_<?php echo $j; ?>"   value="<?php echo number_format($item1['price'], 2); ?>" />
                                                    <input type="hidden" id="quantity_<?php echo $j; ?>" name="quantity_<?php echo $j; ?>"   value="<?php echo $item1['qty']; ?>" />

                                                    <?php if ($j == 1) { 	?>
                                                    <input type="hidden" id="shipping_<?php echo $j; ?>" name="shipping_<?php echo $j; ?>" value="<?php echo $shippingcharge; ?>" />
                                                    <?php }if ($j == ($totalrow)) { 	?>
                                                    <input type="hidden" id="tax_1" name="tax_1" value="<?php echo $totalGstValue; ?>" />
                                                    <?php } ?>
                                                    <?php
                                                        $j++;
                                                        endforeach;
                                                    ?>

                                                    <input type="hidden" name="currency_code" value="AUD" />
                                                    <input type='hidden' name='notify_url' value='<?php echo base_url(); ?>Payment/ipn'>
                                                    <!-- <input type='hidden' name='notify_url' value='http://mashinterior.com/mail/ipn.php'> -->
                                                    <!-- Specify URLs -->
                                                    <input type='hidden' name='cancel_return' value='<?php echo base_url(); ?>Payment/cancel'>
                                                    <input type='hidden' name='return' value='<?php echo base_url(); ?>Payment/success'>
                                                    <button type="submit" name="paynowpaypal" onclick="shippingaddressAjax()" value="paynowpaypal" id="paypaypal" class="btn btn-success btn-sm"> Pay Now</button>
                                            
                                                </div>
                                            </div>
                                        </div>
                                        <!-- paypal end  -->

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script>
        $(document).ready(function() {
            var selected = "";
            $('.payment').on('change', function() {
                var selected = $('input[name=payment]:checked').val();
                console.log(1);
                alert(selected);
                if (selected == 3) {
                    console.log('cashon');
                    $(".order_formclass").attr("action","<?php echo base_url('Payment/cashonpayment'); ?>");
                    $("#paypaypal").hide();
                    $("#cashpay").show();
                    $("#paybuttonshowcrdit").hide();
                    $(".order_formclass").attr("id","paycashon");
                } else if(selected == 1) {
                    console.log('credit');
                    $("#paybuttonshowcrdit").show();
                    $("#paypaypal").hide();
                    $("#cashpay").hide();
                    $(".order_formclass").attr("action","<?php echo base_url('Payment/process'); ?>");
                    $(".order_formclass").attr("id","order_form");
                }else{
                    console.log('paypal');
                    $("#paybuttonshowcrdit").hide();
                    $("#cashpay").hide();
                    $("#paypaypal").show();
                    $(".order_formclass").attr("action","<?php echo $paypalURL; ?>");
                    $(".order_formclass").attr("id","order_formclass");

                }
            });
        });
    </script>
    <?php }?>
    <!-- section end -->
    
    <script>
         
        // ********************************************************
        // *                     getcity                        *
        // ********************************************************
        function getcity(cid) 
        {   
            $.ajax({
                 type: "POST",
                 url: "<?php echo base_url('Registration/Getcity'); ?>/" + cid,
                 contentType: "application/json; charset=utf-8",
                 dataType: "json",
                 success : function(data){
                 var html = ''; 
                 for(var i=0; i<data.length; i++){
                     html += '<option value="'+ data[i].location_id+'">'+data[i].name+'</option>';
                 }
                 $('#cityshow').html(html);
                 }
             });
         }     
    </script>
  
