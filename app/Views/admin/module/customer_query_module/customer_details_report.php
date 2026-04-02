<br>

<div class="col-md-12">
	<!-- image -->
	<div class="col-md-2 col-xs-12 well imgprint">
		<?php if($customerinfo->picture){  ?>
		<img width="100%" style="height: 140px;"
			src="<?php echo base_url('uploads/customers/').$customerinfo->picture; ?>" />
		<?php }else{  ?>
		<img width="100%" src="<?php echo base_url('asset/images/default.jpg'); ?>" />
		<?php } ?>
	</div>
	<!-- print -->
	<div class="col-md-10 print">
		<a href="<?php echo base_url('Admin/customerDetailsPrint/'.$id);?>" class="btn btn-sm btn-info pull-right"
			style="cursor:pointer"><i class="fa fa-print"></i> Print
		</a>
	</div>
	<div class="clearfix"></div>
	<!-- address -->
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

<div class="col-md-12 invoiceprint">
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
						<a class="btn btn-info btn-xs"
							href="<?php echo base_url('Admin/invoicedetails/').$value->id.'/'.$uri; ?>">Invoice</a>
					</td>

				</tr>
				<?php } ?>
			</tbody>
		</table>

	</div>
</div>


<script>
	function customerreportprint() {

		window.print();

	}

</script>
<style>
	@media print {

		.nav_menu {
			display: none !important;
		}

		.left-side {
			display: none !important;
		}

		#side-menu {
			display: none !important;
		}

		.print {
			display: none !important;
		}

		.addressone {
			width: 25%;
			float: left;
		}

		.imgprint {
			width: 25%;

		}

		.invoiceprint {
			width: 100%;
		}

		.footeroptions {
			display: none !important;
		}
	}

</style>
