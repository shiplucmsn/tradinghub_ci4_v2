<br>
<div class="col-md-12 row">
	<div class="col-md-12">

		<div class="col-md-2 well">

			<?php if($customerinfo->picture){  ?>
			<img width="100%" style="height: 140px;" src="<?php echo base_url('uploads/customers/').$customerinfo->picture; ?>" />
			<?php }else{  ?>
			<img width="100%"  src="<?php echo base_url('asset/images/default.jpg'); ?>" />
			<?php } ?>

		</div>
		<br>
		<div class="col-md-12">
			<div class="col-md-3">
				<div class="profile-header">Customer name </div>
				<div class="profile-text"><?php echo $customerinfo->customername; ?> </div>

				<div class="profile-header">Registration NO </div>
				<div class="profile-text"><?php echo $customerinfo->registrationNumber; ?></div>

				<div class="profile-header">Website </div>
				<div class="text-danger"><?php echo $customerinfo->website; ?></div>
				<div class="profile-header">Phone </div>
				<div class="profile-text"><?php echo $customerinfo->phone; ?></div>
				<div class="profile-header">Mobile </div>
				<div class="profile-text"><?php echo $customerinfo->customermobile; ?></div>
			</div>
			<div class="col-md-3">				
				<div class="profile-header">Tax Number </div>
				<div class="profile-text"><?php echo $customerinfo->taxNumber; ?></div>
				<div class="profile-header">Customer Type </div>
				<div class="profile-text"><?php echo $customerinfo->customerType; ?> </div>

				<div class="profile-header-info">Comapny Email </div>
				<div class="profile-text-info"><?php echo $customerinfo->customeremail; ?></div>
				<div class="profile-header-info">Company contact person </div>
				<div style="color: #615656;font-weight: 600;"><?php echo $customerinfo->contactPerson; ?> </div>
			</div>
			<div class="col-md-3">
				<div class="profile-header">Bank Name </div>
				<div class="profile-text"><?php echo $customerinfo->bank_name; ?></div>
				<div class="profile-header">Branch Name </div>
				<div class="profile-text"><?php echo $customerinfo->branch_name; ?></div>
				<div class="profile-header">Account Type </div>
				<div class="profile-text"><?php echo $customerinfo->account_type; ?></div>
				<div class="profile-header">Account Number </div>
				<div class="profile-text"><?php echo $customerinfo->account_number; ?></div>
				
			</div>
			<div class="col-md-3">
				<h4>Addresses </h4>
				<address>
					<strong>Address One </strong><br>
					<span><?php echo $customerinfo->customeraddress; ?> </span>
				</address>
				<address>
					<strong>Address Two </strong><br>
					<span><?php echo $customerinfo->customeraddressTwo; ?></span>
				</address>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<div class="col-md-6 row">
			<div class="panel panel-default col-md-4" style="margin-bottom:0px;">
				<div class="panel-body">
					<span style="font-size:18px;">Invoice </span><br />
					<span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalamount,2); ?></span>
				</div>
			</div>

			<div class="panel panel-default col-md-4" style="margin-bottom:0px;">
				<div class="panel-body">
					<span style="font-size:18px;">Total Paid</span><br />
					<span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalpaidAmount,2); ?></span>
				</div>
			</div>

			<div class="panel panel-default col-md-4" style="margin-bottom:0px;">
				<div class="panel-body">
					<span style="font-size:18px;">Total Due </span><br />
					<span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalDueamount,2); ?></span>
				</div>
			</div>
		</div>

		<div class="well">
			<table id="example" class="table table-striped table-bordered" style="width:100%">
				<thead>
					<tr>
						<th>SL</th>
						<th>In.No</th>
						<th>Date</th>
						<th>Total</th>
						<th>Paid</th>
						<th>Due</th>
						<th>Invoice</th>
					 
					</tr>
				</thead>
				<tbody>
					<?php
                    $uri= $this->uri->segment(3);
                    foreach($customerinvoice as $key=>$value){ ?>
					<tr>
						<td><?php echo $key+1; ?></td>
						<td><?php echo $value->id; ?></td>
						<td><?php echo $value->datetime; ?></td>
						<td><?php echo $value->paytotal; ?></td>
						<td><?php echo $value->paidvalue; ?></td>
						<td><?php echo $value->due_amount; ?></td>
						<td> 
					<a class="btn btn-info btn-xs" href="<?php echo base_url('Admin/invoicedetails/').$value->id.'/'.$uri; ?>">Invoice</a>                                                                      
                      </td>
					 
					</tr>
					<?php } ?>
				</tbody>
			</table>

		</div>
	</div>
