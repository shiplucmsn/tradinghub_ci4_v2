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

<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="col-md-10">
				<?php echo session()->getFlashdata('successMsg');?>
			</div>
				<div class="x_panel">
					<div class="x_title">
						<h2 class="col-sm-12 col-md-4 col-lg-4">
						<form action="<?php echo base_url('posmanager/'); ?>invoicereport" method="get" accept-charset="utf-8">
							<input type="text" name="invoice_id" class="form-control" style="width:70%; float:left"
								placeholder="Invoice Number"  value="<?php echo $this->input->get('invoice_id'); ?>"/>
							<input type="submit" value="Search" class="btn btn-info" />
							<?php echo form_close();?>
						</h2>
						<h2 class="col-sm-12 col-md-4 col-lg-4">
						<form action="<?php echo base_url('posmanager/'); ?>invoicereport" method="get" accept-charset="utf-8">
							<input type="text" name="customer_id" class="form-control" style="width:70%; float:left"
								placeholder="Customer ID" value="<?php echo $this->input->get('customer_id'); ?>" />
							<input type="submit" value="Search" class="btn btn-info" />
							<?php echo form_close();?>
						</h2>
						<h2 class="col-sm-12 col-md-4 col-lg-4">
						<form action="<?php echo base_url('posmanager/'); ?>invoicereport" method="get" accept-charset="utf-8">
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
										<div class="huge"><?php echo $totalcustomer; ?></div>								
									</div>
									<div style="clear:both"></div>
									<h5 class="hugefontsize text-center">Total Clients</h5>
								</div>
							</div>
							
						</div>
					</div>
					<?php 
					// print "<pre>";
					// print_r($monthlywisegraph);
					?>
					<!------------------------ End invoice dashboard ------------------>
				<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
				<script>
					google.charts.on('current', {'packages':['bar']});
					google.charts.setOnLoadCallback(drawChart);

					function drawChart() {
						var data = google.visualization.arrayToDataTable([
						['Month', 'Total Paid', 'Total Due'],
						<?php foreach($monthlywisegraph as $key=>$value){ ?>
						["<?php echo $value->monthname; ?>", <?php echo ($value->totalpaid)?$value->totalpaid: 0; ?>, <?php echo ($value->totaldue)?$value->totaldue: 0; ?>],
						<?php } ?>
					
						]);

						var options = {
						bars: 'vertical',
						vAxis: {format: 'decimal'},
						//height: 200,
						colors: ['#1b9e77', '#d95f02', '#7570b3']
						};

						var chart = new google.charts.Bar(document.getElementById('chart_div'));

						chart.draw(data, google.charts.Bar.convertOptions(options));

						var btns = document.getElementById('btn-group');

						btns.onclick = function (e) {

						if (e.target.tagName === 'BUTTON') {
							options.vAxis.format = e.target.id === 'none' ? '' : e.target.id;
							chart.draw(data, google.charts.Bar.convertOptions(options));
						}
						}
					}
				</script>
				<div class="col-md-8">
      	 			<div id="chart_div"></div>				
				</div>
				<div class="col-md-4">
				<script type="text/javascript">
					      google.charts.on('current', {'packages':['corechart']});
							google.charts.setOnLoadCallback(drawChart);

							function drawChart() {

								var data = google.visualization.arrayToDataTable([
								['Effort', 'Amount given'],
								['Total Paid',     <?php echo ($totalpaiddue)? $totalpaiddue->totalpay: '';	?>],
								['Total Due',     <?php echo ($totalpaiddue)? $totalpaiddue->totalduevalue: '';	?>],
								]);

								var options = {
								pieHole: 0.5,
								pieSliceTextStyle: {
									color: 'black',
								},
								legend: 'none'
								};

								var chart = new google.visualization.PieChart(document.getElementById('donut_single'));
								chart.draw(data, options);
							}
					</script>	
					 <div id="donut_single" style="width: 100%;"></div>
					</div>
						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>SL</th>
										<th>In.No</th>
										<th>Client</th>
										<th>Date</th>
										<th>Total</th>										 
										<th>Blance due</th>										 
										<!-- <th>Due date</th>										  -->
										<th>Status</th>	
									</tr>
								</thead>
								<tbody>
								<?php 
								$uri = $this->uri->segment(3);
								$i = 1;
									$totaldue = 0;
									$totalpaid = 0;
									foreach($customerwisereport as $value) { 
									
										$totaldue +=  $value->due_amount;  
										$totalpaid +=  $value->paytotal;  
								
										?>
									<tr class="<?php echo ($value->Installment == 1) ? 'danger': ''; ?>">						
										<td><?php echo $i+$uri; ?></td>
										<td><?php echo $value->id; ?></td>
										<td> <?php echo ($value->customername)?$value->customername: 'Guest'; ?></td>
										<td> <?php echo $value->date; ?></td>
										<td><?php echo round($value->paytotal, 2 ); ?></td>				
										<td class="text-danger"> <?php echo round($value->due_amount, 2); ?></td>
										<!-- <td> <?php //echo $value->date;?></td> -->
										<td style="padding: 8px 16px;">
											<a class="btn btn-warning btn-xs"> Panding</a> 
											<a class="btn btn-info btn-xs" href="<?php echo base_url('posmanager/customerwisereport/0/0/'.$value->customer_id); ?>/<?php echo $value->id; ?>">Payment</a>
											<?php if($value->Installment != 1){ ?>
											<a class="btn btn-primary btn-xs" href="<?php echo base_url('posmanager/customerwisereportGroup/'.$value->customer_id); ?>">Bulk Payment</a>
											<?php } ?>
											<?php if($value->Installment){ ?>
											<a href="Javascript:" class="notification">
												<span class="badge">Installment</span>
											</a>
											<?php } ?>
											<a class="btn btn-success btn-xs" href="<?php echo base_url('posmanager/invoicedetails/'.$value->id); ?>/<?php echo $value->customer_id; ?>">Invoice</a>
											<a href="javascript:void();" class="btn btn-danger btn-xs" onclick="actionUpdate(<?php echo $value->id; ?>,'sell','id',0);"> Remove</a> 
										</td>
										
									</tr>
									<?php 
									$i++;
								} ?>
									<tr>						
										<td colspan="4" class="text-center text-danger">Total</td>
										<td colspan="1" class="text-danger"> <?php echo round($totalpaid, 2); ?></td>
										<td colspan="3" class="text-danger"> <?php echo round($totaldue, 2); ?></td>
									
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
	.huge {
		font-size: 25px;
	}
	</style>
