<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $cname; ?></title>

	<!-- meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- css -->

	<script src="<?php echo base_url(); ?>assets/javascript/jquery-2.1.1.min.js" type="text/javascript"></script>

	<script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
	<link href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen" />

	<link rel="stylesheet" href="<?php echo base_url()?>assets/landingpage/css/animate.css">
	<link rel="stylesheet" href="<?php echo base_url()?>assets/landingpage/css/style.css">



</head>

<body>

	<div class="container-fluid">
		<div class="col-md-12">
			<div class="col-md-4 col-xs-6">
				<a href="<?php echo base_url('Admin/nevigation');?>">
					<img src="<?php echo base_url('uploads/images/company/'.$clogo);?>" class="loginimg" alt="">
				</a>
			</div>
			<div class="col-md-8 col-xs-6">
				<div class="dropdown pull-right">
					<a class="dropdown-toggle loginname" type="button" data-toggle="dropdown"><?php echo session()->get('storename'); ?> <span
							class="glyphicon glyphicon-user"></span>
						<span class="caret"></span></a>
					<ul class="dropdown-menu">
						<li><a href="<?php echo base_url('administration/logout');?>">Logout</a></li>
					</ul>
				</div>
			</div>
		</div>
	
		<div class="col-md-12 margin">
			<div class="col-md-10 col-md-offset-1">
				<div ><?php echo session()->getFlashdata('successMsg');?></div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="#" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('settings');">
						<img src="<?php echo base_url('assets/nevigation/settings.png')?>" alt="" style="height:70px;">
						<p>Settings</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="#" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('pos');" >
						<img src="<?php echo base_url('assets/nevigation/pos.png')?>" alt=" " style="height:70px;">
						<p>POS</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('manager');">
						<img src="<?php echo base_url('assets/nevigation/manager.png')?>" alt=" " style="height:70px;">
						<p>POS Manager</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('customers');">
						<img src="<?php echo base_url('assets/nevigation/customers.png')?>" alt=" "
							style="height:70px;">
						<p>Customers</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('invoice');">
						<img src="<?php echo base_url('assets/nevigation/invoice.png')?>" alt=" " style="height:70px;">
						<p>Invoicing</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('employee');">
						<img src="<?php echo base_url('assets/nevigation/customers.png')?>" alt=" "
							style="height:70px;">
						<p>Employee</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('order');">
						<img src="<?php echo base_url('assets/nevigation/order.png')?>" alt=" " style="height:70px;">
						<p>Orders</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('inventory');">
						<img src="<?php echo base_url('assets/nevigation/inventory.png')?>" alt=" "
							style="height:70px;">
						<p>Inventory</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('supplier');">
						<img src="<?php echo base_url('assets/nevigation/supplier.png')?>" alt=" " style="height:70px;">
						<p>Suppliers</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('human_resources');">
						<img src="<?php echo base_url('assets/nevigation/human_resources.png')?>" alt=" "
							style="height:70px;">
						<p>Human Resources</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('payroll');">
						<img src="<?php echo base_url('assets/nevigation/payroll.png')?>" alt=" " style="height:70px;">
						<p>Payroll</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('accounts');">
						<img src="<?php echo base_url('assets/nevigation/account.png')?>" alt=" " style="height:70px;">
						<p>Accounts</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('ecommerce');">
						<img src="<?php echo base_url('assets/nevigation/e-commerce.png')?>" alt=" "
							style="height:70px;">
						<p>E-commerce</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('warehouse');">
						<img src="<?php echo base_url('assets/nevigation/warehouse.png')?>" alt=" "
							style="height:70px;">
						<p>Warehousing</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('delivery');">
						<img src="<?php echo base_url('assets/nevigation/delivery.png')?>" alt=" " style="height:70px;">
						<p>Delivery</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('budget');">
						<img src="<?php echo base_url('assets/nevigation/budget.png')?>" alt=" " style="height:70px;">
						<p>Budget vs Sales</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('project');">
						<img src="<?php echo base_url('assets/nevigation/project.png')?>" alt=" " style="height:70px;">
						<p>Projects</p>
					</a>
				</div>
				<div class="col-md-2 col-md-2 col-sm-6 col-xs-6" style="padding:5px;">
					<a href="" class="btn btn-custom btn-block btn-lg text-center buttoniconone" data-toggle="modal" data-target="#login_module" onclick="changeid('marketing');">
						<img src="<?php echo base_url('assets/nevigation/marketing.png')?>" alt=" "
							style="height:70px;">
						<p>Marketing</p>
					</a>
				</div>
			</div>
			<script>
				function changeid(value) 
				{
					$('#modulelogin').attr("value",value);
					$('#modulename').text(value);
					if(value =='customers'){
						$('#username').attr("placeholder",'User Name');
					}else if(value =='supplier'){
						$('#username').attr("placeholder",'User Name');
					}
					else if(value =='marketing'){
						$('#username').attr("placeholder",'User Name');
					}				
					else{
						$('#username').attr("placeholder",'Account No.');
					}
				}	 
			</script>
		</div>
		<!-- Modal -->
		<div id="login_module" class="modal fade" role="dialog">
			<div class="modal-dialog">
				<!-- Modal content-->
				<div class="modal-content">					 
					<div class="modal-body" style="padding:0px;">
						<div class="col-md-6">
							<p class="modulelogin"> <span id="modulename"></span> Login</p>
						</div>
						<div class="col-md-6">
							<div  class="pull-right closemodal" data-dismiss="modal" aria-hidden="true">×</div>
						</div>
						<div class="panel panel-default" style="padding:35px 30px 30px 30px; margin-bottom:0px;" >
							
							<div class="panel-body">
								<form role="form" action="<?php echo base_url('admin/loginModule');?>" method="POST" accept-charset="UTF-8">
									<fieldset>
										<div class="form-group ">
											<div class="input-group">
												<span class="input-group-addon"><i	class="glyphicon glyphicon-user"></i></span>
												<input class="form-control" id="username" placeholder="Account Number" name="accountno"
													type="text" autofocus="" autocomplete="off">
											</div>
										</div>
										<div class="form-group">
											<div class="input-group">
												<span class="input-group-addon"><i
														class="glyphicon glyphicon-eye-close"></i></span>
												<input class="form-control" placeholder="Password" name="password"
													type="password" autocomplete="off">
											</div>
										</div>
										<input class="form-control" id="modulelogin" name="modulelogin" value="" type="hidden" autocomplete="off">
										<button type="submit" class="btn btn-primary btn-block">Login</button>
									</fieldset>
								</form>
								 
							</div>
						</div>
					</div>
					 
				</div>

			</div>
		</div>
	</div>
	