</div>


<style>
	.fade-scale {
		transform: scale(0);
		opacity: 0;
		-webkit-transition: all .55s linear;
		-o-transition: all .55s linear;
		transition: all .55s linear;
	}

	.fade-scale.in {
		opacity: 1;
		transform: scale(1);
	}

	.lilinehide {
		line-height: 33px;
	}

	.btn-group-sm>.btn,
	.btn-group-xs>.btn,
	.btn-sm,
	.btn-xs {
		line-height: 1;
	}

	.downbottonvalue {
		margin-top: 50px;
	}

	.downbottontext {
		font-size: 15px;
	}

	.servicebackground {
		background: #57abda;
		color: #ffffff;
		font-size: 18px;
	}

	.content-element {
		margin: 50px 0 0 50px;
	}

	.circles-list2 ol {
		list-style-type: none;
		/* margin-left: 1.25em;
  padding-left: 2.5em; */
		margin-top: 10px;
		counter-reset: li-counter;
		/* border-left: 1px solid #00c4cc; */
		position: relative;
	}

	.circles-list2 ol>li {
		position: relative;
		margin-bottom: 1.325em;
		clear: both;
	}

	.circles-list2 ol>li:before {
		position: absolute;
		top: -0.5em;
		font-family: "Open Sans", sans-serif;
		font-weight: 600;
		font-size: 1em;
		left: -3.75em;
		width: 2.25em;
		height: 2.25em;
		line-height: 2.25em;
		text-align: center;
		z-index: 9;
		color: #00c4cc;
		border: 2px solid #00c4cc;
		border-radius: 50%;
		content: '✓';
		background-color: #ebeced;
		counter-increment: 7;
	}

	.week-schedule {
		padding-top: 10px;
		background: white;
		border-bottom: 1px solid #4a45451f;
		border-right: 1px solid #4a45451f;
	}

	.circles-list ol {
		list-style-type: none;
		margin-left: 1.25em;
		padding-left: 2.5em;
		counter-reset: li-counter;
		border-left: 1px solid #00c4cc;
		position: relative;
	}

	.circles-list ol>li {
		position: relative;
		margin-bottom: 1.325em;
		clear: both;
	}

	.circles-list ol>li:before {
		position: absolute;
		top: -0.5em;
		font-family: "Open Sans", sans-serif;
		font-weight: 600;
		font-size: 1em;
		left: -3.75em;
		width: 2.25em;
		height: 2.25em;
		line-height: 2.25em;
		text-align: center;
		z-index: 9;
		color: #00c4cc;
		border: 2px solid #00c4cc;
		border-radius: 50%;
		content: counter(li-counter);
		background-color: #ebeced;
		counter-increment: li-counter;
	}

	.week-schedule {
		padding-top: 10px;
		background: white;
		border-bottom: 1px solid #4a45451f;
		border-right: 1px solid #4a45451f;
	}

	.shadow {
		box-shadow: 1px 2px 3px 1px rgb(158, 157, 158)
	}

	.profile-header {
		font-size: 14px;
		color: #615656;
		font-weight: 600;
		text-transform: uppercase;
	}

	.profile-header-info {
		font-size: 14px;
		color: #9c6e28;
		font-weight: 600;
	}

	.profile-text {
		color: #a01a16;
		font-weight: 600;
		margin-bottom: 6px;
		text-transform: uppercase;
	}

	.profile-text-info {
		color: #a01a16;
		font-weight: 600;
		margin-bottom: 6px;

	}

</style>
