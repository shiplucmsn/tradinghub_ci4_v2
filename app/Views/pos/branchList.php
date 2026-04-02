<<<<<<< HEAD
<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
=======
 <div class="col-md-10 col-xs-12">
	<div class="col-md-6">
		<h2>Total Branch (<?php
$db = \Config\Database::connect(); echo $business_list->getNumRows();?>)</h2>
	</div>
	<div class="col-md-6"> 
		<div class="pull-right">
			<a href="<?php echo base_url('Posmanager/branchcreate/');?>" class="btn btn-success" style="background-color:#3D9EA0">New Branch  </a>
		</div>
	</div>
 	<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
 	<div class="">
 		<table class="table table-striped table_id" style="width:100%">
 			<thead>
 				<tr>
 					<th style="width:5%">SI</th>
 					<th style="width:15%">Branch Name</th>
 					<th style="width:10%">Username/Password</th>
 					<th style="width:10%">Mobile</th>
 					<th style="width:10%">ABN</th>
 					<th style="width:10%">CATEGORY</th>
 					<th style="width:10%">SUB CATEGORY</th>
 					<th style="width:15%">Action</th>
 				</tr>
 			</thead>
 			<tbody>
 				<?php
				$userid=session()->get('posEmployeeId');
				$i=0;
				foreach($business_list->getResult() as $value):								 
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
 					<td>
 						<a target="_blank"
 							href="<?php echo base_url('Admin/login/'.$username.'-'.$password.'-'.$bus_id.'-'.$userid.'-'.$com_id);?>"
 							class="btn btn-warning btn-sm">
 							<span class="glyphicon glyphicon-send"></span>
 						</a>

 						<a href="<?php echo base_url('Employee/businessview/'.$id);?>" class="btn btn-primary btn-sm">
 							<span class="glyphicon glyphicon-eye-open"></span>
 						</a>
 						<a href="<?php echo base_url('Posmanager/branchcreate'.$id);?>"
 							class="btn btn-success btn-sm">
 							<span class="glyphicon glyphicon-edit"></span>
 						</a>

 					</td>
 				</tr>
 				<?php endforeach; ?>

 			</tbody>
 		</table>
 	</div>
 </div>

 <script type="text/JavaScript">
 	function openPage1(pid,tablename,colid)
	{
>>>>>>> 5f898b66981a54d2a136307f6c1749d2c1565b94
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
<<<<<<< HEAD
</script>
<div class="right_col" role="main">
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
			<div class="x_panel">
				<div class="x_title">
					<h2>Total Category (<?php echo $business_list->getNumRows();?>)</h2>
					<h2 style="float:right">
						<a href="<?php echo base_url('Employee/businesscreate/');?>" class="btn btn-success" style="background-color:#3D9EA0">New Business  </a>

					</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped table_id" style="width:100%" >
							<thead>
								<tr>
									<th style="width:5%">SI</th>
									<th style="width:15%">Business Name</th>
									<th style="width:10%">Username/Password</th>
							 
									<th style="width:10%">Mobile</th>
									<th style="width:10%">ABN</th>
									<th style="width:10%">CATEGORY</th>
									<th style="width:10%">SUB CATEGORY</th>
									<th style="width:15%">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$userid=session()->get('posEmployeeId');
								$i=0;
								foreach($business_list->getResult() as $value):								 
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
									<td>
										<a target="_blank" href="<?php echo base_url('Admin/login/'.$username.'-'.$password.'-'.$bus_id.'-'.$userid.'-'.$com_id);?>"
											class="btn btn-warning btn-sm">
											<span class="glyphicon glyphicon-send"></span>
										</a>
									 
										<a href="<?php echo base_url('Employee/businessview/'.$id);?>"
											class="btn btn-primary btn-sm">
											<span class="glyphicon glyphicon-eye-open"></span>
										</a>
										<a href="<?php echo base_url('Employee/businesscreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										 
									</td>
								</tr>
								<?php endforeach; ?>

							</tbody>
						</table>
					</div>
				</div>
			</div>
			<?php echo form_close();?>
		</div>
	</div>

	<script type="text/javascript">
		$(document).ready(function () {
=======

$(document).ready(function () {
>>>>>>> 5f898b66981a54d2a136307f6c1749d2c1565b94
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

<<<<<<< HEAD
	

	</script>

</div>

	 
=======

</script>
>>>>>>> 5f898b66981a54d2a136307f6c1749d2c1565b94
