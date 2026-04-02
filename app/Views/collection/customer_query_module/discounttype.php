<br>
<script type="text/JavaScript">
	function deletes(pid,tablename,colid)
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
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="well">
				<h2 class="text-center">Discount Type Create</h3>
					<form action="<?php echo base_url("CustomerController/discounttypecreate")?>" method="post"
						enctype="multipart/form-data">
						<div class="form-group">
							<label for="type_name">Type Name </label>
							<input type="text" class="form-control" name="type_name" id="type_name"
								placeholder="$,%,tk">
						</div>
						<button type="submit" class="btn btn-success pull-right">Submit</button>
					</form>
			</div>
		</div>
		<div class="col-md-6">
			<h2 class="text-center">Discount Type List</h3>
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>ID</th>
						<th>NAME</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($discounttypelist as $value) {?>
					<tr>
						<td><?php echo $value->id?></td>
						<td><?php echo $value->name?></td>
						<td>
							<a href="javascript:void();" style="background: #f93f3f; color: white;"onclick="deletes('<?php echo $value->id;?>','discount_type','id');" class="btn btn-default btn-sm">
								<span class="glyphicon glyphicon-remove-circle"></span> 
							</a>
						</td>
					</tr>
					<?php }?>
				</tbody>
			</table>
		</div>
	</div>
</div>
