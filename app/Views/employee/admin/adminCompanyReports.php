 <div class="right_col" role="main">
 	<div class="row">
 		<div class="col-md-12 col-sm-12 col-xs-12">
 			<?php
$db = \Config\Database::connect(); if(!empty($getCompanyReport)){ ?>
 			<div class="x_panel">
 				<div class="x_title">
 					<div class="col-md-1 col-xs-4">
 						<a href="#" onclick="print()" class="btn btn-primary btn-sm"> <span
 								class="glyphicon glyphicon-print"></span> Print</a>
 					</div>
 					<div class="col-md-2 col-xs-8">
 						<h2>Total Company (<?php echo count($getCompanyReport);?>)</h2>
 					</div>
 					<div class="col-md-6 col-xs-12">
 						<form action="<?php echo base_url('admin/adminCompanyReports/'.$emp_id);?>" method="post"
 							accept-charset="utf-8">
 							<table width="100%" style="margin-top:-4px">
 								<tr>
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
 								</tr>
 							</table>
 						</form>
 					</div>

 					<div class="col-md-3 col-xs-12">
 						<p style="font-size:15px"><?php if(!empty($employeename)){ echo $employeename;}?></p>
 					</div>
 					<div class="clearfix"></div>
 				</div>
				 <form method="post" action="<?php echo base_url('admin/create_excelforCompany'); ?>">
				 <input type="hidden" value="<?php echo $emp_id?>" name="emp_id">
				 <input type="hidden" value="<?php echo $this->input->post('from_date'); ?>" name="from_date">
				 <input type="hidden" value="<?php echo $this->input->post('to_date'); ?>" name="to_date">
                 <button class="btn btn-info" type="submit">Excel Export</button>
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<div class="table-responsive">
								<table class="table table-striped table_id" style="width:100%">
									<thead>
										<tr>
											<th>SI</th>
											<th>Company Name</th>
											<th>Username/Password</th>
											<th>Mobile</th>
											<th>ABN</th>
											<th>Date</th>
											<th>Action</th>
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
											<td>
												<!-- <a target="_blank" href="<?php echo base_url('business/businessdetails/'.$id);?>"
													class="btn btn-primary btn-sm">
													<span class="glyphicon glyphicon-eye-open"></span>
												</a> -->
												<a href="javascript:void();"
													onclick="remove('<?php echo $id;?>','cld_company','id');"
													class="btn btn-danger btn-sm">
													<span class="glyphicon glyphicon-remove-circle"></span>
												</a>
											</td>
										</tr>
										<?php } ?>

									</tbody>
								</table>
							</div>
						</div>
					</div>
				</form>
 			</div>
 			<?php }else{?>
 			<div class="x_panel">
 				<div class="x_title">
 					<div class="col-md-1 col-xs-4">
 						<a href="#" onclick="print()" class="btn btn-primary btn-sm"> <span
 								class="glyphicon glyphicon-print"></span> Print</a>
 					</div>
 					<div class="col-md-2 col-xs-8">
 						<h2>Total (<?php echo count($getCompanyReportDaily);?>)</h2>
 					</div>

 					<div class="col-md-6 col-xs-12">
 						<form action="<?php echo base_url('admin/adminCompanyReports/'.$emp_id);?>" method="post"
 							accept-charset="utf-8">
 							<table width="100%" style="margin-top:-4px">
 								<tr>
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
 								</tr>
 							</table>
 						</form>
 					</div>

 					<div class="col-md-3 col-xs-12">
 						<p style="font-size:15px"><?php if(!empty($employeename)){ echo $employeename;}?></p>
 					</div>
 					<div class="clearfix"></div>
 				</div>
				 <form method="post" action="<?php echo base_url('admin/create_excelforCompany'); ?>">
				 			<input type="hidden" value="<?php echo $emp_id?>" name="emp_id">
                        <button class="btn btn-info" type="submit">Excel Export</button>
					<div class="x_content">
						<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
						<div class="container">
							<div class="table-responsive">
								<table class="table table-striped table_id" style="width:100%">
									<thead>
										<tr>
											<th>SI</th>
											<th>Company Name</th>
											<th>Username/Password</th>
											<th>Mobile</th>
											<th>ABN</th>
											<th>Date</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
									$i=0;

									foreach($getCompanyReportDaily as $value){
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
											<td>
											<!-- <a target="_blank" href="<?php echo base_url('business/businessdetails/'.$id);?>"
												class="btn btn-primary btn-sm">
												<span class="glyphicon glyphicon-eye-open"></span>
											</a> -->
												<a href="javascript:void();"
													onclick="remove('<?php echo $id;?>','cld_company','id');"
													class="btn btn-danger btn-sm">
													<span class="glyphicon glyphicon-remove-circle"></span>
												</a>
											</td>
										</tr>
										<?php } ?>

									</tbody>
								</table>
							</div>
						</div>
					</div>
				 </form>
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


 <script type="text/JavaScript">
 	function remove(pid,tablename,colid)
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
