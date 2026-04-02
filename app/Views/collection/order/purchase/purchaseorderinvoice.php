 
<br>
<div class="col-sm-12">
	<div class="col-sm-4 backhide" style="width:30%;"><a href="<?php
$db = \Config\Database::connect(); echo base_url('OrderController/purchaseorderlist'); ?>" class="btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a></div>
	<div class="col-sm-4 purchasedisplay" style="width:38%;"><h1 class="text-center text-danger" style="color: #D84315; text-align:center;"><strong> Purchase Order </strong></h1></div>
	<div class="col-sm-4 printhide" style="width:30%;"><a class="btn-sm btn-success" style="float:right; cursor:pointer" onclick="purchaseorderprint()"><i class="fa fa-print"></i> Print</a></div>
</div>
<div class="col-sm-12" style="width:100%;">
	<img src="<?php echo base_url('uploads/images/company/'.$clogo)?>" alt="<?php echo $cname; ?>"style="width:200px; height:auto;">
	
</div>
<div class="col-sm-12" style="width:100%">
	<div class="col-md-6" style="width:50%;float:left">
		<h2><strong>Billing To</strong></h2>
		<table width="100%">
			<!-------------------- Shipping Information -------------->
			<tbody>
				<tr>
					<td><strong>Name: </strong><?php echo $cname; ?> </td>
				</tr>
				<tr>
					<td><strong> Mobile:</strong> <?php echo $cmob; ?> </td>
				</tr>
				<tr>
					<td><strong><address><?php echo $cadd; ?></address>	 </td>
				</tr>
			</tbody>
		</table>
	</div>
	 
	<div class="col-md-6 purchasedate" style="width:50%;">
		<h6><strong>Purchase Order: # PO- <?php echo $poid; ?></strong></h6>
		<h6><strong>Date: <?php echo $purchasedate->date_time;?></strong></h6>
		
	</div>
</div>
<div class="col-sm-12" style="width:100%;">
	<table class="table" style="width:100%;">
		<tbody>
			<tr style="background-color:#D84315; color:#fff;">
				<td ><strong>S/R</strong></td>
				<td ><strong>Name</strong></td>
				<td ><strong>Qty</strong></td>
				<td ><strong>Unit Price</strong></td>
				 
				<td ><strong><span class="style2">Sub Total</span></strong></td>
				 
			</tr>
				<?php  if($AllpurchaseProduct){ 
						echo "<pre>";
						print_r($AllpurchaseProduct); 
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
					$i++;
				?>
				
			<tr class="table_hover" >
				<td class="section"><?php echo $i;?> </td>
				<td class="section"><?php echo $result->product_name?></td>
				<td class="section"><?php echo $value->order_qty;?></td>
				 
				<td class="section"><?php echo  $this->currency.' '.number_format((float)$value->pro_unit_price, 2, '.', '');?></td>
				 
				<td class="section"><?php echo $this->currency.' '.number_format((float)$multunit, 2, '.', '');?> </td>
				 
			 
			</tr>
			<?php  }}   ?>
		</tbody>
	</table>
</div>
	<div style="width:100%">
		<div style="width:60%; float:left;">.</div>
		<div style="width: 30%;float: left; padding: 0px 15px 10px;background: #dbe4ecc2; margin-bottom: 20px;">
		 <h3>Summery :</h3>
			<div style="width:60%; float:left; padding: 5px;">Sub Total</div>
			<div style="width:40%; float:left;padding: 5px;">:<?php echo  $this->currency.' '.number_format((float)$totalUnitprice, 2, '.', ''); ?></div>
			<div style="width:60%; float:left;padding: 5px;">GST/VAT</div>
			<div style="width:40%; float:left;padding: 5px;">:<?php echo  $this->currency.' '.number_format((float)$vatpercentsum, 2, '.', '');?></div>
			<div style="width:60%; float:left;padding: 5px;">Grand Total</div>
			<div style="width:40%; float:left;padding: 5px;">: <?php echo  $this->currency.' '.number_format((float)$totalvatsum, 2, '.', '');?></div>
		
		</div>
	</div>
<script>
function purchaseorderprint()
{
	 
	window.print();
	
} 
</script>

<style>
	@media print {
		#side-menu {
			display: none;
		}
		.nav_menu {
			display: none;
		}
		.backhide {
			display: none;
		}
		.printhide {
			display: none;
		}
		.purchasedisplay {
			text-align:center;
			width:100% !important;
		}
		 
	}

</style>
	 
