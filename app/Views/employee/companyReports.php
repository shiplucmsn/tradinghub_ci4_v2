 <div class="right_col" role="main">
 	<div class="row">
 		<div class="col-md-12 col-sm-12 col-xs-12">
 			<?php
$db = \Config\Database::connect(); if(!empty($getCompanyReport)){?>
 			<div class="x_panel">
 				<div class="x_title">
 					<div class="col-md-2">
 						<a href="#" onclick="print()" class="btn btn-primary btn-sm"> <span
 								class="glyphicon glyphicon-print"></span> Print</a>
 					</div>
 					<div class="col-md-2">

 						<h2>Total (<?php echo count($getCompanyReport);?>)</h2>

 					</div>
 					<div class="col-md-8">
 						<table width="100%" style="margin-top:-4px">
 							<tr>
 								<form action="<?php echo base_url('Employee/companyReports');?>" method="post"
 									accept-charset="utf-8">
 									<td>
 										<input name="from_date" value="<?php echo $this->input->post('from_date'); ?>"
 											class="form-control date-picker"  type="text"
 											placeholder="Search From Date" />
 									</td>
 									<td>
 										<input name="to_date" value="<?php echo $this->input->post('to_date'); ?>"
 											class="form-control date-picker"  type="text"
 											placeholder="Search To Date">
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
 									<th>SI</th>
 									<th>Company Name</th>
 									<th>Username/Password</th>
 									<th>Mobile</th>
 									<th>ABN</th>
 									<th>Date</th>
 								</tr>
 							</thead>
 							<tbody>
 								<?php
								$i=0;

								foreach($getCompanyReport as $value){
									// echo "<pre>";
									// print_r($value);
									$id=$value->id;
									$cname=$value->cname;
									$cmobile=$value->cmobile;	
									$username=$value->username;
									$password=$value->pass_hints;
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
 									<td><?php echo $value->created_at; ?></td>

 								</tr>
 								<?php } ?>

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

 						<h2>Today's Total (<?php echo count($dailyCompanyreport);?>)</h2>

 					</div>
 					<div class="col-md-8">
 						<table width="100%" style="margin-top:-4px">
 							<tr>
 								<form action="<?php echo base_url('Employee/companyReports');?>" method="post"
 									accept-charset="utf-8">
 									<td>
 										<input name="from_date" value="<?php echo $this->input->post('from_date'); ?>"
 											class="form-control date-picker"  type="text"
 											placeholder="Search From Date" />
 									</td>
 									<td>
 										<input name="to_date" value="<?php echo $this->input->post('to_date'); ?>"
 											class="form-control date-picker"  type="text"
 											placeholder="Search To Date">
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
 									<th>SI</th>
 									<th>Company Name</th>
 									<th>Username/Password</th>
 									<th>Mobile</th>
 									<th>ABN</th>
 									<th>Date</th>
 								</tr>
 							</thead>
 							<tbody>
 								<?php
								$i=0;

								foreach($dailyCompanyreport as $value){
									// echo "<pre>";
									// print_r($value);
									$id=$value->id;
									$cname=$value->cname;
									$cmobile=$value->cmobile;	
									$username=$value->username;
									$password=$value->pass_hints;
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
 									<td><?php echo $value->created_at; ?></td>

 								</tr>
 								<?php } ?>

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
