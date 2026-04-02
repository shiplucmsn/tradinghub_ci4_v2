<div >
	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<div class="col-md-3">
				<h2>Drower Open(<?php echo count ($this->Index_model->no_sell_count()) ;?>)</h2>
			</div>
			<div class="col-md-9" style="margin-top: 20px;">
				<table width="100%">
					<tr>
						<form action="<?php echo base_url('sell/nosaleslist');?>" method="post" accept-charset="utf-8">
							<td width="17%">
								<input name="from_date" value="<?php echo $this->input->post('from_date'); ?>" class="form-control date-picker" required type="text" id="" placeholder="From Date :" />
							</td>
							<td width="17%">
								<input name="to_date" value="<?php echo $this->input->post('to_date'); ?>" class="form-control date-picker" required type="text" id="to_date"
									placeholder="To Date:">
							</td>
							<td width="18%">
								<input type="submit" class="btn btn-success" value="Search" />
							</td>
						</form>
						<td width="36%">
							<input class="form-control" name="search" placeholder=" No Sales Search" id="nosalesearch"
								type="text" id="keyword" />
						</td>
						<td width="12%">
							<input type="submit" class="btn btn-success" value="Search" />
						</td>
					</tr>
				</table>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<table class="table" style="width:100%;">
				<thead>
					<tr>
						<th style="padding:10px;">Serial#</th>
						<th>Clark</th>
						<th>Terminal</th>
						<th>Time</th>
						<th>Date</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
					<?php  
					$i=1;
					foreach($nosaleslist as $value) { 
						$clarkname= $value->username;
						$terminalname= $value->terminalname;
						$time=$value->time;
						$date= $value->date;
					?>
					<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $clarkname; ?></td>
						<td><?php echo $terminalname;?></td>
						<td><?php echo $time; ?></td>
						<td><?php echo $date; ?></td>
					</tr>
					<?php $i++;  } ?>
				</tbody>
			</table>
			<p><?php echo $links; ?></p>
		</div>
	</div>
</div>

<script type="text/javascript">
	// date time picker 
	$(document).ready(function () {
		$('.date-picker').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		}, function (start, end, label) {
			console.log(start.toISOString(), end.toISOString(), label);
		});
	});
	// ********************************************************
	// *                    Sales Invoice search              *
	// ********************************************************

	$(document).ready(function () {
		$("#nosalesearch").on("keyup", function () {
			var value = $(this).val().toLowerCase();
			$(".salesInvoice tr").filter(function () {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			});
		});

	});

</script>
