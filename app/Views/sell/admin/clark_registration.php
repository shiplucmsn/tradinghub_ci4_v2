<div>
	<?php
 if($clarkUpdate->getNumRows()>0){
	 foreach($clarkUpdate->getResult() as $clarkData);
	//  echo "<pre>";
	//  print_r($clarkData);
	 $clark_id=$clarkData->id;
	 $username=$clarkData->username;
	 $email=$clarkData->email;
	 $clark_mobile=$clarkData->clark_mobile;
	 $clark_type=$clarkData->clark_type;
	 $gender=$clarkData->gender;
	 $age=$clarkData->age;
	 $clark_number=$clarkData->clark_number;
	 $dateofbirth=$clarkData->dateofbirth;
	 $password=$clarkData->pass_hints;
	 $gross_salary=$clarkData->gross_salary;
	 $commission=$clarkData->commission;
	 $allowance=$clarkData->allowance;
	 $address=$clarkData->address;
	 $tax_value=$clarkData->tax_value;
	 $providentFund=$clarkData->providentFund;
	 $providentFundValue=$clarkData->providentFundValue;
	 $sales_con_pro_fund=$clarkData->sales_con_pro_fund;
	 $sales_con_fund_status=$clarkData->sales_con_fund_status;

	 $settings=$clarkData->settings;
	 $invoicing=$clarkData->invoicing;
	 $suppliers=$clarkData->suppliers;
	 $e_commerce=$clarkData->e_commerce;
	 $projects=$clarkData->projects;
	 $pos=$clarkData->pos;
	 $employee=$clarkData->employee;
	 $human_esources=$clarkData->human_esources;
	 $warehousing=$clarkData->warehousing;
	 $marketing=$clarkData->marketing;
	 $pos_manager=$clarkData->pos_manager;
	 $order=$clarkData->order;
	 $payroll=$clarkData->payroll;
	 $delivery=$clarkData->delivery;
	 $customers=$clarkData->customers;
	 $inventory=$clarkData->inventory;
	 $budget_sales=$clarkData->budget_sales;
	 $accounts=$clarkData->accounts;
	 $employeeImage=$clarkData->employeeImage;
	 
	//  echo "<pre>";
	//  print_r($clarkData);
 }else{
	 $clark_id='';
	 $username= set_value('username');
	 $clark_mobile='';
	 $clark_type='';
	 $gender='';
	 $dateofbirth='';
	 $clark_number='';
	 $age='';
	 $gross_salary='';
	 $commission='';
	 $allowance='';
	 $address='';
	 $tax_value=0;
	 $providentFund=0;
	 $providentFundValue=0;
	 $sales_con_pro_fund=0;
	 $sales_con_fund_status=0;
	 $email= set_value('email');
	 $password= set_value('password');
	 $style= 'style="display:none"';

	 $settings='';
	 $invoicing='';
	 $suppliers='';
	 $e_commerce='';
	 $projects='';
	 $pos='';
	 $employee='';
	 $human_esources='';
	 $warehousing='';
	 $marketing='';
	 $pos_manager='';
	 $order='';
	 $payroll='';
	 $delivery='';
	 $customers='';
	 $inventory='';
	 $budget_sales='';
	 $accounts='';
	 $employeeImage='';
	 
 }
 ?>
	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-6">
				<h1 class="">Employee registration information </h1>
			</div>
			<div class="col-md-6">
				<a href="<?php echo base_url('sell/clark_list');?>" class="btn btn-success pull-right"
					style="margin-top: 30px;"><span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
					Employee List</a>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>
	<!-- /.row -->
	<div class="row">
		<div class="col-lg-12">
			<div class="panel-body" style="border: 1px solid #93bf9369; border-radius: 10px;margin-bottom: 20px;">
				<?php echo form_open_multipart('');?>
				<div class="col-md-8" style="border-right:1px solid #79554826;">
					<h2>User Details</h2>
					<div class="col-md-6 row">
						<div class="form-group">
							<label for="employeeImage"
								class="control-label">Empoloye Photo</label>
							<div>
								<input class="form-control" type="file" name="employeeImage">
							</div>
							<?php if ($employeeImage != "") { ?>
							<div class="">
								<img src="<?php echo base_url() ?>uploads/images/employee/<?php echo $employeeImage; ?>"
									style="height:50px; width:20%;" />
							</div>
							<?php } ?>
						</div>
						<div class="form-group">
							<label class="control-label" for="username">Employee Name<span class="required">*</span>
							</label>
							<input type="text" name="username" id="username" required class="form-control"
								placeholder='Employee Name' value="<?php echo $username; ?>"
								onFocus="this.placeholder=''" onBlur="this.placeholder='Employee Name'">
							<?php echo form_error('username', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
						</div>

						<div class="form-group">
							<label class="control-label " for="first-name">Mobile No.</label>
							<input type="text" name="mobileno" class="form-control" placeholder='Mobile No'
								value="<?php echo $clark_mobile; ?>" onFocus="this.placeholder=''"
								onBlur="this.placeholder='Mobile No'">
						</div>
						<div class="form-group">
							<label class="control-label" for="first-name">Gender </label>
							<select name="gender" class="form-control" id="gender">
								<option <?php echo ($gender == 'male')? 'selected': ''; ?> value="male">Male</option>
								<option <?php echo ($gender == 'female')?'selected': ''; ?> value="female">Female
								</option>
								<option <?php echo ($gender == 'common')?'selected': ''; ?> value="common">Common
								</option>
							</select>
						</div>
						<div class="form-group">
							<label class="control-label" for="last-name">Employee Type<span class="required">*</span>
							</label>
							<select name="clarktype" class="form-control" id="userRoll">
								<option <?php echo ($clark_type == 'Full Time')?'selected': ''; ?> value="Full Time">
									Full Time</option>
								<option <?php echo ($clark_type == 'Part Time')?'selected': ''; ?> value="Part Time">
									Part Time</option>
							</select>
						</div>
						<div class="form-group">
							<label class="control-label " for="first-name">Commission </label>
							<div style="clear:both"></div>
							<label class="radio-inline"><input type="radio"
									<?php echo ($commission == 0)?'checked': ''; ?> value="0"
									name="commission">No</label>
							<label class="radio-inline"><input type="radio"
									<?php echo ($commission == 1)?'checked': ''; ?> value="1"
									name="commission">Yes</label>
							<!-- <input type="text" name="commission" class="form-control" placeholder='commission'
								value="<?php //echo $commission; ?>" onFocus="this.placeholder=''"
								onBlur="this.placeholder='commission'"> -->
						</div>

					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label class="control-label " for="first-name">Gross Salary <span
									class="text-danger">*</span></label>
							<input type="text" required name="gross_salary" onkeyup="grossSalary(this.value)"
								class="form-control" placeholder='Gross Salary' value="<?php echo $gross_salary; ?>">
						</div>
						<div class="form-group">
							<label class="control-label " for="first-name"><?php echo $income_tax_name; ?>
								(<?php echo $income_tax_value; ?>%)</label>
							<input type="text" readonly id="tax_value" name="tax_value" class="form-control"
								placeholder='%' value="<?php echo $tax_value; ?>">
							<input type="hidden" value="<?php echo $income_tax_value; ?>" id="gst_tax_value" />
							<input type="hidden" value="<?php echo $provident_fund_setting; ?>" id="provident_fund" />

						</div>
						<div class="form-group">
							<label class="control-label " for="first-name">Default Provident Fund
								(<?php echo $provident_fund_setting; ?>%)</label>
							<input type="number" readonly name="providentFundValue" id="providentFundValue"
								class="form-control" placeholder='%' value="<?php echo $providentFundValue; ?>">
						</div>
						<?php 
						if($sales_con_fund_status == 1){
							$displayStyle="display:block";
							$checkedValue = "checked";
						}else{
							$displayStyle="display:none";
							$checkedValue = "";
						}
						?>
						<div class="form-group">
							<label class="control-label " for="first-name">Sales contributation ( Provident Fund)
								(<?php echo $sales_con_pro_fund; ?>%) &nbsp; <input class="pull-right" type="checkbox"
									<?php echo $checkedValue; ?> name="sales_con_fund_status" id="sales_con_fund_status"
									value="1"></label>
							<input type="number" style="<?php echo $displayStyle; ?>" name="sales_con_pro_fund"
								id="sales_con_pro_fund" class="form-control" placeholder='%'
								value="<?php echo $sales_con_pro_fund; ?>">
						</div>
						<script>
							$(document).ready(function () {
								$('input[type="checkbox"]').click(function () {
									if ($(this).prop("checked") == true) {
										//console.log("Checkbox is checked.");
										$("#sales_con_pro_fund").show(500);
									} else if ($(this).prop("checked") == false) {
										$("#sales_con_pro_fund").hide(500);
									}
								});
							});

							function grossSalary(grossValue) {
								var tax_value = $("#gst_tax_value").val();
								var providentFund = $("#provident_fund").val();
								gVgalue = (grossValue * tax_value) / 100;
								dGV = (grossValue - gVgalue);
								proVgalue = (dGV * providentFund) / 100;
								//alert(gVgalue);
								$("#tax_value").val(gVgalue);
								$("#providentFundValue").val(proVgalue);
							}

						</script>



						<div class="form-group">
							<label class="control-label " for="first-name">Allowance</label>
							<input type="text" name="allowance" class="form-control" placeholder='Allowance'
								value="<?php echo $allowance; ?>" onFocus="this.placeholder=''"
								onBlur="this.placeholder='Allowance'">
						</div>

					</div>
					<div class="col-md-11 row">
						<div class="form-group">
							<label class="control-label " for="first-name">Address</label>
							<textarea class="form-control" name="address"
								placeholder="Address"><?php echo $address; ?></textarea>
						</div>
					</div>
					<div class="col-md-11 row">
						<div class="form-group">
							<div class="col-md-12"> <label class="control-label " for="Access">Access</label> </div>
							<div class="col-md-3">

								<input type="checkbox" name="settings" value="1" <?php if($settings==1){ echo 'checked';} ?> >&nbsp;&nbsp; Settings<br>
								<input type="checkbox" name="invoicing" value="1" <?php if($invoicing==1){ echo 'checked';} ?>>&nbsp;&nbsp;Invoicing<br>
								<input type="checkbox" name="suppliers" value="1" <?php if($suppliers==1){ echo 'checked';} ?>>&nbsp;&nbsp;Suppliers<br>
								<input type="checkbox" name="e_commerce" value="1" <?php if($e_commerce==1){ echo 'checked';} ?>>&nbsp;&nbsp;E-Commerce<br>
								<input type="checkbox" name="projects" value="1" <?php if($projects==1){ echo 'checked';} ?>>&nbsp;&nbsp;Projects<br>
							</div>
							<div class="col-md-3">
								<input type="checkbox" name="pos" value="1" <?php if($pos==1){ echo 'checked';} ?>>&nbsp;&nbsp;POS<br>
								<input type="checkbox" name="employee" value="1" <?php if($employee==1){ echo 'checked';} ?>>&nbsp;&nbsp;Employee<br>
								<input type="checkbox" name="human_esources" value="1" <?php if($human_esources==1){ echo 'checked';} ?>>&nbsp;&nbsp;Human
								Resources<br>
								<input type="checkbox" name="warehousing" value="1" <?php if($warehousing==1){ echo 'checked';} ?>>&nbsp;&nbsp;Warehousing<br>
								<input type="checkbox" name="marketing" value="1" <?php if($marketing==1){ echo 'checked';} ?>>&nbsp;&nbsp;Marketing<br>
							</div>
							<div class="col-md-3">
								<input type="checkbox" name="pos_manager" value="1" <?php if($pos_manager==1){ echo 'checked';} ?>>&nbsp;&nbsp;POS
								Manager<br>
								<input type="checkbox" name="order" value="1" <?php if($order==1){ echo 'checked';} ?>>&nbsp;&nbsp;Order<br>
								<input type="checkbox" name="payroll" value="1" <?php if($payroll==1){ echo 'checked';} ?>>&nbsp;&nbsp;Payroll<br>
								<input type="checkbox" name="delivery" value="1" <?php if($delivery==1){ echo 'checked';} ?>>&nbsp;&nbsp;Delivery<br>
							</div>
							<div class="col-md-3">
								<input type="checkbox" name="customers" value="1" <?php if($customers==1){ echo 'checked';} ?>>&nbsp;&nbsp;Customers<br>
								<input type="checkbox" name="inventory" value="1" <?php if($inventory==1){ echo 'checked';} ?>>&nbsp;&nbsp;Inventory<br>
								<input type="checkbox" name="budget_sales" value="1" <?php if($budget_sales==1){ echo 'checked';} ?>>&nbsp;&nbsp;Budget
								vs
								Sales<br>
								<input type="checkbox" name="accounts" value="1" <?php if($accounts==1){ echo 'checked';} ?>>&nbsp;&nbsp;Accounts<br>
							</div>
						</div>
					</div>
				</div>

				<?php 
					function generateCode($limit){
					$code = '';
					for($i = 0; $i < $limit; $i++) { $code .= mt_rand(0, 9); }
					return $code;
					}
					
				?>
				<div class="col-md-4">
					<h2>Login Details</h2>
					<div class="form-group">
						<label class="control-label" for="first-name">Employee/Terminal ID </label>
						<input type="text"  value="<?php if($clark_number){ echo $clark_number;}else{echo generateCode(7);}  ?>" name="clark_number" class="form-control"
							placeholder='Employee ID' onFocus="this.placeholder=''"
							onBlur="this.placeholder='Employee ID'">
						<?php echo form_error('clark_number', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
					</div>

					<div class="form-group">
						<label class="control-label" for="last-name">Email<span class="required">*</span>
						</label>
						<input type="email" name="email" required class="form-control" placeholder='Login Email'
							onFocus="this.placeholder=''" value="<?php echo $email; ?>"
							onBlur="this.placeholder='Login Email'">
						<?php echo form_error('email', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
					</div>
					<div class="form-group">
						<label class="control-label">Password<span class="required">*</span>
						</label>
						<input type="password" name="password" class="form-control " placeholder='Password'
							onFocus="this.placeholder=''" onBlur="this.placeholder='Password'"
							value="<?php echo $password; ?>" required>
						<?php echo form_error('password', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
					</div>
					<div class="form-group">
						<label for="middle-name" class="control-label ">Confirm
							Password<span class="required">*</span></label>
						<input type="password" name="confirmpassword" required class="form-control"
							placeholder='Confirm Password' onFocus="this.placeholder=''"
							onBlur="this.placeholder='Confirm Password'" value="<?php echo $password; ?>">
						<?php echo form_error('confirmpassword', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
					</div>


				</div>
				<div class="col-md-12 ">
					<div class="form-group">
						<div class="col-md-12 col-xs-12 row">
							<input type="hidden" name="clark_id" value="<?php echo $clark_id; ?>">
							<input type="hidden" name="stillemployeeImage" value="<?php echo $employeeImage; ?>">
							<!-- <input type="reset" class="btn btn-danger pull-left" value="Reset"> -->
							<button type="submit" value="submit" name="registration" class="btn btn-primary"><span
									class="glyphicon glyphicon-saved" aria-hidden="true"></span> Save
								Informations</button>
						</div>
					</div>
					<?php echo form_close();?>
				</div>
			</div>
		</div>
	</div>
	<!-- /#page-wrapper -->
