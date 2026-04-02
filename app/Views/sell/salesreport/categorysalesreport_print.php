<div >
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
					<th>Category</th>
					<th>Sub Category</th>
					<th>Price</th>
					<th>QTY</th>
					<th>Total</th>
					<th>Date</th>
				</tr>
			</thead>
			<tbody class="salesInvoice">
				<?php  
					$pricesum=0;
					$totalsum=0;
					foreach($categorySaleReportList as $value) { 
					$pricesum+=$value->price;
					$totalsum+=$value->total;;
					$sell_id= $value->sell_id;
					$cat_name=$value->cat_name;
					$sub_cat_name= $value->sub_cat_name;
					$qty=	 $value->qty;
					$price=	 $value->price;
					$total= $value->total;
					$date= $value->date;
				?>
				<tr class="getSalesData">
					<td><?php echo $sell_id; ?></td>
					<td><?php echo $cat_name; ?></td>
					<td><?php echo $sub_cat_name; ?></td>
					<td><?php echo $this->currency;?> <?php echo $price; ?></td>
					<td><?php echo $qty; ?></td>
					<td><?php echo $this->currency;?> <?php echo $total; ?></td>
					<td><?php echo $date; ?></td>
				</tr>
				<?php } ?>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="3">Total</td>
					<td  style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?><span><?php echo $pricesum; ?></span></td>
					<td style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?><span><?php echo $totalsum; ?></span></td>
					<td colspan="2"></td>
				</tr>
			</tfoot>
			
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
	// window.print();

</script>
