<div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					<div class="col-md-12">
						<h1>Statement List</h1>
						<table class="table">
							<thead>
								<tr>
									<th>Clark</th>
									<th>Amount</th>
									<th>Date</th>
									<th>Actions</th>

								</tr>
							</thead>
							<tbody class="salesInvoice">
								<?php foreach($resultdata as $value){ ?>
								<tr>
									<td><?php echo $value->username; ?></td>
									<td><?php echo $value->totalsales; ?></td>
									<td><?php echo $value->date; ?></td>
									<td>
										<a class="btn btn-success"
											href="<?php echo base_url("sell/sattlementdetailsview/".$value->id)?>"
											style="padding:0 5px; font-size:12px;"
											data-original-title="View Sattlement Details">
											<i class="fa fa-eye"></i>
										</a>
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
