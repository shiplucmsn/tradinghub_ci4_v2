<div>
	<div style="width:100%">
		<div style="width:40%;float:left;">
			<img id="logo" src="<?php echo base_url("/uploads/images/company/".$clogo);?>"
				style="width:70%;height: 80px;">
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
					<th>Invoice#</th>
					<th>Terminal</th>
					<th>Customer</th>
					<th>Clark </th>
					<th>Sub Total</th>
					<th>GST</th>
					<th>Discount</th>
					<th>Price</th>
					<th>Date</th>
					 
				</tr>
			</thead>
			<tbody class="salesInvoice">
				<?php  
					$subtotalsum=0;
					$gstsum=0;
					$discount_amountsum=0;
					$paytotalsum=0;
					foreach($terminalSaleReportList as $value) { 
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
					<td><?php echo $salesInvoice; ?></td>
					<td><?php echo $terminalname; ?></td>
					<td><?php echo $customername; ?></td>
					<td><?php echo $clarkname; ?></td>
					<td><?php echo $this->currency;?><?php echo $subtotal; ?></td>
					<td><?php echo $this->currency;?><?php echo $gst; ?></td>
					<td><?php echo $this->currency;?><?php echo $discount; ?></td>
					<td><?php echo $this->currency;?><?php echo $paytotal; ?></td>
					<td><?php echo $date; ?></td>
					 
				</tr>
				<?php } ?>


			</tbody>
			<tfoot>
				<tr>
					<td colspan="4">Total</td>
					<td style="font-size: 14px;font-weight:600;padding:0"><?php echo $this->currency;?>
						<span><?php echo $subtotalsum; ?></span></td>
					<td style="font-size: 14px;font-weight:600;padding:0"><?php echo $this->currency;?>
						<span><?php echo $gstsum; ?></span></td>
					<td style="font-size: 14px;font-weight:600;padding:0"><?php echo $this->currency;?>
						<span><?php echo $discount_amountsum; ?></span></td>
					<td style="font-size: 14px;font-weight:600;padding:0"><?php echo $this->currency;?>
						<span><?php echo $paytotalsum; ?></span>
					</td>
					<td colspan="2"></td>

				</tr>
			</tfoot>
		</table>
	</div>
</div>
<style>
	@media print {
		#side-menu {
			display: none;
		}

		.nav_menu {
			display: none;
		}
	}

</style>
<script type="text/javascript">
	window.print();

</script>
