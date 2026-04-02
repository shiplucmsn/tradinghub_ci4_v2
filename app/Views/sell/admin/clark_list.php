<div >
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

	<script type="text/javascript">
		$(document).ready(function () {
			$('.date-picker').daterangepicker({
				singleDatePicker: true,
				calender_style: "picker_4"
			}, function (start, end, label) {
				console.log(start.toISOString(), end.toISOString(), label);
			});
		});

	</script>
	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-6">
      <h1>Total Employee (<?php echo $clark_list->getNumRows();?>)</h1>
			</div>
			<div class="col-md-6">
		      	<a href="<?php echo base_url('sell/employeeRegistration');?>"	class="btn btn-success pull-right"  style="margin-top: 30px;"> <span class="glyphicon glyphicon-plus" aria-hidden="true"></span> New Employee</a>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>

	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					 
					<table class="table table-striped table_id">
						<thead>
							<tr>
								<th>Admin ID</th>
								<th>Employee ID </th>
								<th>Photo</th>
								<th>Username</th>								
								<th>Email</th>
								<th>Password</th>
								<th>Mobile</th>
								<th>Type</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php
									$i=0;
									foreach($clark_list->getResult() as $clark):
										// echo "<pre>";
										// print_r($clark);
									$clark_id=$clark->id;
									$clark_registration=$clark->username;
									$email=$clark->email;
									$pass_hints=$clark->pass_hints;
									$clark_mobile=$clark->clark_mobile;
									$clark_type=$clark->clark_type;
									$employeeImage=$clark->employeeImage;
									$i++;
								?>
							<tr>
								<td><?php echo $clark_id;?></td>
								<td><?php echo $clark->clark_number;?></td>
								<td>
								<?php if ($employeeImage != "") { ?> 
									<img src="<?php echo base_url() ?>uploads/images/employee/<?php echo $employeeImage; ?>"
										style="height:50px; width:50px;" />
								
								<?php }else{?> 
									<img src="<?php echo base_url('asset/images/user.png');?>"
 									style="height:50px; width:50px" alt="">
								<?php }?>
								</td>
								<td><?php echo $clark_registration; ?></td>
								<td><?php echo $email; ?></td>
								<td><?php echo $pass_hints; ?></td>
								<td><?php echo $clark_mobile; ?></td>
								<td><?php echo $clark_type?></td>
								<td>
									<a href="<?php echo base_url('sell/employeeRegistration/'.$clark_id);?>" class="btn btn-success btn-sm">
										<span class="glyphicon glyphicon-edit"></span> 
									</a>
									<a href="javascript:void();" onclick="remove('<?php echo $clark_id;?>','clark','id');"
										class="btn btn-danger btn-sm">
										<span class="glyphicon glyphicon-remove-circle"></span>
									</a>
								</td>
							</tr>
							<?php
								endforeach;
								?>
						</tbody>
					</table>
					<script>
						$(document).ready(function () {
							$('.table_id').DataTable({
								"pageLength": 25
							});
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>
