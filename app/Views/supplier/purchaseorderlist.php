<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
			<?php
$db = \Config\Database::connect(); 
			$from_date=$this->input->get('from_date');
			$to_date=$this->input->get('to_date');
			$keyword=$this->input->get('keyword');
			?>
				<h2 style="float:left; width:20%;">Total Order
					(<?php if($AllPurchaseorderCount) {echo $AllPurchaseorderCount;} ?>)</h2>
				<h2 style="float:left; width:80%;">
					<table width="100%" border="0" cellspacing="5" cellpadding="0" align="center">
						<tbody>
							<tr>
								<form  action="<?php echo base_url('Supplier/purchaseorderlist');?>" method="get" accept-charset="utf-8">
									<td width="17%">
										<input name="from_date" autocomplete="off" value="<?php if($from_date){echo $from_date;} ?>" class="form-control date-picker" required type="text" id="from_date" placeholder="From Date :"></td>
									<td width="17%">
										<input name="to_date" autocomplete="off" value="<?php if($to_date){echo $to_date;} ?>" class="form-control date-picker" required type="text" id="to_date" placeholder="To Date:"></td>
									<td width="18%">
										<input type="submit" class="btn btn-success" style="margin-top:3px;">
									</td>

								</form>
								<form  action="<?php echo base_url('Supplier/purchaseorderlist');?>" method="get" accept-charset="utf-8">
									<td width="36%">
										<input class="form-control" name="keyword" value="<?php if($keyword){echo $keyword;} ?>"  placeholder="Search With Order Number"
											type="number">
									</td>
									<td width="12%" align="right">
										<input type="submit" class="btn btn-info" style="margin-top:3px;"></td>
								</form>
							</tr>
						</tbody>
					</table>
				</h2>
				<div class="clearfix"></div>
			</div> 

			<div class="x_content">
				<!------------------------ start tab ---------------->
				<ul class="nav nav-tabs">
					<li class="active"><a data-toggle="tab" href="#New" aria-expanded="true">New
							Order(<?php if($purchaseorderinfonewcount) { echo $purchaseorderinfonewcount;}else{echo "0"; } ?>)</a>
					</li>
					<li><a data-toggle="tab" href="#Processing">Processing Order
							((<?php if($ProcessingPurchaseorderCount) { echo $ProcessingPurchaseorderCount;}else{echo "0";}  ?>)</a>
					</li>
					<!-- <li class=""><a data-toggle="tab" href="#Shipping" aria-expanded="false">Shipping Order (1)</a></li> -->
					<li class=""><a data-toggle="tab" href="#Delivered" aria-expanded="false">Delivered Order
							(<?php if($DeliveredPurchaseorderCount) {echo $DeliveredPurchaseorderCount;}else{echo "0";} ?>)</a>
					</li>
					<li><a data-toggle="tab" href="#allorder">All Order
							(<?php if($AllPurchaseorderCount) {echo $AllPurchaseorderCount;}else{echo "0";} ?>)</a></li>
					<li><a data-toggle="tab" href="#Cancelled">Cancelled Order
							(<?php if($CancelPurchaseorderCount) {echo $CancelPurchaseorderCount;}else{echo "0";} ?>)</a>
					</li>
					<li><a data-toggle="tab" href="#backorder">Back Order 	(<?php if($backpurchaseordercount) {echo $backpurchaseordercount;}else{echo "0";} ?>)</a>
					</li>
				</ul>
				<div class="tab-content">
					<!---------------- First row --------------->
					<!--------------- New order tab ------------->
					<div id="New" class="tab-pane fade active in">
						<h2>New Order list</h2>
						<table  class="table" style="width:100%"  id="newprocess">
							<thead>
								<tr>
									<td><span>Order Number</span></td>
									<td><span>Company</span></td>
									<td><span>Supplier</span></td> 
									<td><span>Order Date</span></td>
									<td><span>Status</span></td>
									<td><span>Order QTY</span></td>
									<td><span>GST</span></td>
									<td><span>Sub Total</span></td>
									<td><span>Total</span></td>
									<td>Actions</td>
								</tr>
							</thead>
							<tbody>
							<?php
                                 if($NewPurchaseorderinf){
                                    foreach($NewPurchaseorderinf as $newpurchase){
									
										$subTotal=$newpurchase->subTotal;
										$purchasegst=$newpurchase->purchasegstvalue;
										$grandtotal=$newpurchase->grandtotal;

                                        $purchaseorderid=$newpurchase->id;
										$supplier_id=$newpurchase->supplier_id;
										
                                        $query = $db->query("select inv_id, SUM(order_qty) as Torderqty,  SUM(order_qty * pro_unit_price) as sumprice from purchase_invoice_details where inv_id = {$purchaseorderid}");
										$result = $query->getResult();
										if($result){ foreach($result as $ppvalue){ 

											// $vat = $newpurchase->gstorvatvalue;
											// $subtotal= $ppvalue->sumprice; 
											// $vatpercent=(float)($subtotal*$vat)/100;
											// $grandtotal=$vatpercent+ $subtotal;
										
										}

										$supplierquery = $db->query("select contact_Name from supplier where id = {$supplier_id}");
										$results = $supplierquery->getFirstRow();
										if($results){
											$suppliername=$results->contact_Name;
										}else{
											$suppliername="Guest";
										}
										 
                                }
                                ?>
								<tr>
									<td>
										<h6><?php echo $newpurchase->id;?></h6>
									</td>
									<td>
										<h6><?php echo $newpurchase->customername;?></h6>
									</td>
									<td>
										<h6><?php echo $suppliername;?></h6>
									</td>
									 
									<td>
										<h6><?php echo $newpurchase->date_time;?></h6>
									</td>

									<td>
										<div class="col-md-8" style="padding:0">
											<button type="button" data-toggle="modal" data-target="#processpurchaseorderproduct" onclick="processorderprouductshow(<?php echo $newpurchase->id;?>)" name="sendstatus" value="2" class="btn btn-primary btn-sm">Send to Processing</button>
										</div>
										<div class="col-md-4" style="padding:0">
											<form method="post" action=""> 
												<input type="hidden" name="ordernumber"value="<?php echo $purchaseorderid; ?>">
												<button type="submit" name="sendstatus" value="3"
													class="btn btn-warning btn-sm"> Cancelled</button>
											</form>
										</div>
									</td>
									<td class="text-center">
										<?php echo $ppvalue->Torderqty;?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $purchasegst; ?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $subTotal;?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $grandtotal; ?>
									</td>
									<td>
										<a href="<?php echo base_url('Supplier/purchaseorderinvoice/').$newpurchase->id;?>"
											class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Order Details"><i class="fa fa-eye"></i></a>

										<a  download  href="<?php echo base_url('Supplier/purchaseorderpdfdownload/').$newpurchase->id; ?>"
											class="btn btn-warning"  style="padding:0 5px; font-size:12px;"	data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>
										<a href="javascript:void();" onclick="purchaseorderDelete('<?php echo $newpurchase->id; ?>');"
											class="btn btn-danger" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
								<?php }}?>
								
							</tbody>
						</table>
						<!------------------- end of first culumn ---------------------->
					</div>
					<!--------------- Processing order tab ------------->
					<div id="Processing" class="tab-pane fade">
						<h2>Processing Order list</h2>
						<!------------------- end of Second culumn ---------------------->
						<table class="table"  style="width:100%"  id="process">
							<thead>
								<tr >
									<td><span>Order Number</span></td>
									<td><span>Company </span></td>
									<td><span>Supplier</span></td> 
									<td><span>Order Date</span></td>
									<td><span>Status</span></td>
									<td><span>Send QTY</span></td>
									<td><span>GST</span></td>
									<td><span>Sub Total</span></td>
									<td><span>Total</span></td>
									<td>Actions</td>
								</tr>
							</thead>
							<tbody>
								<?php
                                 if($ProcessingPurchaseorder){
									//  echo "<pre>";
									//  print_r($ProcessingPurchaseorder->getResult() );
                                    foreach($ProcessingPurchaseorder as $value){
                                        $purchaseorderid=$value->id;
										$supplier_id=$value->supplier_id;
										
										$subTotal=$value->subTotal;
										$purchasegst=$value->purchasegstvalue;
										$grandtotal=$value->grandtotal;

                                        $query = $db->query("select inv_id,SUM(send_qty) AS TsendQTY,  SUM(send_qty * pro_unit_price)  as sumprice from purchase_invoice_details where inv_id = {$purchaseorderid}");
                                        $result = $query->getResult();
										if($result){ foreach($result as $ppvalue){ 
											
											// $ppvalue->sumprice; 
											// $vat = $value->gstorvatvalue;
											// $subtotal= $ppvalue->sumprice; 
											// $vatpercent=(float)($subtotal*$vat)/100;
											// $grandtotal=$vatpercent+ $subtotal;
										
										}
										//supplier
										$supplierquery = $db->query("select contact_Name from supplier where id = {$supplier_id}");
										$results = $supplierquery->getFirstRow();
										if($results){
											$suppliername=$results->contact_Name;
										}else{
											$suppliername="Guest";
										}
                                    }
                                ?>
								<tr>
									<td>
										<h6><?php echo $value->id;?></h6>
									</td>
									<td>
										<h6><?php echo $value->customername;?></h6>
									</td>
									<td>
										<h6><?php echo $suppliername;?></h6>
									</td>
									<td>
										<h6><?php echo $value->procession_date;?></h6>
									</td>

									<td>
										<form method="post" action=""> 
											<input type="hidden" name="ordernumber" value="<?php echo $purchaseorderid; ?>">
											<button type="submit" name="sendstatus" value="4" class="btn btn-primary btn-sm">Send to Delivered</button>
										</form>
									</td>
									<td  class="text-center" >
										<?php echo $ppvalue->TsendQTY?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $purchasegst;?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $subTotal;?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $grandtotal;?>
									</td>
									<td>
										<a href="<?php echo base_url('Supplier/sendpurchaseinvoice/'.$value->id);?>"
											class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
										<a download href="<?php echo base_url('Supplier/sendpurchaseorderpdfdownload/').$value->id?>"
											class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>

										<a href="javascript:void();" onclick="purchaseorderDelete('<?php echo $value->id; ?>');"
											class="btn btn-danger" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
								<?php }}?>
							</tbody>
						</table>
						 
					</div>
					<!--------------- Delivered order tab ------------->
					<div id="Delivered" class="tab-pane fade">
						<h2>Delivered Order list</h2>
						<table class="table"  style="width:100%" id="deliveredpurchase">
							<thead>
								<tr>
									<td><span>Order Number</span></td>
									<td><span>Company  </span></td>
									<td><span>Supplier</span></td> 
									<td><span>Order Date</span></td>
									<td><span>Status</span></td>
									<td><span>Send QTY</span></td>
									<td><span>GST</span></td>
									<td><span>Sub Total</span></td>
									<td><span>Total</span></td>
									<td>Actions</td>
								</tr>
							</thead>
							<tbody>
								<?php
                                 if($DeliveredPurchaseorder){
                                    foreach($DeliveredPurchaseorder as $value){
										$purchaseorderid=$value->id;
										$supplier_id=$value->supplier_id;

										$purchasegst=$value->purchasegstvalue;
										$subTotal=$value->subTotal;
										$grandtotal=$value->grandtotal;

                                        $query = $db->query("select inv_id,SUM(send_qty) AS Tsendqty,  SUM(send_qty * pro_unit_price) as sumprice from purchase_invoice_details where inv_id = {$purchaseorderid}");
                                        $result = $query->getResult();
										if($result){ foreach($result as $ppvalue){ 
										 
											// $vat = $value->gstorvatvalue;
											// $subtotal= $ppvalue->sumprice; 
											// $vatpercent=(float)($subtotal*$vat)/100;
											// $grandtotal=$vatpercent+ $subtotal;
										
										}
										$supplierquery = $db->query("select contact_Name from supplier where id = {$supplier_id}");
										$results = $supplierquery->getFirstRow();
										if($results){
											$suppliername=$results->contact_Name;
										}else{
											$suppliername="Guest";
										}

                                    }
                                ?>
								<tr>
									<td>
										<h6><?php echo $value->id;?></h6>
									</td>
									<td>
										<h6><?php echo $value->customername;?></h6>
									</td>
									<td>
										<h6><?php echo $suppliername;?></h6>
									</td>
									<td>
										<h6><?php echo $value->delivery_date;?></h6>
									</td>
									<td>
										<button type="button" class="btn btn-primary btn-sm">Delivered</button>
									</td>
									<td  class="text-center" >
										 <?php echo   $ppvalue->Tsendqty;?> 
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $purchasegst;?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $subTotal?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $grandtotal;?>
									</td>
									<td>
										<a href="<?php echo base_url('Supplier/sendpurchaseinvoice/'.$value->id);?>"
											class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
										<a download href="<?php echo base_url('Supplier/sendpurchaseorderpdfdownload/').$value->id?>"
											class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>

										<a href="javascript:void();" onclick="purchaseorderDelete('<?php echo $value->id; ?>');"
											class="btn btn-danger" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
								<?php }}?>

							</tbody>
						</table>
					 
					</div>
					<!--------------- allorder order tab ------------->
					<div id="allorder" class="tab-pane fade">
						<h2>All Order list</h2>
						<table class="table"  style="width:100%" id="allorderpurchase">
							<thead>
								<tr>
									<td><span>Order Number</span></td>
									<td><span>Company</span></td>
									<td><span>Supplier</span></td> 
									<td><span>Order Time</span></td>
									<td><span>Status</span></td>
									<td><span>QTY</span></td>
									<td><span>GST</span></td>
									<td><span>Sub Total</span></td>
									<td><span>Total</span></td>
									<td>Actions</td>
								</tr>
							</thead>
							<tbody> 
								<?php
                                 if($AllPurchaseorder){
                                    foreach($AllPurchaseorder as $value){ 
									 
										$purchaseorderid=$value->id;
										$supplier_id=$value->supplier_id;
										$status=$value->status;
										
										$purchasegst=$value->purchasegstvalue;
										$subTotal=$value->subTotal;
										$grandtotal=$value->grandtotal;

                                        $query = $db->query("select inv_id,SUM(order_qty) AS Torderqty, SUM(send_qty) AS Tsendqty,SUM(order_qty * pro_unit_price) as sumprice,SUM(send_qty * pro_unit_price) as Tsendprice from purchase_invoice_details where inv_id = {$purchaseorderid}");
                                        $resultqury= $query->getResult();
										if($resultqury){ foreach($resultqury as $ppvalue){ 
											
											$ppvalue->sumprice;
											$vat = $value->gstorvatvalue;

											$subtotal= $ppvalue->sumprice; 
											$vatpercent=(float)($subtotal*$vat)/100;
											$grandtotal=$vatpercent+ $subtotal;

											$sendsubtotal= $ppvalue->Tsendprice; 
											$sendvatpercents=(float)($sendsubtotal*$vat)/100;
											$sendgrandtotal=$sendvatpercents+ $sendsubtotal;

										
										
										}
											$supplierquery = $db->query("select contact_Name from supplier where id = {$supplier_id}");
											$results = $supplierquery->getFirstRow();
											if($results){
												$suppliername=$results->contact_Name;
											}else{
												$suppliername="Guest";
											}
											 
										
                                        }
                                    ?>
								<tr class="table_hover">
									<td>
										<h6><?php echo $value->id;?></h6>
									</td>
									<td>
										<h6><?php echo $value->customername;?></h6>
									</td>
									<td>
										<h6><?php echo $suppliername;?></h6>
									</td>
									<td>
										<h6><?php echo $value->date_time;?></h6>
									</td>

									<td>
										<?php 
											if($status == '1'){
												$button =  "danger";
												$buttonname =  "New";
											}else if($status == '2'){
												$button =  "primary";
												$buttonname =  "Processing";
											}else if($status == '3'){
												$button =  "warning";
												$buttonname =  "Cancel";
											 
											}else if($status == '4'){
												$button =  "success";
												$buttonname =  "Delivered";
											} 
											if($status){
											?>
										<button type="button" style="width:70%"
											class="btn btn-<?php echo $button;?> btn-sm"><?php  echo  $buttonname; ?></button>
										<?php } ?>
									</td>
									<td class="text-center"> 
										<?php
										if($status == '1'){
											echo  $ppvalue->Torderqty;
										}else if($status == '2'){
											echo   $ppvalue->Tsendqty;
										}else if($status == '3'){
											echo $ppvalue->Torderqty;
											
										}else if($status == '4'){
											echo $ppvalue->Tsendqty;
										} else{
											echo $ppvalue->Torderqty;
										}
										?> 
									</td>
									
									<td style="padding: 5px 0px;">
										<?php
											if($status == '1'){
												echo  $currency.' '.number_format((float)$vatpercent, 2, '.', '');
											}else if($status == '2'){
												echo  $currency.' '. number_format((float)$sendvatpercents, 2, '.', '');
											}else if($status == '3'){
												echo  $currency.' '. number_format((float)$vatpercent, 2, '.', '');
												
											}else if($status == '4'){
												echo  $currency.' '. number_format((float)$sendvatpercents, 2, '.', '');
											} else{
												echo number_format((float)$vatpercent, 2, '.', '');
											}
										
										?>
									</td>
									<td style="padding: 5px 0px;">
									<?php
										if($status == '1'){
											echo  $currency.' '. number_format((float)$ppvalue->sumprice, 2, '.', '');
										}else if($status == '2'){
											echo  $currency.' '.number_format((float)$ppvalue->Tsendprice, 2, '.', '');
										}else if($status == '3'){
											echo  $currency.' '.number_format((float)$ppvalue->sumprice, 2, '.', '');
											
										}else if($status == '4'){
											echo  $currency.' '. number_format((float)$ppvalue->Tsendprice, 2, '.', '');
										} else{
											echo number_format((float)$ppvalue->sumprice, 2, '.', '');
										}
										?>
									</td>
									<td style="padding: 5px 0px;">
										<?php
											if($status == '1'){
												echo  $currency.' '.number_format((float)$grandtotal, 2, '.', '');
											}else if($status == '2'){
												echo  $currency.' '. number_format((float)$sendgrandtotal, 2, '.', '');
											}else if($status == '3'){
												echo  $currency.' '. number_format((float)$grandtotal, 2, '.', '');
												
											}else if($status == '4'){
												echo  $currency.' '. number_format((float)$sendgrandtotal, 2, '.', '');
											} else{
												echo number_format((float)$grandtotal, 2, '.', '');
											}
										?>
									</td>
									<td>
									   <?php  if($status == '1'){ ?>
									   <a href="<?php echo base_url('Supplier/purchaseorderinvoice/').$value->id;?>" class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Purchase Order Details"><i class="fa fa-eye"></i>

										</a>
										<a download href="<?php echo base_url('Supplier/purchaseorderpdfdownload/').$value->id;?>"class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i>
										</a>
										 <?php } else if ($status == '2'){?>
										 <a href="<?php echo base_url('Supplier/sendpurchaseinvoice/').$value->id;?>" class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Purchase Order Details"><i class="fa fa-eye"></i>
										</a>
										<a download href="<?php echo base_url('Supplier/sendpurchaseorderpdfdownload/').$value->id;?>"class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i>
										</a>
										<?php } else if($status == '3'){?>
										<a href="<?php echo base_url('Supplier/purchaseorderinvoice/').$value->id;?>" class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Purchase Order Details"><i class="fa fa-eye"></i>
										</a>
										<a download href="<?php echo base_url('Supplier/purchaseorderpdfdownload/').$value->id;?>"class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i>
										</a>
										<?php }else if($status == '4'){?>
											<a href="<?php echo base_url('Supplier/sendpurchaseinvoice/').$value->id;?>" class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Purchase Order Details"><i class="fa fa-eye"></i>
										</a>
										<a download href="<?php echo base_url('Supplier/sendpurchaseorderpdfdownload/').$value->id;?>"class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i>
										</a>
										<?php }?>
										<a href="javascript:void();" onclick="purchaseorderDelete('<?php echo $value->id; ?>');" class="btn btn-danger" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Delete Order"><i class="fa fa-trash"></i>
										</a>
									</td>
								</tr>
								<?php }} ?>
							</tbody>
						</table>
					 
						<!----------end all order --------------->
					</div>
					<!--------------- cancel order tab ------------->
					<div id="Cancelled" class="tab-pane fade">
						<h2>Cancel Order list</h2>
						<!------------------- end of Second culumn ---------------------->
						<table class="table"  style="width:100%"  id="cancelpurchase">
							<thead>
								<tr >
									<td><span>Order Number</span></td>
									<td><span>Company </span></td>
									<td><span>Supplier</span></td> 
									<td><span>Order Date</span></td>
									<td><span>Status</span></td>
									<td><span>Order QTY</span></td>
									<td><span>GST</span></td>
									<td><span>Sub Total</span></td>
									<td><span>Total</span></td>
									<td>Actions</td>
								</tr>
							</thead>
							<tbody>
								<?php
                                 if($CancelPurchaseorder){
									//  echo "<pre>";
									//  print_r($CancelPurchaseorder);
                                    foreach($CancelPurchaseorder as $value){
                                        $purchaseorderid=$value->id;
										$supplier_id=$value->supplier_id;
										
										$query = $db->query("select inv_id,SUM(order_qty) as Torderqty,  SUM(order_qty * pro_unit_price) as sumprice from purchase_invoice_details where inv_id = {$purchaseorderid}");
										$result = $query->getResult();
										if($result){ foreach($result as $ppvalue){ 
										$vat = $value->gstorvatvalue;
										$subtotal= $ppvalue->sumprice; 
										$vatpercent=(float)($subtotal*$vat)/100;
										$grandtotal=$vatpercent+ $subtotal;
										
										}
										$supplierquery = $db->query("select contact_Name from supplier where id = {$supplier_id}");
										$results = $supplierquery->getFirstRow();
										if($results){
											$suppliername=$results->contact_Name;
										}else{
											$suppliername="Guest";
										}
                                    }
                                ?>
								<tr>
									<td>
										<h6><?php echo $value->id;?></h6>
									</td>
									<td>
										<h6><?php echo $value->customername;?></h6>
									</td>
									<td>
										<h6><?php echo $suppliername;?></h6>
									</td>
									<td>
										<h6><?php echo $value->canceled_date;?></h6>
									</td>

									<td>
										 
										<button type="submit" name="sendstatus" value="1" class="btn btn-warning btn-sm">Cancelled</button>
									 
									</td>
									<td  class="text-center" >
										<?php echo  $ppvalue->Torderqty; ?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $currency.''.number_format((float)$vatpercent, 2, '.', '');?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $currency.''.number_format((float)$ppvalue->sumprice, 2, '.', '');?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $currency.''. number_format((float)$grandtotal, 2, '.', '');?>
									</td>
									<td>
										<a href="<?php echo base_url('Supplier/purchaseorderinvoice/'.$value->id);?>"
											class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
										<a download href="<?php echo base_url('Supplier/purchaseorderpdfdownload/').$value->id?>"
											class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>

										<a href="javascript:void();" onclick="purchaseorderDelete('<?php echo $value->id; ?>');"
											class="btn btn-danger" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
								<?php }}?>
							</tbody>
						</table>
					</div>
					<!--------------- Processing order tab ------------->
					<div id="backorder" class="tab-pane fade">
						<h2>Back Order list</h2>
						<!------------------- end of Second culumn ---------------------->
						<table class="table"  style="width:100%"  id="backorderpagination">
							<thead>
								<tr >
									<td><span>Order Number</span></td>
									<td><span>Company </span></td>
									<td><span>Supplier</span></td>
									<td><span>Status</span></td>
									<td><span>Order QTY</span></td>
									<td><span>Send QTY</span></td>
									<td><span>Re Send QTY</span></td>
									<td><span>GST</span></td>
									<td><span>Sub Total</span></td>
									<td><span>Total</span></td>
								 
								</tr>
							</thead>
							<tbody>
								<?php
                                 if($backpurchaseorder){ 
                                    foreach($backpurchaseorder as $value){ 
                                      	$purchaseorderid=$value->id;
										$supplier_id=$value->supplier_id;
										$subtotal=$value->subtotal;
										$vat=$value->gstorvatvalue;
										$vatpercent=(float)($subtotal*$vat)/100;
										$total=$vatpercent+$subtotal;

										//supplier
										$supplierquery = $db->query("select contact_Name from supplier where id = {$supplier_id}");
										$results = $supplierquery->getFirstRow();
										if($results){
											$suppliername=$results->contact_Name;
										}else{
											$suppliername="Guest";
										}
                                    
                                ?>
								<tr>
									<td>
										<h6><?php echo $value->inv_id;?></h6>
									</td>
									<td>
										<h6><?php echo $cname;?></h6>
									</td>
									<td>
										<h6><?php echo $suppliername;?></h6>
									</td>
								 
									<td> 
									<div class="col-md-12" style="padding:0">
											<form method="post" action="<?php echo base_url('Supplier/resendorderview/').$value->inv_id;?>">  
												<button type="submit" name="sendstatus" class="btn btn-warning btn-sm"> Resend Order</button>
											</form>
										</div>
									</td>
									<td  class="text-center" >
										<?php echo $value->Torderqty?>
									</td>
									<td  class="text-center" >
										<?php echo $value->Tsend_qty?>
									</td><td  class="text-center" >
										<?php echo $value->Tresendqty?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $currency.''.number_format((float)$vatpercent, 2, '.', ''); ?>
									</td>
									<td style="padding: 5px 0px;">
									<?php echo $currency.''.number_format((float)$subtotal, 2, '.', ''); ?>
									</td>
									<td style="padding: 5px 0px;">
										<?php echo $currency.''.number_format((float)$total, 2, '.', ''); ?>
									</td>
									<!-- <td>
										<a href="<?php echo base_url('OrderController/sendpurchaseinvoice/'.$value->inv_id);?>"
											class="btn btn-success" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="View Order Details"><i class="fa fa-eye"></i></a>
										<a   href="<?php echo base_url('OrderController/sendpurchaseorderpdfdownload/').$value->inv_id?>"
											class="btn btn-warning" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Download PDF"><i class="fa fa-file-pdf-o"></i></a>

										<a href="javascript:void();" onclick="purchaseorderDelete('<?php echo $value->inv_id; ?>');"
											class="btn btn-danger" title="" style="padding:0 5px; font-size:12px;"
											data-original-title="Delete Order"><i class="fa fa-trash"></i></a>
									</td> -->
								</tr>
								<?php }}?>
							</tbody>
						</table>
					</div>
				</div>

				<!-- modal processpurchaseorder -->
				<div id="processpurchaseorderproduct" class="modal fade" role="dialog">
					<div class="modal-dialog" style="width: 60%;">
                        <form action="<?php echo base_url('Supplier/savepurchaseorders');?>" method="post" >
							<!-- Modal content-->
							<div class="modal-content">
								<div class="modal-header" style="padding: 5px 10px;">
									<button type="button" class="close" data-dismiss="modal">&times;</button>
									<h3 class="modal-title text-center"> Send order</h3>
								</div>
								<div class="modal-body" style="padding: 0px 10px;">
									<table width="100%" class="table table-striped table-bordered table-hover">
										<thead>
											<tr style="background-color: #23ab2d;color:white">
												<th>Code</th>
												<th>Item</th>
												<th class="text-center">Order Qty</th>
												<th class="text-center">Send Qty</th>
												<th>Price</th>
											</tr>
										</thead>
										<tbody id="purchaseproductshow">
										
										</tbody>
									</table>
									<input type="submit" class="btn btn-success btn-sm pull-right" value="submit" >
								</div>
								<div class="modal-footer" style="padding: 0;"></div>
							</div>
						</form>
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

					// ********************************************************
					// * process purchase ordeproductrshow  Developer haidar  *
					// ********************************************************
					function processorderprouductshow(id) 
					{
						//  console.log(id);
						var html = '';
						jQuery.ajax({
							type: "POST",
							url: "<?php echo base_url('OrderController/showprocesspurchaseproduct'); ?>/"+id,
							contentType: "application/json; charset=utf-8",
							dataType: "json",
							success: function (response) {
									//console.log(response);
								for (var i = 0; i < response.length; i++) {
									html += '<tr style="cursor:pointer"">\
									<td>' + response[i].pro_code + '</td>\
									<td>' + response[i].product_short_name + '</td>\
									<td  style="width:20%";><input type="text" class="form-control"  name="order_qty[]" readonly value="' + response[i].order_qty +'"  /></td>\
									<td style="width:20%";><input type="text"  class="form-control"  name="send_qty[]" value="' + response[i].send_qty + '" /></td>\
									<td> <?php echo $this->currency; ?> ' + response[i].pro_unit_price + '</td>\
									td><input type="hidden" name="pidID[]" value="' + response[i].id + '" /></td>\
									td><input type="hidden" name="inv_id" value="' + response[i].inv_id + '" /></td>\
									</tr>\
									'
								}
								$("#purchaseproductshow").html(html);
								html = '';
							}	 
						});
					}
					// ********************************************************
					// *              datatable             Developer haidar  *
					// ********************************************************
					 
					$(document).ready(function () {
						$('#newprocess').DataTable({
							responsive: true
						});
						$('#process').DataTable({
							responsive: true
						});
						$('#deliveredpurchase').DataTable({
							responsive: true
						});
						$('#allorderpurchase').DataTable({
							responsive: true
						});
						$('#cancelpurchase').DataTable({
							responsive: true
						});
						$('#backorderpagination').DataTable({
							responsive: true
						});
					});
					// ********************************************************
					// *        purchase delete             Developer haidar  *
					// ********************************************************
					function purchaseorderDelete(id)
						{
							 
							var b = window.confirm('Are you sure, you want to Delete This ?');
							if(b==true){
								$.ajax({
									type: "GET",
									url: '<?php echo base_url()?>Supplier/deletePurchaseOrder/',
									data: "deleteId="+id,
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
						// ********************************************************
						// *       Date time picker             Developer haidar  *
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


				</script>
				<!------------------------ End tab ---------------->
			</div>
		</div>
	</div>
</div>
 
 <style>
	.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
		padding: 5px 5px;
	}
 </style>
