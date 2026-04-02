 
<div class="right_col" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12"> 
			<div class="x_panel">
				<div class="x_title">
					<h2>Total Company (<?php
$db = \Config\Database::connect(); echo count($company_list) ;?>)</h2>
					<h2 style="float:right">
						<a href="<?php echo base_url('Employee/companycreate/');?>" class="btn btn-success" style="background-color:#3D9EA0">Create Company  </a>

					</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped">
							<thead>
								<tr>
									<th>SI</th>
									<th>Company Name</th>
									<th>Username/Password</th>
									<th>Mobile</th>
									<th>ABN</th> 
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;
								foreach($company_list as $value):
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
									<td>
										<a href="<?php echo base_url('Employee/companyview/'.$id);?>"
											class="btn btn-primary btn-sm">
											<span class="glyphicon glyphicon-eye-open"></span>
										</a>
										<a href="<?php echo base_url('Employee/companycreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
									 
									</td>
								</tr>
								<?php endforeach; ?>

							</tbody>
						</table>

						<?php echo $links?>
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

		$(document).ready(function() {
				$('.table_id').DataTable({
					"pageLength": 25
				});
			} );

	

	</script>

</div>
