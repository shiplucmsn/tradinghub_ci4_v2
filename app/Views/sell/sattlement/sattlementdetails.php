<div >
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content"><br/>
				<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
				<form method="post" action="<?php echo base_url("Sell/sattlementstore/").$this->uri->segment(3); ?>">
					<div class="col-md-12">
							<!-- Sales And Taxes Summery -->
							
							<div class="col-md-12" style="padding:0px">
								<p class="sattlement-header">Sales And Taxes Summery</p>
								<table style="width:100%;">
									<tbody>
										<tr>
											<td style="width:60%;">Total Net Sales </td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$<span id="totalvalue"><?php echo round($result_sales->totalsobtotal,2); ?></span>											
											<input type="hidden" name="clark_id" value="<?php echo $this->uri->segment(3); ?>" />
											<input type="hidden" name="terminal_id" value="<?php echo $result_sales->terminalnumber; ?>" />
											<input type="hidden" name="total_net_sales" value="<?php echo round($result_sales->totalsobtotal,2); ?>" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Tax</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$<span id="totaltax"><?php echo round($result_sales->totalgst,2); ?></span>
											<input type="hidden" name="tax" value="<?php echo round($result_sales->totalgst,2); ?>" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Discount</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$<span id="discountval"><?php echo round($result_sales->discountamount,2); ?></span>
											<input type="hidden" name="descount" value="<?php echo round($result_sales->discountamount,2); ?>" />
											</td>
										</tr>
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total  Sales</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;">$<span id="totalSales"><?php echo round($result_sales->totalamount, 2); ?></span>
											<input type="hidden" name="totalsales" value="<?php echo round($result_sales->totalamount,2); ?>" />
											</td>
										</tr>
									</tfoot>
								</table>
							</div>
							<!-- Credit Card Breakdown -->
							<div class="col-md-12" style="padding:0px">
								<p class="sattlement-header"> Credit Card Breakdown</p>
								<table style="width:100%;">
									<tbody>									
										<tr>
											<td style="width:60%;">Paypal</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$0
											<input type="hidden" name="papal" value="" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Master</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$0
											<input type="hidden" name="mastercard" value="" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Visa</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$0
											<input type="hidden" name="visacard" value="" />
											</td>
										</tr>
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total  Payments</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;"><?php echo round($result_sales->totalamount, 2); ?>
											<input type="hidden" name="total_payment_category" value="<?php echo round($result_sales->totalamount, 2); ?>" />
											</td>
										</tr>
									
									</tfoot>
								</table>
							</div>
							<!-- Credit Card Breakdown -->
							<div class="col-md-12" style="padding:0px">
								<p class="sattlement-header"> Others</p>
								<table style="width:100%;">
									<tbody>
										<tr>
											<td style="width:60%;">No. of Paying CustomerS:</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_customer->totalcustomer, 2); ?>
											<input type="hidden" name="no_of_paying_customer" value="<?php echo round($result_customer->totalcustomer, 2); ?>" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">No. of Transactions</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_trans->totaltrans, 2); ?>
											<input type="hidden" name="no_of_transactions" value="<?php echo round($result_trans->totaltrans, 2); ?>" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Items Sold</td>
											<td style="width:20%;text-align: center;"><?php echo $result_qty->totalqty; ?></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_qty->totalprice, 2); ?>
											<input type="hidden" name="no_of_item_sold_amount" value="<?php echo round($result_qty->totalprice, 2); ?>" />
											<input type="hidden" name="no_of_item_sold" value="<?php echo round($result_qty->totalqty, 2); ?>" />
											</td>
										</tr>
										<tr>											
											<td style="width:60%;">No. of Refunds</td>
											<td style="width:20%;text-align: center;"><?php echo $result_return->totalreturn; ?></td>
											<td style="width:20%;text-align: center;"><?php echo round($result_return->totalreturnamount, 2); ?>
											<input type="hidden" name="no_of_refund_amount" value="<?php echo round($result_return->totalreturnamount, 2); ?>" />
											<input type="hidden" name="no_of_refund" value="<?php echo round($result_return->totalreturn, 2); ?>" />
											</td>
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
											<td style="width:20%;text-align: center;"><?php echo round($result_nosales->totalnosales, 2); ?>
											<input type="hidden" name="no_of_open_drower" value="<?php echo round($result_nosales->totalnosales, 2); ?>" />
											</td>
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
							<div class="col-md-12" style="padding:0px">
								<p class="sattlement-header">Payment Details</p>
								<table style="width:100%;">
									<tbody>
										<tr>
											<td style="width:60%;">Cash </td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$ <span id="cashpayment"><?php echo round($result_sales->totalamount, 2); ?></span>
											<input type="hidden" name="cash_amount" value="<?php echo round($result_sales->totalamount, 2); ?>" />
											</td>
										</tr>
										<tr>
											<td style="width:60%;">Credit</td>
											<td style="width:20%;text-align: center;"></td>
											<td style="width:20%;text-align: center;">$0
											 <input type="hidden" name="credit_amount" value="" />
											</td>
										</tr>
									
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total  Payments</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;">$<span id="totalpayment"><?php echo round($result_sales->totalamount, 2); ?></span>
											 <input type="hidden" name="total_cash_credit_amount" value="" />
											</td>
										</tr>
									
									</tfoot>
								</table>
							</div>
							<!-- Total Discount  -->
							<div class="col-md-12" style="padding:0px">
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
											<td style="width:20%;text-align: center;">$0
											<input type="hidden" name="reward_card_amount" value="" />
											</td>

										</tr>
									</tbody>
								</table>
							</div>
							<!-- Sales Categories -->
							<div class="col-md-12" style="padding:0px">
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
											<td style="width:60%;"><?php echo $value->cat_id; ?>
											   <input type="hidden" name="product_id[]" value="<?php echo $value->product_id; ?>" />
											   <input type="hidden" name="product_name[]" value="<?php echo $value->cat_id; ?>" />
											</td>
											<td style="width:20%;text-align: center;">(<?php echo round($value->quanitytotal, 2); ?>)
											<input type="hidden" name="product_quantity[]" value="<?php echo round($value->quanitytotal, 2); ?>" />
											</td>
											<td style="width:20%;text-align: center;"><?php echo round($value->pricetotal, 2); ?>
											<input type="hidden" name="product_amount[]" value="<?php echo round($value->pricetotal, 2); ?>" />
											</td>

										</tr>
									<?php } ?>
										
									</tbody>
									<tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
										<tr>
											<td style="width:60%;font-weight: 600;">Total Net Sales</td>
											<td style="width:20%;"></td>
											<td style="width:20%;text-align: center;font-weight: 600;"><?php echo round($result_sales->totalamount, 2); ?>
											<input type="hidden" name="category_total_net_sales" value="<?php echo round($result_sales->totalamount, 2); ?>" />
											</td>
										</tr>
									</tfoot>
								</table>
							</div>
						</div> 
					</div>	
				
					<div class="col-md-12">
						<br/>
						<div class="col-md-6"></div>
						<div class="col-md-6">
							<button type="submit" class="btn btn-success btn-lg btn-block">Submit</button>
						</div>
					</div>
				</form>
				</div>
			</div>
		</div>
	</div>
</div>
<style>
.sattlement-header{
	text-align: center;
    text-transform: uppercase;
    font-weight: 600;
    font-size: 20px;
    border-bottom: 1px solid #065d0c9c;
}
</style>
 
