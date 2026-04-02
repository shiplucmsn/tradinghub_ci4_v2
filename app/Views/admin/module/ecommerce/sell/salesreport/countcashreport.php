<div >
	<br>
	<div class="row">
		<div class="col-md-6">
			<?php 
			$from_date=$this->input->post('from_date');
			$to_date=$this->input->post('to_date');
			?>
			<a href="<?php echo base_url('posmanager/countcashreportprint?from_date='.$from_date.'&&to_date='.$to_date); ?>"
				class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a>
		</div>
		<div class="col-md-6">
			<table width="100%" style="margin-top:-4px">
				<tr>
					<form action="<?php echo base_url('posmanager/countcashreport');?>" method="post"
						accept-charset="utf-8">
						<td style="width:40%">
							<input name="from_date" value="<?php echo $this->input->post('from_date'); ?>"
								class="form-control date-picker" required type="text" id=""
								placeholder="Search From Date" />
						</td>
						<td style="width:35%">
							<input name="to_date" value="<?php echo $this->input->post('to_date'); ?>"
								class="form-control date-picker" required type="text" id="to_date"
								placeholder="Search To Date">
						</td>
						<td style="width:25%">
							<input type="submit" class="btn btn-success" value="Search" />
						</td>
					</form>
				</tr>
			</table>
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<table class="table table-striped">
				<thead>
					<tr style="background: #4caf50;color:white;">
						<th style="width:20%">Terminal</th>
						<th style="width:20%">Clark</th>
						<th style="width:20%">Manager</th>
						<th style="width:20%">Closing Amount</th>
						<th style="width:20%">Date</th>

					</tr>
				</thead>
				<tbody>
					<?php
							$i=0;
							$countTotalsum=0;
							foreach($countcash as $value):
							$terminalname=$value['terminalname'];
							$managerid=$value['managerid'];
							$ClarkName=$value['username'];
							$countTotal=$value['countTotal'];
							$date=$value['date'];
							$countTotalsum+=$value['countTotal'];
							$i++;
						?>
					<tr>
						<td><?php echo $terminalname;  ?></td>
						<td><?php echo $ClarkName ; ?></td>
						<td><?php echo $managerid ; ?></td>
						<td style="font-weight:bold"><?php echo $this->currency;?> <?php echo $countTotal; ?></td>
						<td><?php echo $date; ?></td>

					</tr>
					<?php
						endforeach;
						?>
				</tbody>
			</table>
			<table class="table table-striped">
				<tbody>
					<tr>
						<td style="width:20%"></td>
						<td style="width:20%"></td>
						<td style="width:20%"></td>
						<td style="font-size: 14px;font-weight:600;width:20%"><?php echo $this->currency;?> <?php echo $countTotalsum; ?></td>
						<td style="width:20%"></td>
					</tr>
				</tbody>
			</table>
			<p><?php echo $links; ?></p>
		</div>
	</div>
</div>

<script>
	// ********************************************************
	// *                 date time picker                     *
	// ********************************************************
	$(document).ready(function () {
		$('.date-picker').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		}, function (start, end, label) {
			console.log(start.toISOString(), end.toISOString(), label);
		});
	});

</script>
