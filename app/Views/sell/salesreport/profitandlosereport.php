 <br>

 <div class="col-md-12 col-sm-12 col-xs-12">
 	<div class="col-md-12" style="padding:0px;">
 		<div class="col-md-1">
 			<?php
$db = \Config\Database::connect(); 
				$from_date=$this->input->get('from_date');
				$to_date=$this->input->get('to_date');
			?>
 			<a href="<?php echo base_url('posmanager/profitandlosereportprint?from_date='.$from_date.'&to_date='.$to_date); ?>"
 				class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a>
 		</div>
 		 
 		<div class="col-md-7">
 			<table width="100%">
 				<tr>
 					<form action="<?php echo base_url('posmanager/profitandlosereport');?>" method="get" accept-charset="utf-8">
						<div class="col-md-5" style="padding:0px">
							 <input name="from_date" value="<?php echo $from_date;?>" autocomplete="off"class="form-control date-picker" required type="text" id=""
 								placeholder="Search From Date" />
						</div>
						<div class="col-md-5" style="padding:0px">
							<input name="to_date" value="<?php echo $to_date; ?>" autocomplete="off" class="form-control date-picker" required type="text" id="to_date"
 								placeholder="Search To Date">
						</div>
						<div class="col-md-2" style="padding:0px">
							<input type="submit" value="Search" class="btn btn-success">
						</div>
 					</form>
 				</tr>
 			</table>
 		</div>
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
					//$qty = 1;
					foreach($sellproductdata as $sellproductval){
					$product_id = $sellproductval->product_id;
					$qty = $sellproductval->qty;
					   if($product_id){
						   $query = $db->query("select purchase_price from product where product_id = {$product_id}");
						   $result = $query->getFirstRow();
						   if($result){
							  $purchaseprice = ($result)? $result->purchase_price : 0;;
							  if($purchaseprice>0){
								$sumpurchase += ($result)? $result->purchase_price*$qty : 0;
								$profit=$value->paytotal - $sumpurchase;
							}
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
				<td colspan="5">Total</td> 
				<td><?php echo number_format((float)$sumpurchases, 2, '.', '').' '. $this->currency ;?></td>
				<td><?php echo number_format((float)$sumsell, 2, '.', '').' '. $this->currency ;?></td>
				<td><?php echo number_format((float)$sumpaid, 2, '.', '').' '. $this->currency ;?></td>
				<td><?php echo number_format((float)$sumdue, 2, '.', '').' '. $this->currency ;?></td>
				<td><?php echo number_format((float)$sumprofit, 2, '.', '').' '. $this->currency ;?></td>
 			</tr>
 		</tfoot>
 	</table>
 	<p><?php echo $links; ?></p>
 </div>
 
 <script type="text/javascript">
 	// ********************************************************
 	// *                 date time picker                     *
 	// ********************************************************
 	$(document).ready(function () {
 		$('.date-picker').daterangepicker({
 			singleDatePicker: true,
 			calender_style: "picker_4",
 			format: 'YYYY-MM-DD'
 		}, function (start, end, label) {
 			console.log(start.toISOString(), end.toISOString(), label);
 		});
 	});
 	// ********************************************************
 	// *                    Sales Invoice search              *
 	// ********************************************************

 	$(document).ready(function () {
 		$("#salesRetrunInvoiceSearch").on("keyup", function () {
 			var value = $(this).val().toLowerCase();
 			$(".salesInvoice tr").filter(function () {
 				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
 			});
 		});

 	});
 </script>
