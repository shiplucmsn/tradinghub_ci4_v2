<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php
$db = \Config\Database::connect(); echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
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
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
			<div class="x_panel">
				<div class="x_title">
					<h2>Total Business (<?php echo $allbusinesslist->getNumRows();?>)</h2>
					<a href="<?php echo base_url('admin/exportTableFromdatabase/'.'Allbusiness')?>" class="btn btn-link btn-float has-text pull-right"> <i class="glyphicon glyphicon-download"></i> Export All Business</a>
				
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped table_id">
							<thead>
								<tr>
									<th>SI</th>
									<th>Business Name</th>
									<th>User Name</th>
									<th>Password</th>
									<th>Mobile</th>
									<th>ABN</th>
									<th>CATEGORY</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=0;
								foreach($allbusinesslist->getResult() as $value):
									$id=$value->id;
									$cname=$value->cname;
									$cmobile=$value->cmobile;	
									$username=$value->username;
									$password=$value->pass_hints;
									$abn=$value->abn;	
									$b_cat_id=$value->b_cat_id;
									$queryresult=$db->query("SELECT * FROM cld_job_category where id = {$b_cat_id}")->getFirstRow();  
									$category_name=$queryresult->category_name;															
									$i++;

									// return Redirect('http://'.Session::get('storeName').'.ecommrs.com/Admin/login/'.$clientEmail.'/'.$clientPass);
								?>
								<tr>
									<td><?php echo $i;?></td>
									<td><?php echo $cname; ?></td>
									<td><?php echo $username; ?></td>
									<td><?php echo $password; ?></td>
									<td><?php echo $cmobile; ?></td>
									<td><?php echo $abn; ?></td>
									<td><?php echo $category_name; ?></td> 
									<td>
									
										<a href="<?php echo base_url('admin/businessview/'.$id);?>"
											class="btn btn-primary btn-sm">
											<span class="glyphicon glyphicon-eye-open"></span>
										</a>
										<a href="<?php echo base_url('admin/businesscreate/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','cld_businesses','id');"
											class="btn btn-danger btn-sm">
											<span class="glyphicon glyphicon-remove-circle"></span>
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
