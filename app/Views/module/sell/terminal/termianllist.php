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
	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-6">
				<h1>Total Terminal (<?php echo $terminallist->getNumRows();?>)</h1>
			</div>
			<div class="col-md-6">
				<a href="<?php echo base_url('sell/terminalcreate');?>" class="btn btn-success pull-right"
					style="margin-top: 30px;">New Terminal</a>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>


	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					<table class="table table-striped">
						<thead>
							<tr style="background: #1b3e1d;color:white;">
								<th>Terminal ID</th>
								<th>Terminal Number</th>
								<th>Terminal Name</th>
								<th>Terminal Postion</th>
								<th>Active</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
                    $i=0;
                    foreach($terminallist->getResult() as $value):
                    $terminal_id=$value->id;
                    $terminalnumber=$value->terminalnumber;
                    $terminalname=$value->terminalname;
                    $terminalposition=$value->terminalposition;
                    $active=$value->active;
                   
                    $i++;
                  ?>
							<tr>
								<td><?php echo $terminal_id;?></td>
								<td><?php echo $terminalnumber; ?></td>
								<td><?php echo $terminalname; ?></td>
								<td><?php echo $terminalposition; ?></td>
								<td><?php if($active == 1){ echo"ON"; }else{ echo "OFF"; }?> </td>
								<td>
									<a href="<?php echo base_url('sell/terminalcreate/'.$terminal_id);?>" class="btn btn-default btn-sm">
										<span class="glyphicon glyphicon-edit"></span> Edit
									</a>
									<a href="javascript:void();" onclick="remove('<?php echo $terminal_id;?>','terminal','id');"
										class="btn btn-danger btn-sm">
										<span class="glyphicon glyphicon-remove-circle"></span> Remove
									</a>
								</td>
							</tr>
							<?php
                  endforeach;
                ?>

						</tbody>
					</table>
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

	</script>

</div>
