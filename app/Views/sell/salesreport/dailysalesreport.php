<div >
<br>
<a href="<?php echo base_url("sell/dailysalesreportProduct"); ?>" class="btn-sm btn-info"> Product Wise Daily Report </a>
	<div class="row">
		<div class="col-md-3">
		    <p style="font-size:17px; font-weight:700;">Total Invoice: <span class="text-success"><?php echo round($dailyreportsum->totolAmount, 2); ?></span>,<br/>
			Total Paid: <span class="text-success"><?php echo round($dailyreportsum->totolPaidAmount, 2); ?></span>,<br/>
			Total Due: <span class="text-success"><?php echo round($dailyreportsum->totolDueAmount, 2); ?></span>,<br/>
			Due Collection : <span class="text-success"><?php echo round($dueCollectionReportSum->totolAmount, 2); ?></span></p>
			<?php 
			$from_date=$this->input->get('from_date');
			$to_date=$this->input->get('to_date');
			?>
			<a href="<?php echo base_url('sell/dailysalesreportprint?from_date='.$from_date.'&to_date='.$to_date.'&serarchValue='.$this->input->get('serarchValue')); ?>"
				class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a><br/>
			
		</div>
		<div class="col-md-9">
			<h3>
			If you want to see actual calculation please reload here
		    <a href="<?php echo base_url('sell/extraSalesRemove'); ?>"
				class="btn btn-warning btn-sm"> <span class="glyphicon glyphicon-refresh"></span></a>
			</h3><br/>
			<table width="100%" style="margin-top:-4px">
				<tr>
					<form action="<?php echo base_url('sell/dailysalesreport');?>" method="get" accept-charset="utf-8">
						<td style="width:38%">
							<input name="serarchValue" autocomplete="off" value="<?php echo $this->input->get('serarchValue'); ?>" class="form-control" type="text" 
								placeholder="Customer, Invoice" />
						</td>
						<td style="width:25%">
							<input name="from_date" autocomplete="off" value="<?php echo $from_date; ?>" class="form-control date-picker"  type="text" 
								placeholder="Search From Date" />
						</td>
						<td style="width:25%">
							<input name="to_date" autocomplete="off" value="<?php echo $to_date; ?>"	class="form-control date-picker"  type="text" id="to_date"
								placeholder="Search To Date">
						</td>
						<td style="width:12%">
							<input type="submit" class="btn btn-success" value="Search" />
						</td>
					</form>
				</tr>
			</table>
		</div>
	</div>
	<br>
	<div class="row">
		<div class="table-responsive">	
			<table class="table  table-striped">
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
						<th>Paid</th>
						<th>Due</th>
						<th>Due Collection</th>
						<th>Date</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
					<?php  
					$subtotalsum=0;
					$gstsum=0;
					$discount_amountsum=0;
					$paytotalsum=0;
					$totalInvoiceSum=0;
					$totalPaidSum=0;
					$totalDuesum=0;
					$dueCollection=0;
					// print "<pre>";
					// print_r($salesList);
						foreach($salesList as $value) {	 
							$paytotalsum+=$value->paytotal;
							$salesInvoice= $value->id;
							$terminalname=$value->terminalname;
							$customername= $value->customername;
							$clarkname=	 $value->username;
							$subtotal= $value->subtotal;
							$gst= $value->gst;							
							$discount= $value->discount_amount;
							$paytotal= $value->paytotal;
							$paidvalue= $value->paidvalue;
							$due_amount= $value->due_amount;
							$date= $value->datetime;
							$dueCollection += floatval($value->due_amount);
							$totalInvoiceSum += $value->paytotal;
							$totalPaidSum += $value->paidvalue;
							$totalDuesum += floatval($value->due_amount);
							$gstsum+=$value->gst;
							$discount_amountsum+=(float)$value->discount_amount;
					?>
					<tr class="getSalesData">
						<td><?php echo $salesInvoice; ?></td>
						<td><?php echo $terminalname; ?></td>
						<td><?php echo $customername; ?></td>
						<td><?php echo $clarkname; ?></td>
						<td><?php echo $this->currency;?><span><?php echo round($subtotal, 2); ?></td>
						<td><?php echo $this->currency;?><span><?php echo round($gst, 2); ?></td>
						<td><?php echo $this->currency;?><span><?php echo round($discount, 2); ?></td>
						<td><?php echo $this->currency;?><span><?php echo round($paytotal, 2); ?></td>
						<td><?php echo $this->currency;?><span><?php echo round($paidvalue, 2); ?></td>
						<td><?php echo $this->currency;?><span><?php echo round($dueCollection, 2); ?></td>
						<td><span class="text-danger">
						<?php 
						if(empty($due_amount)){
							if($due_amount){
								echo "Return";	
							}
						}else{
							echo round($due_amount, 2); 
						}
						?>
						</td>
						<td><?php echo $date; ?></td>
						<td>
							<a class="btn btn-success" onclick="GetSalesInvoiceDetails(<?php echo $salesInvoice?>);"
								data-toggle="modal" data-target="#salesDetailsModal"
								style="padding:0 5px; font-size:12px;" data-original-title="View Sales Details">
								<i class="fa fa-eye"></i>
							</a>
						</td>
					</tr>
					<?php } ?>
				</tbody>
				<tfoot >
					<tr>
						<td colspan="7">Total:</td>
				
						<td style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?><?php echo round($totalInvoiceSum, 2); ?> </td>
						<td style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?><?php echo round($totalPaidSum, 2); ?></td>						
						<td style="font-size: 14px;font-weight:600;" colspan="4"><?php echo $this->currency;?><?php echo round($totalDuesum, 2);?></td>
					
					</tr>
				</tfoot>

			</table>
			<p><?php echo $links; ?></p>
		</div>
	</div>
