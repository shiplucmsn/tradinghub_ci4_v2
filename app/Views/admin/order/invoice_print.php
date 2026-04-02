
<style>
	body {
	  background: rgb(204,204,204); 
	}
	page {
	  background: white;
	  display: block;
	  margin: 0 auto;
	  margin-bottom: 0.5cm;
	  box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
	}
	page[size="A4"] {  
	  width: 21cm;
	  min-height: 29.7cm; 
	  height: auto;
	}
	page[size="A4"][layout="portrait"] {
	  width: 29.7cm;
	   min-height: 29.7cm; 
	   height: auto; 
	}
	page[size="A3"] {
	  width: 29.7cm;
	  height: 42cm;
	}
	page[size="A3"][layout="portrait"] {
	  width: 42cm;
	  height: 29.7cm;  
	}
	page[size="A5"] {
	  width: 14.8cm;
	  height: 21cm;
	}
	page[size="A5"][layout="portrait"] {
	  width: 21cm;
	  height: 14.8cm;  
	}
	@media print {
	  body, page {
		margin: 0;
		box-shadow: 0;
	  }
	}
	
	
	.printfontsize{
		font-size:18px;
		border-color:#000;
	}
</style>
<style>
	.summTable{
	border-collapse:collapse;
}
.summTable td, th{
	padding:2px;
	color:#000;
}
.summTable .theadline td, th{
	padding:3px;
	color:#000;
	font-weight:bold;
}
</style>
<?php
$db = \Config\Database::connect();
if ($order_q->getNumRows() > 0) {
	foreach ($order_q->getResult() as $rowq);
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
		window.location.href = '<?php echo base_url();?>administration/update_status?status=' + status + "&&id=" + id +
			"&&table=" + 'orders';
	}
	//window.onload=print();

