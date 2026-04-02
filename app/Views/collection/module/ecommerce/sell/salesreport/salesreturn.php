<div >
<br>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="col-md-12" style="padding:0px;">
				<div class="col-md-6">
					<?php 
						$from_date=$this->input->post('from_date');
						$to_date=$this->input->post('to_date');
					?>
					<a  href="<?php echo base_url('sell/salesreturnprint?from_date='.$from_date.'&&to_date='.$to_date); ?>"
						class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a>
				</div>
				<div class="col-md-6">
					<table width="100%">
						<tr>
							<form action="<?php echo base_url('sell/salesreturn');?>" method="get"
								accept-charset="utf-8">
								<td style="width:40%">
									<input name="from_date" value="<?php echo $this->input->get('from_date'); ?>"
										class="form-control date-picker" required type="text" autocomplete="off" id=""
										placeholder="Search From Date" />
								</td>
								<td style="width:35%">
									<input name="to_date" value="<?php echo $this->input->get('to_date'); ?>"
										class="form-control date-picker" required type="text" id="to_date"
										placeholder="Search To Date" autocomplete="off">
								</td>
								<td style="width:25%">
									<input type="submit" class="btn btn-success" value="Search"
									  />
								</td>
							</form>

						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col-md-12">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>Invoice#</th>
						<th>Name</th>
						<th>Date</th>
						<th>Price</th>
						<th>qty</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
					<?php  
								$pricesum=0;
								$qtysum=0;
								$totalsum=0;
								foreach($salesreturn as $value) { 
									// print "<pre>";
									// print_r($value);
								$pricesum+=$value->price;
								$qtysum+=$value->qty;	
							    $totalsum +=$value->total;

								$invoice_sell_id= $value->invoice_sell_id;
								$product_name= $value->product_name;
								$price=$value->price;
								$qty= $value->qty;
								$total= $value->total;
								$date= $value->datetime;
							?>
					<tr>
						<td><?php echo $invoice_sell_id; ?></td>
						<td><?php echo $product_name;?></td>
						<td><?php echo $date; ?></td>
						<td><?php echo $this->currency;?> <?php echo $price; ?></td>
						<td><?php echo $qty; ?></td>
						<td><?php echo $this->currency;?> <?php echo $total; ?></td>
					</tr>
					<?php } ?>
				</tbody>
				<tfoot>
					<tr style="font-size:15px; font-weight:700;">
						<td colspan="4" class="text-center">Total</td>
						<td><?php echo $qtysum; ?></td>
						<td><?php echo $this->currency;?> <?php echo round($totalsum, 2); ?></td>
					</tr>
				</tfoot>
			</table>

			<p><?php echo $links; ?></p>
		</div>
	</div>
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