</div>
<!--*****************************************************
	 *                   sales Details Modal                 *
	 ******************************************************** -->
<!-- sales Details Modal -->
<div id="salesDetailsModal" class="modal fade" role="dialog">
	<div class="modal-dialog" style="width: 70%;">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="" style="position: relative;padding: 0px;">
				<div class="col-md-12">
					<table class="table" style="width:100%;">
						<thead>
							<tr>
								<th >Sr.</th>
								<th style="padding:10px;text-align:center;">Product</th>
								<th >Price</th>
								<th>QTY </th>
								<th >Total</th>
								<th >Date</th>
							</tr>
						</thead>
						<tbody id="GetCustomerInvoiceDetails">
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	function subTotalInvoice() {
		var x = document.getElementsByClassName("getSalesData");
		var subTotal = 0;
		for (var i = 0; i < x.length; i++) {
			var sTotalss = x[i].cells[4].innerHTML;
			var sTotal = sTotalss.replace("$", "");
			const ssTotal = parseFloat(sTotal, 2);
			subTotal = subTotal + ssTotal;
		}
		var s = parseFloat(subTotal).toFixed(2)
		$('.subTotalInvoice').text(s);
	}
	window.onload = subTotalInvoice;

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
	// *               GetSalesInvoiceDetails                 *
	// ********************************************************
	function GetSalesInvoiceDetails(salesInvoice) {
		var html = '';
		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/GetSalesInvoiceDetails');?>/" + salesInvoice,
			// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {

				for (var i = 0; i < data.length; i++) {
					html += '<tr style="cursor:pointer"  class="success">\
						<td >' + (i + 1) + '</td>\
						<td >' + data[i].productname + '</td>\
						<td > <?php echo $this->currency;?> ' + data[i].price + '</td>\
						<td >' + data[i].qty + '</td>\
						<td ><?php echo $this->currency;?>' + data[i].total + '</td>\
						<td >' + data[i].date + '</td>\
					</tr>\
					'
				}
				$("#GetCustomerInvoiceDetails").html(html);
				html = '';
			},
			failure: function (data) {
				alert(data.d);
			}
		});
	}
	// ********************************************************
	// *                    Sales Invoice search              *
	// ********************************************************

	$(document).ready(function () {
		$("#salesInvoiceSearch").on("keyup", function () {
			var value = $(this).val().toLowerCase();
			$(".salesInvoice tr").filter(function () {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			});
		});

	});
	// ********************************************************
	// *               DeleteSalesInvoiceDetails              *
	// ********************************************************
	function DeleteSalesInvoiceDetails(salesInvoice) {
		//alert(salesInvoice);
		var b = window.confirm('Are you sure, you want to Delete This ?');
		if (b == true) {
			$.ajax({
				type: "GET",
				url: '<?php echo base_url()?>sell/DeleteSalesInvoiceDetails/',
				data: "deleteId=" + salesInvoice,
				success: function () {
					alert("Successfully Deleted");
					window.location.reload(true);
				},
				error: function () {
					alert("There was an error. Try again please!");
				}
			});
		} else {
			return;
		}
	}

</script>
