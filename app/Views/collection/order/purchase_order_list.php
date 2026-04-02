<script type="text/JavaScript">
	function orderDelete(pid)
	{
		var b = window.confirm('Are you sure, you want to Delete This ?');
		if(b==true){
			$.ajax({
				type: "post",
				url: '<?php
$db = \Config\Database::connect(); echo base_url()?>OrderController/ordercanel/',
				data: "cancelid="+pid,
				success: function() 
				{
					alert("Successfully Order Cancel");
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
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12"><br/>
		
				<div class="x_panel">
					<a href="<?php echo base_url('OrderController/addpurchaseOrder'); ?>" class="btn btn-success pull-right"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Add Order</a>
					<div class="x_content">
				 
						<!------------------------ start tab ---------------->
						<ul class="nav nav-tabs">
							<li class="active">
								<a data-toggle="tab" href="#receivedProduct">Received Product
								(<?php if($receiveorderlist){ echo count($receiveorderlist); }else{ echo 0;}?>)
								</a>
							</li>
							<li>
								<a data-toggle="tab" href="#ReceivePending">Receive Pending
									(<?php if($getPurchasePendingInvoice){ echo count($getPurchasePendingInvoice); }else{ echo 0;}?>)
								</a>
							</li>
							
							<li><a data-toggle="tab" href="#OrderCancelled">Order Cancel
								(<?php if($cancelorderlist){ echo count($cancelorderlist); }else{ echo 0;}?>)
							 </a>
							</li>
							
						</ul>

						<div class="tab-content">
						
					
							<!---------------- First row --------------->
							<!--------------- New order tab ------------->
							<div id="receivedProduct" class="tab-pane fade in active">
								<h2>Received Product list</h2>
								<table class="table table-hover">
									<thead>
										<tr>
											<th scope="col">Order Number</th>
											<th scope="col">Supplier</th>
											<th scope="col">Date</th>
											<th scope="col">Status</th>
											<th scope="col">Actions</th>
										</tr>
									</thead>
									<tbody>
									<?php 
									//  echo "<pre>";
									//  print_r($receiveorderlist);
									foreach($receiveorderlist as $receivevalue){
										// supplier 
										$db->select('username');
										$db->where('user_id',$receivevalue->supplier_id);
										$db->from('supplier');
										$supplier = $db->get()->getResult();
									?>
								 
										<tr>
											<th scope="row"><?php echo $receivevalue->id; ?></th>
											<td><?php foreach($supplier as $value){ echo $value->username;	} ?></td>
											<td><?php echo $receivevalue->date; ?></td>
											<td>
											 	<button type="submit" name="sendstatus" value="Processing" class="btn btn-primary btn-sm"><?php if($receivevalue->status == 1){ echo "Received";} ?></button>
											</td>
											<td>
												<a href="<?php echo base_url('OrderController/purchaseorderdetails/'.$receivevalue->id);?>" class="btn btn-success" title="View Order Details"
													style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i>
												</a>
												
												<a href="javascript:void();" onclick="orderDelete('<?php echo $receivevalue->id ?>');" class="btn btn-danger" title="Order Cancel" style="padding:0 5px; font-size:12px;"><i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
									<?php }?>
									</tbody>
								</table>
								<p><?php echo $receivelinks; ?></p>
							</div>
							<!--------------- Processing order tab ------------->
							<div id="ReceivePending" class="tab-pane fade">
								<h2>Receive Pending Order list</h2>
								<!------------------- end of Second culumn ---------------------->
								<table class="table table-hover">
									<thead>
										<tr>
											<th scope="col">Order Number</th>
											<th scope="col">Supplier</th>
											<!-- <th scope="col">Price</th> -->
											<th scope="col">Date</th>
											<th scope="col">Status</th>
											<th scope="col">Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach($getPurchasePendingInvoice as $value){
											 
											$purchase_id= $value->id;
											$supplier_id= $value->supplier_id;
											$amount= $value->amount;
											$status= $value->status;
											$date= $value->date;
											
											$db->select('username');
											$db->where('user_id',$supplier_id);
											$db->from('supplier');
											$query = $db->get()->getResult();
										?>
										<tr>
											<th scope="row"><?php echo $value->id ?></th>
											<td>
												<?php foreach($query as $value){ echo $value->username;	} ?>
											</td>
										 
											<td><?php echo $date;?></td>
											<td>
												<button type="submit" name="sendstatus" style="background: #FFC107; border: #FFC107;color: white;" value="Processing" class="btn btn-sm"><?php if($status ==0 ){echo "Pending";}?></button>
											</td>
											<td>
												<a href="<?php echo base_url('OrderController/purchaseorderdetails/'.$purchase_id);?>" class="btn btn-success" title="View Order Details"
													style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i>
												</a>
												<a  data-toggle="modal" data-target="#orderCancel_<?php echo $purchase_id ?>" class="btn btn-danger" title="Order Cancel" style="padding:0 5px; font-size:12px;"><i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
										<!-- orderCancel modal -->
										<div id="orderCancel_<?php echo $purchase_id ?>" class="modal fade" role="dialog">
											<div class="modal-dialog" style="width: 35%;text-align: center;font-size: 24px;">
												<!-- Modal content-->
												<div class="modal-content">
													<div class="modal-body">
														<div class="col-md-12"><p>Are You Want to Order Cancel ?</p></div>
														<div class="col-md-6"><button type="button" data-dismiss="modal" class="btn btn-success">No</button></div>
														<div class="col-md-6"><button type="button" class="btn btn-danger" onclick="orderCancel(<?php echo $purchase_id; ?>)">Yes</button></div>
													</div>
													<div class="modal-footer"> </div>
													</div>
												</div>
											</div>
										</div>
										<?php }?>
									</tbody>
								</table>
								<p><?php echo $links; ?></p>
							</div>
							<!------------------- Cancelled order tab ------------->
							<div id="OrderCancelled" class="tab-pane fade">
								<h2>Cancelled Order list</h2>
								<table class="table table-hover">
									<thead>
										<tr>
											<th scope="col">Order Number</th>
											<th scope="col">Supplier</th>
											<th scope="col">Date</th>
											<th scope="col">Status</th>
											<th scope="col">Actions</th>
										</tr>
									</thead>
									<tbody>
									 <?php 
									   foreach($cancelorderlist as $cancelvalue){
										$db->select('username');
										$db->where('user_id',$cancelvalue->supplier_id);
										$db->from('supplier');
										$query = $db->get()->getResult();
									 ?>

										<tr>
											<th scope="row"><?php echo $cancelvalue->id;?></th>
											<td><?php foreach($query as $value){ echo $value->username;	} ?></td>
										 
											<td><?php echo $cancelvalue->date;?></td>
											<td> <button type="submit" name="sendstatus" value="Processing" class="btn btn-danger btn-sm"><?php if( $cancelvalue->status==2){echo "Cancel";}?></button>
											</td>
											<td>
												<a href="<?php echo base_url('OrderController/purchaseorderdetails/'.$cancelvalue->id);?>"
													class="btn btn-success" title="View Order Details"
													style="padding:0 5px; font-size:12px;"><i class="fa fa-eye"></i></a>
												<a  class="btn btn-danger"	title="Order Delete" style="padding:0 5px; font-size:12px;"><i class="fa fa-trash"></i></a>
											</td>
										</tr>
									   <?php } ?>
									</tbody>
									</table>
									<p><?php echo $cancellinks; ?></p>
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
		function orderCancel(id){
			$.ajax({
				type: "post",
				url: '<?php echo base_url()?>OrderController/ordercanel/',
				data: "cancelid="+id,
				success: function() 
				{
					window.location.reload(true);	
				}
			});
		}

	</script>
