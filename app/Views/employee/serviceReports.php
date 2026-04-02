 <div class="right_col" role="main">
 	<div class="row">
 		<div class="col-md-12 col-sm-12 col-xs-12">
 			<?php if(!empty($getserviceReport)){?>
 			<div class="x_panel">
 				<div class="x_title">
 					<div class="col-md-2">
 						<a href="#" onclick="print()" class="btn btn-primary btn-sm"> <span
 								class="glyphicon glyphicon-print"></span> Print</a>
 					</div>
 					<div class="col-md-2">
 						<h2>Total Service (<?php echo count($getserviceReport);?>)</h2>
 					</div>
 					<div class="col-md-8">
 						<table width="100%" style="margin-top:-4px">
 							<tr>
 								<form action="<?php echo base_url('Employee/serviceReports');?>" method="post"
 									accept-charset="utf-8">
 									<td>
 										<input name="from_date" value="<?php echo $this->input->post('from_date'); ?>"
 											class="form-control date-picker" type="text"
 											placeholder="Search From Date" />
 									</td>
 									<td>
 										<input name="to_date" value="<?php echo $this->input->post('to_date'); ?>"
 											class="form-control date-picker" type="text" placeholder="Search To Date">
 									</td>
 									<td>
 										<input type="submit" class="btn btn-primary" value="Search" />
 									</td>
 								</form>
 							</tr>
 						</table>
 					</div>
 					<div class="clearfix"></div>
 				</div>
 				<div class="x_content">
 					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
 					<div class="container">
 						<table class="table table-striped table_id" style="width:100%">
 							<thead>
 								<tr>
 									<th style="width:5%">SI</th>
 									<th style="width:15%">Title</th>
 									<th style="width:10%">Image</th>
 									<th style="width:55%">Details</th>
 									<th style="width:15%">Date</th>
 								</tr>
 							</thead>
 							<tbody>
 								<?php
								$userid=session()->get('posEmployeeId');
								$i=0;
								foreach($getserviceReport as $value):								 
									$id=$value->id;			
									$title=$value->title; 
									$details=$value->details;
									$image=$value->image;	  
									$i++; 
								?>
 								<tr>
 									<td><?php echo $i;?></td>
 									<td><?php echo $title; ?></td>
 									<td><?php if($image!=""){?>
 										<img src="<?php echo base_url('uploads/images/website/'.$image); ?>"
 											style="width:80px; height:50px" />
 										<?php } ?>
 									</td>
 									<td><?php echo $details; ?></td>
 									<td><?php echo $value->date; ?></td>
 								</tr>
 								<?php endforeach; ?>
 							</tbody>
 						</table>
 					</div>
 				</div>
 			</div>
 			<?php }else{?>
 			<div class="x_panel">
 				<div class="x_title">
 					<div class="col-md-2">
 						<a href="#" onclick="print()" class="btn btn-primary btn-sm"> <span
 								class="glyphicon glyphicon-print"></span> Print</a>
 					</div>
 					<div class="col-md-2">
 						<h2>Total Service (<?php echo count($dailyServicereport);?>)</h2>
 					</div>
 					<div class="col-md-8">
 						<table width="100%" style="margin-top:-4px">
 							<tr>
 								<form action="<?php echo base_url('Employee/serviceReports');?>" method="post"
 									accept-charset="utf-8">
 									<td>
 										<input name="from_date" value="<?php echo $this->input->post('from_date'); ?>"
 											class="form-control date-picker" type="text"
 											placeholder="Search From Date" />
 									</td>
 									<td>
 										<input name="to_date" value="<?php echo $this->input->post('to_date'); ?>"
 											class="form-control date-picker" type="text" placeholder="Search To Date">
 									</td>
 									<td>
 										<input type="submit" class="btn btn-primary" value="Search" />
 									</td>
 								</form>
 							</tr>
 						</table>
 					</div>
 					<div class="clearfix"></div>
 				</div>
 				<div class="x_content">
 					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
 					<div class="container">
 						<table class="table table-striped table_id" style="width:100%">
 							<thead>
 								<tr>
 									<th style="width:5%">SI</th>
 									<th style="width:15%">Title</th>
 									<th style="width:10%">Image</th>
 									<th style="width:55%">Details</th>
 									<th style="width:15%">Date</th>
 								</tr>
 							</thead>
 							<tbody>
 								<?php
								$userid=session()->get('posEmployeeId');
								$i=0;
								foreach($dailyServicereport as $value):								 
									$id=$value->id;			
									$title=$value->title; 
									$details=$value->details;
									$image=$value->image;	  
									$i++; 
								?>
 								<tr>
 									<td><?php echo $i;?></td>
 									<td><?php echo $title; ?></td>
 									<td><?php if($image!=""){?>
 										<img src="<?php echo base_url('uploads/images/website/'.$image); ?>"
 											style="width:80px; height:50px" />
 										<?php } ?>
 									</td>
 									<td><?php echo $details; ?></td>
 									<td><?php echo $value->date; ?></td>
 								</tr>
 								<?php endforeach; ?>
 							</tbody>
 						</table>
 					</div>
 				</div>
 			</div>
 			<?php }?>
 		</div>
 	</div>
 </div>


 <script type="text/javascript">
 	$(document).ready(function () {
 		$('.date-picker').daterangepicker({
 			singleDatePicker: true,
 			calender_style: "picker_4"
 			format: 'YYYY-MM-DD'
 		}, function (start, end, label) {
 			console.log(start.toISOString(), end.toISOString(), label);
 		});
 	});

 	$(document).ready(function () {
 		$('.table_id').DataTable({
 			"pageLength": 25
 		});
 	});
 </script>

 <style>
 	.x_title span {
 		color: #ffffff;
 	}

 	@media print {
 		.printleft {
 			display: none;
 		}

 		.nav_menu {
 			display: none;
 		}

 		.x_title {
 			display: none;
 		}

 		.dataTables_length {
 			display: none;
 		}

 		.dataTables_length {
 			display: none;
 		}

 		.dataTables_filter {
 			display: none;
 		}

 		.dataTables_info {
 			display: none;
 		}

 		#DataTables_Table_0_paginate {
 			display: none;
 		}

 		table.dataTable thead .sorting_asc:after {

 			display: none;
 		}

 		table.dataTable thead .sorting:after {
 			content: "\f0dc";
 			float: right;
 			font-family: fontawesome;
 			color: rgba(50, 50, 50, 0.5);
 			display: none;
 		}
 	}

 	.btn-primary {
 		background-color: #3D9EA0 !important;
 		border: #3D9EA0 !important;
 	}
 </style>
 <script type="text/javascript">
 	print() {
 		window.print();
 	}
 </script>
