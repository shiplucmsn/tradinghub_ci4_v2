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
		<table class="table  table-striped">
			<thead>
                 <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Sub Category </th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
			</thead>
			<tbody class="salesInvoice">
                <?php 
                 $i = 1;
                foreach($dailySaleReportList as $value) {
					if($value->totalQty>0){
					?>
                    <tr class="getSalesData">
						<td><?php echo $i++; ?></td>
						<td><?php echo $value->productname; ?></td>
						<td><?php echo $value->cat_id; ?></td>
						<td><?php echo $value->sub_cat_id; ?></td>
						<td><?php echo $value->totalQty; ?></td>						
						<td><?php echo $this->currency;?><span><?php echo round($value->totalprice, 2); ?></td>		
                        <td><?php echo $value->date; ?></td>				
					</tr>
				<?php }} ?>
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
