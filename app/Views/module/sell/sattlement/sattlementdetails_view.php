<div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<h1 class="text-center" style="font-size:30px; font-weight:800;"><?php echo $cname; ?></h1>
				<img src="<?php echo base_url('uploads/images/company/').$clogo;?>" width="210px">
				<h5>
					Mobile: <?php echo $cmob; ?><br />
					Email: <?php echo $cem; ?><br />
					Address: <?php echo $cadd; ?><br />
				</h5>
				<div class="x_content" style="border: 1px solid #065d0c9c;padding: 10px;">
				
				<form method="post" action="<?php echo base_url("Sell/sattlementstore/").$this->uri->segment(3); ?>">
					<div style="padding:20px;">
						<div>
							<!-- Sales And Taxes Summery -->
							<div class="row" style="padding:0px">
								<p class="sattlement-header">Sales And Taxes Summery</p>
								<table style="width:100%;">
									<tbody>
										<tr>
											<td style="width:60%;">Total Net Sales </td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> <span id="totalvalue"><?php echo round($result_sales->total_net_sales,2); ?></span></td>
										</tr>
										<tr>
											<td style="width:60%;">Tax</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> <span id="totaltax"><?php echo round($result_sales->tax,2); ?></span></td>
										</tr>
										<tr>
											<td style="width:60%;">Discount</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> <span id="discountval"><?php echo round($result_sales->descount,2); ?></span></td>
										</tr>
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total  Sales</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;"><?php echo $this->currency;?> <span id="totalSales"><?php echo round($result_sales->totalsales, 2); ?></span></td>
										</tr>
									</tfoot>
								</table>
							</div>
							<!-- Credit Card Breakdown -->
							<div class="row" style="padding:0px">
								<p class="sattlement-header"> Credit Card Breakdown</p>
								<table style="width:100%;">
									<tbody>									
										<tr>
											<td style="width:60%;">Paypal</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> 0
											<input type="hidden" name="papal" value="" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Master</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> 0
											<input type="hidden" name="mastercard" value="" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Visa</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> 0
											<input type="hidden" name="visacard" value="" />
											</td>
										</tr>
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total  Payments</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;"><?php echo $this->currency;?> <?php echo round($result_sales->total_payment_category, 2); ?></td>
										</tr>
									
									</tfoot>
								</table>
							</div>
							<!-- Credit Card Breakdown -->
							<div class="row" style="padding:0px">
								<p class="sattlement-header"> Others</p>
								<table style="width:100%;">
									<tbody>
										<tr>
											<td style="width:60%;">No. of Paying CustomerS:</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_sales->no_of_paying_customer, 2); ?></td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Transactions</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_sales->no_of_transactions, 2); ?></td>
										</tr>
										<tr>
											<td style="width:60%;">Items Sold</td>
											<td style="width:20%;text-align: center;"> <?php echo round($result_sales->no_of_item_sold, 2); ?></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> <?php echo round($result_sales->no_of_item_sold_amount, 2); ?></td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Refunds</td>
											<td style="width:20%;text-align: center;"><?php echo round($result_sales->no_of_refund, 2); ?></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> <?php echo round($result_sales->no_of_refund_amount, 2); ?></td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Suspended</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">0
											<input type="hidden" name="no_of_suspended" value="" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Voided</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">0
											<input type="hidden" name="no_of_voided" value="" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Open Drower</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_sales->no_of_open_drower, 2); ?></td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Login</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">0
												<input type="hidden" name="no_of_login" value="" />
											</td>
										</tr>
									</tbody>
									
								</table>
							</div>
						
					
							<!-- Payment Details -->
							<div class="row" style="padding:0px">
								<p class="sattlement-header">Payment Details</p>
								<table style="width:100%;">
									<tbody>
										<tr>
											<td style="width:60%;">Cash </td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> <span id="cashpayment"><?php echo round($result_sales->cash_amount, 2); ?></span></td>
										</tr>
										<tr>
											<td style="width:60%;">Credit</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo $this->currency;?> 0
											 <input type="hidden" name="credit_amount" value="" />
											</td>
										</tr>
									
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total  Payments</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;"><?php echo $this->currency;?> <span id="totalpayment"><?php echo round($result_sales->total_cash_credit_amount, 2); ?></span></td>
										</tr>
									
									</tfoot>
								</table>
							</div>
							<!-- Total Discount  -->
							<div class="row" style="padding:0px">
								<p class="sattlement-header">Total Discount</p>
								<table style="width:100%;">
									<thead style="border-bottom: 1px solid #065d0c9c">
										<tr>
											<th style="width:60%;">Discount Name </th>
											<th style="width:20%;text-align: center;">Count</th>
											<th style="width:20%;text-align: center;">Amount</th>
										</tr>
										</thead>
										<tbody>
											<tr>
												<td style="width:60%;">Rewards Card</td>
												<td style="width:20%;text-align: center;">0
													<input type="hidden" name="reward_card_count" value="" />
												</td>
												<td style="width:20%;text-align: center;"><?php echo $this->currency;?>  0
													<input type="hidden" name="reward_card_amount" value="" />
												</td>

											</tr>
										</tbody>
									</table>
								</div>
								<!-- Sales Categories -->
								<div class="row" style="padding:0px">
									<p class="sattlement-header">Sales Categories</p>
									<table style="width:100%;">
										<thead style="border-bottom: 1px solid #065d0c9c">
											<tr>
												<th style="width:60%;">Category </th>
												<th style="width:20%;text-align: center;">Quantity</th>
												<th style="width:20%;text-align: center;">Net Sales</th>
											</tr>
										</thead>
										<tbody>
											<?php
									foreach($result_productcat as $key=>$value){
										// print "<pre>";
										// print_r($value);
									//echo round($result_sales->totalamount, 0);
									 ?>
											<tr>
												<td style="width:60%;"><?php echo $value->product_name; ?></td>
												<td style="width:20%;text-align: center;">
													(<?php echo round($value->product_quantity, 2); ?>)</td>
												<td style="width:20%;text-align: center;">
													<?php echo $this->currency;?> <?php echo round($value->product_amount, 2); ?></td>
											</tr>
											<?php } ?>

										</tbody>
										<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
											<tr>
												<td style="width:60%;font-weight: 600;">Total Net Sales</td>
												<td style="width:20%;"></td>
												<td style="width:20%;text-align: center;font-weight: 600;">
												<?php echo $this->currency;?> <?php echo round($result_sales->category_total_net_sales, 2); ?>
												</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>


<style>
	.sattlement-header {
		text-align: center;
		text-transform: uppercase;
		font-weight: 600;
		font-size: 20px;
		border-bottom: 1px solid #065d0c9c;
	}
	@media print {
		.sidebar{
			display:none;
		}
		.nav_menu{
			display:none;
		}
	}
</style>
<script>
	 window.print();

</script>
