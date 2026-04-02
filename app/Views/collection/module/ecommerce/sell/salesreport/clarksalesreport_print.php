<div  >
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
		<table class="table table-striped">
			<thead>
				<tr>
					<th style="width:5%">Invoice#</th>
					<th style="width:5%">Terminal</th>
					<th style="width:10%">Customer</th>
					<th style="width:10%">Clark </th>
					<th style="width:15%">Sub Total</th>
					<th style="width:15%">GST</th>
					<th style="width:15%">Discount</th>
					<th style="width:15%">Price</th>
					<th style="width:10%">Date</th>
					 
				</tr>
			</thead>
			<tbody class="salesInvoice">
				<?php  
				$subtotalsum=0;
				$gstsum=0;
				$discount_amountsum=0;
				$paytotalsum=0;
					foreach($clarkSaleReportList as $value) { 
						$subtotalsum += $value->subtotal;
						$gstsum+=$value->gst;
						if(is_numeric($value->discount_amount)){
							$discount_amountsum+=$value->discount_amount;
						}
						if(is_numeric($value->paytotal)){
							$paytotalsum+=$value->paytotal;
						}
						$salesInvoice= $value->id;
						$terminalname=$value->terminalname;
						$customername= $value->customername;
						$clarkname=	 $value->username;
						$subtotal= $value->subtotal;
						$gst= $value->gst;
						$discount= $value->discount_amount;
						$paytotal= $value->paytotal;
						$date= $value->date;
				?>
				<tr>
					<td style="width:5%"><?php echo $salesInvoice; ?></td>
					<td style="width:5%"><?php echo $terminalname; ?></td>
					<td style="width:10%"><?php echo $customername; ?></td>
					<td style="width:10%"><?php echo $clarkname; ?></td>
					<td style="width:15%"><?php echo $this->currency;?> <?php echo $subtotal; ?></td>
					<td style="width:15%"><?php echo $this->currency;?> <?php echo $gst; ?></td>
					<td style="width:15%"><?php echo $this->currency;?> <?php echo $discount; ?></td>
					<td style="width:15%"><?php echo $this->currency;?> <?php echo $paytotal; ?></td>
					<td style="width:10%"><?php echo $date; ?></td>
					 
				</tr>
				<?php } ?>
			</tbody>
		</table>
		<table class="table table-striped">
			<tbody>
				<tr>
					<td>Total:</td>
					<td></td>
					<td></td>
					<td></td>
					<td style="font-size: 14px;font-weight:600; "><?php echo $this->currency;?> <span><?php echo $subtotalsum; ?></span></td>
					<td style="font-size: 14px;font-weight:600; "><?php echo $this->currency;?><span> <?php echo $gstsum; ?></span></td>
					<td style="font-size: 14px;font-weight:600; "><?php echo $this->currency;?> <span><?php echo $discount_amountsum; ?></span></td>
					<td style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?> <span><?php echo $paytotalsum; ?></span></td>
					<td  ></td>
					 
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