</body>

</html>

<script>
	$(document).ready(function(){	
		$(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function(){
		$(".alertDismissible").slideUp(1000);
		});
	});
</script>

<style>
	body {
		background-image: linear-gradient(-62deg, #0066CC 50%, #053361 100%);
		height: 100%;
		margin: 0;
		background-repeat: no-repeat;
		background-attachment: fixed;
	}

	.buttoniconone {
		font-size: 18px;
		box-shadow: 3px 5px 9px grey;
		padding: 11px;
		/* font-family: cursive; */
		margin-bottom: 15px;
	}

	.btn-custom {
		color: #fff;
		background-color: #015db9;
		border-color: #015ebb;
	}

	 a:hover {
		color: #fff !important;
	}

	.margin {
		margin-top: 40px;
	}

	.dropdown-menu>li>a:hover {

		text-decoration: none;
		background-color: #015db9;
	}

	.loginname {
		color: #fff;
		cursor: pointer;
	}

	.modal-backdrop {
		z-index: auto;
	}
	.loginimg{
		height:60px;
	}
	/* modal */
	.panel-default {
		border-color: #013082 !important;
	}
	.panel { 
		background-color: #013082 !important;
	
	}
	.btn-primary{
		background: #3ae2da;
		border: 1px solid #3ae2da;
	}
	.btn-primary:hover{
		background: #3ae2da;
		border: 1px solid #3ae2da;
		font-weight: 600;
	}
	.modal-dialog {
		width: 35%; 
	}
	.modulelogin{
		color: #fff;   
		font-weight: 600;
		text-transform: capitalize;
		padding-left: 14px;
		padding:10px;
		 
	}
	.closemodal{
		color: #fff;
		padding: 4px;
		font-size: 20px;
		font-weight: 600;
		cursor: pointer;
	}

	
	@media only screen and (max-width: 768px) {
		.margin {
			margin-top: 60px !important;
		}
		.modal-dialog {
			width: 100% !important; 
		}
	}
	@media only screen and (max-width: 412px) {
		 
		.loginimg{
			width:100%;
		}
		.modal-dialog {
			width: 100% !important; 
		}
	}
	
</style>
