 <div class="col-md-12">
	<a href="<?php echo base_url('Customer/claim/'); ?>" class="btn btn-success btn-sm pull-right">
	  <span class="glyphicon glyphicon-plus" ></span> Claim
	</a>
 </div>

<div class="row" style="width:100%; background:#FFF;  z-index:1; position:relative; float:left">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="col-sm-10 col-sm-offset-1">
					<table id="example" class="table" style="width:100%">
						<thead>
							<tr >
								<th style="width:20%" class="text-primary">Product Name</th>
								<th style="width:80%" class="text-primary">Description</th>
							</tr>
						</thead>
						<tbody>
							<?php  foreach($claimlistData as $value ){ ?>
						  <tr>
						  	<td> <?php echo $value->itemname; ?> </td>
							<td> <?php echo $value->description; ?> </td>
						  </tr>
						<?php }?>
						</tbody>
					</table>
					<script>
						 $(document).ready(function() {
							$('#example').DataTable({
								"pageLength": 25
							});
						} );

					</script>
				</div>

			</div>
		</div>
	</div>
</div>
