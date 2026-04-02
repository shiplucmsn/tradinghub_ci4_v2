<div class="right_col" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				 
				<div class="x_content">
					<div class="col-md-12">
						 
						<div class="col-md-2">
							<div class="form-group">
							<label for="sel1">Category</label>
							<select class="form-control" id="sel1" style="background: #e8f5e9; padding: 5px 0px;">
								<option>1</option>
								<option>2</option>
								<option>3</option>
								<option>4</option>
							</select>
							</div>
						</div>
						<div class="col-md-2">
						<div class="form-group">
						<?php
$db = \Config\Database::connect();   $clarkData = $db->get('clark');?>
							<label for="sel1">Clark</label>
								<select class="form-control" id="sel2" style="background: #e8f5e9; padding: 5px 0px;">
									<?php foreach($clarkData->getResult() as $value){
										$clakrid= $value->id;
										$clakName= $value->username;
									?>
									<option><?php echo  $clakName;?>(<?php echo  $clakrid;?>)</option>
									<?php }?>
								 
								</select>
							</div>
						</div>
						  
						<div class="col-md-2">
						<div class="form-group">
							<?php   $terminalData = $db->get('terminal');?>
							<label for="sel1">Terminal</label>
								<select class="form-control" name="terminalid" style="background: #e8f5e9; padding: 5px 0px;">
									<?php foreach($terminalData->getResult() as $value){
											$terminalid= $value->id;
											$terminalname= $value->terminalname;
									?>
									<option value="<?php echo $terminalid; ?>" ><?php echo  $terminalname;?>(<?php echo  $terminalid;?>)</option>
									<?php }?>
									
								</select>
							</div>
						</div>
						<div class="col-md-3">
							<table width="100%" style="margin-top:-4px">
								<tr>
									<form action="<?php echo base_url('sell/saleslist');?>" method="post" accept-charset="utf-8">
										<td style="width:40%" >
											<input name="from_date" class="form-control date-picker" required type="text" id="" placeholder="From Date :" />
										</td>
										<td style="width:35%">
											<input name="to_date" class="form-control date-picker" required type="text"
												id="to_date" placeholder="To Date:">
										</td>
										<td  style="width:25%">
											<input type="submit" class="btn btn-success" value="Search"	style="margin-top:4px;" />
										</td>
									</form>
									 
								</tr>
							</table>
						</div>
						<div class="col-md-3" style="margin-top:-4px">
							<table width="100%" >
								<tr>
									<td width="70%">
										<input class="form-control" name="search" placeholder="Sales Invoice Search"
											id="salesInvoiceSearch" type="text" id="keyword" />
									</td>
									<td width="30%">
										<input type="submit" class="btn btn-success" value="Search" style="margin-top:4px;" />
									</td>
								</tr>

							</table>
						 
						</div>
						 
					</div>
					<div class="col-md-12">
						<table class="table" style="width:100%;">
							<thead style="background: #4caf50; color: #fff;">
								<tr>
									<th style="padding:10px">Invoice#</th>
									<th>Terminal</th>
									<th>Customer</th>
									<th>Clark </th>
									<th>Sub Total</th>
									<th>GST</th>
									<th>Discount</th>
									<th>Price</th>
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
									foreach($salesList as $value) { 
										$subtotalsum += $value->subtotal;
										$gstsum+=$value->gst;
										$discount_amountsum+=$value->discount_amount;
										$paytotalsum+=$value->paytotal;
										$salesInvoice= $value->id;
										$terminalname=$value->terminalname;
										$customername= $value->customername;
										$clarkname=	 $value->username;
										$subtotal= $value->subtotal;
										$gst= $value->gst;
										$discount= $value->discount_amount;
										$paytotal= $value->paytotal;
										$date= $value->date;
								?>
								<tr class="success getSalesData">
									<td><?php echo $salesInvoice; ?></td>
									<td><?php echo $terminalname; ?></td>
									<td><?php echo $customername; ?></td>
									<td><?php echo $clarkname; ?></td>
									<td>$<?php echo $subtotal; ?></td>
									<td>$<?php echo $gst; ?></td>
									<td>$<?php echo $discount; ?></td>
									<td>$<?php echo $paytotal; ?></td>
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
							<tfoot style="background: #4caf50;color: #101010;">
								<tr>
									<td></td>
									<td></td>
									<td></td>
									<td></td>
									<td style="font-size: 14px;font-weight:600;">SubTotal:$<span><?php echo $subtotalsum; ?></span></td>
									<td style="font-size: 14px;font-weight:600;">GST:$<span><?php echo $gstsum; ?></span></td>
									<td style="font-size: 14px;font-weight:600;">Discount:$<span><?php echo $gstsum; ?></span></td>
									<td style="font-size: 14px;font-weight:600;">Total:$<span><?php echo $gstsum; ?></span></td>
									<td></td>
									<td></td>
								</tr>
							</tfoot>
						
						</table>
						<p><?php echo $links; ?></p>
					</div>				
				</div>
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
							<thead style="background:#4caf50; color: #fff;">
								<tr>
									<th style="width:5%">Sr.</th>
									<th style="padding:10px;text-align:center; width=60%">Product</th>
									<th style="width:5%">Price</th>
									<th style="width:5%">QTY </th>
									<th style="width:10%">Total</th>
									<th style="width:15%">Date</th>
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

	// date time picker 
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
						<td style="width:5%">' + (i + 1) + '</td>\
						<td style="width:60%">' + data[i].productname + '</td>\
						<td style="width:5%">$' + data[i].price + '</td>\
						<td style="width:5%">' + data[i].qty + '</td>\
						<td style="width:10%">$' + data[i].total + '</td>\
						<td style="width:15%">' + data[i].date + '</td>\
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
		if(b==true){
			$.ajax({
				type: "GET",
				url: '<?php echo base_url()?>sell/DeleteSalesInvoiceDetails/',
				data: "deleteId="+salesInvoice,
				success: function() {
					alert("Successfully Deleted");
					window.location.reload(true);
					},
					error: function() {
					alert("There was an error. Try again please!");
				}
			});
		}
		else{
			return;
		}
	}
	

</script> 
