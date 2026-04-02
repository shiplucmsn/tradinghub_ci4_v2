<?php
$db = \Config\Database::connect();
foreach ($order_q->getResult() as $rowq);
if ($order_q->getNumRows() > 0) {
	$order_id = $rowq->order_id;
	$order_number = $rowq->order_number;
	$order_time = $rowq->order_time;
	$customer_id = $rowq->customer_id;
	$status = $rowq->status;
	$totamount = $rowq->amount;
	$shipval = $rowq->shipping;
	$gshipping = $rowq->shipping;
	$gtax = $rowq->tax;
	$total_price = $rowq->total_price;
	$paid_amount = $rowq->paid_amount;
	$due_amount = floatval($total_price) - floatval($paid_amount);
	$payment_status = $rowq->payment_status;
	$txnid = $rowq->txnid;
	
} else {
	$order_id = '';
	$order_number = '';
	$order_time = '';
	$gtax = '';
	$gshipping = '';
	$customer_id = '';
	$status = '';
	$total_price = '';
	$totamount = '';
	$shipval = '';
	$paid_amount = '';
	$due_amount = '';
	$payment_status = '';
	$txnid = '';
}

if ($customerQ->getNumRows() > 0) {
	foreach ($customerQ->getResult() as $rowc);
	$customer_id = $rowc->user_id;
	$acc_email = $rowc->email;
	$acc_contact = $rowc->mobile;
	$acc_name = $rowc->username;
	$acc_address = $rowc->address;
} else {
	$customer_id = '';
	$acc_email = '';
	$acc_contact = '';
	$acc_name = '';
	$acc_address = '';
}

if ($shipping->getNumRows() > 0) {
	foreach ($shipping->getResult() as $rows);
	$shipping_id = $rows->id;
	$ship_name = $rows->fname . ' ' . $rows->lname;
	$ship_address = $rows->address1;
	$ship_address2 = $rows->address2;
	$ship_contact = $rows->mobile;
	$ship_postcode = $rows->postcode;
	$ship_city = $rows->city;
	$ship_country = $rows->country;
	$ship_mobile = $rows->mobile;
	$ship_state = $rows->state;
	$ship_apartment = $rows->apartment;
	$ship_email = $rows->email_address;
} else {
	$shipping_id = '';
	$ship_name = '';
	$ship_address = '';
	$ship_address2 = '';
	$ship_contact = '';
	$ship_postcode = '';
	$ship_city = '';
	$ship_country = '';
	$ship_mobile = '';
	$ship_apartment = '';
	$ship_email = '';
}
if ($payment->getNumRows() > 0) {
	foreach ($payment->getResult() as $rowp);
	$pay_method = $rowp->pay_method;
	$payId = $rowp->pay_id;
	$transition_id = $rowp->transition_id;
	$payment_method_img = ($pay_method == 'bKash') ? 'brac_bkash.png' : 'dbbl_rocket.png';
	if ($pay_method == 'bKash') {
		$payment_method_img = 'brac_bkash.png';
	} elseif ($pay_method == 'rocket') {
		$payment_method_img = 'dbbl_rocket.png';
	} else {
		$payment_method_img = 'cod.jpg';
	}
} else {
	$pay_method = "";
	$transition_id = "";
}
?>
<script type="text/javascript">
    function update_status(id) {
        var cus_email = document.getElementById("customer_email").value;
        var status = document.getElementById("status").value;
        window.location.href = '<?php echo base_url(); ?>administration/update_status?status=' + status + "&&id=" + id +
            "&&table=" + 'orders&&cus_email=' + cus_email;
    }

    function paymentMethod(status) {
        //alert(status);
        if (status == "Bank") {
            document.getElementById('bankinfo').style.display = "inline";
            document.getElementById('tranid').style.display = "none";
            document.getElementById('bkash_no').style.display = "none";
            //document.getElementById('othersval').style.display="none";
        } else if (status == "bKash") {
            document.getElementById('tranid').style.display = "inline";
            document.getElementById('bkash_no').style.display = "inline";
            document.getElementById('bankinfo').style.display = "none";
            //document.getElementById('othersval').style.display="none";
        }
        /*else if(status=="Others"){
        	document.getElementById('othersval').style.display="inline";
        	document.getElementById('bankinfo').style.display="none";
        	document.getElementById('tranid').style.display="none";
        }*/
        else {
            document.getElementById('bankinfo').style.display = "none";
            document.getElementById('tranid').style.display = "none";
            document.getElementById('bkash_no').style.display = "none";
            //document.getElementById('othersval').style.display="none";
        }
    }

    function checkPay() {
        var total_price = document.getElementById("total_price").value;
        var paid_amount = document.getElementById("paid_amount").value;
        var exspaid = document.getElementById("exspaid").value;

        var finalPaid = parseInt(exspaid) + parseInt(paid_amount);
        if (parseInt(finalPaid) > parseInt(total_price)) {
            document.getElementById("paid_amount").value = '';
            document.getElementById("errormsg").innerHTML = "You can't pay more than Order Total price";
            document.getElementById("errormsg").style.color = "#dd5044";
            document.getElementById("paid_amount").focus();
            //return false;
        } else {
            document.getElementById("errormsg").innerHTML = "Valid Data";
            document.getElementById("errormsg").style.color = "#19a15f";
        }
    }


    function updateOrdeStatus(id) {
        var confirmval = confirm("\t\t Are you sure ? \n You want to change Quantity and Price ?");
        if (confirmval == true) {
            var orderid = $("#orderid").val();
            var pid = $("#prodid" + id).val();
            var cqty = $("#changeQty" + id).val();
            var cprice = $("#changePrice" + id).val();
            var surl = '<?php echo base_url('
			administration / update_quantity '); ?>';

            //alert(surl);
            $.ajax({
                type: "POST",
                dataType: "json",
                url: surl,
                data: {
                    'oid': orderid,
                    'opid': id,
                    'product_id': pid,
                    'cqty': cqty,
                    'cprice': cprice
                },
                cache: false,
                success: function(response) {
                    $("#userstatus").html(response.jsonmsg);
                    $("#userstatus").css('color', response.color);
                    window.location.reload();
                },
                error: function(xhr, status) {
                    alert('Unknown error ' + status);
                }
            });
        } else {
            return false;
        }

    }
