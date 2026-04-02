<div class="col-md-12">
<br> 
 
<div class="col-md-12">
	<br>
	<div class="well">
		<div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
		<table id="example" class="table" style="width:100%">
			<thead>
				<tr>
					<th>#</th>
					<th class="text-primary">Customer</th>
					<th class="text-primary">Username/Pass</th>
					<th>Mobile </th>
					<th>Creator </th>
					<th>Create at </th>
					<th>Update at </th>
					<th>Actions</th>

				</tr>
			</thead>
			<tbody>
				<?php  
                    foreach($allcustomer as $key=>$value){  ?>
				<tr>
					<td><?php echo $key+1; ?></td>
					<td class="text-primary"><?php echo $value->customername; ?></td>
					<td><?php echo $value->username; ?>/<?php echo $value->passwordhint; ?></td>
					<td><?php echo $value->customermobile; ?></td>
					<td><?php
					 $name=$value->clUsername;
					 if($name){
						 echo $name;
					 }else{
						echo "Super Admin";
					 }
					 
					?></td>
					<td><?php echo $value->create_at; ?></td>
					<td><?php echo $value->updated_at; ?></td>
					<td>
						<?php if($value->username){ ?>
						<a type="text" href="<?php echo base_url('Admin/customerDetailsReport/').$value->id; ?>"
							class="btn btn-primary  btn-sm">Details</a>
						<?php } ?>
					 
						 
					</td>
				</tr>
				<?php } ?>

			</tbody>
		</table>
		<script>
			function customerValue(id) {
				$('#customer_id').val(id);
			}
			function updateCustomer(id) {
				axios({
						method: 'post',
						url: "<?php echo base_url('Customer/updateCustomer/'); ?>" + id,
					})
					.then(function (response) {
						var obj = response.data;
						//console.log(obj);
						Html = `                            
                            <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input required type="text" class="form-control" id="customername" value="${obj.customername}" name="customername" placeholder="Name">
                                <input type="hidden" class="form-control" id="customerId" value="${obj.id}" name="customerId" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <label for="name">Login Username <span class="text-danger">*</span></label>
                                <input required type="text" class="form-control" id="username" value="${obj.username}" name="username" placeholder="Username">
                            </div>
                            <div class="form-group">
                                <label for="name">Login Password <span class="text-danger">*</span></label>
                                <input required type="password" class="form-control" id="password" value="${obj.passwordhint}" name="password" placeholder="Password">
                            </div>
                            <div class="form-group">
                                <label for="mobile">Mobile <span class="text-danger">*</span></label>
                                <input required type="number" step="any" class="form-control" id="customermobile" value="${obj.customermobile}" name="customermobile" placeholder="Mobile">
                            </div>
                            
                            <div class="form-group">
                                <label for="name">Date of birth</label>
                                <input type="date" class="form-control" id="dateOfbirth" value="${obj.dateOfbirth}" name="dateOfbirth" placeholder="Date of birth">
                            </div>
                        
                            <div class="form-group">
                                <label for="name">Website</label>
                                <input type="text" class="form-control" id="website" name="website" value="${obj.website}" placeholder="Website">
                            </div>
                            <div class="form-group">
                                <label for="name">City</label>
                                <input type="text" class="form-control" id="city" name="city" value="${obj.city}" placeholder="City">
                            </div>
                            
                            <div class="form-group">
                                <label for="name">State</label>
                                <input type="text" class="form-control" id="state" name="state" value="${obj.state}" placeholder="State">
                            </div>
                            <div class="form-group">
                                <label for="name">Zip</label>
                                <input type="text" class="form-control" id="zip" name="zip" value="${obj.zip}" placeholder="Zip">
                            </div>
                            <div class="form-group">
                                <label for="name">Profile Picture <span class="text-danger">( jpg, jpeg, png, gif )</span></label>
                                <input type="file" class="form-control" id="file" name="file" value="${obj.picture}" placeholder="Profile Picture">
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6">
                        
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input  type="email" class="form-control" id="customeremail" value="${obj.customeremail}" name="customeremail" placeholder="Email">
                            </div>
                            
                            <div class="form-group">
                                <label for="name">Company Name</label>
                                <input type="text" class="form-control" id="companyname" value="${obj.companyname}" name="companyname" placeholder="Company Name">
                            </div>
                        
                            <div class="form-group">
                                <label for="name">Contact Person</label>
                                <input type="text" class="form-control" id="contactPerson" value="${obj.contactPerson}" name="contactPerson" placeholder="Contact Person">
                            </div>
                          
                            <div class="form-group">
                                <label for="mobile">Phone </label>
                                <input type="number" step="any" class="form-control" id="phone" name="phone" value="${obj.phone}" placeholder="Phone">
                            </div>
                            <div class="form-group">
                                <label for="name">TAX Number</label>
                                <input type="text" class="form-control" id="taxNumber" name="taxNumber" value="${obj.taxNumber}" placeholder="TAX Number">
                            </div>
                            <div class="form-group">
                                <label for="name">REGISTRATION NO</label>
                                <input type="text" class="form-control" id="registrationNumber" value="${obj.registrationNumber}" name="registrationNumber" placeholder="REGISTRATION NO">
                            </div>                    
                            <div class="form-group">
                                <label for="name">Customer Type</label>
                                <select  type="number" class="form-control" id="customerType" name="customerType">
                                <option value="${obj.customerType}">${obj.typeName}</option>
                                    <?php foreach($customertypedata as $value){  ?>
                                    <option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
                                    <?php } ?>
                                </select>

                              </div>
                             <div class="form-group">
                                <label for="name">Assain Person</label>
                                <select  type="number" class="form-control" id="employee_id" name="employee_id">
                                <option value="${obj.employee_id}">${obj.clUsername}</option>
                                    <?php foreach($employees as $value){  ?>
                                    <option value="<?php echo $value->id; ?>"><?php echo $value->username; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="address">Address One</label>
                                <textarea class="form-control" rows="2" id="customeraddress" name="customeraddress">${obj.customeraddress}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="address">Address Two</label>
                                <textarea class="form-control" rows="2" id="customeraddressTwo" name="customeraddressTwo">${obj.customeraddressTwo}</textarea>
                            </div>
							<input type="hidden" class="form-control" id="access_id" value="${obj.access_id}" name="access_id">
                        </div>`;
						$("#updatehtmlform").html(Html);
					});
			}

		</script>
		<!-- Modal Customer -->
		<div class="modal fade-scale" id="employeeAssaign" tabindex="-1" role="dialog"
			aria-labelledby="employeeAssaign">
			<div class="modal-dialog" role="document">
				<form method="post" action="<?php echo base_url('CustomerController/assaignEmployee'); ?>">
					<div class="modal-content">
						<div class="modal-header" style="padding: 11px 0px 0px 0px;">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
									aria-hidden="true">&times;</span></button>
						</div>
						<div class="modal-body">
							<div class="col-lg-12 col-md-12 col-sm-12">

								<div class="form-group">
									<label for="address">Choose Employee</label>
									<input type="hidden" name="customer_id" id="customer_id" value="" />
									<select class="form-control" name="employee_id">
										<?php foreach($employees as $value){ ?>
										<option value="<?php echo $value->id; ?>">
											<?php echo $value->username; ?></option>
										<?php } ?>
									</select>
								</div>

							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
								<button type="submit" class="btn btn-primary">Save Informations</button>
							</div>
						</div>
				</form>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function () {
			$('#example').DataTable({
				"pageLength": 10
			});
		});

	</script>


