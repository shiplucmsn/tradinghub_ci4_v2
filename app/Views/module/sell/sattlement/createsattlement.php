<div >
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					<div class="col-md-12">
						<table class="table">
							<thead>
								<tr>
									<th>Clark</th>
									<th>Quantity</th>
									<th>Amount</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody class="salesInvoice">
								<?php
								// print "<pre>";
								// print_r($resultdata);
								foreach($resultdata as $value){ ?>
								<tr>
									<td><?php echo $value->clark_name; ?></td>
									<td><?php echo $value->totalqty; ?></td>
									<td><?php 
									$gst = (($value->totalprice *10)/100);
									echo round($value->totalprice + $gst, 2); ?></td>
									<td>
										<a class="btn btn-success"
											href="<?php echo base_url("sell/sattlementdetails/".$value->clark_id_pro.'/'.$value->terminal_id_pro)?>"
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
