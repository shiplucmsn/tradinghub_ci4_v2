<html>

<head>
	<title>Invoice</title>
	<style>
		body {
			background: rgb(255, 255, 255);
		}

		page {
			background: #ccc;
			display: block;
			margin: 0 auto;
			margin-bottom: 0.5cm;
			box-shadow: 0 0 0.5cm rgba(0, 0, 0, 0.5);
		}

		page[size="A4"] {
			width: 21cm;
			min-height: 29.7cm;
			height: auto;
			background: #ccc;
		}

		page[size="A4"][layout="portrait"] {
			width: 29.7cm;
			min-height: 29.7cm;
			height: auto;
			background: #ccc;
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

			body,
			page {
				margin: 0;
				box-shadow: 0;
				background: #ccc;
			}
		}


		.printfontsize {
			font-size: 18px;
			border-color: #000;
		}

		.summTable {
			border-collapse: collapse;
		}

		.summTable td,
		th {
			padding: 2px;
			color: #000;
		}

		.summTable .theadline td,
		th {
			padding: 3px;
			color: #000;
			font-weight: bold;
		}

	</style>

</head>

<body>
	<?php
$db = \Config\Database::connect();
	 $order_q=$db->query("select * from sell order by id desc limit 1");
		   if($order_q->getNumRows() > 0){
			  foreach($order_q->getResult() as $rowq){
			//   echo "<pre>";
			//   print_r($rowq);
			    $order_id=$rowq->id; 
			  $order_time=$rowq->datetime;
			  $customer_id=$rowq->customer_id;
			  $inv_id=$rowq->id; 
			  $gst=$rowq->gst; 
			   
			 
			  $pyaableamount=$rowq->subtotal;
			  $total_price=$rowq->GrandTotal;
			  $shippingCharge=$rowq->shipping_charge;
			  $paid_amount=$rowq->GrandTotal;
			  $due_amount=$rowq->GrandTotal;
			  $payment_status=$rowq->status; 
			  $pay_method=$rowq->pay_method;
			  $transition_id=$rowq->txnid;  
			  }  
			  
		  }
		  else{
			  $order_id=''; 
			  $order_time='';
			  $customer_id='';
			  $status='';
			  $pyaableamount ='';
			  $total_price='';
			  $shippingCharge = '';
			  $paid_amount='';
			  $due_amount='';
			  $payment_status=''; 
			  $pay_method='';
			  $transition_id='';
		  }
		//   if($customerQ->getNumRows() > 0){
		// 	  foreach($customerQ->getResult() as $rowc);
		// 	  $customer_id=$rowc->user_id;
		// 	  $acc_email=$rowc->email;
		// 	  $acc_contact=$rowc->mobile;
		// 	  $acc_name=$rowc->username;
		// 	  $acc_address=$rowc->address;
		//   }
		//   else{
		// 	  $customer_id='';
		// 	  $acc_email='';
		// 	  $acc_contact='';
		// 	  $acc_name='';
		// 	  $acc_address = '';
		//   }

		?>
	<page size="A4" layout="portrait">
		<div>
			<div style="width:100%; height:auto;display: flex;align-items: center;">
				<div style="width:30%; float:left">
					<a href="<?php echo base_url()?>"><img src="<?php echo base_url('uploads/images/company/'.$clogo)?>"
							alt="<?php echo $clogo?>" style="width:100%; height:auto;" /></a>
				</div>
				<div style="width:40%; float:right;">
					<address style="width:85%; float:left">
						<?php echo ucfirst($cadd);?><br />
						Contact :
						<?php echo $cmob;?><br />
						Email :
						<?php echo $cem;?><br />
					</address>
				</div>
			</div>
		</div>
		<div style="width:100%; height:auto">
			<table class="summTable" border="1" width="100%" style=" border-collapse:collapse">
				<tr class="theadline">
					<td align="center">#</td>
					<td align="center">Name</td>
					<td align="center">Size</td> 
					<td align="center">Quantity</td>
					<td align="center">Price</td>
					<td align="center">Total Price</td>
				</tr>
				<?php
					$i=0;
					$grand_total=0;
				 
				  
					$order_q=$db->query("select * from sellproduct where sell_id ='".$order_id."'");
					foreach($order_q->getResult() as $rowq){
						 
					$order_id=$rowq->sell_id;
					$product_id=$rowq->product_id;
					$size=$rowq->size;
					$product_name=$rowq->productname;
					
					$qty=$rowq->qty;
					  $up=$rowq->price;
					  $unit_price = number_format($up,2);
					  $ss=$rowq->total;
					  $sub_total = number_format($ss,2); 
					  $grand_total=number_format($grand_total,2)+$sub_total; 
					  $i++;
					?>
				<tr >
					<td align="center">
						<?php echo $i;?>
					</td>
					<td align="center">
						<?php echo $product_name;?>
					</td>
					<td align="center">
						<?php echo $size;?>
					</td>
				 
					<td align="center">
						<?php echo $qty;?>
					</td>
					<td align="center">
						<?php echo $currency; ?><?php echo  number_format($unit_price) ;?>

					</td>
					<td align="center">
						<?php echo $currency; ?>
						<?php echo  number_format($sub_total) ;?>
					</td>
				</tr>
				<?php  } ?>
			</table>
			<table class="summTable" width="100%">
				<tr>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="right" style="border: 1px solid;"><strong>Shipping Charge:</strong></td>
					<td align="center" style="border: 1px solid;"><strong>
							<?php echo $currency; ?> <?php echo '<strong>'. $shippingCharge .'</strong> ';?></strong>
					</td>

				</tr>
				<tr>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="center"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td align="right" style="border: 1px solid;"><strong>Vat:</strong></td>
					<td align="center" style="border: 1px solid;"><strong>
							<?php echo $currency; ?> <?php echo '<strong>'. $gst .'</strong> ';?></strong>
					</td>

				</tr>
				<tr>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="right" style="border: 1px solid;"><strong>Grand Total:</strong></td>
					<td align="center" style="border: 1px solid #000;color:#ff7600;"><strong>
							<?php echo $currency; ?>
							<?php echo '<strong>'.number_format($total_price, 2, '.', '').'</strong> ';?></strong></td>
				</tr>
				<tr>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="right" style="border: 1px solid;"><strong>Paid Amount:</strong></td>
					<td align="center" style="border: 1px solid #000;color:#3dab1a;"><strong>
							<?php echo $currency; ?>
							<?php echo '<strong>'.number_format($paid_amount, 2, '.', '').'</strong> ';?></strong></td>

				</tr>
				<tr>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="center"> &nbsp;</td>
					<td align="right" style="border: 1px solid;"><strong>Due:</strong></td>
					<td align="center" style="border: 1px solid #000;color:red;"><strong>
							<?php echo $currency; ?>
							<?php echo '<strong>'.number_format($due_amount, 2, '.', '').'</strong> ';?></strong></td>
				</tr>
			</table>

			<table class="summTable" border="0" width="100%" style="margin-top:20px; border-collapse:collapse">
				<tr>
					<td align="left">
						<h2 style="text-transform:uppercase;padding:0; margin:0">Received By:</h2>
					</td>
				</tr>
				<tr>
					<td align="left">
						<h4 style="padding:0; margin:0">Name and Signiture:</h4>
					</td>
				</tr>

			</table>

		</div>
	</page>
</body>

</html>