</div>
</div>

 
<script>
	$("#customerform").submit(function (event) {
		axios({
				method: 'post',
				url: "<?php echo base_url('Admin/createCustomerInsert'); ?>",
				data: new FormData(this),
			})
			.then(function (response) {
				// console.log(response.data);
				if (response.data == 'exists') {
					toastr.warning('Customer Already Exists!')
				}
				if (response.data == 'picturepro') {
					toastr.warning('Please upload (jpg, png, JPEG) file')
				}
				if (response.data == 'success') {
					toastr.success(' Customer Added success fully', {
						timeOut: 5000
					});
					// $("#example").ajax.reload();
					setTimeout(() => {
						location.reload();
					}, 1000);
					$("#customerform")[0].reset();
					$('#myModal').modal('hide');
				}
				if (response.data == 'empty') {
					toastr.error('Please fill up required field!')
				}

			});

		event.preventDefault();
	});

</script>
<!---------------------- End Modal ------------------>

<!---------------------- Start Modal ------------------>

<!-- Update Customer -->
<div class="modal fade-scale" id="myModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<form method="post" id="customerformUpdate">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
							aria-hidden="true">&times;</span></button>
					<span style="font-size:18px; " class="modal-title" id="myModalLabel">Update Customer</span>
				</div>
				<div class="modal-body" id="updatehtmlform">

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Update Informations</button>
				</div>
			</div>
		</form>
	</div>
</div>
<script>
	$("#customerformUpdate").submit(function (event) {
		axios({
				method: 'post',
				url: "<?php echo base_url('Admin/createCustomerUpdate'); ?>",
				data: new FormData(this),
			})
			.then(function (response) {
				if (response.data == 'exists') {
					toastr.warning('Customer Already Exists!')
				}
				if (response.data == 'picturepro') {
					toastr.warning('Please upload (jpg, png, JPEG) file')
				}
				if (response.data == 'success') {
					toastr.success(' Customer Update success fully', {
						timeOut: 5000
					});
					// $("#example").ajax.reload();
					setTimeout(() => {
						location.reload();
					}, 1000);
					$("#customerform")[0].reset();
					$('#myModal').modal('hide');
				}
				if (response.data == 'empty') {
					toastr.error('Please fill up required field!')
				}

			});

		event.preventDefault();
	});

</script>
<!---------------------- End Modal ------------------>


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

	.input-lg {
		height: 60px;
		font-size: 20px;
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
