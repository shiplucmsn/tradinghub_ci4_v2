<?php
$db = \Config\Database::connect();
if ($order_q->getNumRows() > 0) {
	// print "<pre>";
	// print_r($order_q->getResult());
	foreach ($order_q->getResult() as $rowq);
	// echo "<pre>";
	// print_r($rowq);
	$order_id = $rowq->order_id;
	$order_number = $rowq->order_number;
	$order_time = $rowq->order_time;
	$customer_id = $rowq->customer_id;
	$status = $rowq->status;
	$total_price = $rowq->total_price;
	$paid_amount = $rowq->paid_amount;
	$tax = $rowq->tax;
	$shipping = $rowq->shipping;
	$due_amount = $rowq->due_amount;
	$payment_status = $rowq->payment_status;
	$payment_date = $rowq->payment_date;
	$date = $rowq->date;
	$payment_dates = $rowq->payment_dates;
} else {
	$order_id = '';
	$order_number = '';
	$order_time = '';
	$customer_id = '';
	$status = '';
	$total_price = '';
	$paid_amount = '';
	$tax = '';
	$shipping = '';
	$due_amount = '';
	$payment_status = '';
	$payment_date = '';
	$date = '';
	$payment_dates = '';
}
if ($customerQ->getNumRows() > 0) {
	foreach ($customerQ->getResult() as $rowc);
	$customer_id = $rowc->user_id;
	$acc_email = $rowc->email;
	$acc_contact = $rowc->mobile;
	$acc_name = $rowc->username;
} else {
	$customer_id = '';
	$acc_email = '';
	$acc_contact = '';
	$acc_name = '';
}

if ($billing->getNumRows() > 0) {
	foreach ($billing->getResult() as $rowb);
	$shipping_id = $rowb->id;
	$bill_name = $rowb->fname . '' . $rowb->lname;
	$bill_address1 = $rowb->address1;
	$bill_address2 = $rowb->address2;
	$bill_contact = $rowb->mobile;
	$bill_company = $rowb->company;
	$bill_country = $rowb->country;
	$bill_city = $rowb->city;
	$bill_street = $rowb->street;
	$bill_postcode = $rowb->postcode;
} else {
	$shipping_id = '';
	$bill_name = '';
	$bill_address1 = '';
	$bill_address2 = '';
	$bill_contact = '';
	$bill_company = '';
	$bill_country = '';
	$bill_city = '';
	$bill_street = '';
	$bill_postcode = '';
}