</script>
<page size="A4" layout="portrait">
	<div style="width:97%; height:auto;padding:0.5cm;">
		<div style="width:100%; height:auto">
			<div style="padding:0; margin:0; width:30%; float:left">
				<a href="<?php echo base_url()?>"><img src="<?php echo base_url()?>assets/images/logo.png" alt="" style="width:100%; height:auto;" /></a>
			</div>
			<div style="width:40%; float:right; text-align:left; margin-left:30%;">
				<address style="width:85%; float:left">
					<?php echo ucfirst($cadd);?><br />
					Contact :
					<?php echo $cmob;?><br />
					Email :
					<?php echo $cem;?><br />
				</address>
			</div>
		</div>
		<div style="width:100%; height:auto; margin:30px 0 10px 0; float:left">
			<table class="summTable" border="0" width="100%" style="margin-top:20px;">
				<tr>
					<td width="79%" align="left">
						<h2 style="color:#FF0000; padding:0; margin:0">
						Order Number: <?php echo $order_id; ?>
							<?php //echo $pay_method.', '.' <strong>'.$total_price.'</strong> '.commonsetting()->currency; ?>
						</h2>
					</td>
					<td width="21%" align="left">
						<h3 style="border:2px solid #666666; width:150px; text-align:center; padding:5px">
							<?php echo date('Y-m-d');?>
						</h3>
					</td>
				</tr>
			</table>
		</div>
		<div style="width:100%; height:auto; margin:10px 0 10px 0; float:left">
			<table width="100%" style="border-collapse:collapse" border="1">
				<tr>
					<td align="left">
						<table width="100%" border="1" class="summTable">
							<tr>
								<td>Order Date</td>
								<td>
									<?php echo $payment_date;?>
								</td>
							</tr>
							<tr>
								<td>Order No.</td>
								<td>
									<?php echo $order_id;?>
								</td>
							</tr>
							<tr>
								<td>Invoice No.</td>
								<td>
									<?php echo $inv_id;?>
								</td>
							</tr>
							<tr>
								<td>Payment Method</td>
								<td>
									<?php echo $pay_method;?>
								</td>
							</tr>
							<?php if($txnid!=""){?>
							<tr>
								<td>Transaction ID</td>
								<td>
									<?php echo $txnid;?>
								</td>
							</tr>
							<?php } 
								if($card_name!=""){?>
							<tr>
								<td>Card Name</td>
								<td>
									<?php echo $card_name;?>
								</td>
							</tr>
							<?php } 
								if($card_number!=""){?>
							<tr>
								<td>Card Number</td>
								<td>
									<?php echo $card_number;?>
								</td>
							</tr>
							<?php } ?>
							<tr>
								<td valign="top">Total Amount</td>
								<td valign="top">
									<table width="100%">
										<tr>
											<td>Total Amount</td>
											<td align="right"><strong>
													<?php echo $total_price;?></strong></td>
											<td><?php echo commonsetting()->currency; ?></td>
										</tr>
										<tr>
											<td>Paid Amount</td>
											<td align="right"><strong>
													<?php echo $paid_amount;?></strong></td>
											<td><?php echo  commonsetting()->currency; ?></td>
										</tr>										
									</table>
								</td>
							</tr>
							<tr>
								<td style="color:red;">Payment Status</td>
								<td style="color:red;">
									<?php echo $payment_status;?>
								</td>
							</tr>
						</table>
					</td>
					<td valign="top" align="center">
						<address style="width:85%; float:left">
							<h2><strong>
									<?php echo $acc_name;?></strong></h2>
							<?php echo ucfirst($acc_address);?><br />
							Contact :
							<?php echo $acc_contact;?><br />
							Email :
							<?php echo $acc_email;?><br />
						</address>
					</td>
				</tr>
			</table>
		</div>
		<div style="width:100%; height:auto">
			<table class="table" border="1">
				<tr class="theadline">
					<td align="center">Name</td>
					<td align="center">Product Code</td>
					<td align="center">Quantity</td>
					<td align="center">Price</td>
					<td align="center">Total Price</td>
				</tr>
				<?php
					$i=0;
					$grand_total=0;
					
					
					$order_q=$db->query("select * from orders_products where order_id ='".$order_id."'");
					foreach($order_q->getResult() as $rowq){
					$order_id=$rowq->order_id;
					$product_id=$rowq->product_id;
					$qty=$rowq->qty;
					$unit_price=$rowq->unit_price;
					$sub_total=$rowq->total_price;
					
						$order_pro=$db->query("select * from product where product_id ='".$product_id."'");
						foreach($order_pro->getResult() as $rowpro);
						$main_image=$rowpro->main_image;
						$product_name=$rowpro->product_name;
						$pro_code=$rowpro->pro_code;
						$grand_total=$grand_total+$sub_total;
						if($i%2!=0)
						{
						$c="#f5f5f5";
						}
						else
						{
						$c="#FFFFFF";
						}
						$i++;
					?>
				<tr bgcolor="<?php echo $c; ?>">
				
					<td align="center" width="50%">
						<?php echo $product_name;?>
					</td>
					<td align="center">
						<?php echo $pro_code;?>
					</td>
					<td align="center">
						<?php echo $qty;?>
					</td>
					<td align="center">
						<?php echo ' <strong>'.$unit_price.'</strong>'.commonsetting()->currency;?>
					</td>
					<td align="center">
						<?php echo ' <strong>'.$sub_total.'</strong>'.commonsetting()->currency;?>
					</td>
				</tr>
				<?php
					}
				?>
			</table>
			<table class="summTable" border="1" width="100%" style="margin-top:30px;">
				<tr class="theadline">
					<td align="center">Shipping</td>
					<td align="center">GST(TAX)</td>
					<td align="center">Total Amount</td>
					<td align="center">Paid</td>
					<td align="center">Method</td>
				</tr>
				<tr>
					
					<td align="center">
						<?php echo ' <strong>'.$shippingCharge. '</strong> $';?>
					</td>
					<td align="center">
						<?php echo ' <strong>'.$tax. '</strong> '.commonsetting()->currency;?>
					</td>
					<td align="center">
						<?php echo ' <strong>'.$total_price. '</strong>'.commonsetting()->currency;?>
					</td>
					<td align="center">
						<?php echo ' <strong>'.$paid_amount. '</strong>'.commonsetting()->currency;?>
					</td>
					<td align="center" style="color:red;">
						<?php echo ' <strong>'.$pay_method. '</strong>'; ?>
					</td>
					
				</tr>
			</table>
				
			<table class="summTable" border="0" width="100%" style="margin-top:20px;">
				<!-------------------- Customer Information -------------->
				<tr>
					<td align="left">
						<h2 style="text-transform:uppercase;padding:0; margin:0">Received By:</h2>
					</td>
				</tr>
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
			</tr>
			</table>
		</div>
	</div>
</page>
