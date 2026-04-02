<br>
<div class="row">
	<div class="col-md-12">
		<a href="<?php echo base_url('Ecommerce/manageCustomer'); ?>" class="btn-sm btn-info"><span
				class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
	</div>
	<div style="clear:both"></div><br />
	<div class="col-md-12">
		<div class="col-md-12 row"> 
				<div class="col-md-2">
					<p>
						<?php if($customerinfo->picture){  ?>
						<img width="100%" src="<?php echo base_url('uploads/customers/').$customerinfo->picture; ?>" />
						<?php }else{  ?>
						<img width="100%" src="<?php echo base_url('asset/images/default.jpg'); ?>" />
						<?php } ?>
					</p>
				</div>

				<div class="col-md-12">
					<div class="col-md-6">
						<div class="profile-header">Company name </div>
						<div class="profile-text"><?php echo $customerinfo->customername; ?> </div>

						<div class="profile-header">Registration NO </div>
						<div class="profile-text"><?php echo $customerinfo->registrationNumber; ?></div>

						<div class="profile-header">Website </div>
						<div class="text-danger"><?php echo $customerinfo->website; ?></div>

						<div class="profile-header">Phone </div>
						<div class="profile-text"><?php echo $customerinfo->phone; ?></div>
					</div>
					<div class="col-md-6">
						<div class="profile-header">Mobile </div>
						<div class="profile-text"><?php echo $customerinfo->customermobile; ?></div>

						<div class="profile-header">Tax Number </div>
						<div class="profile-text"><?php echo $customerinfo->taxNumber; ?></div>

						<div class="profile-header">Customer Type </div>
						<div class="profile-text"><?php echo $customerinfo->customerType; ?> </div>

						<div class="profile-header-info">Company contact person </div>
						<div style="color: #615656;font-weight: 600;"><?php echo $customerinfo->contactPerson; ?> </div>

						<div class="profile-header-info">Comapny Email </div>
						<div class="profile-text-info"><?php echo $customerinfo->customeremail; ?></div>
					</div>
				</div>
			 
			<div class="clearfix"></div>
			<div class="well">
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
</div>