if ($shippingdata->getNumRows() > 0) {
	foreach ($shippingdata->getResult() as $rows);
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
?>
<script type="text/javascript">
    function update_status(id) {
        var status = document.getElementById("status").value;
        window.location.href = '<?php echo base_url(); ?>administration/update_status?status=' + status + "&&id=" + id +
            "&&table=" + 'orders';
    }
</script>
<?php  
	$query = $this ->db
	-> select('name')
	-> where('location_id', $ship_country)
	-> limit(1)
	-> get('countryall');
   $countryname=$query->getFirstRow();
   
if($countryname){
   $countryname=$countryname->name;
}else{
	$countryname='';	
}
?>

	  

<div class="right_col" role="main" id="printMe">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">

                <div class="x_content">
                    <div style="width:100%">
                        <?php echo session()->getFlashdata('successMsg'); ?>
                    </div>
                    <div class="container">
                        <div class="col-sm-12">
					
						    <div class="col-sm-12" style="padding:0; margin:0">
							   <a class="pull-right"  data-toggle="modal" data-target="#myModal" ><i class="fa fa-print"></i> PDF Send Email</a>
								<!-- Modal -->
								<div class="modal fade" id="myModal" role="dialog">
									<div class="modal-dialog">
									
									<!-- Modal content-->
									<div class="modal-content">
										<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4 class="modal-title">Send Email</h4>
										</div>
										<form method="post" action="<?php echo base_url('administration/invoicepdf/' . $inv_id); ?>">
										<div class="modal-body">
										   <div class="form-group">
										  	  <input type="" class="form-control" name="client_email" placeholder="Email Address">
										   </div>
										   <div style="clear:both"></div>
										   <div class="form-group">
												<textarea placeholder="Please message here.." class="form-control" name="client_message"></textarea>
										   </div>
											
										</div>
										<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
										<button type="submit" class="btn btn-primary">Form Submit</button>
										</form>
										</div>
									</div>
									
									</div>
								</div>
								
							<h1 class="text-center text-danger" style="color: #D84315; text-align:center;"><strong> TAX INVOICE </strong></h1>
							<div class="col-md-2">
                                <img src="../../uploads/images/company/<?php echo $clogo; ?>" alt="" style="width:200px; height:auto;" />
                            </div>
							<div style="clear:both"></div><br/>
								   <address >                                    
                                    <?php echo ucfirst($cadd); ?><br/>
                                    Contact :
                                    <?php echo $cmob; ?><br/>
                                    Email :
                                    <?php echo $cem; ?><br/> 
                                </address>
						    </div>
                           
						
                            <div class="col-sm-12 row">
							<div class="col-sm-4 col-md-4" style="width:30%;">
								<h2><strong>Billing To</strong></h2>
								<table width="100%" border="0" cellspacing="1" cellpadding="1">
                                           <!-------------------- Shipping Information -------------->
										    <tr>
                                                <td>
                                                   <strong>Name: </strong>  <?php echo $ship_name; ?>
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
												<strong>Country:</strong> <?php echo $countryname; ?>
                                                </td>
                                            </tr>
                                        </table>
							</div>
							<div class="col-sm-5 col-md-5" style="width:38%;">
								<h2><strong>Shipping To</strong></h2>
								<table width="100%" border="0" cellspacing="1" cellpadding="1">
                                           <!-------------------- Shipping Information -------------->
										    <tr>
                                                <td>
                                                   <strong>Name: </strong>  <?php echo $ship_name; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
												<strong> Address: </strong><?php echo $ship_address; ?>
                                                </td>
                                            </tr>
											
                                        </table>
							</div>
							<div class="col-sm-3 col-md-3" style="width:30%;">
							  <h4><strong>Invoice: # <?php echo $inv_id; ?></strong></h4>
							  
							  <h6><strong> <?php if($date){echo 'Order Date: '.date("Y-m-d",strtotime($date));}else{ echo 'Payment Date:'.$payment_dates;}?></strong></h6>
                                
							</div>

                                
                            </div>
                        </div>
                        

                        <div class="responsive">
                            <table class="table">
                                <tr>                                   
                                    <td style="background-color:#D84315; color:#fff;" bgcolor="#D84315" class="table_header"><strong>Qty</strong></td>
                                    <td style="background-color:#D84315; color:#fff;" bgcolor="#D84315" class="table_header"><strong>Description</strong></td>                                 
                                    <td  style="background-color:#D84315; color:#fff;" bgcolor="#D84315" class="table_header"><strong>Unit Price</strong></td>
                                    <td style="background-color:#D84315; color:#fff;" bgcolor="#D84315" class="table_header"><strong><span class="style2">Amount</span></strong></td>
                                </tr>
                                <?php
								$i = 0;
								$grand_total = 0;
								$order_q = $db->query("select * from orders_products where order_id ='" . $order_id . "'");
								foreach ($order_q->getResult() as $rowq) {
									
									$order_id = $rowq->order_id;
									$product_id = $rowq->product_id;
									$qty = $rowq->qty;
									$unit_price = $rowq->unit_price;
									$sub_total = $rowq->total_price;

									$order_pro = $db->query("select * from product where product_id ='" . $product_id . "'");
									foreach ($order_pro->getResult() as $rowpro);
									$main_image = $rowpro->main_image;
									$product_name = $rowpro->product_name;
									$pro_code = $rowpro->pro_code;
									$grand_total = $grand_total + $sub_total;
									if ($i % 2 != 0) {
											$c = "#f5f5f5";
										} else {
											$c = "#FFFFFF";
										}
									$i++;
									?>
									

                               	 <tr class="table_hover" bgcolor="<?php echo $c; ?>">
									<td class="section">
										<?php echo $qty; ?>
                                    </td>                                 
                                    <td  class="section">
                                            <?php echo $product_name; ?>
                                    </td>
                                    
                                    <td class="section">
                                        <?php echo commonsetting()->currency.$unit_price; ?>
                                    </td>
                                    <td class="section">
                                        <?php echo commonsetting()->currency.$sub_total; ?>
                                    </td>
                                </tr>
                                <?php

							}
							?>
                              
							   <tr>
							       <td colspan="2" style="border-top: 0px solid #ddd;"></td>
								   <td colspan="1">Shipping Amount</td>
									<td colspan="1"><?php echo commonsetting()->currency.$shipping; ?></td>
							   </tr>
							   <tr>
							       <td colspan="2" style="border-top: 0px solid #ddd;"></td>
								   <td colspan="1">GST (TAX)</td>
									<td colspan="1" ><?php echo commonsetting()->currency.number_format((float)$tax, 2, '.', '');; ?></td>
							   </tr>
							   <tr>
								   <td colspan="2" style="border-top: 0px solid #ddd;"></td>
								   <td colspan="1">Total Amount</td>
									<td colspan="1"><?php echo commonsetting()->currency.$total_price; ?></td>
							   </tr>
							   <tr>
							       <td colspan="2" style="border-top: 0px solid #ddd;"></td>
								   <td colspan="1">Paid Amount</td>
									<td colspan="1" ><?php echo commonsetting()->currency.$paid_amount; ?></td>
							   </tr>
							   <tr>
							       <td colspan="2" style="border-top: 0px solid #ddd;"></td>
								   <td colspan="1">Method</td>
									<td colspan="1"  class="text-danger"><?php if( $pay_method==3) {echo 'Cash On Payment';} ?></td>
							   </tr>
                            </table>
				      <?php if($pay_method==3) {?>
						<div class="paidimage" style="width: 16.66666667%; position: absolute;margin-left: 15%; margin-top: -10.5%;">
							<img src="../../asset/images/unpaid.jpg" width="100%"/>
					   </div>
					  <?php }else {  ?>
					   <div class="paidimage" style="width: 16.66666667%; position: absolute;margin-left: 24%; margin-top: -10.5%;">
							<img src="../../asset/images/paid2.png" width="100%"/>
					   </div>
					  <?php }?>

					   <hr>
						<div class="col-md-12">
						    <div class="col-md-8" style="width:66%;">
							   <span style="font-size:20px; color:#D84315 "><strong>Terms & conditions</strong></span>
								<p>Your product will be shipped within 3-7 business days.</p>
								
							</div>
							<div class="col-md-3 text-right" style="width:30%;">
								<span style="font-size:18px; color:#D84315 "><strong>Thank you for shopping with us</strong></span>
								<img src="../../asset/images/credit_card_icons.jpg" width="60%"/>
								
							</div>
						</div>
                        </div>
					
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
	<style>
	.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 8px 14px;
    line-height: 1.5384616;
    vertical-align: top;
     border-top: 0px solid #ddd; 
	}
	hr {
		margin-top: 20px;
		margin-bottom: 20px;
		border-top: 1px solid #d84315;
		}
		
	
	</style> 
<script>
	function printDiv(divName){
		var printContents = document.getElementById(divName).innerHTML;
		var originalContents = document.body.innerHTML;
		document.body.innerHTML = printContents;
		window.print();
		document.body.innerHTML = originalContents;
	}
</script>
<style>
	@media print {
			.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
			padding: 8px 14px !important;
			line-height: 1.5384616 !important;
			vertical-align: top !important;
			border-top: 0px solid #ddd !important; 
			}
			hr {
				margin-top: 20px !important;
				margin-bottom: 20px !important;
				border-top: 1px solid #d84315 !important ;
				}
				.printbutton{ display: none !important; }
		
		}
</style>