</script>
<style>
    .summTable {
        border-collapse: collapse;
    }

    .summTable td,
    th {
        padding: 5px;
        color: #000;
    }

    .summTable .theadline td,
    th {
        padding: 5px;
        color: #fff;
        background: #333;
    }

    .modallabel {
        font-size: 15px;
        font-weight: bold;
        color: #333;
    }
</style>

<div class="right_col" role="main">
    <div class="">

        <div class="page-title">
            <div class="title_left pull-left">
                <h3>Order Details</h3>
            </div>
            <a class="btn btn-primary pull-right" href="<?php echo base_url('administration/order_list'); ?>">&#8592; Back</a>
        </div>
        <div class="clearfix"></div>
        <div class="row">

            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <?php if ($status == "Delivered") { ?>
                        <h2 style="float:right; width:100%; text-align:right">

                            <a href="<?php echo base_url("administration/invoice/{$order_id}");?>" type="button" class="btn btn-primary">Get Invoice</a>
                            <div class="modal fade" id="invoiceModal">
                                <div class="modal-dialog" role="dialog" style="z-index:9999">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title" style="text-align:left">Payment</h4>
                                        </div>
                                        <div class="modal-body">
                                            <?php echo form_open('administration/new_invoice'); ?>
                                            <table width="100%" border="0" bordercolor="#ccc" class="tableborder">
                                                <tr>
                                                    <td width="31%" align="left" class="modallabel">Total Amount</td>
                                                    <td width="7%" align="center">:</td>
                                                    <td width="62%" align="left" class="modallabel">
                                                        <?php echo '$ ' . $total_price; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="31%" align="left" class="modallabel">Paid Amount</td>
                                                    <td width="7%" align="center">:</td>
                                                    <td width="62%" align="left" class="modallabel">
                                                        <?php echo '$ ' . $paid_amount; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="31%" align="left" class="modallabel">Due Amount</td>
                                                    <td width="7%" align="center">:</td>
                                                    <td width="62%" align="left" class="modallabel">
                                                        <?php echo '$ ' . $due_amount; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="31%" align="left" class="modallabel">Payment Status</td>
                                                    <td width="7%" align="center">:</td>
                                                    <td width="62%" align="left" class="modallabel">
                                                        <?php echo $payment_status; ?>
                                                    </td>
                                                </tr>
                                                </tr>
                                                <tr>
                                                    <td width="31%" align="left" class="modallabel">Payment Method</td>
                                                    <td width="7%" align="center">:</td>
                                                    <td width="62%" align="left">
                                                        <select class="form-control" name="pay_method" style="width:50%; float:left; margin-bottom:3px;" onchange="paymentMethod(this.value)">
                                                            <option value="Cash">Cash</option>
                                                            <option value="Bank">Bank</option>
                                                            <option value="bKash">bKash</option>
                                                        </select>
                                                        <select class="form-control" name="bankinfo" id="bankinfo" style="width:50%; float:left; display:none">
                                                            <?php foreach ($bank_list->getResult() as $brow) : ?>
                                                            <option value="<?php echo $brow->b_id; ?>">
                                                                <?php echo $brow->bank_name . ' - ' . $brow->account_no; ?>
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div style="width:50%; float:left;">
                                                            <input type="text" name="tranid" id="tranid" class="form-control" style="width:100%; float:left; display:none" placeholder="Transaction ID" />
                                                            <input type="text" name="bkash_no" id="bkash_no" class="form-control" style="width:100%; float:left; display:none" placeholder="bKash No." />
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="31%" align="left" class="modallabel">Pay Amount</td>
                                                    <td width="7%" align="center">:</td>
                                                    <td width="62%" align="left">
                                                        <input type="text" name="paid_amount" id="paid_amount" onkeyup="checkPay()" onblur="checkPay();" class="form-control" placeholder="Paid Amount" style="width:50%; float:left" />
                                                        <input type="hidden" name="total_price" id="total_price" value="<?php echo $total_price; ?>" />
                                                        <input type="hidden" name="exspaid" id="exspaid" value="<?php echo $paid_amount; ?>" />
                                                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>" />
                                                        <input type="hidden" name="orderNumber" value="<?php echo $order_number; ?>" />
                                                        <input type="hidden" name="cust_id" value="<?php echo $customer_id; ?>" />
                                                        <input type="submit" name="invoiceCreate" value="Get Invoice" class="btn btn-primary" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" align="center">
                                                        <div id="errormsg" style="font-size:12px; padding:2px; text-align:center"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                            <?php echo form_close(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </h2>
                        <?php } ?>
                <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div style="width:100%">
                            <?php echo session()->getFlashdata('failedMsg'); ?>
                        </div>
                        <div class="container">
                            <table width="100%" border="0" cellspacing="3" cellpadding="3">
                                <tr>
                                    <td width="26%">
                                        <h3>Account Info</h3>
                                    </td>
                                    <td width="2%">&nbsp;</td>
                                    <td width="33%">
                                        <h3>Customer Information</h3>
                                    </td>
                                    <td width="2%">&nbsp;</td>
                                    <td width="36%">
                                        <h3>Shipping Address</h3>
                                    </td>
                                    <td width="1%">&nbsp;</td>
                                </tr>
                                <tr>
								<!-------------------- Account Information -------------->
                                    <td height="43" valign="top">
                                        <table width="98%" border="0" cellspacing="1" cellpadding="1">
                                            <tr>
                                                <td>
                                                    <?php echo $acc_name; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <?php echo $acc_email; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <?php echo $acc_contact; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td>&nbsp;</td>
                                    <td valign="top">
                                        <table width="98%" border="0" cellspacing="1" cellpadding="1">
                                          <!-------------------- Customer Information -------------->
										    <tr>
                                                <td>
                                                   <p><strong>Name: </strong>  <?php echo $ship_name; ?></p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
												<strong> Mobile:</strong> <?php echo $ship_mobile; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
												<strong> Email Address:</strong> <?php echo $ship_email; ?>
                                                </td>
                                            </tr>                                            
                                        </table>
                                    </td>
                                    <td>&nbsp;</td>
                                    <td valign="top">
                                        <table width="100%" border="0" cellspacing="1" cellpadding="1">
                                           <!-------------------- Shipping Information -------------->
										    <tr>
                                                <td>
                                                   <p><strong>Name: </strong>  <?php echo $ship_name; ?></p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
												<strong> Address: </strong><?php echo $ship_address; ?>
                                                </td>
                                            </tr>
											<tr>
                                                <td>
												<strong> Mobile:</strong> <?php echo $ship_mobile; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
												<strong> City:</strong>  <?php echo $ship_city; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
												<strong> Post Code:</strong>  <?php echo $ship_postcode; ?>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
												<strong>Country:</strong> <?php echo $ship_country; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td colspan="6">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td>
                                        <h3>Order Status</h3>
                                    </td>
                                    <!-- <td>
                                        <h3>Payment Method</h3>
                                    </td> -->
                                    
                                </tr>
                                <tr>
                                    <td valign="top">
									<form method="post" action="">
                                         <input type="hidden" name="cus_email" value="<?php echo trim($ship_email); ?>" />
                                       
										<select name="status" id="status" class="form-control" style="width:60%; float:left; margin:3px;padding:5px">
                                            <!-- <option value="<?php //echo $status; ?>">
                                                <?php //echo $status; ?>
                                            </option> -->
                                            <option <?php echo ($status == 'Processing')?'selected':''; ?> value="Processing">Processing</option>
                                            <option <?php echo ($status == 'Shipping')?'selected':''; ?> value="Shipping">Shipping</option>
                                            <option <?php echo ($status == 'Cancelled')?'selected':''; ?> value="Cancelled">Cancelled</option>
                                            <option <?php echo ($status == 'Delivered')?'selected':''; ?> value="Delivered">Delivered</option>
                                        </select>
                                        <button type="submit" name="sendstatus" value="<?php echo $order_id;?>" class="btn btn-primary" style="margin:3px;">
                                            Save</button>
										
									  </form>
                                    </td>
                                   
                                </tr>
                                <tr>
                                    <td colspan="6" height="5">
                                        <div style="border-bottom:1px solid #CCCCCC"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="6" height="40" bgcolor="#FFFFFF">
                                        <h3 style="padding:0; margin:0">Order Number - (<?php echo $order_id; ?>)</h3>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="6" height="5">
                                        <div style="border-bottom:1px solid #CCCCCC"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" valign="top">

                                        <table width="100%" cellpadding="2" cellspacing="1" class="summTable">
                                            <tr class="theadline">                                                
                                                <td align="center">Image</td>
                                                <td align="center">Name</td>
                                                <td align="center"> Code</td>
                                                <td align="center">Category</td>
                                                <td align="center">Txnid</td>
                                                <td align="center">Quantity</td>
                                                <td align="center">Unit Price</td>
                                                <td align="center">Total Price</td>
                                            </tr>
                                            <input type="hidden" value="<?php echo $order_id; ?>" id="orderid" />
                                            <?php
											$i = 0;
											$grand_total = 0;
											$order_q = $db->query("select * from orders_products where order_id ='" . $order_id . "'");
											// echo "<pre>";
											// print_r($order_q->getResult());
										       foreach ($order_q->getResult() as $rowq) {
												$opid = $rowq->id;
												$order_id = $rowq->order_id;
												$product_id = $rowq->product_id;
												$qty = $rowq->qty;
												$unit_price = $rowq->unit_price;
												$sub_total = $rowq->total_price;
												//$txnid = $rowq->txnid;

												$color = $rowq->color;
												$size = $rowq->size;
												$custom_order_text = $rowq->custom_order_text;
												$custom_order_images = $rowq->custom_order_images;
												
												$order_pro = $db->query("select * from product where product_id ='" . $product_id . "'");


												foreach ($order_pro->getResult() as $rowpro);
												$main_image = $rowpro->main_image;
												$product_name = $rowpro->product_name;
												$cat_id = $rowpro->cat_id;
												$pro_code = $rowpro->pro_code;
												$grand_total = $grand_total + $sub_total;
												//echo "<pre>";
												//print_r($grand_total);
												//echo $grand_total;
												$bonus_id = $rowq->bonus_id;

												$bonus_pro = $db->query("select * from product where product_id ='" . $bonus_id . "'");
												$bounsdata = $bonus_pro->getRow();
												// echo "<pre>";
												// 	print_r($bonus_pro->getRow());

												if ($i % 2 != 0) {
													$c = "#f5f5f5";
												} else {
													$c = "#FFFFFF";
												}
												$i++;
												?>
                                            <tr bgcolor="<?php echo $c; ?>" style="border-bottom:1px solid #ccc; font-size:13px;">
                                                
												<td align="center">
                                                    <?php 
													$source = $main_image;
													if (strpos($source, 'http') === 0) {	?>
                                                    <img src=" <?php echo $main_image; ?>" style="width:80px; height:50px; margin:5px; border:1px solid #333" />

                                                    <?php 
												} else { ?>
                                                    <img src="<?php echo base_url() ?>uploads/images/product/main_img/<?php echo $main_image; ?>" style="width:80px; height:50px; margin:5px; border:1px solid #333" />
                                                    <?php

												} ?>

                                                </td>
                                                <td align="center">
                                                    <p>
                                                        <?php echo $product_name; ?>
                                                    </p>
                                                </td>
                                                <td align="center">
                                                    <h6>
                                                        <?php echo $pro_code; ?>
                                                    </h6>
                                                </td>
                                                <td align="center">
                                                    <h6>
                                                        <?php echo $cat_id; ?>
                                                    </h6>
                                                </td>
                                                <td align="center">
                                                    <h6>
                                                        <?php echo $txnid; ?>
                                                    </h6>
                                                </td>
                                                <td align="right">
												<?php echo $qty; ?>
                                                </td>
                                                <!-- <td align="center" ><h6><strong><?php  ?></strong></h6></td>-->

                                                <td align="right">
                                                        <?php echo commonsetting()->currency.$unit_price; ?>                                                    
                                                </td>
                                                <td align="center">
                                                    <h6><strong>
                                                      <?php echo "$" . $sub_total; ?></strong></h6>
                                                </td>
                                            </tr>
                                            <?php
                                            }
                                            ?>
                                <!------------------ calculation ------------> 
											<tr>
                                                <td  colspan="7">
                                                    <p><strong>Product Total Amount-</strong></p>
                                                </td>                                                
                                                <td>
                                                    <p><strong>
                                                            <?php echo  commonsetting()->currency.number_format($grand_total, 2, '.', ''); ?></strong></p>
                                                    <?php  ?></strong></p>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="7">
                                                    <p><strong>Shipping Amount -</strong></p>
                                                </td>                                                
                                                <td>
                                                    <p><strong>
                                                            <?php echo  commonsetting()->currency.number_format($gshipping, 2, '.', ''); ?></strong></p>
                                                    <?php  ?></strong></p>
                                                </td>
                                            </tr>
											<tr>
                                                <td colspan="7">
                                                    <p><strong>GST (TAX)-</strong></p>
                                                </td>                                                
                                                <td>
                                                    <p><strong>
                                                            <?php echo  commonsetting()->currency.number_format($gtax, 2, '.', ''); ?></strong></p>
                                                    <?php  ?></strong></p>
                                                </td>
                                            </tr>
											<tr>
                                                <td colspan="7">
                                                    <p><strong>Ground Amount-</strong></p>
                                                </td>                                                
                                                <td>
                                                    <p><strong>
                                                            <?php echo  commonsetting()->currency.number_format($total_price, 2, '.', ''); ?></strong></p>
                                                    <?php  ?></strong></p>
                                                </td>
                                            </tr>
											<tr style="border-top:1px solid black !important;">
                                                <td colspan="7">
                                                    <p><strong>Paid Amount-</strong></p>
                                                </td>                                                
                                                <td>
                                                    <p><strong>
                                                            <?php echo  commonsetting()->currency.number_format($paid_amount, 2, '.', ''); ?></strong></p>
                                                    <?php  ?></strong></p>
                                                </td>
                                            </tr>
											<tr>
                                                <td colspan="8">
                                                    <p>Payment Method- <strong><span style="font-size:18px;"><?php echo $pay_method; ?></span></strong></p>
                                                </td>                                                
                                               
                                            </tr>
											
                                        </table>
                                    </td>
                                    <td>&nbsp;</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
