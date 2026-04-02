<div class="x_panel">
	<div class="x_title">
		<h2 style="float:left; width:20%;">Total Order(24)</h2>
		<h2 style="float:left; width:80%;">
			<table width="100%" border="0" cellspacing="5" cellpadding="0" align="center">
				<tbody>
					<tr>
						<form method="get"></form>
						<td width="17%">
							<input name="from_date" class="form-control date-picker" required="" type="text"
								id="from_date" placeholder="From Date :"></td>
						<td width="17%">
							<input name="to_date" class="form-control date-picker" required="" type="text" id="to_date"
								placeholder="To Date:"></td>
						<td width="18%">
							<input type="submit" class="btn btn-success" style="margin-top:3px;"></td>


						<form method="get"></form>
						<td width="36%">
							<input class="form-control" name="search" placeholder="Search With Order Number" type="text"
								id="keyword">
						</td>
						<td width="12%" align="right">
							<input type="submit" class="btn btn-info" style="margin-top:3px;"></td>

					</tr>
				</tbody>
			</table>
		</h2>
		<div class="clearfix"></div>
	</div>
	<div class="x_content">
		<!------------------------ start tab ---------------->
		<ul class="nav nav-tabs">
			<li class="active">
				<a data-toggle="tab" href="#New">New Order
					(<?php echo $orderinfonewTotal; ?>)
				</a>
			</li>
			<li><a data-toggle="tab" href="#Processing">Processing Order
					(0)</a></li>
			<li><a data-toggle="tab" href="#Shipping">Shipping Order
					(0)</a></li>
			<li><a data-toggle="tab" href="#Delivered">Delivered Order
					(2)</a></li>
			<li><a data-toggle="tab" href="#allorder">All Order
					(24)</a></li>
			<li><a data-toggle="tab" href="#Cancelled">Cancelled Order
					(1)</a></li>
		</ul>
<script>
$(document).ready( function ()
	 {
		$('#neworder').DataTable();
	});
