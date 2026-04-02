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
	
	<div class="col-md-12" > <p style="font-size: 16px;font-weight: 600; color:#FF5722;"> Total Price:<?php echo number_format($sumexpiredsoonproduct->sum,2) ;?> </p></div>
	
	<div class="col-md-12">
		<table class="table  table-striped">
			<thead>
				<tr>
					<th>Product</th>
					<th>category</th>
					<th>Sub Category</th>
					<th>Quantity</th>
					<th>Price</th>
					<th>Eexpired Date</th>
				</tr>
			</thead>
			<tbody class="salesInvoice">
				<?php  
					$purchase_pricesum=0;
						foreach($expiredsoonproduct as $value) { 
							$product_name = $value->product_name;
							$manufacturer=$value->manufacturer;
							$category=$value->cat_id;
							$cat_name=$value->cat_name;
							$subcategory= $value->scat_id;
							$sub_cat_name= $value->sub_cat_name;
							$qty=$value->qty;
							$dd=$value->purchase_price;
							$purchase_price =number_format($dd, 2, '.', '');
							$multisum=(float) $qty*$purchase_price;
							$entry_date=$value->entry_date;
							$expired=$value->expired;
							$purchase_pricesum+=$multisum;
					?>
				<tr>
					<td><?php echo $product_name; ?></td>
					<td><?php echo $cat_name; ?></td>
					<td><?php echo $sub_cat_name; ?></td>
					<td><?php echo $qty; ?></td>
					<td><?php echo $this->currency;?> <?php echo $purchase_price; ?></td>
					<td><?php echo $expired; ?></td>
				</tr>
				<?php } ?>
				<tr>
					<td colspan="4" class="text-center" style="font-weight:700">Total Amount:</td>
					<td colspan="2" style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?>
						<?php echo $purchase_pricesum; ?></td>
				</tr>
			</tbody>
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
