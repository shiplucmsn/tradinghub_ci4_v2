<div>
	<div style="width:100%">
		<div style="width:40%;float:left;">
			<img id="logo" src="<?php
$db = \Config\Database::connect(); echo base_url("/uploads/images/company/".$clogo);?>"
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
	<p>
  <?php 
			  $sumsellT=0;
			  $sumpaidT=0;
			  $sumdueT=0;
			  $sumpurchasesT=0;
			  $sumprofitT=0;
			  $sumpurchaseTT=0;
			  
				 foreach ($profitandloseTotal as $value){
				 
					$sumsellT+=$value->paytotal;
					$sumpaidT+=$value->paidvalue;
					$sumdueT+=number_format((float)$value->due_amount, 2, '.', '');
				 // start for purchase price from sellproduct table then product table 
					$db->select("product_id,qty");
					$db->from("sellproduct");
					$sellproductdataT=$db->where('sell_id',$value->sell_id);
					$sellproductdataT=$db->get()->getResult();
					$sumpurchaseT = 0;
					$profitT = 0;
					//$qty = 1;
					foreach($sellproductdataT as $sellproductval){
					$product_id = $sellproductval->product_id;
					$qtyT = $sellproductval->qty;
					   if($product_id){
						   $queryT = $db->query("select purchase_price from product where product_id = {$product_id}");
						   $resultT = $queryT->getFirstRow();
						   if($resultT){
							  $purchaseprice = ($resultT)? $resultT->purchase_price : 0;
							  if($purchaseprice>0){
								$sumpurchaseT += ($resultT)? $purchaseprice*$qtyT : 0;
								$profitT=$value->paytotal - $sumpurchaseT;
							}
						}
					   }
					}
				
					$sumpurchaseTT+=$sumpurchaseT;
					$sumprofitT+=$profitT;
				}
					// end for purchase price from sellproduct table then product table 
				?>
  <!-- Total GST: <?php //echo round($profitandloseTotal->totalGst, 2);; ?><br/> -->
  <!-- Total Discount: <?php //echo round($profitandloseTotal->totalDiscountAmount, 2);; ?><br/>  -->
  <!-- Total Due: <?php //echo round($profitandloseTotal->totalDueAmount, 2);; ?><br/>  -->
  <?php if($profitandloseTotal){ ?>
  <b style="background: #2196f3;padding: 5px;border-radius: 7px; color:#ffffff; font-size:17px;">Total Profit: <?php echo round($sumprofitT, 2);; ?></b><br/>
  Total Purchase: <?php echo round($sumpurchaseTT, 2);; ?><br/>
  Total Sales: <?php echo round($sumsellT, 2);; ?><br/>
  <b class="text-warning">Total Due: <?php echo round($sumdueT, 2);; ?></b><br/>
  <?php } ?>
  
  </p>
		<table class="table table-striped">
			<thead style="color: #000;">
				<tr>
					<th>Date</th>
					<th>InvoiceID</th>
					<th>GST/VAT(<?php echo $this->currency;?>)</th>
					<th>GrandTotal(<?php echo $this->currency;?>)</th>
					<th>Discount(<?php echo $this->currency;?>)</th>
					<th>Purchase(<?php echo $this->currency;?>)</th>
					<th>Sell  (<?php echo $this->currency;?>)</th>
					<th>Paid(<?php echo $this->currency;?>)</th>
					<th>Due(<?php echo $this->currency;?>)</th>
					<th>Profit(<?php echo $this->currency;?>)</th>
				</tr>
			</thead>
			<tbody class="salesInvoice">
				<?php 
				$sumsell=0;
				$sumpaid=0;
				$sumdue=0;
				$sumpurchases=0;
				$sumprofit=0;
					foreach ($profitandloselist as $value){
					
						$sumsell+=$value->paytotal;
						$sumpaid+=$value->paidvalue;
						$sumdue+=number_format((float)$value->due_amount, 2, '.', '');
					// start for purchase price from sellproduct table then product table 
						$db->select("product_id,qty");
						$db->from("sellproduct");
						$sellproductdata=$db->where('sell_id',$value->sell_id);
						$sellproductdata=$db->get()->getResult();
						$sumpurchase = 0;
						$profit = 0;
						foreach($sellproductdata as $sellproductval){
						$product_id = $sellproductval->product_id;
						$qty = $sellproductval->qty;
						if($product_id){
							$query = $db->query("select purchase_price from product where product_id = {$product_id}");
							$result = $query->getFirstRow();
							if($result){
								$sumpurchase += ($result)? $result->purchase_price*$qty : 0;
								$profit=$value->paytotal -$sumpurchase;
							}
						}
						}
						$sumpurchases+=$sumpurchase;
						$sumprofit+=$profit;
						// end for purchase price from sellproduct table then product table 
					?>
				<tr>
					<td><?php echo $value->date; ?></td>
					<td><?php echo $value->sell_id; ?></td>
					<td><?php echo $value->gst; ?> <?php echo $this->currency;?></td> <!--gst -->
					<td><?php echo $value->GrandTotal; ?> <?php echo $this->currency;?></td> <!--GrandTotal -->
					<td><?php echo $value->discount_amount; ?> <?php echo $this->currency;?></td>  <!--Discount -->
					<td><?php echo $sumpurchase;?>  <?php echo $this->currency;?></td>  <!--Purchase -->
					<td><?php echo $value->paytotal; ?> <?php echo $this->currency;?></td>  <!--Sell price -->
					<td><?php echo $value->paidvalue; ?> <?php echo $this->currency;?></td>  <!--Paid -->
					<td><?php echo number_format((float)$value->due_amount, 2, '.', '');  ?> <?php echo $this->currency;?></td>  <!--Due -->
					<td><?php echo number_format((float)$profit, 2, '.', '');  ?> <?php echo $this->currency;?></td>  <!--Profit -->
				</tr>
				<?php } ?>
			</tbody>
			<tfoot style="color: #101010;">
				<tr>
					<td colspan="5">Total:</td> 
					<td><?php echo number_format((float)$sumpurchases, 2, '.', '').' '. $this->currency ;?></td>
					<td><?php echo number_format((float)$sumsell, 2, '.', '').' '. $this->currency ;?></td>
					<td><?php echo number_format((float)$sumpaid, 2, '.', '').' '. $this->currency ;?></td>
					<td><?php echo number_format((float)$sumdue, 2, '.', '').' '. $this->currency ;?></td>
					<td><?php echo number_format((float)$sumprofit, 2, '.', '').' '. $this->currency ;?></td>
					 
					 
					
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
