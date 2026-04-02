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
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<?php echo form_open('', 'name="formUserSearch" id="form_check"');?>
			<div class="x_panel">
				<div class="x_title">
					<h2>Vetting Category (<?php echo $vettingData->getNumRows();?>)</h2>

				
					<h2 style="float:right">
						<a href="<?php echo base_url('adminproducts/vettingCategoryForm');?>" class="btn btn-success">New
							Vetting Category </a>

					</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
					<div class="container">
						<table class="table table-striped ">
							<thead>
								<tr>
									<th>Field Name</th>
									<th>Remarks</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach($vettingData->getResult() as $value):
									$id=$value->id;
									$field_name=$value->field_name;
									$remarks=$value->remarks;	
								?>
								<tr>
									<td><?php echo $field_name; ?></td>
									<td><?php echo $remarks; ?></td>
									<td>
										<a href="<?php echo base_url('adminproducts/vettingCategoryForm/'.$id);?>"
											class="btn btn-success btn-sm">
											<span class="glyphicon glyphicon-edit"></span>
										</a>
										<a href="javascript:void();"
											onclick="openPage1('<?php echo $id;?>','applications_vetting_field','id');"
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
