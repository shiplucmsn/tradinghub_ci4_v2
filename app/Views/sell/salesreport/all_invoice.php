<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
			   data: "deleteId="+pid,
			   success: function() {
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
</script>
<br/>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="col-md-10">
			<?php echo session()->getFlashdata('successMsg');?>
		</div>
			<div class="x_panel">
				<div class="x_title">
					<h2 class="col-sm-12 col-md-4 col-lg-4">
					<form action="<?php echo base_url('Posmanager/'); ?>allInvoice" method="get" accept-charset="utf-8">
						<input type="text" name="invoice_id" class="form-control" style="width:70%; float:left"
							placeholder="Invoice Number" value="<?php echo $this->input->get('invoice_id'); ?>" />
						<input type="submit" value="Search" class="btn btn-info" />
						<?php echo form_close();?>
					</h2>
					<h2 class="col-sm-12 col-md-4 col-lg-4">
					<form action="<?php echo base_url('Posmanager/'); ?>allInvoice" method="get" accept-charset="utf-8">
						<input type="text" name="customer_id" class="form-control" style="width:70%; float:left"
							placeholder="Customer ID" value="<?php echo $this->input->get('customer_id'); ?>" />
						<input type="submit" value="Search" class="btn btn-info" />
						<?php echo form_close();?>
					</h2>
					<h2 class="col-sm-12 col-md-4 col-lg-4">
					<form action="<?php echo base_url('Posmanager/'); ?>allInvoice" method="get" accept-charset="utf-8">
						<input type="text" name="customer_name" class="form-control" style="width:70%; float:left"
							placeholder="Customer Nmae" value="<?php echo $this->input->get('customer_name'); ?>" />
						<input type="submit" value="Search" class="btn btn-info" />
						<?php echo form_close();?>
					</h2>
				
					<div class="clearfix"></div>

				</div>
				<div class="x_content">
				<!------------------------ invoice dashboard ------------------>					
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
					<div class="panel panel-default">
						<div class="panel-heading">
							<div class="row" style="color:#766aed;">
								<div class="col-xs-3">
								<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
								</div>
								<div class="col-xs-9 text-right">
									<div class="huge"><?php echo round(($totalpaiddue)? $totalpaiddue->totalpay: '',2);	?></div>								
								</div>
								<div style="clear:both"></div>
								<h5 class="hugefontsize text-center">Total Paid</h5>
							</div>
						</div>
						
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
					<div class="panel panel-default">
						<div class="panel-heading">
							<div class="row" style="color:#09b549;">
								<div class="col-xs-3">
								<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
								</div>
								<div class="col-xs-9 text-right">
									<div class="huge">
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
										</div>								
								</div>
								<div style="clear:both"></div>
								<h5 class="hugefontsize text-center">Total Outstanding</h5>
							</div>
						</div>
						
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
					<div class="panel panel-default">
						<div class="panel-heading">
							<div class="row" style="color:#fb9d3b;">
								<div class="col-xs-3">
								<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
								</div>
								<div class="col-xs-9 text-right">
								<div class="huge">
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
									</div>								
								</div>
								<div style="clear:both"></div>
								<h5 class="hugefontsize text-center">Total Over Due</h5>
							</div>
						</div>
						
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
					<div class="panel panel-default">
						<div class="panel-heading">
							<div class="row" style="color:#11b8c1;">
								<div class="col-xs-3">
								<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
								</div>
								<div class="col-xs-9 text-right">
									<div class="huge">125</div>								
								</div>
								<div style="clear:both"></div>
								<h5 class="hugefontsize text-center">Total Invoice</h5>
							</div>
						</div>
						
					</div>
				</div>				
			
				<div class="container">
					<table class="table table-striped" width="100%">
						<thead>
							<tr>
								<th>SL</th>
								<th>In.No</th>
								<th>Client</th>
								<th>Total</th>										 
								<th class="text-danger">Due</th>										 
								<th>Invoice Date</th>
								<th>Actions</th>	
							</tr>
						</thead>
						<tbody>
						<?php 
						$i = 1;
							$totaldue = 0;
							$totalpaid = 0;
							// print "<pre>";
							// print_r($customerwisereport);
							// die;
							foreach($customerwisereport as $value) { 
								// echo "<pre>";
								// print_r($value);
								if($value->due_amount){
									$totaldue +=  $value->due_amount;  
								}else{
									$totaldue +=  0;  
								}
								$totalpaid +=  $value->paytotal;  
							
								?>
							<tr class="<?php echo ($value->Installment == 1) ? 'danger': ''; ?>">						
								<td><?php echo $i++; ?></td>
								<td><?php echo $value->id; ?></td>
								<td> <?php echo ($value->customername)?$value->customername: 'Guest';?></td>
								<td><?php echo $value->paytotal;?></td>				
								<td class="text-danger"> <?php echo $value->due_amount;?></td>
								<td> <?php echo $value->date;?></td>
								<td>	
														
									<a class="btn-info btn-xs" href="<?php echo base_url('Posmanager/invoicedetails/'.$value->id); ?>/<?php echo $value->customer_id; ?>"> View Invoice</a>
									<?php if($value->Installment){ ?>
									<a href="Javascript:" class="notification">
										<span class="badge">Installment</span>
									</a>
									<?php } ?>
									<a href="javascript:void();" class="btn btn-danger btn-xs" onclick="actionUpdate(<?php echo $value->id; ?>,'sell','id',0);"> Remove</a>                                       
								</td>

								
							</tr>
							<?php } ?>
							<tr>						
								<td colspan="3" class="text-center">Total</td>
								<td colspan="1"> <?php echo $totalpaid; ?></td>								
								<td colspan="3" class="text-danger"> <?php echo $totaldue; ?></td>
							</tr>
						</tbody>
					</table>
					<p><?php echo $links; ?></p>
					<script type="text/JavaScript">
						function actionUpdate(pid,tablename,colid,status){                 
								var b = window.confirm('Are you sure, you want to Delete This ?');
						
							if(b==true){
								$.ajax({
									type: "GET",
									url: "<?php echo base_url('CustomerController/deleteData/'); ?>"+tablename+'/'+colid+'/'+status,
									data: "deleteId="+pid,
									success: function() {
										alert("Successfully");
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
				</div>
			</div>
		</div>
	</div>
	</div>

<style>
.panel-default>.panel-heading {
	background: radial-gradient( circle 328px at 2.9% 15%, rgb(191, 224, 251) 0%, rgb(232, 233, 251) 25.8%, rgb(252, 239, 250) 50.8%, rgb(234, 251, 251) 77.6%, rgb(240, 251, 244) 100.7% );
}
.notification .badge {
	border-radius: 45%;
	background: #d80a0a;
	color: white;
	font-weight:700;
	}
</style>
