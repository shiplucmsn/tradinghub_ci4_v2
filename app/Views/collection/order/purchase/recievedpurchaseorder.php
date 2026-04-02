 <div class="col-md-12" style="padding: 0;">
 	<div class="col-md-7" style="padding-left: 0;">
 		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;margin: 5px 0px;background: white;">
 			<div class="purchaseheader" style="height: 100px;">
 				<div class="col-md-3 catborder">
 					<div class="catname">Processing PO</div>
 					<div class="catqunt"><?php
$db = \Config\Database::connect();  if($ProcessingPurchaseorderCount){ echo $ProcessingPurchaseorderCount;}else{ echo '0';} ?></div>
 				</div>
 				<div class="col-md-3 catborder">
 					<div class="catname">Delivered PO</div>
 					<div class="catqunt"><?php  if($DeliveredPurchaseorderCount){ echo $DeliveredPurchaseorderCount;}else{ echo '0';} ?></div>
 				</div>
 				<div class="col-md-3 catborder">
 					<div class="catname">Received PO</div>
 					<div class="catqunt"><?php  if($recievepurchasecount){ echo $recievepurchasecount;}else{ echo '0';} ?></div>
 				</div>

 			</div>
 		</div>
 		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;margin: 5px 0px;background: white;">
 			<table class="table table-striped">
 				<thead>
 					<tr style="background-color: #23ab2d;color: white;">
 						<th>PO</th>
 						<th>Supplier</th>
 						<th>Created By</th>
 						<th>Date</th>
 						<th>Status</th>
 						<th>Action</th>
 					</tr>
 				</thead>
 				<tbody>
					 <?php
						if($DeliveredPurchaseorder){
						foreach($DeliveredPurchaseorder as $value){
							// echo "<pre>";
							// print_r($value);
							$purchaseorderid=$value->id;
							$supplier_id=$value->supplier_id;
							$query = $db->query("select inv_id,SUM(send_qty) AS Tsendqty,  SUM(send_qty * pro_unit_price) as sumprice from purchase_invoice_details where inv_id = {$purchaseorderid}");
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
 						<td><?php echo $purchaseorderid; ?></td>
 						<td><?php echo $suppliername; ?></td>
 						<td><?php echo $value->username; ?></td>
 						<td><?php echo $value->delivery_date; ?></td>
 						<td>Delivered</td>
 						<td>
							 <div class="col-md-12" style="padding:0">
								<form method="post" action="<?php echo base_url('OrderController/receivepurchaseordernow/').$purchaseorderid; ?>">
									<button type="submit" name="Received" class="btn btn-success btn-sm"> Receive Now</button>
								</form>
							</div>
						 </td>
 					</tr>
					 <?php }}?>
				 
 					 
 				</tbody>
 			</table>
 		</div>
 	</div>
 	<div class="col-md-5">
	
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;margin: 5px 0px;background: white;height: 100px;">
		 <br><br>
 	    	 <div class="col-lg-8">
			   <input type="text" class="form-control" placeholder="Search">
			  </div>
 	    	 <div class="col-lg-4">
			   <button type="submit" class="btn btn-success">Submit</button>
			  </div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;margin: 5px 0px;background: white;">
 			<table class="table table-striped">
 				<thead>
 					<tr style="background-color: #23ab2d;color: white;">
 						<th>PO</th>
 						<th>Supplier</th>
 						<th>Received By</th>
 						<th>Date</th>
 						 
 					</tr>
 				</thead>
 				<tbody>
				   <?php 
				 	if($recievepurchasedata){
					 foreach($recievepurchasedata as $value){
							//  echo "<pre>";
							//  print_r($value);	
							$datatime=$value->date;
							
							// $purchase_id=$value->purchase_id;
							$dt = new DateTime($datatime);
							$date = $dt->format("Y-m-d"); 
							$supplierquery = $db->query("select contact_Name from supplier where id = {$value->supplier_id}");
							$results = $supplierquery->getFirstRow();
							if($results){
								$suppliername=$results->contact_Name;
							}else{
								$suppliername="Guest";
							}
			
				   ?>
 					<tr>
 						<td><?php echo $value->purchase_id; ?></td>
 						<td><?php echo $suppliername; ?></td>
 						<td><?php echo $value->username; ?></td>
 						<td><?php echo $date; ?></td>
 					</tr>
					 <?php 
					 	} } 
					 ?>
				 
 					 
 				</tbody>
 			</table>
 		</div>
		
 	</div>


 	<style>
 		.catborder {
 			border-right: 1px solid #1b191926;
 			border-bottom: 1px solid #1b191926;
 		}

 		.catname {
 			font-size: 16px;
 			padding: 5px;
 			text-align: center;
 		}

 		.catqunt {
 			text-align: center;
 			padding: 15px;
 			font-size: 20px;
 			font-weight: 600;
 			color: #00bcd4;
 		}
		 table>tbody>tr>td,
		.table>tbody>tr>th,
		.table>tfoot>tr>td,
		.table>tfoot>tr>th,
		.table>thead>tr>td,
		.table>thead>tr>th {
			padding: 10px 5px !important;

		}

 	</style>
 </div>