</script>
		<div class="tab-content">
			<!---------------- First row --------------->
			<!--------------- New order tab ------------->
			<div id="New" class="tab-pane fade in active">
				<h2>New Order list</h2>
				<table width="100%" cellpadding="2" cellspacing="1" class="table_round" id="neworder">
					<tbody>
						<tr>
							<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
									class="style2">Order Number</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name
								</span></td> 
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Order
									Time</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Status</span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Total
									Price</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
						</tr>

						<?php   
				 
						foreach($orderinfonew as $value){
 	
						?>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6><?php echo $value->id; ?> </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							 
							<td align="center" class="section">
								<h6><?php echo $value->date; ?> </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<form method="post" action="">
									<input type="hidden" name="cus_email" value="">
									<input type="hidden" name="ordernumber" value="26">
									<button type="submit" name="sendstatus" value="Processing"
										class="btn btn-primary btn-sm">Send to Processing</button>
									<button type="submit" name="sendstatus" value="Cancelled"
										class="btn btn-warning btn-sm"> Cancelled</button>
								</form>
							</td>
							<td align="center" class="section">
								<h6>
									$815.00
								</h6>
							</td>
							<td align="left" class="section">
								<a href=""
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>					

								<a href="javascript:void();" onclick="orderDelete('26');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<?php	} ?>
					</tbody>
				</table> 
				<!------------------- end of first culumn ---------------------->
			</div>
			<!--------------- Processing order tab ------------->
			<div id="Processing" class="tab-pane fade">
				<h2>Processing Order list</h2>
				<!------------------- end of Second culumn ---------------------->
				<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
					<tbody>
						<tr>
							<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
									class="style2">Order Number</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name
								</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Txnid </span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Order
									Time</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Status</span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Total
									Price</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
						</tr>
					</tbody>
				</table>
			</div>
			<!--------------- Shipping order tab ------------->
			<div id="Shipping" class="tab-pane fade">
				<h2>Shipping Order list</h2>
				<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
					<tbody>
						<tr>
							<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
									class="style2">Order Number</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name
								</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Txnid </span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Order
									Time</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Status</span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Total
									Price</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
						</tr>
					</tbody>
				</table>
			</div>
			<!--------------- Delivered order tab ------------->
			<div id="Delivered" class="tab-pane fade">
				<h2>Delivered Order list</h2>
				<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
					<tbody>
						<tr>
							<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
									class="style2">Order Number</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name
								</span></td>

							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Txnid </span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Order
									Time</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Status</span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Total
									Price</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									22 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>

							<td align="left" class="section">
								<h6>
									2020-01-30 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">

								<button type="button" class="btn btn-primary btn-sm">Delivered</button>
							</td>
							<td align="center" class="section">
								<h6>
									$415.77
								</h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/22"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a download="" href="http://localhost/cmsnEcommerce/administration/pdfdownload/22"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('22');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									21 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>

							<td align="left" class="section">
								<h6>
									2020-01-26 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">

								<button type="button" class="btn btn-primary btn-sm">Delivered</button>
							</td>
							<td align="center" class="section">
								<h6>
									$500.00
								</h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/21"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a download="" href="http://localhost/cmsnEcommerce/administration/pdfdownload/21"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('21');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			<!--------------- allorder order tab ------------->
			<div id="allorder" class="tab-pane fade">
				<h2>All Order list</h2>
				<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
					<tbody>
						<tr>
							<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
									class="style2">Order Number</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name
								</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Txnid </span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Order
									Time</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Status</span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Total
									Price</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									26 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-02-04 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$815.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/26"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/26"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('26');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									25 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-02-04 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$10.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/25"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/25"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('25');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									24 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-02-04 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$6000.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/24"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/24"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('24');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									23 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-02-04 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$0.77 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/23"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/23"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('23');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									22 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-30 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-primary btn-sm">Delivered</button>
							</td>
							<td align="center" class="section">
								<h6>
									$415.77 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/22"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/22"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('22');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									21 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-26 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-primary btn-sm">Delivered</button>
							</td>
							<td align="center" class="section">
								<h6>
									$500.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/21"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/21"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('21');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									20 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-26 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$130.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/20"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/20"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('20');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									19 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-22 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$1.54 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/19"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/19"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('19');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									18 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-22 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$9100.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/18"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/18"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('18');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									17 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-22 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$6015.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/17"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/17"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('17');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									16 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-22 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$25.27 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/16"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/16"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('16');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									15 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-20 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$4327.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/15"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/15"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('15');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									14 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-20 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$91.50 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/14"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/14"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('14');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									13 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-19 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$1715.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/13"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/13"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('13');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									12 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$155.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/12"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/12"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('12');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									11 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$58.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/11"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/11"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('11');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									10 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$58.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/10"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/10"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('10');" class="btn btn-danger"
									title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									9 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Haidar Ali </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$58.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/9"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/9"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('9');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									8 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Haidar Ali </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$58.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/8"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/8"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('8');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									7 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Haidar Ali </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$58.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/7"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/7"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('7');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									6 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Haidar Ali </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$58.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/6"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/6"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('6');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									5 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Haidar Ali </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$195.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/5"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/5"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('5');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									4 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-15 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-danger btn-sm">New</button>
							</td>
							<td align="center" class="section">
								<h6>
									$195.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/4"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/4"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('4');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
						<tr class="table_hover" bgcolor="#f5f5f5">
							<td align="center">
								<h6>
									1 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Guest </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-14 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-warning btn-sm">Cancelled</button>
							</td>
							<td align="center" class="section">
								<h6>
									$155.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/1"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a href="http://localhost/cmsnEcommerce/administration/pdfdownload/1"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('1');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
					</tbody>
				</table>
				<!----------end all order --------------->
			</div>
			<!------------------- Cancelled order tab ------------->
			<div id="Cancelled" class="tab-pane fade">
				<h2>Cancelled Order list</h2>
				<table width="100%" cellpadding="2" cellspacing="1" class="table_round">
					<tbody>
						<tr>
							<td height="36" align="center" bgcolor="#e5e5e5" class="table_header"><span
									class="style2">Order Number</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Customer Name
								</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Txnid </span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Order
									Time</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Status</span>
							</td>
							<td align="center" bgcolor="#e5e5e5" class="table_header"><span class="style2">Total
									Price</span></td>
							<td align="center" bgcolor="#e5e5e5" class="table_header">Actions</td>
						</tr>
						<tr class="table_hover" bgcolor="#FFFFFF">
							<td align="center">
								<h6>
									1 </h6>
							</td>
							<td align="center" class="section">
								<h6>
									Haidar Ali </h6>
							</td>
							<td align="left" class="section">
								<h6>
								</h6>
							</td>
							<td align="left" class="section">
								<h6>
									2020-01-14 13:00:00 </h6>
							</td>

							<td align="center" valign="middle" class="section">
								<button type="button" class="btn btn-warning btn-sm">Cancelled</button>
							</td>
							<td align="center" class="section">
								<h6>
									$155.00 </h6>
							</td>
							<td align="left" class="section">
								<a href="http://localhost/cmsnEcommerce/administration/invoice/1"
									class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
								<a download="" href="http://localhost/cmsnEcommerce/administration/pdfdownload/1"
									class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
									data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
								<!-- <a href="administration/view_order/" class="btn btn-success"
											title="View Order Details" style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a> -->
								<a href="javascript:void();" onclick="orderDelete('1');" class="btn btn-danger" title=""
									style="padding:0 5px; font-size:12px;" data-original-title="Delete Order"><i
										class="fa fa-trash"></i></a>
							</td>
						</tr>
					</tbody>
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


<style>
.x_content ul>li>a {
    color: #053361;
}


</style>
