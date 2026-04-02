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
				<tr>
					<th style="width:20%">Terminal</th>
					<th style="width:20%">Clark</th>
					<th style="width:20%">Manager</th>
					<th style="width:20%">Opening Amount</th>
					<th style="width:20%">Date</th>
				</tr>
			</thead>
			<tbody>
				<?php
						$i=0;
						$countTotalsum=0;
						foreach($openingamount as $value):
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
					<td style="width:20%">Total</td>
					<td style="width:20%"></td>
					<td style="width:20%"></td>
					<td style="font-size: 14px;font-weight:600;width:20%"><?php echo $this->currency;?> <?php echo $countTotalsum; ?></td>
					<td style="width:20%"></td>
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
