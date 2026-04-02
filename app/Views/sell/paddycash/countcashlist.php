<div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_title">
					<h2 style="float:right"><a href="<?php echo base_url('sell/countcash');?>"
							class="btn btn-success">Create Count Cash</a></h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>

					<table class="table table-striped">
						<thead>
							<tr >
								<th>Terminal Name</th>
								<th>Clark ID</th>
								<th>Manager ID</th>
								<th>Closing Amount</th>
								<th>Date</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php
									$i=0;
									foreach($countCashAmountlist as $value):
									$terminalname=$value['terminalname'];
									$managerid=$value['managerid'];
									$ClarkName=$value['username'];
									$countTotal=$value['countTotal'];
									$date=$value['date'];
									$i++;
								?>
							<tr>
								<td><?php echo $terminalname;  ?></td>
								<td><?php echo $ClarkName ; ?></td>
								<td><?php echo $managerid ; ?></td>
								<td style="font-weight:bold"> <?php echo $this->currency;?> <?php echo $countTotal; ?></td>
								<td><?php echo $date; ?></td>
								<td>
									<a data-toggle="modal" onclick="countcashshow(<?php echo $value['id']; ?>)"
										data-target="#countCashModal" class="btn btn-success" title=""
										style="padding:0 5px; font-size:12px;"
										data-original-title="View Opening Amount Details">
										<i class="fa fa-eye"></i>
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
</div>
<!-- Count cash Modal -->
<div id="countCashModal" class="modal fade" role="dialog">
	<script>
		function countcashshow(id) {
			$.post("<?php  echo base_url(); ?>Sell/countcashshow/" + id, function (res) {
				var obj = JSON.parse(res);
				let html = '';
				Object.values(obj).forEach(function (val, index) {
					//		console.log(val);
					html += `<tr style="width:50%;float:left;margin-bottom:5px" id="cash">
									<th style="width: 20%;text-align: center;">
                    <label for="" class="control-label"><?php echo $this->currency;?> ${val.cu_value}</label> 
                      <input type="hidden" class="form-control" value="onehundred" placeholder="0"> 
                    </th>
									<td style="width: 40%;"> 
                    <input type="text" class="form-control"  value="${val.cu_cash}" placeholder="0" readonly>
                      </td>
									<td style="width: 40%;"> 
                     <input type="number" class="form-control" value="${val.cu_value * val.cu_cash}" 	style="margin-left:5px;" placeholder="0.00" readonly>
                  </td>
								</tr>`;
				});
				$("#currencyListPaddycash").html(html);
			});
		}

	</script>
	<div class="modal-dialog" style="width:70%;">

		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 >Opening Amount Details</h4>
			</div>
			<div class="modal-body">
				<div class="col-md-12" style="padding: 10px 0px;">
					<table style="width:100%;">
						<tbody id="currencyListPaddycash">
							 
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
