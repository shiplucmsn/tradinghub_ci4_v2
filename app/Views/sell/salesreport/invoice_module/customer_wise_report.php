<div>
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
	<form method="post" action="<?php echo base_url('Invoice/duepaymentInsert'); ?>">

		<div style="clear:both"></div>
		<div class="row">
			<div class="col-md-7 col-sm-7" style=" border-right: 1px solid #e4dede;">
				<a href="<?php echo base_url('Invoice/invoicereport'); ?>" class="btn-sm btn-info"><span
						class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
				<div class="x_content">
					<div class="container">
						<div class="col-sm-12">
							<div class="col-sm-12" style="padding:0; margin:0">

								<!-- <a class="pull-right" data-toggle="modal" data-target="#myModal"><i class="fa fa-print"></i> PDF Send Email</a> -->
								<!-- Modal -->


								<!-- <h1 class="text-center text-danger" style="color: #D84315; text-align:center;"><strong> TAX INVOICE </strong></h1> -->
								<!--------------------------  Logo Company Name --------------->
								<div class="col-md-9">
									<h1 class="row" style="color: #5a5b5f; font-size:17px;"><img
											src="<?php echo base_url('uploads/images/company/').$companyinfo->logo; ?>"
											alt="" style="width:120px; height:auto;"> <br /><b><?php echo $cname; ?></b>
										</p>
								</div>
								<div class="col-md-3">
									<P class="text-right" style="color:#59607bad;"><br />
										<span id="paymentdatetop"></span>
									</P>
								</div>
								<div style="clear:both"></div>

								<!--------------------------  Graph part --------------->

								<table class="table">
									<tbody>
										<tr>
											<th
												style="background:#ecb23a; font-size: 15px; border-top: 1px solid #ecb23a; border-bottom: 1px solid #ecb23a;">
												&nbsp;</th>
											<th
												style="background:#5ab150;  font-size: 15px; border-top: 1px solid #5ab150; border-bottom: 1px solid #5ab150;">
												&nbsp;</th>
											<th
												style="background:#e03f47; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
												&nbsp;</th>

										</tr>
										<tr>
											<td colspan="1" style="font-size:22px; font-weight:700;">
												<?php echo round(($totalpaiddue)? $totalpaiddue->totalpay: '', 2); ?>
											</td>
											<td colspan="1" style="font-size:22px; font-weight:700;">
												<?php echo round(($totalpaiddue)? $totalpaiddue->totalpaid :'', 2); ?>
											</td>
											<td colspan="1" style="font-size:22px; font-weight:700;">

												<?php 
													if($totalpaiddue){
														if(empty($totalpaiddue->totalpay)){
															if($totalpaiddue->totalduevalue){
																echo "0";	
															}
														}else{
															echo round(($totalpaiddue)? $totalpaiddue->totalduevalue: '', 2); 
														}
													}else{
														echo '0';
													}
													?>
											</td>
										</tr>
										<tr>
											<td colspan="1"
												style="border-top: 1px solid #f8f8f8 !important;line-height: 0.16;">
												Invoice Total </td>
											<td colspan="1"
												style="border-top: 1px solid #f8f8f8 !important; line-height: 0.16;">
												Paid Total</td>
											<td colspan="1"
												style="border-top: 1px solid #f8f8f8 !important; line-height: 0.16;">
												Blance Due</td>
										</tr>


									</tbody>
								</table>

								<!--------------------------  invoice part --------------->
								<div class="col-md-9">
									<h1 class="row" style="color: #59607b; font-size:35px;"><b>INVOICE </b></h1>
								</div>
								<div class="col-md-3">
									<!-- <h1>
							<img src="http://localhost/cmsnposbangladesh/uploads/images/company/cmsn_1566728224.png" alt="" style="width:150px; height:auto;">
						</h1> -->
								</div>
								<div style="clear:both"></div>
								<address>
									<?php 
								// print "<pre>";
								// print_r($companyinfo);
								echo $companyinfo->address;
								?>
									<br />
									Email : <?php echo $companyinfo->email; ?>

								</address>
							</div>
							<div class="col-sm-12 row">
								<div class="col-sm-3 col-md-3" style="width:30%;">
									<h2 style="color: #59607b;"><strong>BILL TO </strong></h2>
									<table width="100%" border="0" cellspacing="1" cellpadding="1">
										<!-------------------- Shipping Information -------------->
										<tbody>
											<tr>
												<td>
													<strong
														id="customernamebill"><?php echo ($customerdata)? $customerdata->customername: ''; ?></strong>
												</td>
											</tr>
											<tr>
												<td>
													<strong
														id="customeraddress"><?php echo ($customerdata)?$customerdata->customeraddress: ''; ?></strong>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="col-sm-3 col-md-3" style="width:30%;">
									<h2 style="color: #59607b;"><strong>SHIP TO </strong></h2>
									<table width="100%" border="0" cellspacing="1" cellpadding="1">
										<!-------------------- Shipping Information -------------->
										<tbody>
											<tr>
												<td>
													<strong>&nbsp; </strong>
												</td>
											</tr>
											<tr>
												<td>
													<strong> Same</strong>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="col-sm-6 col-md-6" style="width:40%;">
									<h2 style="color: #59607b;"><strong>INVOICE #<span id="invoiceid">
												<?php echo ($invoicedata)? $invoicedata->id : ''; ?></span></strong>
									</h2>
									<table width="100%" border="0" cellspacing="1" cellpadding="1">
										<!-------------------- Shipping Information -------------->
										<tbody>
											<tr>
												<td><strong>PAYMENT</strong> </td>
												<td id="paymentdate">
													<?php echo ($invoicedata)? $invoicedata->date: ''; ?></td>
											</tr>
											<tr>
												<td><strong> P.O.#:</strong></td>
												<td>-- </td>
											</tr>
											<tr>
												<td><strong> DUE DATE:</strong></td>
												<td id="duedata"><?php echo ($invoicedata)? $invoicedata->date: ''; ?>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div style="clear:both"></div><br />
						<input type="hidden" name="paymentdue_id[]" id="invoiceidvalue"
							value="<?php echo ($invoicedata)? $invoicedata->id: ''; ?>" />
						<?php 
							$customername = ($customerdata)? $customerdata->customername: 'Gust';
						?>
						<script>
							var defaultcustomer = "<?php echo $customername; ?>";

							function loadinvoiceajax(id) {
								$("#installmentamount").html('');
								$("#loadingpage").show();
								var val = [id];
								/* only sales data */
								$.post("<?php echo base_url('posmanager/GetInvoiceDetailsDue'); ?>", {
									name: val
								}, function (res) {
									//console.log(res);
									obj = JSON.parse(res);
									obj.forEach(function (value, index) {
										let duevalue = 0;
										if (value.paidvalue != 0) {
											duevalue = value.due_amount;
										}
										var dis = parseInt(value.discount_amount);
										var gs = parseInt(value.gst);
										var sbt = parseInt(value.subtotal);
										var sumtotal = ((gs + sbt) - dis);
										$("#subtotal").html(value.subtotal);
										$("#gst").html(value.gst);
										$("#discount").html(value.discount_amount);
										$("#totalamuntval").html(sumtotal);
										$("#paidamount").html(value.paidvalue);
										$("#dueamount").html(duevalue);
										$("#totalduevalue").html(duevalue);
										$("#invoiceid").html(value.id);
										$("#invoiceidvalue").val(value.id);
										$("#paymentdatetop").html(value.date);
										$("#paymentdate").html(value.date);
										$("#duedata").html(value.date);
										//console.log(value);
									});
									//$("#loadingpage").hide();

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
											<td colspan="1">${i}</td>
											<td colspan="1">${val.productname} </td>
											<td colspan="1">${val.qty}</td>
											<td colspan="1">${val.price}</td>
											<td colspan="1">${val.total}</td>
										</tr>`;
										});
										i++;
									});
									$("#viewproductdetails").html(html);
								});

								/* sales Due  data */
								$.post("<?php echo base_url('posmanager/getSellDataduereport'); ?>", {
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
											html += `<tr style="font-weight:${ (ind == 0)? '800': '0'}">				
							<td colspan="1">${val.datetime} </td>
							<td colspan="1">${(val.pay_by)? val.pay_by: defaultcustomer }</td>
							<td colspan="1">${val.due_amount}</td>
						</tr>`;
										});
										//console.log(value[0].id)

										i++;
									});
									//console.log(html);
									$("#viewproductdetailsdue").html(html);
									$("#loadingpage").hide();
									//});
								});

								/* sales Due  data */
								$.post("<?php echo base_url('posmanager/installmentValue'); ?>", {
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
											html += `<tr style="font-weight:${ (ind == 0)? '800': '0'}">				
											<td colspan="1">${ind+1} </td>
											<td colspan="1">${(val.installment_date)? val.installment_date: '' }</td>
											<td colspan="1">${val.amount}</td>
											<td colspan="1">${val.paid_amount}</td>
											<td colspan="1">${val.due_amount}</td>
											<td>`;
											if (val.paid_amount == val.amount) {
												html += `<a class="fontcoloractionsSuccess">Paid</a>`;
											} else if (val.due_amount > 0) {
												html +=
													`<a onclick="installmentDuePayment('${val.id}=${val.due_amount}')" class="fontcoloractionsDanger">Due Amount</a>`;
											} else {
												html +=
													`<a onclick="installmentPayment('${val.id}=${val.amount}')" class="fontcoloractions">Pay Now</a>`;
											}
											html += `</td>
					
										</tr>`;
										});
										//console.log(value[0].id)

										i++;
									});
									//console.log(html);
									$("#viewpinstallment").html(html);
									$("#loadingpage").hide();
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


							function installmentPayment(param) {
								let res = param.split("=");
								let id = res[0];
								let amount = res[1];
								$("#installmentamount").html(`<h2><b style="color: #2196f3;"> Installment Amount: ${amount}</b>
								<input type="hidden" id="intallmentamount" name="intallmentamount" value="${amount}"/>
								<input type="hidden" id="intallmentid" name="intallmentid" value="${id}"/>
								</h2>`);

								$("#paymentvalue").val(amount);

							}

							function installmentDuePayment(param) {
								let res = param.split("=");
								let id = res[0];
								let amount = res[1];
								$("#installmentamount").html(`<h2><b style="color: #2196f3;"> Installment Amount: ${amount}</b>
								<input type="hidden" id="intallmentamount" name="intallmentamount" value="${amount}"/>
								<input type="hidden" id="intallmentid" name="intallmentid" value="${id}"/>
								</h2>`);

								$("#paymentvalue").val(amount);
							}

						</script>

						<div class="responsive">
							<table class="table">
								<tr>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b> SL </b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b> Description </b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b>Qty</b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b>Price </b></th>
									<th
										style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">
										<b> Amount </b></th>
								</tr>
								<tbody id="viewproductdetails">
									<?php
										$i = 1;
										foreach($invoicedataproduct as $key=>$value){  
										if(!empty($value->qty)){
									?>
									<tr>
										<td colspan="1"><?php echo $i++; ?></td>
										<td colspan="1"><?php echo $value->productname; ?></td>
										<td colspan="1"><?php echo $value->qty; ?></td>
										<td colspan="1"><?php echo $value->price; ?></td>
										<td colspan="1"><?php echo $value->total; ?></td>
									</tr>
									<?php }} ?>
								</tbody>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="2">Sub Total</td>
									<td colspan="1" id="subtotal">
										<?php echo ($invoicedata)? $invoicedata->subtotal: ''; ?></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="2">GST (TAX)</td>
									<td colspan="1" id="gst"><?php echo ($invoicedata)? $invoicedata->gst : ''; ?></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="2">Discount</td>
									<td colspan="1" id="discount">
										<?php echo ($invoicedata)? $invoicedata->discount_amount : ''; ?></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="2" style="border-top: 2px solid #150c0c; font-weight:700">Total</td>
									<td colspan="1" id="totalamuntval"
										style="border-top: 2px solid #150c0c; font-weight:700">
										<?php echo ($invoicedata)? (($invoicedata->subtotal + $invoicedata->gst) - $invoicedata->discount_amount) : ''; ?>
									</td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="2" class="text-success">Paid Amount</td>
									<td colspan="1" id="paidamount" class="text-success">
										<?php echo ($invoicedata)? $invoicedata->paidvalue : ''; ?></td>
								</tr>
								<tr>
									<td colspan="2" style="border-top: 0px solid #ddd;"></td>
									<td colspan="2" style="color:red;" class="text-danger">Due Amount</td>
									<td colspan="1" id="dueamount" style="color:red;" class="text-danger">
										<?php 
									if($invoicedata){
										if(empty($invoicedata->paidvalue)){
											if($invoicedata->due_amount){
												echo "Return";	
											}
										}else{
											echo round(($invoicedata)? $invoicedata->due_amount: '', 2); 
										}
									}else{
										echo '';
									}
								?>

									</td>
								</tr>
							</table>

							<div class="paidimage"
								style="width: 33.666667%; position: absolute;margin-left: 8%; margin-top: -19.5%;">
								<img src="<?php echo base_url(); ?>asset/images/past_due.png" width="100%">
							</div>
							<hr>

							<h2>DUE PAYMENT HISTORY</h2>
							<table class="table">
								<thead>
									<tr>
										<th>Date</th>
										<th>Paid BY </th>
										<th>Amount</th>
									</tr>
								</thead>
								<tbody id="viewproductdetailsdue">
									<?php //if($invoicedata->Installment  == 0){ 
					
									 foreach($duepaymentvalue as $key=>$value){ ?>
									<tr style="font-weight:<?php echo ($key == 0)? '800': '0' ?>">
										<td><?php echo $value->datetime; ?></td>
										<td><?php 
											$customername = ($customerdata)? $customerdata->customername: 'Gust';
											echo ($value->pay_by)? $value->pay_by: $customername; ?></td>
										<td><?php echo $value->due_amount; ?></td>
									</tr>
									<?php }  ?>
								</tbody>
							</table>
							<h2>INSTALLMENT HISTORY</h2>
							<table class="table table-striped">
								<thead>
									<tr>
										<th scope="col">Ins</th>
										<th scope="col">Date</th>
										<th scope="col">Amount</th>
										<th scope="col">Paid</th>
										<th scope="col">Due</th>
										<th scope="col">Actions</th>
									</tr>
								</thead>
								<tbody id="viewpinstallment">
									<?php if($invoicedata->Installment  == 1){ 

						foreach($installmentinvoice as $key=>$value){  ?>
									<tr>
										<td><?php echo $key+1; ?></td>
										<td><?php echo $value->installment_date;  ?></td>
										<td><?php echo $value->amount;  ?></td>
										<td><?php echo $value->paid_amount;  ?></td>
										<td><?php echo $value->due_amount;  ?></td>
										<td>
											<?php if($value->paid_amount ==  $value->amount){ ?>
											<a class="fontcoloractionsSuccess">Paid</a>
											<?php }else if($value->due_amount>0){ ?>
											<a onclick="installmentDuePayment('<?php echo $value->id.'='.$value->due_amount; ?>')"
												class="fontcoloractionsDanger">Due Amount</a>
											<?php }else{ ?>
											<a onclick="installmentPayment('<?php echo $value->id.'='.$value->amount; ?>')"
												class="fontcoloractions">Pay Now</a>
											<?php } ?>
										</td>
										<?php } } ?>
								</tbody>
							</table>
							<script>
								$('#viewpinstallment tr').click(function (e) {
									//console.log(e);
									$('#viewpinstallment tr').removeClass('backgroundtrtd');
									$(this).addClass('backgroundtrtd');
								});

							</script>
							<style>
								tr.backgroundtrtd td {
									background: #8dd299b8;
								}

							</style>
						</div>
					</div>
				</div>
			</div>

			<div class="col-md-5 col-sm-5">
				<div
					style="border-bottom: 1px solid #e4dede;min-height: 388px; overflow-x: hidden; overflow-y: scroll !important; max-height: 388px;">
					<table class="table table-striped alldueinvoice" id="alldueinvoice">
						<thead>
							<tr>
								<th>#</th>
								<th>Date</th>
								<th>Customr</th>
								<th>Due</th>
							</tr>
						</thead>
						<tbody class="salesInvoice" id="data">
							<?php 
						  $totalamount = 0;
						//  print "<pre>"; 
						//   print_r($customerwisereport);
						foreach($customerwisereport as $value) { 
							$totalamount +=  $value->due_amount;  
							?>
							<tr onclick="loadinvoiceajax(<?php echo $value->id; ?>); customerdetails(<?php echo $value->customer_id; ?>)"
								style="cursor:pointer;">
								<td><?php echo $value->id; ?></td>
								<td> <?php echo $value->date;?></td>
								<td><?php echo ($value->customername)?$value->customername: 'Guest';?></td>
								<td> <?php echo $value->due_amount;?></td>

							</tr>
							<?php } ?>
							<tr>
								<td colspan="3" class="text-center text-danger">Total Due</td>
								<td colspan="1" class="text-danger"> <?php echo $totalamount; ?></td>
							</tr>

						</tbody>
					</table>
					<style>
						/* .highlight { background-color: red; } */
						tr.highlighted td {
							background: #cddc39e0;
						}

					</style>
					<script>
						$('#data tr').click(function (e) {
							//console.log(e);
							$('#data tr').removeClass('highlighted');
							$(this).addClass('highlighted');
						});

					</script>
				</div>

				<div style="clear:both"></div><br />
				<!------------------ payment optins -------------->
				<div class="row" style="background:#f5f8fc;border: 1px solid #9E9E9E;">
					<div class="col-md-4" style="background: #e1e5eb;">
						<br /><br />
						<h5 class="text-center">Invoice due total</h5>
						<div style="clear:both"></div><br /><br /><br />

						<hr style="border-top: 1px solid #fff;">
						<h1 class="text-center"><b
								id="totalduevalue"><?php echo ($invoicedata)? $invoicedata->due_amount: ''; ?></b></h1>
						<p class="text-center">Scourge of late payment still persists in construction
							1) Scourge of late payment still
							2) persists in construction
						</p>
						<div style="clear:both"></div><br />
					</div>
					<div class="col-md-8">
						<h1 class="text-center"><b><?php echo $companyinfo->company_name; ?></b></h1>

						<div id="installmentamount">

						</div>
						<div class="form-group">
							<input type="hidden" readonly class="form-control input-lg" name="customeridget"
								id="customeridget" value="<?php echo ($customerdata)? $customerdata->id: ''; ?>" />
							<input type="text" readonly class="form-control input-lg" name="payment_by"
								id="customername"
								value="<?php echo ($customerdata)? $customerdata->customername: ''; ?>" />
							<input type="text" class="form-control input-lg" name="pay_by" placeholder="Paid By" />
							<input type="text" class="form-control input-lg" id="paymentvalue" name="paymentvalue"
								placeholder="Amount" />
						</div>
						<div class="form-group">
							<button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fa fa-lock"></i>
								Pay Now</button>
						</div>
					</div>
				</div>
			</div>
			<style>
				.input-lg {
					height: 60px;
					font-size: 20px;
				}

			</style>

		</div>
	</form>
</div>
<script>
	$(document).ready(function () {
		$('#save_value').click(function () {
			// alert(123);
			var val = [];
			$(':checkbox:checked').each(function (i) {
				val[i] = $(this).val();
			});

			//	alert(val);

			$.post("<?php echo base_url('Posmanager/GetInvoiceDetailsDue'); ?>", {
				name: val
			}, function (data) {
				obj = JSON.parse(data);
				var html = '';
				var i = 1;
				obj.forEach(function (value, index) {
					//console.log(value[0].id)
					html += '<tr style="cursor:pointer">\
						<td>' + value[0].id + '</td>\
						<td>' + value[0].due_amount + '</td>\
						<td>\
							<input type="hidden" name="paymentdue_id[]" value="' + value[0].id + '"/>\
							<input type="number" name="paymentvalue_' + i + '" value="' + value[0].due_amount + '" class="form-control" />\
						</td>\
						</tr>\
						';
					i++;
				});

				$("#duepaymentdetaillist").html(html);

			});
			//	html = '';	
		});

	});

</script>


<div class="modal fade detailsmodal" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
						aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="exampleModalLabel">Invoice Details (<span id="invoiceid"> </span>)</h4>
			</div>
			<div class="modal-body">
				<div id="cuttingPoint">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="col-md-5">
							<img id="logo" src="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>"
								style="width:77%; height: 57px;">
						</div>
						<div class="col-md-7">
							<p id="companyName" style="font-size:24px;font-weight: bold;"><?php echo $cname; ?></p>
							<p style="margin: 0 0 0px;" id="address"><?php echo $cadd; ?></p>
							<p style="margin: 0 0 0px;" id="phoneNumber">Mobile: <?php echo $cmob; ?></p>
							<p style="margin: 0 0 0px;" id="email">Email: <?php echo $cem; ?></p>
						</div>
					</div>

				</div>

				<div style="clear:both"></div>
			</div>

			<div class="modal-footer">
				<input type="hidden" value="" id="invoiceidadded" />
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary " onclick="GetInvoiceDetailsDue()" data-toggle="modal"
					data-target=".duepayment">Due Payment</button>
				<button class="btn btn-primary" onclick="myFunction()"> <i class="fa fa-print"></i> Print</button>
			</div>
		</div>
	</div>
</div>

<script>
	// ********************************************************
	// *                  Get customer invoice detail         *
	// ********************************************************
	function GetCustomerInvoiceDetails(InvoiceId) {
		var html = '';

		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/GetCustomerInvoiceDetails');?>/" + InvoiceId,
			// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				for (var i = 0; i < data.length; i++) {
					html += '<tr style="cursor:pointer">\
							<td>' + data[i].productname + '</td>\
							<td>' + data[i].qty + '</td>\
							<td>' + data[i].price + '</td>\
							<td>' + data[i].total + '</td>\
							</tr>\
							'
				}
				$("#invoiceDetailslist").html(html);
				html = '';
			},
			failure: function (data) {
				alert(data.d);
			}
		});

	}


	function getreturnpaymentAjax(InvoiceId) {
		var html = '';

		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('Posmanager/GetCustomerInvoiceDetails');?>/" + InvoiceId,
			// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				for (var i = 0; i < data.length; i++) {
					html += '<tr class="success">\
							<td>' + data[i].date + '</td>\
							<td>' + data[i].due_amount + '</td>\
							</tr>\
							'
				}
				$("#duepaydate").html(html);
				html = '';
			},
			failure: function (data) {
				alert(data.d);
			}
		});

	}
	// ********************************************************
	// *                  customerInvoiceSummery              *
	// ********************************************************
	function customerInvoiceSummery(InvoiceId) {
		var html = '';
		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/customerInvoiceSummery');?>/" + InvoiceId,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				//console.log(data);
				var duevalueget = 0;
				if (data.paytotal != 0) {
					duevalueget = data.due_amount;
				}
				$("#invoiceidadded").attr('value', data.id);
				$("#invoiceid").text(data.id);
				$("#subtotal_customer").text(data.subtotal);
				$("#gstvalue_customer").text(data.gst);
				$("#grandtotalvalue_customer").text(data.GrandTotal);
				$("#discountpercent_customter").text(data.discount_percentage);
				$("#discount_customer").text(data.discount_amount);
				$("#PayableTotal_customer").text(data.paytotal);
				$("#paidvalue_customer").text(data.paidvalue);
				$("#pay_date").text(data.date);
				$("#changevalue_customer").text(data.given_change);
				$("#dueamount").text(duevalueget);


			},
			failure: function (data) {
				alert(data.d);
			}
		});

	}

</script>


<!-------------------------------------- Due product ------------------>

<div class="modal fade duepayment" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
						aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="exampleModalLabel">Due Payment</h4>
			</div>
			<form action="<?php echo base_url('posmanager/duepaymentInsert'); ?>" method="post">
				<div class="modal-body">
					<div id="cuttingPoint">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="col-md-5">
								<img id="logo"
									src="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>"
									style="width:77%; height: 57px;">
							</div>
							<div class="col-md-7">
								<p id="companyName" style="font-size:24px;font-weight: bold;"><?php echo $cname; ?></p>
								<p style="margin: 0 0 0px;" id="address"><?php echo $cadd; ?></p>
								<p style="margin: 0 0 0px;" id="phoneNumber">Mobile: <?php echo $cmob; ?></p>
								<p style="margin: 0 0 0px;" id="email">Email: <?php echo $cem; ?></p>
							</div>
						</div>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="tab-content">
							<div role="tabpanel" class="tab-pane active customeroverflow" id="ItemTable">
								<table class="table table-striped">
									<thead>
										<tr>
											<th>Invoice</th>
											<th>Due Price</th>
											<th>Payment</th>
										</tr>
									</thead>
									<tbody id="duepaymentdetaillist" class="mytable">
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div style="clear:both"></div>
				</div>

				<div class="modal-footer">
					<button type="submit" class="btn btn-primary"> Submit Payment</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
			</form>
		</div>
	</div>
</div>
</div>

<script>
	function GetInvoiceDetailsDue() {
		var idd = $('#invoiceidadded').val();
		var val = [idd];
		var html = '';
		$.post("<?php echo base_url('Posmanager/GetInvoiceDetailsDue'); ?>", {
			name: val
		}, function (data) {
			obj = JSON.parse(data);
			var i = 1;
			obj.forEach(function (value, index) {
				html += '<tr style="cursor:pointer">\
						<td>' + value[0].id + '</td>\
						<td>' + value[0].due_amount + '</td>\
						<td>\
							<input type="hidden" name="paymentdue_id[]" value="' + value[0].id + '"/>\
							<input type="number" name="paymentvalue_' + i + '" value="' + value[0].due_amount + '" class="form-control" />\
						</td>\
						</tr>\
						';
				i++;
			});
			$("#duepaymentdetaillist").html(html);
			html = '';
		});
	}

</script>
<style>
	.modal-header {
		padding: 15px;
		border-bottom: 1px solid #e5e5e5;
	}

	.fontcoloractions {
		color: #00a2e8;
		font-size: 18px;
		font-weight: 700;
		font-family: monospace;
	}

	.fontcoloractionsDanger {
		color: #FF9800;
		font-size: 18px;
		font-weight: 700;
		font-family: monospace;
	}

	.fontcoloractionsSuccess {
		color: #4CAF50;
		font-size: 18px;
		font-weight: 700;
		font-family: monospace;
	}

</style>


<script>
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
