 
 <div class="right_col" role="main">
 	<div class="row">
 		<div class="col-md-12 col-sm-12 col-xs-12">
 			<?php
$db = \Config\Database::connect(); if(!empty($getBusinessReport)){?>
 			<div class="x_panel">
 				<div class="x_title">
 					<div class="col-md-2">
 						<a href="#" onclick="print()" class="btn btn-primary btn-sm"> <span
 								class="glyphicon glyphicon-print"></span> Print</a>
 					</div>
 					<div class="col-md-2">
 						<h2>Total Business (<?php echo count($getBusinessReport);?>)</h2>
 					</div>
 					<div class="col-md-8">
 						<table width="100%" style="margin-top:-4px">
 							<tr>
 								<form action="<?php echo base_url('Employee/businessReports');?>" method="post"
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
 									<th style="width:15%">Business Name</th>
 									<th style="width:10%">Username/Password</th>

 									<th style="width:10%">Mobile</th>
 									<th style="width:10%">ABN</th>
 									<th style="width:10%">CATEGORY</th>
 									<th style="width:10%">SUB CATEGORY</th>
 									<th>Date</th>
 								</tr>
 							</thead>
 							<tbody>
 								<?php
								$userid=session()->get('posEmployeeId');
								$i=0;
								foreach($getBusinessReport as $value):								 
									$id=$value->id;
									$bus_id=$value->id;
									$com_id=$value->com_id;
									 
									$cname=$value->cname;
									$username=$value->username;
									$password=$value->pass_hints;
									$cmobile=$value->cmobile;	
									$abn=$value->abn;	
									  $b_cat_id=$value->b_cat_id;
									$b_s_cat_id=$value->b_s_cat_id;
									if(!empty($b_cat_id)){
										$queryresult=$db->query("SELECT * FROM cld_job_category where id= {$b_cat_id}")->getFirstRow();  
										 $category_name=$queryresult->category_name;	
									}
									if(!empty($b_s_cat_id)){
										$queryresult=$db->query("SELECT * FROM cld_business_sub_category where id= {$b_s_cat_id}")->getFirstRow();  
										 $sub_category_name=$queryresult->sub_category_name;	
									}

									$i++;

 
								?>
 								<tr>
 									<td><?php echo $i;?></td>
 									<td><?php echo $cname; ?></td>
 									<td><?php echo $username; ?>/<?php echo $password; ?></td>

 									<td><?php echo $cmobile; ?></td>
 									<td><?php echo $abn; ?></td>
 									<td><?php echo $category_name;?></td>
 									<td><?php echo $sub_category_name;?></td>
 									<td><?php echo $value->created_at; ?></td>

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
 						<h2>Total Business (<?php echo count($dailyBusinessreport);?>)</h2>
 					</div>
 					<div class="col-md-8">
 						<table width="100%" style="margin-top:-4px">
 							<tr>
 								<form action="<?php echo base_url('Employee/businessReports');?>" method="post"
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
 									<th style="width:15%">Business Name</th>
 									<th style="width:10%">Username/Password</th>

 									<th style="width:10%">Mobile</th>
 									<th style="width:10%">ABN</th>
 									<th style="width:10%">CATEGORY</th>
 									<th style="width:10%">SUB CATEGORY</th>
 									<th>Date</th>
 								</tr>
 							</thead>
 							<tbody>
 								<?php
								$userid=session()->get('posEmployeeId');
								$i=0;
								foreach($dailyBusinessreport as $value):								 
									$id=$value->id;
									$bus_id=$value->id;
									$com_id=$value->com_id;
									 
									$cname=$value->cname;
									$username=$value->username;
									$password=$value->pass_hints;
									$cmobile=$value->cmobile;	
									$abn=$value->abn;	
									  $b_cat_id=$value->b_cat_id;
									$b_s_cat_id=$value->b_s_cat_id;
									if(!empty($b_cat_id)){
										$queryresult=$db->query("SELECT * FROM cld_job_category where id= {$b_cat_id}")->getFirstRow();  
										 $category_name=$queryresult->category_name;	
									}
									if(!empty($b_s_cat_id)){
										$queryresult=$db->query("SELECT * FROM cld_business_sub_category where id= {$b_s_cat_id}")->getFirstRow();  
										 $sub_category_name=$queryresult->sub_category_name;	
									}

									$i++;

 
								?>
 								<tr>
 									<td><?php echo $i;?></td>
 									<td><?php echo $cname; ?></td>
 									<td><?php echo $username; ?>/<?php echo $password; ?></td>

 									<td><?php echo $cmobile; ?></td>
 									<td><?php echo $abn; ?></td>
 									<td><?php echo $category_name;?></td>
 									<td><?php echo $sub_category_name;?></td>
 									<td><?php echo $value->created_at; ?></td>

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
