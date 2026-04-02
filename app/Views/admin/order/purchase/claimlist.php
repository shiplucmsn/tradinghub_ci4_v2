
<div class="container">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;margin: 5px 0px;background: white;">
	<br><br>
		<table class="table table-striped" id="claimdatatable">
			<thead>
				<tr style="background-color: #23ab2d;color: white;">
					<th>Product ID</th>
					<th>Username</th>
					<th>Item</th>
					<th>Description</th>
					<th>Date</th>
					<th>Status</th> 
					<th>Action</th> 
				</tr>
			</thead>
			<tbody>
			<?php 
			foreach($claimdata as $value){ 
			?> 
				<tr> 
					<td><?php echo $value->product_id;?></td>
					<td><?php echo $value->username;?></td>
					<td><?php echo $value->itemname;?></td>
					<td><?php echo $value->description;?></td>
					<td><?php echo $value->date;?></td>
					<td class="center">
						<?php
						if ($value->status == 1) {
							?>
							<span class="label label-success">Approve</span>
							<?php
						} elseif ($value->status ==0) {
							?>
							<span class="label label-success">Disapprove</span>
						<?php }
						?>
					</td>
					<td>
						<?php
							if ($value->status == 1) {
								?>
								<a class="btn btn-success" href="<?php echo base_url('OrderController/claimdisapprove/'.$value->id);?>">
									<i class="fa fa-thumbs-down"></i>
								</a>
								<?php
							} elseif ($value->status == 0) {
								?>
								<a class="btn btn-danger" href="<?php echo base_url('OrderController/claimapprove/'.$value->id);?>">
									<i class="fa fa-thumbs-up"></i>  
								</a>
						<?php } ?>
					</td>
				</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>

<script>
	$(document).ready(function () {
		$('#claimdatatable').DataTable({
			responsive: true
		}); 
	});
</script>
