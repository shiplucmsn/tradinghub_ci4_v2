<div  >
	<div>
		 
		<div class="row">
			<div class="col-md-3">
				<p style="font-size:17px; font-weight:700;"> 
					Total Price: <span class="text-success">0</span> </p>
				<a href="http://localhost/cmsnposbangladesh/sell/dailysalesreportprint?from_date=&amp;to_date=&amp;serarchValue="
					class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a><br>

			</div>
			<div class="col-md-9">
				<h3>
					If you want to see actual calculation please reload here
					<a href="http://localhost/cmsnposbangladesh/sell/extraSalesRemove" class="btn btn-warning btn-sm">
						<span class="glyphicon glyphicon-refresh"></span></a>
				</h3><br>
				<table width="100%" style="margin-top:-4px">
					<tbody>
						<tr>
							<form action="" method="get"
								accept-charset="utf-8"></form>
							<td style="width:38%">
								<input name="serarchValue" autocomplete="off" value="" class="form-control" type="text"
									placeholder="Search">
							</td>
							<td style="width:25%">
								<input name="from_date" autocomplete="off" value="" class="form-control date-picker"
									type="text" placeholder="Search From Date">
							</td>
							<td style="width:25%">
								<input name="to_date" autocomplete="off" value="" class="form-control date-picker"
									type="text" id="to_date" placeholder="Search To Date">
							</td>
							<td style="width:12%">
								<input type="submit" class="btn btn-success" value="Search">
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<br>
		<div class="row">
			<div class="table-responsive">
				<table class="table  table-striped">
					<thead>
						<tr>
							<th>S/R#</th>
							<th>Supplier</th>
							<th>GST/VAT</th>
							<th>Total Price </th>							 
							<th>Date</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody class="salesInvoice">					 
						<tr>
							<td>1</td>
							<td>Guest</td>
							<td>15</td>
							<td>255	</td>
							<td>11/02/2020</td>
							<td>view</td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td colspan="2">Total:</td>
							<td style="font-size: 14px;font-weight:600;">৳0 </td>
							<td style="font-size: 14px;font-weight:600;">৳0</td>
							<td style="font-size: 14px;font-weight:600;" colspan="4"></td>

						</tr>
					</tfoot>

				</table>
				<p></p>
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
									<th>Sr.</th>
									<th style="padding:10px;text-align:center;">Product</th>
									<th>Price</th>
									<th>QTY </th>
									<th>Total</th>
									<th>Date</th>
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
				url: "http://localhost/cmsnposbangladesh/sell/GetSalesInvoiceDetails/" + salesInvoice,
				// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {

					for (var i = 0; i < data.length; i++) {
						html += '<tr style="cursor:pointer"  class="success">\
						<td >' + (i + 1) + '</td>\
						<td >' + data[i].productname + '</td>\
						<td > ৳ ' + data[i].price + '</td>\
						<td >' + data[i].qty + '</td>\
						<td >৳' + data[i].total + '</td>\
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
					url: 'http://localhost/cmsnposbangladesh/sell/DeleteSalesInvoiceDetails/',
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
</div>
