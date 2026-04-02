<div>
	<script src="<?php echo base_url('asset/css/typeahead.min.js'); ?>"></script>

	<style>
		.table>tbody>tr>td,
		.table>tbody>tr>th,
		.table>tfoot>tr>td,
		.table>tfoot>tr>th,
		.table>thead>tr>td,
		.table>thead>tr>th {
			padding: 12px 20px;
			line-height: 0.9384616;
			vertical-align: top;
			border-top: 1px solid #ddd;
		}

		.table {
			margin-bottom: 0px;
		}

		address {
			color: #5a5b5f;
		}

		strong {
			color: #5a5b5f;
		}

		P {
			color: #5a5b5f;
		}

		tr>td {
			color: #5a5b5f;
		}

		h2 {
			color: #59607b;
		}

		h1 {
			color: #59607b;
		}

	</style>
	<br>
	<div class="col-md-12">
		<?php if(session()->getFlashdata('msg')): ?>
		<div class="alert alert-success alertDismissible" role="alert">
			<strong>Well done!</strong> <?php echo session()->getFlashdata('msg'); ?>
		</div>

		<?php endif; ?>
	</div>
	<!---------------------- Start Modal ------------------>
 

	<!-- Modal -->
	<div class="modal fade-scale" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog modal-lg" role="document">
			<form method="post" id="customerform">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<span style="font-size:18px; " class="modal-title" id="myModalLabel">Customer
							registration</span>
					</div>
					<div class="modal-body">
						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="name">Name <span class="text-danger">*</span></label>
								<input required type="text" class="form-control" id="customername" name="customername"
									placeholder="Name">
							</div>
							<div class="form-group">
								<label for="mobile">Mobile <span class="text-danger">*</span></label>
								<input required type="number" step="any" class="form-control" id="customermobileForm"
									name="customermobile" placeholder="Mobile">
							</div>
							<div class="form-group">
								<label for="name">Company Name</label>
								<input type="text" class="form-control" name="companyname" placeholder="Company Name">
							</div>

							<div class="form-group">
								<label for="name">Contact Person</label>
								<input type="text" class="form-control" name="contactPerson"
									placeholder="Contact Person">
							</div>
							<div class="form-group">
								<label for="name">Date of birth</label>
								<input type="text" class="form-control meterialDate" name="dateOfbirth"
									placeholder="Date of birth">
							</div>

							<div class="form-group">
								<label for="name">Website</label>
								<input type="text" class="form-control" name="website" placeholder="Website">
							</div>
							<div class="form-group">
								<label for="name">City</label>
								<input type="text" class="form-control" name="city" placeholder="City">
							</div>

							<div class="form-group">
								<label for="name">State</label>
								<input type="text" class="form-control" name="state" placeholder="State">
							</div>
							<div class="form-group">
								<label for="name">Zip</label>
								<input type="text" class="form-control" name="zip" placeholder="Zip">
							</div>
							<div class="form-group">
								<label for="name">Profile Picture <span class="text-danger">( jpg, jpeg, png, gif
										)</span></label>
								<input type="file" class="form-control" id="file" name="file"
									placeholder="Profile Picture">
							</div>
						</div>

						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="name">Login Username <span class="text-danger">*</span></label>
								<input required type="text" class="form-control" id="usernameFormval" name="username"
									placeholder="Username">
							</div>
							<div class="form-group">
								<label for="name">Login Password <span class="text-danger">*</span></label>
								<input required type="password" class="form-control" id="passwordFormval"
									name="password" placeholder="Password">
							</div>

							<div class="form-group">
								<label for="email">Email </label>
								<input type="email" class="form-control" id="customeremail" name="customeremail"
									placeholder="Email">
							</div>

							<div class="form-group">
								<label for="mobile">Phone </label>
								<input type="number" step="any" class="form-control" id="phone" name="phone"
									placeholder="Phone">
							</div>
							<div class="form-group">
								<label for="name">TAX Number</label>
								<input type="text" class="form-control" id="taxNumber" name="taxNumber"
									placeholder="TAX Number">
							</div>
							<div class="form-group">
								<label for="name">REGISTRATION NO</label>
								<input type="text" class="form-control" id="registrationNumber"
									name="registrationNumber" placeholder="REGISTRATION NO">
							</div>

							<div class="form-group">
								<label for="name">Assain Person</label>
								<select type="number" class="form-control" id="employee_id" name="employee_id">
									<?php foreach($employees as $value){  ?>
									<option value="<?php echo $value->id; ?>"><?php echo $value->username; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="form-group">
								<label for="name">Customer Type</label>
								<select type="number" class="form-control" id="customerType" name="customerType">
									<?php foreach($customertypedata as $value){  ?>
									<option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="form-group">
								<label for="address">Address One</label>
								<textarea class="form-control" rows="2" id="customeraddress"
									name="customeraddress"></textarea>
							</div>
							<div class="form-group">
								<label for="address">Address Two</label>
								<textarea class="form-control" rows="2" id="customeraddressTwo"
									name="customeraddressTwo"></textarea>
							</div>

						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary">Save Informations</button>
					</div>
				</div>
			</form>
		</div>
	</div>
	<script>
		$("#customerform").submit(function (event) {

			axios({
					method: 'post',
					url: "<?php echo base_url('posmanager/createCustomerInsert'); ?>",
					data: new FormData(this),
				})
				.then(function (response) {
					if (response.data == 'exists') {
						toastr.warning('Customer Already Exists!')
					}
					if (response.data == 'picturepro') {
						toastr.warning('Please upload (jpg, png, JPEG) file')
					}
					if (response.data == 'success') {
						toastr.success(' Customer Added success fully', {
							timeOut: 5000
						});
						setTimeout(() => {
							location.reload();
						}, 1000);
						$("#customerform")[0].reset();
						$('#myModal').modal('hide');
					}
					if (response.data == 'empty') {
						toastr.error('Please fill up required field!')
					}

				});

			event.preventDefault();
		});

	</script>
	<!---------------------- End Modal ------------------>

	<form method="post" action="<?php echo base_url('Invoice/createQuatationInfo'); ?>">

		<div style="clear:both"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12">
				<div class="x_content">
					<div class="container">
						<div class="col-sm-12">
							<div class="col-sm-12" style="padding:0; margin:0">
								<div class="printhide">
									<!-- <a class="pull-right" data-toggle="modal" data-target="#myModal"><i class="fa fa-print"></i> PDF Send Email</a> -->
									<!-- <a class="pull-right btn-sm btn-default" onclick="invoiceprint()"><i class="fa fa-print"></i> Print</a>  <a href="<?php echo base_url('posmanager/invoicereport'); ?>" class="pull-right btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>  -->
									<!-- Modal -->
								</div>
								<script>
									function invoiceprint() {
										window.print();

									}

								</script>
								<style>
									@media print {
										.printleft {
											display: none !important;
										}

										.nav_menu {
											display: none !important;
										}

										.printhide {
											display: none !important;
										}
									}

								</style>
								<!-- <h1 class="text-center text-danger" style="color: #D84315; text-align:center;"><strong> TAX INVOICE </strong></h1> -->
								<!--------------------------  Logo Company Name --------------->

								<div class="col-md-12">
									<h1 class="row" style="color: #5a5b5f; font-size:17px;"><img
											src="<?php echo base_url('uploads/images/company/').$companyinfo->logo; ?>"
											alt="" style="width:120px; height:auto;"> <br /><b><?php echo $cname; ?>
										</b></p>
								</div>


								<!--------------------------  invoice part --------------->
								<!-- <form method="post" action="<?php //echo base_url("posmanager/createinvoiceInfo"); ?>"> -->
								<div class="col-md-12">
									<h1 class="row" style="color: #59607b; font-size:35px;"><b>INVOICE </b></h1>
								</div>
								<div style="clear:both"></div>
								<address>
									<?php echo $companyinfo->address; ?>
									<br />
									Email : <?php echo $companyinfo->email; ?>
								</address>
							</div>
							<div class="col-sm-12 row" style="width:100%;">
								<div class="col-md-4">
									<input class="input-lg typeaheadanother tt-query form-control" autocomplete="off"
										spellcheck="false" placeholder="Search Customer" name="typeaheadanother"
										id="srch-terms" type="text">
								</div>

								<div class="col-md-2">
									<button type="button" onclick="existingCustomer()"
										class="btn btn-primary pull-right" style="padding:9px; font-size:16px;">
										</span> &nbsp; Existing Customer &nbsp;&nbsp;</button>
								</div>
								<div class="col-md-2">
									<button type="button" class="btn btn-success pull-right"
										style="padding:9px; font-size:16px;" data-toggle="modal" data-target="#myModal">
										</span> <i class="fa fa-plus"></i> New Customer &nbsp;&nbsp;</button>
								</div>
								<div style="clear:both"></div>
								<!---------------------- End Modal ------------------>

								<div class="col-sm-4 col-md-4" style="width:33%;">
									<h2 style="color: #59607b;"><strong>Invoice To </strong></h2>
									<table cellspacing="1" cellpadding="1">
										<!-------------------- Shipping Information -------------->
										<tbody>
											<tr>
												<td>Customer ID <span class="text-danger">*</span></td>
												<td>
													<input type="text" readonly required class="form-control"
														placeholder="CustomerID" name="customerid" id="customerid" />
												</td>
											</tr>
											<tr>
												<td>Customer Name</td>
												<td>
													<input type="text" class="form-control" placeholder="Customer Name"
														name="customerName" id="customerName" />
												</td>
											</tr>
											<tr>
												<td>Mobile Number <span class="text-danger">*</span></td>
												<td>
													<input type="text" required class="form-control"
														placeholder="Mobile Number" name="customerMobile"
														id="customerMobile" />
												</td>
											</tr>
											<tr>
												<td>Email Address </td>
												<td>
													<input type="text" class="form-control" placeholder="Email Address"
														name="customerEmail" id="customerEmail" />
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="col-sm-4 col-md-4" style="width:33%;">
									<h2 style="color: #59607b;"><strong>Enter Banking Information </strong></h2>
									<table width="100%" border="0" cellspacing="1" cellpadding="1">
										<!-------------------- Shipping Information -------------->
										<tbody>
											<tr>
												<td>
													<select class="form-control">
														<option value=""> Select Bank </option>
														<?php foreach($banklist as $value){ ?>
														<option value="<?php echo $value->b_id; ?>">
															<?php echo $value->bank_name; ?></option>
														<?php } ?>
													</select>
												</td>
											</tr>
											<tr>
												<td>
													<input type="text" class="form-control" placeholder="Acount Number"
														name="accountnumber" />
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="col-sm-4 col-md-4" style="width:33%;">
									<table width="100%" cellspacing="1" cellpadding="1">
										<!-------------------- Shipping Information -------------->
										<br /><br>
										<tbody>
											<tr>
												<td>Invoice Number </td>
												<td>
													<input type="number" step="any" readonly class="form-control"
														placeholder="Invoice Number"
														value="<?php echo ($invoiceid)? $invoiceid->id +1 : 1 ?>"
														name="invoice_id" />
												</td>
											</tr>
											<tr>
												<td>Invoice Date <span class="text-danger">*</span></td>
												<td>
													<input required type="text" autocomplete="off" reqired
														class="form-control meterialDateTwo"
														value="<?php echo date('Y-m-d'); ?>" placeholder="Invoice Date"
														name="invoice_date" />
												</td>
											</tr>
											<td>Payment Date <span class="text-danger">*</span></td>
											<td>
												<input required type="text" autocomplete="off" reqired
													class="form-control meterialDateTwo"
													value="<?php echo date('Y-m-d'); ?>" placeholder="Payment Date"
													name="payment_date" />
											</td>
											</tr>

										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div style="clear:both"></div><br />
						<!-- <input type="hidden" name="paymentdue_id[]" id="invoiceidvalue" value="<?php echo ($invoicedata)? $invoicedata->id: ''; ?>"/> -->
						<script>
							$(document).ready(function () {
								$('input.typeaheadanother').typeahead({
									name: 'typeaheadanother',
									remote: "<?php echo base_url('OrderController/searchcustomer?key=%QUERY'); ?>",
									limit: 10
								});
							});

							function existingCustomer() {
								let typeaheaddata = $("#srch-terms").val();
								console.log(typeaheaddata);
								if (!typeaheaddata) {
									alert("Please Choose Customer!");
								} else {
									let arr = typeaheaddata.split('>');
									let idcheck = parseInt(arr['1']);
									if (!idcheck) {
										id = 0;
									} else {
										id = idcheck;
									}
									$.post("<?php echo base_url("OrderController/searchCustomerInformation/");?>" + id,
										function (res) {
											obj = JSON.parse(res);
											var customerid = '';
											var customername = '';
											var customeremail = '';
											var customermobile = '';
											var customeraddress = '';
											//	html = 0;
											obj.forEach(function (value) {
												customerid = value.id;
												customername = value.customername;
												customermobile = value.customermobile;
												customeremail = value.customeremail;
												customeraddress = value.customeraddress;
											});

											$("#customerid").val(customerid);
											$("#customerName").val(customername);
											$("#customerMobile").val(customermobile);
											$("#customerEmail").val(customeremail);
										});
									$("#srch-terms").val('');

								}
							}

							function loadinvoiceajax(id) {
								var val = [id];
								/* only sales data */
								$.post("<?php echo base_url('posmanager/GetInvoiceDetailsDue'); ?>", {
									name: val
								}, function (res) {
									//console.log(res);
									obj = JSON.parse(res);
									obj.forEach(function (value, index) {
										$("#subtotal").html(value.subtotal);
										$("#gst").html(value.gst);
										$("#paidamount").html(value.paidvalue);
										$("#dueamount").html(value.due_amount);
										$("#totalduevalue").html(value.due_amount);
										$("#invoiceid").html(value.id);
										$("#invoiceidvalue").val(value.id);
										$("#paymentdatetop").html(value.date);
										$("#paymentdate").html(value.date);
										$("#duedata").html(value.date);
										//console.log(value);
									});

								});
								/* sales product data */
								$.post("<?php echo base_url('posmanager/getSellDataInvoiceProduct'); ?>", {
									name: val
								}, function (res) {
									//console.log(res);
									obj = JSON.parse(res);
									var html = '';
									var i = 1;
									//	console.log(obj);
									obj.forEach(function (value, index) {
										value.forEach(function (val, ind) {
											//console.log(val);
											html += `<tr>							
									<td colspan="1">${val.id}</td>
									<td colspan="1">${val.productname} </td>
									<td colspan="1">${val.price}</td>
									<td colspan="1">${val.total}</td>
								</tr>`;
										});
										//console.log(value[0].id)

										i++;
									});
									//console.log(html);
									$("#viewproductdetails").html(html);

									//});
								});


								//console.log(id);
							}

							function customerdetails(id) {
								var val = [id];
								$.post("<?php echo base_url('posmanager/customerdetails'); ?>", {
									name: val
								}, function (res) {
									//console.log(res);
									obj = JSON.parse(res);
									obj.forEach(function (value, index) {
										$("#customername").val(value.customername);
										$("#customernamebill").html(value.customername);
										$("#customeraddress").html(value.customeraddress);
									});

								});
							}

						</script>



						<a class="btn-sm btn-success pull-right" onclick="addrows()"><i class="fa fa-plus"></i> Add
							Product Field</a>
						<div style="clear:both"></div><br />
						<div class="responsive">
							<table class="table" id="myTable">
								<tr>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b>Product</b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b> QTY </b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b>Price </b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b> Amount </b></th>
									<td style=" border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;"> </td>

								</tr>
								<tbody id="viewproductdetails">
									<tr>
										<?php 
										//  print "<pre>";
										//  print_r($productinfo);
										?>
										<td colspan="1">

											<!------------------ Serach box ------------------->
											<input type="hidden" id="gstget" value="<?php echo $companyinfo->gstorvatvalue; ?>" />
											<input class="input-lg typeahead tt-query form-control" autocomplete="off"
												spellcheck="false" placeholder="Search product for order"
												name="productname[]" id="srch-term5" type="text">

											<!-- <button style="background:green; color:white; padding:10px;" onclick="addproduct()"  type="button"><i class="glyphicon glyphicon-plus"></i> Add Product</button> -->


										</td>
										<td colspan="1"><input type="text" onkeyup="addproduct(5)" id="qty5"
												class="form-control" name="qty[]" placeholder="QTY" /></td>
										<td colspan="1"><input type="text" class="form-control" id="price5"
												name="price[]" placeholder="Price" /></td>
										<td colspan="1"><input type="text" class="form-control totalamount" id="amount5"
												name="Amount[]" placeholder="Amount" /></td>

									</tr>
								</tbody>

								<script>
									function addrows() {
									 
										var rowCount = $('#myTable tr').length;
										console.log(rowCount);
										$("#viewproductdetails").append(`<tr id="${rowCount}">							
												<td colspan="1">
												<input class="input-lg typeahead tt-query form-control"  autocomplete="off" spellcheck="false" placeholder="Search product for order" name="productname[]" id="srch-term${rowCount}" type="text"> 
												</td>
												<td colspan="1"><input type="text" onkeyup="addproduct('${rowCount}')" id="qty${rowCount}" class="form-control" name="qty[]" placeholder="QTY"/></td>
												<td colspan="1"><input type="text" class="form-control" id="price${rowCount}" name="price[]" placeholder="Price"/></td>
												<td colspan="1"><input type="text" class="form-control totalamount" id="amount${rowCount}" name="Amount[]" placeholder="Amount"/></td>
												<td style="padding: 10px 4px;" onclick="delectproductrow(${rowCount});"><button class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button></td>
											</tr>`);
											// console.log(21233);
												morepoructrun();
											}


									function morepoructrun() {
										$('input.typeahead').typeahead({
											name: 'typeahead',
											remote: "<?php echo base_url('OrderController/searchproduct?key=%QUERY'); ?>",
											limit: 10
										});
									}

									function delectproductrow(id) {
										$("#" + id).remove();
									}

								</script>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="1">Sub Total</td>
									<td colspan="1" id="subtotal"><input type="number" step="any" class="form-control"
											id="subtotalshow" name="subtotal" placeholder="Sub Total" /></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="1">GST (TAX)</td>
									<td colspan="1" id="gst"><input type="number" step="any" id="totalgst"
											class="form-control" name="gst" placeholder="GST" /></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="1">
										<table class="table" style="background-color: #f8f8f8;">
											<tr>
												<td
													style="padding: 1px 2px; border-top: 1px solid #f8f8f8; margin-top:100px;">
													<h6>Discount</h6>
												</td>
												<td style="padding: 1px 2px; border-top: 1px solid #f8f8f8;">
													<select class="form-control" name="discountType" id="discountType"
														onchange="discountamoundtype(this.value)">
														<option value="TK">TK</option>
														<option value="%">%</option>
													</select>
												</td>
											</tr>
										</table>
									</td>
									<td colspan="1">
										<input id="discountamounttotal" step="any" name="discount_percentage"
											onkeyup="discountamound(this.value)" type="number" class="form-control"
											placeholder="Discount Total" />
										<input type="hidden" name="discount_amount" id="discountamount" value="">
									</td>
								</tr>

								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="1">Payable Total</td>
									<td colspan="1"><input id="payabletotal" readonly type="number" step="any"
											class="form-control" name="payableTotal" placeholder="Payable Total" /></td>
								</tr>

								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="1">Paid Amount <span class="text-danger">*</span></td>
									<td colspan="1" id="paidamount"><input required id="paidamounttotal"
											name="paidAmount" onkeyup="paidamound(this.value)" type="number" step="any"
											class="form-control" placeholder="Paid Total" /></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="1">Due Amount</td>
									<td colspan="1"><input type="text" id="dueamount" name="dueamount"
											class="form-control" placeholder="Due Total" /></td>
								</tr>
							</table>


							<p class="pull-right">
								<label class="radio-inline"><input type="radio" onclick="installmentclick(0)"
										id="installmentNone" name="Installment" checked value="0">Without
									Installment</label>
								<label class="radio-inline"><input type="radio" onclick="installmentclick(1)"
										id="installmentHave" name="Installment" value="1">Installment</label>
							</p>
							<div style="clear:both"></div><br />
							<script>
								function installmentclick(id) {
									if (id == 1) {
										$("#installmentshow").show(1000);
									} else {
										$("#installmentshow").hide(1000);
									}
								}

							</script>

							<div id="installmentshow" style="display:none;">
								<div class="col-md-12" style="background: #59607b2b; padding: 10px;">

									<div class="col-md-12">

										<div class="col-md-3">
											<label>Invoice amount</label>
											<input type="number" step="any" id="invoiceamount" name="invoiceamount"
												class="form-control" />
										</div>
										<div class="col-md-3">
											<label>Interest Rate</label>
											<input type="number" step="any" id="interestrate" name="interestrate"
												placeholder="%" class="form-control" />
												<!-- <select class="form-control" id="interestrate" name="interestrate">
													<option value="<?php // echo $companyinfo->installment; ?>"><?php //echo $companyinfo->installment; ?>%</option>
												</select> -->
										</div>
										<div class="col-md-3">
											<label>Number of payments</label>
											<div class="input-group">
												<input type="number" step="any" class="form-control" id="numberpayment"
													name="numberpayment" placeholder="Number of payments">
											</div>
										</div>
										<div class="col-md-3">
											<label>Installment Time</label>
											<select class="form-control" name="installment_duration"
												id="installment_duration">
												<option value="7">Daily</option>
												<option value="6">Weekly</option>
												<option value="1">Monthly</option>
												<option value="12">Yearly</option>
											</select>
										</div>

									</div>

									<div class="col-md-12">
										<hr style="border-top: 1px solid #1479b8;">
										<div class="col-md-2">
											<label style="color:#59607b">Interest Amount</label>
											<h3 id="interestamount"></h3>
											<input type="hidden" step="any" id="interestamountt" name="interestamount"
												class="form-control" />
										</div>


										<div class="col-md-2">
											<label style="color:#59607b">Due Blance</label>
											<h3 id="blance"></h3>
											<input type="hidden" step="any" id="blancet" name="blance"
												class="form-control" />
										</div>

										<div class="col-md-2">
											<label style="color:#59607b">Total Amount</label>
											<h3 id="totalamount"></h3>
											<input type="hidden" step="any" id="totalamountt" name="totalamount"
												class="form-control" />
										</div>

										<div class="col-md-2 pull-right">
											<label>Calculations</label>
											<div class="input-group-addon btn-primary active"
												onclick="numberpayments()">
												<span class="glyphicon glyphicon-refresh"></span>
											</div>
										</div>
									</div>
								</div>
								<div style="clear:both"></div><br />
								<div class="col-md-12">
									<table class="table">
										<thead>
											<tr style="background:#54b6e7;">
												<th>Installment</th>
												<th>Date</th>
												<th>Amount</th>
											</tr>
										</thead>
										<tbody id="numberpayoption">
										</tbody>
									</table>
									<div style="clear:both"></div>
									<hr>
								</div>
							</div>


							<script>
								$("#customermobileForm").keyup(function () {
									var mobileformval = $(this).val();
									$("#usernameFormval").val(mobileformval);
									$("#passwordFormval").val(mobileformval);
								});

								function numberpayments() {
									/* input value */
									var installment_duration = $("#installment_duration").val();
									var invoiceamount = $("#invoiceamount").val();
									var interestrate = $("#interestrate").val();
									var number = $("#numberpayment").val();
									var interestamount = $("#interestamount").val();
									var totalamount = $("#totalamount").val();
									var paidamount = $("#paidamount").val();
									var number_of_years = $("#number_of_years").val();
									//var number_of_years = $("#installment_duration").val();
									// var blance = $("#blance").val();
									var paidamounttotal = $("#paidamounttotal").val();

									/* calculation */
									//interestdata = ((Number(invoiceamount) * Number(interestrate))/100)*Number(number);
									interestdata = ((Number(invoiceamount) * Number(interestrate)) / 100);

									var totalvaluewithinterest = (Number(invoiceamount) + interestdata).toFixed(2);

									//	console.log(interstcal);
									/* Set input value */
									//alert(totalvaluewithinterest);
									$("#interestamount").html(interestdata);
									$("#interestamountt").val(interestdata);
									$("#totalamount").html(totalvaluewithinterest);
									$("#totalamountt").val(totalvaluewithinterest);

									/* blance */
									var installmentblance = (parseInt(totalvaluewithinterest)).toFixed(2);
									var blance = (parseInt(invoiceamount)).toFixed(2);
									var blancet = (parseInt(invoiceamount) + parseInt(interestdata)).toFixed(2);
									$("#blance").html(blance);
									$("#blancet").val(blancet);

									monthwisedivided = (installmentblance / number).toFixed(2);
									/* Ajax  Request */
									var html = '';
									$.post("<?php echo base_url('posmanager/ajaxnumberpayment/'); ?>" + number + '/' + monthwisedivided + '/' +
										installment_duration,
										function (html) {
											$("#numberpayoption").html(html);
											dateagainshow();
										});
									$("#numberpayoption").html(html);

								}

								function dateagainshow() {
									$(".date-picker").daterangepicker({
										singleDatePicker: true,
										calender_style: "picker_4",
										format: "YYYY-MM-DD"
									}, function (start, end, label) {
										//console.log(start.toISOString(), end.toISOString(), label);
									});
								}



								function discountamound(value) {
									var discountType = $("#discountType").val();
									var paidamounttotal = $("#paidamounttotal").val();
									var subtotalshow = $("#subtotalshow").val();
									var totalgst = $("#totalgst").val();
									var subGst = (parseInt(subtotalshow) + parseInt(totalgst)).toFixed(2);

									if (discountType == '%') {
										var interest = ((value * subGst) / 100);
									} else {
										var interest = (value);
									}
									var payable = (subGst - parseInt(interest));

									//var dueamount = (payable - paidamounttotal);
									$("#discountamount").val(interest);
									$("#payabletotal").val(payable);

									//$("#dueamount").val(dueamount);
									paidamound(paidamounttotal);
								}

								function discountamoundtype(discountType) {
									var value = $("#discountamounttotal").val();
									var subtotalshow = $("#subtotalshow").val();
									var paidamounttotal = $("#paidamounttotal").val();
									var totalgst = $("#totalgst").val();
									var subGst = (parseInt(subtotalshow) + parseInt(totalgst)).toFixed(2);

									if (discountType == '%') {
										var interest = ((value * subGst) / 100);
									} else {
										var interest = (value);
									}
									var payable = (subGst - parseInt(interest));
									$("#discountamount").val(interest);
									//var dueamount = (payable - paidamounttotal);
									$("#payabletotal").val(payable);
									//$("#dueamount").val(dueamount);

									//var payabletotal = $("#payabletotal").val();
									paidamound(paidamounttotal);
								}

								function paidamound(value) {
									var payabletotal = $("#payabletotal").val();
									var dueamount = (parseInt(payabletotal) - parseInt(value)).toFixed(2);
									$("#dueamount").val(dueamount);

									if (dueamount > 0) {
										$("#installmentNone").prop("checked", false);
										$("#installmentHave").prop("checked", true);
										$("#installmentshow").attr("style", "display:block");
									} else {
										$("#installmentHave").prop("checked", false);
										$("#installmentNone").prop("checked", true);
										$("#installmentshow").attr("style", "display:none");
									}

									$("#invoiceamount").val(dueamount);
									//discountamound(value);

								}

								// ********************************************************
								// *                         add product                   * 
								// ******************************************************** 
								function addproduct(rowCount = null) {
									console.log(5);
									var qty = $('#qty' + rowCount).val();
									//	let typeaheaddata = $("#srch-term0").val();
									let typeaheaddata = $("#srch-term" + rowCount).val();
									// console.log(typeaheaddataarr);
									// return false;
									if (!typeaheaddata) {
										alert("Please Add Product!");
									} else {
										let arr = typeaheaddata.split('>');
										let idcheck = parseInt(arr['1']);
										if (!idcheck) {
											id = 0;
										} else {
											id = idcheck;
										}
										$.post("<?php echo base_url("OrderController/searchproductaddInvoice/");?>" + id,
											function (res) {
												obj = JSON.parse(res);
												html = 0;
												obj.forEach(function (value) {
													html = value.price;
												});

												price = html;
												amount = html * qty;

												//$("#qty"+rowCount).val(price)
												$("#price" + rowCount).val(price);
												$("#amount" + rowCount).val(amount);
												totalamountsum();
											});
										$("#price" + rowCount).val(0);
										$("#amount" + rowCount).val(0);

									}


								}

								$(document).ready(function () {
									$('input.typeahead').typeahead({
										name: 'typeahead',
										remote: "<?php echo base_url('OrderController/searchproduct?key=%QUERY'); ?>",
										limit: 10
									});
								});

								function totalamountsum() {
									var sum = 0;
									$(".totalamount").each(function () {
										sum += +$(this).val();
									});
									var gst = $("#gstget").val();
									var totalgst = ((parseInt(sum) * parseInt(gst)) / 100);
									var sumgst = (parseInt(sum) + parseInt(totalgst));
									$("#subtotalshow").val(sum);
									$("#totalgst").val(totalgst);
									$("#payabletotal").val(sumgst);

								}

							</script>

						</div>
						<hr>

						<div style="clear:both"></div>
						<button type="submit" id="mainformSubmit" class="btn btn-primary pull-right"><span
								class="glyphicon glyphicon-saved" aria-hidden="true"></span> Save Information</button>
					</div>
				</div>
			</div>
		</div>
		<script>
			$("#mainformSubmit").click(function () {
				var customerid = $("#customerid").val();
				if (customerid) {
					return true;
				} else {
					alert("Please choose Customer");
					return false;
				}

			});

		</script>

		<style>
			.fade-scale {
				transform: scale(0);
				opacity: 0;
				-webkit-transition: all .55s linear;
				-o-transition: all .55s linear;
				transition: all .55s linear;
			}

			.fade-scale.in {
				opacity: 1;
				transform: scale(1);
			}

			.input-lg {
				height: 60px;
				font-size: 20px;
			}

		</style>

</div>
</form>
</div>





<script>
	// ********************************************************
	// *                 date time picker                     *
	// ********************************************************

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

<style type="text/css">
	.bs-example {
		font-family: sans-serif;
		position: relative;
		margin: 50px;
	}

	.typeahead,
	.tt-query,
	.tt-hint {
		border: 2px solid #CCCCCC;
		border-radius: 8px;
		font-size: 24px;
		height: 46px;
		line-height: 30px;
		outline: medium none;
		padding: 8px 12px;

	}

	.typeahead {
		background-color: #FFFFFF;
	}

	.typeahead:focus {
		border: 2px solid #0097CF;
	}

	.tt-query {
		box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;
	}

	.tt-hint {
		color: #999999;
	}

	.tt-dropdown-menu {
		background-color: #FFFFFF;
		border: 1px solid rgba(0, 0, 0, 0.2);
		border-radius: 8px;
		box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
		margin-top: 12px;
		padding: 8px 0;
		width: 422px;
	}

	.tt-suggestion {
		font-size: 24px;
		line-height: 24px;
		padding: 3px 20px;
	}

	.tt-suggestion.tt-is-under-cursor {
		background-color: #0097CF;
		color: #FFFFFF;
	}

	.tt-suggestion p {
		margin: 0;
	}

</style>
