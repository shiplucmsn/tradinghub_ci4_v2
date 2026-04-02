 
<div style="width:100%">
	<h1 class="text-center text-danger" style="color: #D84315; text-align:center;"><strong> Purchase Order
		</strong></h1>
	<div >
		<img src="<?php
$db = \Config\Database::connect(); echo base_url('uploads/images/company/'.$clogo)?>" alt="<?php echo $cname; ?>" style="width:200px; height:auto;">
	</div>
	<address><?php echo $cadd; ?></address>
	
</div>
<div style="width:100%"> 
	<h2 style="width:50%"><strong>Billing To</strong></h2>
	<table width="100%">
		<!-------------------- Shipping Information -------------->
		<tbody>
			<tr>
				<td style="width:50%"><strong>Name:</strong><?php echo $cname; ?> </td>
				<td style="width:50%"><strong>Purchase Order: # PO-</strong><?php echo $poid; ?> </td>
			 
			</tr>
			<tr>
				<td style="width:50%"><strong>Mobile:</strong> <?php echo $cmob; ?> </td>
				<td style="width:50%"><strong>Date:</strong> <?php echo $purchasedate->date_time; ?> </td>
				
			</tr>
		</tbody>
	</table> 
</div>

<table class="table">
	<tbody>
		<tr style="background-color:#D84315; color:#fff;">
			<td><strong>S/R</strong></td>
			<td><strong>Name</strong></td>
			<td><strong>Qty</strong></td>
			<td><strong>Unit Price</strong></td>
			<td><strong><span class="style2">Amount</span></strong></td>
		</tr>
		<?php  if($AllpurchaseProduct){
			$totalUnitprice =0;
			$totalvatsum =0;
			$vatpercentsum =0;
			$i=0;
			foreach($AllpurchaseProduct as $value){ 
			$productid=$value->product_id;
			$vat=$value->gstorvatvalue;	
			$query=$db->query("Select product_name From  product where product_id={$productid}");
			$result=$query->getFirstRow();
			$order_qty =$value->order_qty;
			$pro_unit_price=$value->pro_unit_price;
			$multunit =(float)$order_qty * (float)$pro_unit_price;
			$vatpercent=(float)($multunit*$vat)/100;
			$totalvat=$vatpercent+$multunit;
			$totalUnitprice +=$multunit;
			$totalvatsum+=$totalvat;
			$vatpercentsum+=$vatpercent;
			$currencyquery=$db->query("Select * From company_info");
			$results=$currencyquery->getFirstRow();
			$currencypdf=$results->currency;
			$i++;
		?>
		<tr>
			<td class="section"><?php echo $i;?> </td>
			<td class="section"><?php  echo $result->product_name; ?></td>
			<td class="section"><?php  echo $value->order_qty;?></td>
			<td class="section"> <?php echo  $currencypdf.' '.number_format((float)$value->pro_unit_price, 2, '.', '');?></td>
			<td class="section"> <?php echo $currencypdf.' '.number_format((float)$multunit, 2, '.', '');?> </td>
		</tr>
		<?php }} ?>
	</tbody>
</table> 
<table class="table">
	<tbody>
			<tr> 
				<th></th> 
				<th></th> 
				<th></th> 
				<th style="padding: 5px;font-size: 16px;">Summery:</th>
				<th style="padding: 5px;font-size: 16px;"></th>
			</tr>
			<tr> 
				<th></th> 
				<th></th> 
				<th></th> 
				<th style="padding: 5px;">Sub Total:</th>
				<th style="padding: 5px;"><?php echo  $this->currency.' '.number_format((float)$totalUnitprice, 2, '.', ''); ?></th>
			</tr>
			<tr> 
				<th></th>
				<th></th>
				<th></th>
				<th style="padding: 5px;">GST/VAT:</th>
				<th style="padding: 5px;"><?php echo  $this->currency.' '.number_format((float)$vatpercentsum, 2, '.', ''); ?></th>
			</tr>
			<tr> 
				<th></th>
				<th></th>
				<th></th>
				<th style="padding: 5px;">Grand Total:</th>
				<th style="padding: 5px;"><?php echo  $this->currency.' '.number_format((float)$totalvatsum, 2, '.', ''); ?></th>
			</tr>
			
	</tbody>
</table>

 
