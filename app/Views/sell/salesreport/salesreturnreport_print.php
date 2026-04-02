<div>
	<div style="width:100%">
		<div style="width:40%;float:left;">
			<img id="logo" src="<?php echo base_url("/uploads/images/company/".$clogo);?>" style="width:70%;height: 80px;">
		</div>
		<div style="width:60%;float:left;">
			<p id="companyName" style="font-size:24px;font-weight: bold;"><?php echo $cname?></p>
			<p style="margin: 0 0 0px;" id="address"><?php echo $cadd; ?></p>
			<p style="margin: 0 0 0px;" id="phoneNumber"><?php echo $cmob; ?></p>
			<p style="margin: 0 0 0px;" id="email"><?php echo $cem; ?>
		</div>
	</div>
	<div class="col-md-12">
		<table class="table table-striped" >
			<thead >
				<tr>
					<th style="width:5%">Invoice#</th>
					<th style="width:50%;text-align:center">Name</th>
					<th style="width:10%">Price</th>
					<th style="width:5%">qty</th>
					<th style="width:15%">Total</th>
					<th style="width:15%">Date</th>
				</tr>
			</thead>
			<tbody class="salesInvoice">
				<?php  
					$pricesum=0;
					$qtysum=0;
					$totalsum=0;
					foreach($SaleReturnReportList as $value) { 
					$pricesum+=$value->price;
					$qtysum+=$value->qty;	
					$totalsum =$value->total;

					$invoice_sell_id= $value->invoice_sell_id;
					$product_name= $value->product_name;
					$price=$value->price;
					$qty= $value->qty;
					$total= $value->total;
					$date= $value->date;
				?>
				<tr>
					<td><?php echo $invoice_sell_id; ?></td>
					<td><?php echo $product_name;?></td>
					<td><?php echo $this->currency;?> <?php echo $price; ?></td>
					<td><?php echo $qty; ?></td>
					<td><?php echo $this->currency;?> <?php echo $total; ?></td>
					<td><?php echo $date; ?></td>
				</tr>
				<?php } ?>

			</tbody>
			
		</table>
		<table class="table table-striped">
			<tbody>
				<tr>
					<td style="width:5%">Total:</td>
					<td style="width:50%;text-align:center"></td>
					<td style="width:10%"><?php echo $this->currency;?> <?php echo $pricesum; ?></td>
					<td style="width:5%"><?php echo $qtysum; ?></td>
					<td style="width:15%"><?php echo $this->currency;?> <?php echo $totalsum; ?></td>
					<td style="width:15%"></td>
				</tr>
			</tbody>
		</table>
	</div>
	</div>
<style>
	@media print {
		#side-menu{
			display:none;
		}
		.nav_menu{
			display:none;
		}
	}

</style>
<script type="text/javascript">
	window.print();

</script>
