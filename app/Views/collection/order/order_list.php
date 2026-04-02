<script type="text/JavaScript">
	function orderDelete(pid)
	{
		var b = window.confirm('Are you sure, you want to Delete This ?');
		if(b==true){
			$.ajax({
				type: "GET",
				url: '<?php
$db = \Config\Database::connect(); echo base_url()?>administration/deleteOrder/',
				data: "deleteId="+pid,
				success: function() 
				{
					alert("Successfully Delete");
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

function update_status(id){
	var status = document.getElementById("status"+id).value;
	window.location.href='<?php echo base_url();?>administration/update_status?status='+status+"&&id="+id+"&&table="+'orders';
}
function allOrder(){
	window.location.href='<?php echo base_url();?>administration/order_list';
}
function orderFilterByDate()
{
	var fromdate=document.getElementById('from_date').value;
	var todate=document.getElementById('to_date').value;
	
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url('administration/order_filter_ajax')?>',
			   data: {fdate:fromdate,tdate:todate},
			   success: function(data) {
				 $("#reportsdisplay").html(data);
				},
				error: function() {
				  alert("There was an error. Try again please!");
				}
		 });
}

function orderFilter(keywordVal)
{
	 // var keywordVal=document.getElementById('keyword').value;
	  //alert(keywordVal);
	$.ajax({
			type: "GET",
			url: '<?php echo base_url('administration/order_filter_ajax')?>',
			data: {'key':keywordVal},
			success: function(data) {
				$("#reportsdisplay").html(data);
			},
			error: function() {
				//alert("There was an error. Try again please!");
			}
		});
}
</script>
<style>
	.btn-warning {
		background: #FF5722 !important;
		border-color: #FF5722 !important;
	}

</style>
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
						<h2 style="float:left; width:20%;">Total Order (
							<?php echo $orderinfo->getNumRows();?>)</h2>
						<h2 style="float:left; width:80%;">
							<table width="100%" border="0" cellspacing="5" cellpadding="0" align="center">
								<tr>
									<form method="get">
										<td width="17%">
											<input name="from_date" class="form-control date-picker" required
												type="text" id="from_date" placeholder="From Date :" /></td>
										<td width="17%">
											<input name="to_date" class="form-control date-picker" required type="text"
												id="to_date" placeholder="To Date:"></td>
										<td width="18%">
											<input type="submit" class="btn btn-success" style="margin-top:3px;" /></td>
									</form>

									<form method="get">
										<td width="36%">
											<input class="form-control" name="search"
												placeholder="Search With Order Number" type="text" id="keyword" />
										</td>
										<td width="12%" align="right">
											<input type="submit" class="btn btn-info" style="margin-top:3px;" /></td>
									</form>
								</tr>
							</table>
						</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
						<!------------------------ start tab ---------------->
						<ul class="nav nav-tabs">
							<li class="active">
								<a data-toggle="tab" href="#New">New Order
									(<?php echo count($orderinfonew->getResult()); ?>)
								</a>
							</li>
							<li><a data-toggle="tab" href="#Processing">Processing Order
									(<?php echo count($orderinfoporcessing->getResult()); ?>)</a></li>
							<li><a data-toggle="tab" href="#Shipping">Shipping Order
									(<?php echo count($orderinfoshipping->getResult()); ?>)</a></li>
							<li><a data-toggle="tab" href="#Delivered">Delivered Order
									(<?php echo count($orderinfodelivered->getResult()); ?>)</a></li>
							<li><a data-toggle="tab" href="#allorder">All Order
									(<?php echo count($orderinfo->getResult()); ?>)</a></li>
							<li><a data-toggle="tab" href="#Cancelled">Cancelled Order
									(<?php echo count($orderinfocancel->getResult()); ?>)</a></li>
						</ul>

						<div class="tab-content">
							<!---------------- First row --------------->
							<!--------------- New order tab ------------->
							<div id="New" class="tab-pane fade in active">
								<h2>New Order list</h2>
								<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
									<tr>
										<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Number</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Txnid </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Time</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Status</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Total Price</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
									</tr>
									<?php
										$i=0;
										foreach($orderinfonew->getResult() as $rowq){
											// echo "<pre>";
											// print_r($rowq);
										$order_id=$rowq->order_id;
										$txnid=$rowq->txnid;
										$order_number=$rowq->order_number;
										$order_time=$rowq->order_time;
									 
										$status=$rowq->status;
										$total_price=$rowq->total_price;
										$payment_date=$rowq->payment_date;
										$date=$rowq->date;
 
										if($rowq->customer_id >0){										 
											$customer_id=$rowq->customer_id;
										}else{										 
											$customer_id=0;
										}
										$shipping=$db->query("select * from shiping_info where userid='$customer_id'");
										if($shipping->getNumRows() > 0){
										 	$rowSCount=$shipping->getResult();
											foreach($rowSCount as $rows);										 
											if($rows->userid >0){
												$names=$rows->fname.' '.$rows->lname;
											}else{
												$names= "Guest";
											}
										
										}
										 
										$data['payment']= $this->Index_model->getDataById('payment_info', 'order_id', $order_id, 'pay_id', 'desc', '1');									
										foreach ($data['payment']->getResult() as $rowp);
										 $shipid = $rowp->shipping_id;										 
										$shippingdata = $this->Index_model->getDataById('shiping_info', 'id', $shipid, 'id', 'desc', '1');
										//	print_r($shippingdata->getResult());
										if ($shippingdata->getNumRows() > 0) {
											foreach ($shippingdata->getResult() as $rows);
											$shipping_id = $rows->id;
											$ship_name = $rows->fname . ' ' . $rows->lname;
											$ship_address = $rows->address1;
											$ship_address2 = $rows->address2;
											$ship_contact = $rows->mobile;
											$ship_postcode = $rows->postcode;
											$ship_city = $rows->city;
											$ship_country = $rows->country;
											$ship_mobile = $rows->mobile;
											$ship_state = $rows->state;
											$ship_apartment = $rows->apartment;
											$ship_email = $rows->email_address;
										} else {
											$shipping_id = '';
											$ship_name = '';
											$ship_address = '';
											$ship_address2 = '';
											$ship_contact = '';
											$ship_postcode = '';
											$ship_city = '';
											$ship_country = '';
											$ship_mobile = '';
											$ship_apartment = '';
											$ship_email = '';
										}

											if($i%2!=0)
											{
											$c="#f5f5f5";
											}
											else
											{
											$c="#FFFFFF";
											}
											$i++;
									?>
									<tr class="table_hover" bgcolor="<?php echo $c; ?>">
										<td align="center">
											<h6>
												<?php echo $order_id;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo $names;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php echo $txnid;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php  if($payment_date) { echo $payment_date;}else{ echo $date;} ?>
											</h6>
										</td>

										<td align="center" valign="middle" class="section">
											<form method="post" action="">
												<input type="hidden" name="cus_email"
													value="<?php echo trim($ship_email); ?>" />
												<input type="hidden" name="ordernumber"
													value="<?php echo $order_id;?>" />
												<button type="submit" name="sendstatus" value="Processing"
													class="btn btn-primary btn-sm">Send to Processing</button>
												<button type="submit" name="sendstatus" value="Cancelled"
													class="btn btn-warning btn-sm"> Cancelled</button>
											</form>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo  commonsetting()->currency. $total_price; ?>

											</h6>
										</td>
										<td align="left" class="section">
											<a href="<?php echo base_url();?>administration/invoice/<?php echo $order_id;?>"
												class="btn btn-success" title="View Order Details"
												style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>

											<a download href="<?php echo base_url();?>administration/pdfdownload/<?php echo $order_id;?>" class="btn btn-warning" title="Download PDF" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-file-pdf-o"></i>
											</a>
											 
											<a href="javascript:void();" onclick="orderDelete('<?php echo $order_id;?>');" class="btn btn-danger"
												title="Delete Order" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-trash"></i></a>
										</td>
									</tr>
								<?php	} ?>
								</table>
								<!------------------- end of first culumn ---------------------->
							</div>
							<!--------------- Processing order tab ------------->
							<div id="Processing" class="tab-pane fade">
								<h2>Processing Order list</h2>
								<!------------------- end of Second culumn ---------------------->
								<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
									<tr>
										<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Number</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Txnid </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Time</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Status</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Total Price</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
									</tr>
									<?php
										$i=0;

										foreach($orderinfoporcessing->getResult() as $rowq){
										$order_id=$rowq->order_id;
										$txnid=$rowq->txnid;
										$order_number=$rowq->order_number;
										$order_time=$rowq->order_time;
								
										$status=$rowq->status;
										$total_price=$rowq->total_price;
										$payment_date=$rowq->payment_date;
										$date=$rowq->date;

										if($rowq->customer_id >0){										 
											$customer_id=$rowq->customer_id;
										}else{										 
											$customer_id=0;
										}
										$shipping=$db->query("select * from shiping_info where userid='$customer_id'");
										if($shipping->getNumRows() > 0){
										 	$rowSCount=$shipping->getResult();
											foreach($rowSCount as $rows);										 
											if($rows->userid >0){
												$names=$rows->fname.' '.$rows->lname;
											}else{
												$names= "Guest";
											}
										
										}
										$data['payment'] = $this->Index_model->getDataById('payment_info', 'order_id', $order_id, 'pay_id', 'desc', '1');
										foreach ($data['payment']->getResult() as $rowp);
										$shipid = $rowp->shipping_id;
										$shippingdata = $this->Index_model->getDataById('shiping_info', 'id', $shipid, 'id', 'desc', '1');
									//	print_r($shippingdata->getResult());
										if ($shippingdata->getNumRows() > 0) {
											foreach ($shippingdata->getResult() as $rows);
											$shipping_id = $rows->id;
											$ship_name = $rows->fname . ' ' . $rows->lname;
											$ship_address = $rows->address1;
											$ship_address2 = $rows->address2;
											$ship_contact = $rows->mobile;
											$ship_postcode = $rows->postcode;
											$ship_city = $rows->city;
											$ship_country = $rows->country;
											$ship_mobile = $rows->mobile;
											$ship_state = $rows->state;
											$ship_apartment = $rows->apartment;
											$ship_email = $rows->email_address;
										} else {
											$shipping_id = '';
											$ship_name = '';
											$ship_address = '';
											$ship_address2 = '';
											$ship_contact = '';
											$ship_postcode = '';
											$ship_city = '';
											$ship_country = '';
											$ship_mobile = '';
											$ship_apartment = '';
											$ship_email = '';
										}

											if($i%2!=0)
											{
											$c="#f5f5f5";
											}
											else
											{
											$c="#FFFFFF";
											}
											$i++;
									?>
									<tr class="table_hover" bgcolor="<?php echo $c; ?>">
										<td align="center">
											<h6>
												<?php echo $order_id;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo $names;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php echo $txnid;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php  if($payment_date) { echo $payment_date;}else{ echo $date;} ?>
											</h6>
										</td>

										<td align="center" valign="middle" class="section">
											<form method="post" action="">
												<input type="hidden" name="cus_email"
													value="<?php echo trim($ship_email); ?>" />
												<input type="hidden" name="ordernumber"
													value="<?php echo $order_id;?>" />
												<button type="submit" name="sendstatus" value="Shipping"
													class="btn btn-primary btn-sm">Send to Shipping</button>

											</form>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo  commonsetting()->currency. $total_price; ?>

											</h6>
										</td>
										<td align="left" class="section">
											<a href="<?php echo base_url();?>administration/invoice/<?php echo $order_id;?>"
												class="btn btn-success" title="View Order Details"
												style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>
											<a download
												href="<?php echo base_url();?>administration/pdfdownload/<?php echo $order_id;?>"
												class="btn btn-warning" title="Download PDF"
												style="padding:0 5px; font-size:12px;"><i
													class="fa fa-file-pdf-o"></i></a>
											<!-- <a href="<?php //echo base_url();?>administration/view_order/<?php //echo $order_id;?>" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
											<a href="javascript:void();"
												onclick="orderDelete('<?php echo $order_id;?>');" class="btn btn-danger"
												title="Delete Order" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-trash"></i></a>
										</td>
									</tr>
									<?php	} ?>
								</table>
							</div>
							<!--------------- Shipping order tab ------------->
							<div id="Shipping" class="tab-pane fade">
								<h2>Shipping Order list</h2>
								<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
									<tr>
										<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Number</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Txnid </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Time</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Status</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Total Price</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
									</tr>
									<?php
										$i=0;

										foreach($orderinfoshipping->getResult() as $rowq){
										$order_id=$rowq->order_id;
										$txnid=$rowq->txnid;
										$order_number=$rowq->order_number;
										$order_time=$rowq->order_time; 
										$status=$rowq->status;
										$total_price=$rowq->total_price;
										$payment_date=$rowq->payment_date;
										$date=$rowq->date;

										if($rowq->customer_id >0){										 
											$customer_id=$rowq->customer_id;
										}else{										 
											$customer_id=0;
										}
										$shipping=$db->query("select * from shiping_info where userid='$customer_id'");
										if($shipping->getNumRows() > 0){
										 	$rowSCount=$shipping->getResult();
											foreach($rowSCount as $rows);										 
											if($rows->userid >0){
												$names=$rows->fname.' '.$rows->lname;
											}else{
												$names= "Guest";
											}
										
										}
										$data['payment'] = $this->Index_model->getDataById('payment_info', 'order_id', $order_id, 'pay_id', 'desc', '1');
										foreach ($data['payment']->getResult() as $rowp);
										$shipid = $rowp->shipping_id;
										$shippingdata = $this->Index_model->getDataById('shiping_info', 'id', $shipid, 'id', 'desc', '1');
									//	print_r($shippingdata->getResult());
										if ($shippingdata->getNumRows() > 0) {
											foreach ($shippingdata->getResult() as $rows);
											$shipping_id = $rows->id;
											$ship_name = $rows->fname . ' ' . $rows->lname;
											$ship_address = $rows->address1;
											$ship_address2 = $rows->address2;
											$ship_contact = $rows->mobile;
											$ship_postcode = $rows->postcode;
											$ship_city = $rows->city;
											$ship_country = $rows->country;
											$ship_mobile = $rows->mobile;
											$ship_state = $rows->state;
											$ship_apartment = $rows->apartment;
											$ship_email = $rows->email_address;
										} else {
											$shipping_id = '';
											$ship_name = '';
											$ship_address = '';
											$ship_address2 = '';
											$ship_contact = '';
											$ship_postcode = '';
											$ship_city = '';
											$ship_country = '';
											$ship_mobile = '';
											$ship_apartment = '';
											$ship_email = '';
										}

											if($i%2!=0)
											{
											$c="#f5f5f5";
											}
											else
											{
											$c="#FFFFFF";
											}
											$i++;
									?>
									<tr class="table_hover" bgcolor="<?php echo $c; ?>">
										<td align="center">
											<h6>
												<?php echo $order_id;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo $names;?>
											</h6>
										</td>

										<td align="left" class="section">
											<h6>
												<?php echo $txnid;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php  if($payment_date) { echo $payment_date;}else{ echo $date;} ?>
											</h6>
										</td>

										<td align="center" valign="middle" class="section">
											<form method="post" action="">
												<input type="hidden" name="cus_email"
													value="<?php echo trim($ship_email); ?>" />
												<input type="hidden" name="ordernumber"
													value="<?php echo $order_id;?>" />
												<button type="submit" name="sendstatus" value="Delivered"
													class="btn btn-primary btn-sm">Send to Delivered</button>
											</form>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo  commonsetting()->currency. $total_price; ?>

											</h6>
										</td>
										<td align="left" class="section">
											<a href="<?php echo base_url();?>administration/invoice/<?php echo $order_id;?>"
												class="btn btn-success" title="View Order Details"
												style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>
											<a download
												href="<?php echo base_url();?>administration/pdfdownload/<?php echo $order_id;?>"
												class="btn btn-warning" title="Download PDF"
												style="padding:0 5px; font-size:12px;"><i
													class="fa fa-file-pdf-o"></i></a>
											<!-- <a href="<?php //echo base_url();?>administration/view_order/<?php //echo $order_id;?>" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
											<a href="javascript:void();"
												onclick="orderDelete('<?php echo $order_id;?>');" class="btn btn-danger"
												title="Delete Order" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-trash"></i></a>
										</td>
									</tr>
									<?php	} ?>
								</table>
							</div>
							<!--------------- Delivered order tab ------------->
							<div id="Delivered" class="tab-pane fade">
								<h2>Delivered Order list</h2>
								<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
									<tr>
										<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Number</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name </span></td>

										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Txnid </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Time</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Status</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Total Price</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
									</tr>
									<?php
										$i=0;

										foreach($orderinfodelivered->getResult() as $rowq){
										$order_id=$rowq->order_id;
										$txnid=$rowq->txnid;
										$order_number=$rowq->order_number;
										$order_time=$rowq->order_time; 
										$status=$rowq->status;
										$total_price=$rowq->total_price;
										$payment_date=$rowq->payment_date;
										$date=$rowq->date; 

										if($rowq->customer_id >0){										 
											$customer_id=$rowq->customer_id;
										}else{										 
											$customer_id=0;
										}
										$shipping=$db->query("select * from shiping_info where userid='$customer_id'");
										if($shipping->getNumRows() > 0){
										 	$rowSCount=$shipping->getResult();
											foreach($rowSCount as $rows);										 
											if($rows->userid >0){
												$names=$rows->fname.' '.$rows->lname;
											}else{
												$names= "Guest";
											}
										
										}

										$data['payment'] = $this->Index_model->getDataById('payment_info', 'order_id', $order_id, 'pay_id', 'desc', '1');
										foreach ($data['payment']->getResult() as $rowp);
										$shipid = $rowp->shipping_id;
										$shippingdata = $this->Index_model->getDataById('shiping_info', 'id', $shipid, 'id', 'desc', '1');
									//	print_r($shippingdata->getResult());
										if ($shippingdata->getNumRows() > 0) {
											foreach ($shippingdata->getResult() as $rows);
											$shipping_id = $rows->id;
											$ship_name = $rows->fname . ' ' . $rows->lname;
											$ship_address = $rows->address1;
											$ship_address2 = $rows->address2;
											$ship_contact = $rows->mobile;
											$ship_postcode = $rows->postcode;
											$ship_city = $rows->city;
											$ship_country = $rows->country;
											$ship_mobile = $rows->mobile;
											$ship_state = $rows->state;
											$ship_apartment = $rows->apartment;
											$ship_email = $rows->email_address;
										} else {
											$shipping_id = '';
											$ship_name = '';
											$ship_address = '';
											$ship_address2 = '';
											$ship_contact = '';
											$ship_postcode = '';
											$ship_city = '';
											$ship_country = '';
											$ship_mobile = '';
											$ship_apartment = '';
											$ship_email = '';
										}

											if($i%2!=0)
											{
											$c="#f5f5f5";
											}
											else
											{
											$c="#FFFFFF";
											}
											$i++;
									?>
									<tr class="table_hover" bgcolor="<?php echo $c; ?>">
										<td align="center">
											<h6>
												<?php echo $order_id;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo $names;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php echo $txnid;?>
											</h6>
										</td>
									
                                        <td align="left" class="section">
											<h6>
												<?php  if($payment_date) { echo $payment_date;}else{ echo $date;} ?>
											</h6>
										</td>

										<td align="center" valign="middle" class="section">

											<button type="button"
												class="btn btn-primary btn-sm"><?php echo $status; ?></button>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo  commonsetting()->currency. $total_price; ?>

											</h6>
										</td>
										<td align="left" class="section">
											<a href="<?php echo base_url();?>administration/invoice/<?php echo $order_id;?>"
												class="btn btn-success" title="View Order Details"
												style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>
											<a download
												href="<?php echo base_url();?>administration/pdfdownload/<?php echo $order_id;?>"
												class="btn btn-warning" title="Download PDF"
												style="padding:0 5px; font-size:12px;"><i
													class="fa fa-file-pdf-o"></i></a>
											<!-- <a href="<?php //echo base_url();?>administration/view_order/<?php //echo $order_id;?>" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
											<a href="javascript:void();"
												onclick="orderDelete('<?php echo $order_id;?>');" class="btn btn-danger"
												title="Delete Order" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-trash"></i></a>
										</td>
									</tr>
									<?php	} ?>
								</table>
							</div>
							<!--------------- allorder order tab ------------->
							<div id="allorder" class="tab-pane fade">
								<h2>All Order list</h2>
								<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
									<tr>
										<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Number</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Customer Name </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Txnid </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Time</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Status</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Total Price</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
									</tr>
									<?php
										 $i=0;
									
										foreach($orderinfo->getResult() as $rowq){
											// echo "<pre>";
											// print_r($rowq);
										$order_id=$rowq->order_id;
										$txnid=$rowq->txnid;
										$order_number=$rowq->order_number;
										$order_time=$rowq->order_time;
										$status=$rowq->status;
								      	$total_price=$rowq->total_price;
								      	$payment_date=$rowq->payment_date;
										$date=$rowq->date;
										if($rowq->customer_id >0){										 
											$customer_id=$rowq->customer_id;
										}else{										 
											$customer_id=0;
										}
										$shipping=$db->query("select * from shiping_info where userid='$customer_id'");
										if($shipping->getNumRows() > 0){
										 	$rowSCount=$shipping->getResult();
											foreach($rowSCount as $rows);										 
											if($rows->userid >0){
												$names=$rows->fname.' '.$rows->lname;
											}else{
												$names= "Guest";
											}
										
										}
										$data['payment'] = $this->Index_model->getDataById('payment_info', 'order_id', $order_id, 'pay_id', 'desc', '1');
										 foreach ($data['payment']->getResult() as $rowp);
										 $shipid = $rowp->shipping_id;
										$shippingdata = $this->Index_model->getDataById('shiping_info', 'id', $shipid, 'id', 'desc', '1');
									
										if ($shippingdata->getNumRows() > 0) {
											foreach ($shippingdata->getResult() as $rows);
											$shipping_id = $rows->id;
											$ship_name = $rows->fname . ' ' . $rows->lname;
											$ship_address = $rows->address1;
											$ship_address2 = $rows->address2;
											$ship_contact = $rows->mobile;
											$ship_postcode = $rows->postcode;
											$ship_city = $rows->city;
											$ship_country = $rows->country;
											$ship_mobile = $rows->mobile;
											$ship_state = $rows->state;
											$ship_apartment = $rows->apartment;
											$ship_email = $rows->email_address;
										} else {
											$shipping_id = '';
											$ship_name = '';
											$ship_address = '';
											$ship_address2 = '';
											$ship_contact = '';
											$ship_postcode = '';
											$ship_city = '';
											$ship_country = '';
											$ship_mobile = '';
											$ship_apartment = '';
											$ship_email = '';
										}

											if($i%2!=0)
											{
											$c="#f5f5f5";
											}
											else
											{
											$c="#FFFFFF";
											}
											$i++;
									?>
									<tr class="table_hover" bgcolor="<?php echo $c; ?>">
										<td align="center">
											<h6>
												<?php echo $order_id;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo $names;?>
											</h6>
										</td>	
										<td align="left" class="section">
											<h6>
												<?php echo $txnid;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php  if($payment_date) { echo $payment_date;}else{ echo $date;} ?>
											</h6>
										</td>

										<td align="center" valign="middle" class="section">
											<?php 
											if($status == 'New'){
												$button =  "danger";
											}else if($status == 'Cancelled'){
												$button =  "warning";
											}else if($status == 'Processing'){
												$button =  "success";
											}else if($status == 'Delivered'){
												$button =  "primary";
											}else if($status == 'Shipping'){
												$button =  "primary";
											}
											if($status){
											?>
											<button type="button"
												class="btn btn-<?php echo $button; ?> btn-sm"><?php echo $status; ?></button>
											<?php } ?>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo  commonsetting()->currency. $total_price; ?>
											</h6>
										</td>
										<td align="left" class="section">
											<a href="<?php echo base_url();?>administration/invoice/<?php echo $order_id;?>"
												class="btn btn-success" title="View Order Details"
												style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>
											<a  
												href="<?php echo base_url();?>administration/pdfdownload/<?php echo $order_id;?>"
												class="btn btn-warning" title="Download PDF"
												style="padding:0 5px; font-size:12px;"><i
													class="fa fa-file-pdf-o"></i></a>
											<!-- <a href="<?php //echo base_url();?>administration/view_order/<?php //echo $order_id;?>" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
											<a href="javascript:void();"
												onclick="orderDelete('<?php echo $order_id;?>');" class="btn btn-danger"
												title="Delete Order" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-trash"></i></a>
										</td>
									</tr>
									<?php }  ?>
								</table>
								<!----------end all order --------------->
							</div>
							<!------------------- Cancelled order tab ------------->
							<div id="Cancelled" class="tab-pane fade">
								<h2>Cancelled Order list</h2>
								<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
									<tr>
										<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Number</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Txnid </span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Order Time</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Status</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header"><span
												class="style2">Total Price</span></td>
										<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
									</tr>
									<?php
										 $i=0;
									
										foreach($orderinfocancel->getResult() as $rowq){
										$order_id=$rowq->order_id;
										$txnid=$rowq->txnid;
										$order_number=$rowq->order_number;
										$order_time=$rowq->order_time;
										$customer_id=$rowq->customer_id;
										$status=$rowq->status;
								      	$total_price=$rowq->total_price;
								      	$payment_date=$rowq->payment_date;
								      	$date=$rowq->date;
										$customerQ=$db->query("select * from customer where user_id='$customer_id'");
										if($customerQ->getNumRows()>0){
											$rowCCount=$customerQ->getResult();
											foreach($rowCCount as $rowc);
											$check_id=$rowc->user_id;
											$name=$rowc->username;
										}
										else{
											$check_id='';
											$name='';
										}
										$shipping=$db->query("select * from shiping_info where userid='$customer_id'");
										if($shipping->getNumRows() > 0){
											$rowSCount=$shipping->getResult();
											foreach($rowSCount as $rows);
											$shipping_id=$rows->id;
											$names=$rows->fname.' '.$rows->lname;
										}
										else{
											$shipping_id='';
											$names='';
										}
										$data['payment'] = $this->Index_model->getDataById('payment_info', 'order_id', $order_id, 'pay_id', 'desc', '1');
										 foreach ($data['payment']->getResult() as $rowp);
										 $shipid = $rowp->shipping_id;
										$shippingdata = $this->Index_model->getDataById('shiping_info', 'id', $shipid, 'id', 'desc', '1');
									
										if ($shippingdata->getNumRows() > 0) {
											foreach ($shippingdata->getResult() as $rows);
											$shipping_id = $rows->id;
											$ship_name = $rows->fname . ' ' . $rows->lname;
											$ship_address = $rows->address1;
											$ship_address2 = $rows->address2;
											$ship_contact = $rows->mobile;
											$ship_postcode = $rows->postcode;
											$ship_city = $rows->city;
											$ship_country = $rows->country;
											$ship_mobile = $rows->mobile;
											$ship_state = $rows->state;
											$ship_apartment = $rows->apartment;
											$ship_email = $rows->email_address;
										} else {
											$shipping_id = '';
											$ship_name = '';
											$ship_address = '';
											$ship_address2 = '';
											$ship_contact = '';
											$ship_postcode = '';
											$ship_city = '';
											$ship_country = '';
											$ship_mobile = '';
											$ship_apartment = '';
											$ship_email = '';
										}

											if($i%2!=0)
											{
											$c="#f5f5f5";
											}
											else
											{
											$c="#FFFFFF";
											}
											$i++;
									?>
									<tr class="table_hover" bgcolor="<?php echo $c; ?>">
										<td align="center">
											<h6>
												<?php echo $order_id;?>
											</h6>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo $names;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php echo $txnid;?>
											</h6>
										</td>
										<td align="left" class="section">
											<h6>
												<?php  if($payment_date) { echo $payment_date;}else{ echo $date;} ?>
											</h6>
										</td>

										<td align="center" valign="middle" class="section">
											<button type="button"
												class="btn btn-warning btn-sm"><?php echo $status; ?></button>
										</td>
										<td align="center" class="section">
											<h6>
												<?php echo  commonsetting()->currency. $total_price; ?>
											</h6>
										</td>
										<td align="left" class="section">
											<a href="<?php echo base_url();?>administration/invoice/<?php echo $order_id;?>"
												class="btn btn-success" title="View Order Details"
												style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>
											<a download
												href="<?php echo base_url();?>administration/pdfdownload/<?php echo $order_id;?>"
												class="btn btn-warning" title="Download PDF"
												style="padding:0 5px; font-size:12px;"><i
													class="fa fa-file-pdf-o"></i></a>
											<!-- <a href="<?php //echo base_url();?>administration/view_order/<?php //echo $order_id;?>" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
											<a href="javascript:void();"
												onclick="orderDelete('<?php echo $order_id;?>');" class="btn btn-danger"
												title="Delete Order" style="padding:0 5px; font-size:12px;"><i
													class="fa fa-trash"></i></a>
										</td>
									</tr>
									<?php }  ?>
								</table>
								<!----------end all order --------------->
							</div>
						</div>
						<script>
							$(function () {
								$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
									localStorage.setItem('lastTab', $(this).attr('href'));
								});

								var lastTab = localStorage.getItem('lastTab');
								if (lastTab) {
									$('[href="' + lastTab + '"]').tab('show');
								}
							});

						</script>

						<!------------------------ End tab ---------------->


					</div>
				</div>
			</div>
		</div>



	</div>
	<script type="text/javascript">
		$(document).ready(function () {
			$('.date-picker').daterangepicker({
				singleDatePicker: true,
				calender_style: "picker_4"
			}, function (start, end, label) {
				console.log(start.toISOString(), end.toISOString(), label);
			});
		});

	</script>
