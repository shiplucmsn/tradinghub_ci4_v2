<div>
	<div style="width:100%">
		<div style="width:40%;float:left;">
			<img id="logo" src="<?php echo base_url("/uploads/images/company/".$clogo);?>"
				style="width:70%;height: 80px;">
		</div>
		<div style="width:60%;float:left;">
			<p id="companyName" style="font-size:24px;font-weight: bold;"><?php echo $cname?></p>
			<p style="margin: 0 0 0px;" id="address"><?php echo $cadd; ?></p>
			<p style="margin: 0 0 0px;" id="phoneNumber"><?php echo $cmob; ?></p>
			<p style="margin: 0 0 0px;" id="email"><?php echo $cem; ?>
		</div>
	</div>
	<div class="col-md-12 col-sm-12 col-xs-12">
		<table class="table table-striped">
			<thead>
				<tr style="background: #4caf50;color:white;">
					<th>Terminal</th>
					<th>Clark</th>
					<th>Manager</th>
					<th>Closing Amount</th>
					<th>Date</th>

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
					<td style="width:5%"></td>
					<td style="width:5%"></td>
					<td style="width:15%"></td>
					<td style="font-size: 14px;font-weight:600;width:10%"><?php echo $this->currency;?> <?php echo $countTotalsum; ?></td>
					<td style="width:15%"></td>
				</tr>
			</tbody>
		</table>
	</div>

</div>
<style>
	@media print {
		#side-menu{
			display:none;
		}
		.nav_menu{
			display:none;
		}
	}

</style>
<script type="text/javascript">
	window.print();

</script>
