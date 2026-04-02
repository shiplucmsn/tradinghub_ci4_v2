<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $cname; ?></title>

	<!-- meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- css -->
	<link href="<?php echo base_url()?>assets/pos/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<link rel="stylesheet" href="<?php echo base_url()?>assets/landingpage/css/animate.css">
	<link rel="stylesheet" href="<?php echo base_url()?>assets/landingpage/css/style.css">


</head>
<style>
	.panel-default {
		border-color: #013082 !important;
	}

	.panel {
		background-color: #013082 !important;

	}

	.btn-primary {
		background: #3ae2da;
		border: 1px solid #3ae2da;
	}

	.btn-primary:hover {
		background: #3ae2da;
		border: 1px solid #3ae2da;
		font-weight: 600;
	}

	.img_height img {
		height: 100px;
		width: 100%;
	}

	.img_height div {
		padding: 0px 30px;
	}
	.rightside{
		color: #fff;
		background-image: linear-gradient(-62deg, #3ca8f5 0%, #5c2d73 100%);
		height: 100%;
		margin: 0;
		background-repeat: no-repeat;
		background-attachment: fixed;
		min-height: 625px;
	}
	.rightsidemargin{
		padding-top:50px;
	}
	.right_text{
		font-size: 30px;
		font-weight: 600;
		padding: 20px 0px;
	}
</style>

<body>

	<div class="container-fluid">
		<div class="col-md-12">
			<div class="col-md-8">
				<!-- first line -->
				<div class="col-md-12">
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/settings.png')?>" alt="s">
							<div>Settings</div>
						</a>
					</div>

					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/pos.png')?>" alt="s">
							<div>POS</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/manager.png')?>" alt="s">
							<p>POS Manager</p>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/customer.jpg')?>" alt="s">
							<div>Customers</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/invoice.png')?>" alt="s">
							<div>Invoicing</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/employee.jpg')?>" alt="s">
							<div>Employee</div>
						</a>
					</div>
				</div>
				<!-- second line	  -->
				<div class="col-md-12">
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/order.png')?>" alt="s">
							<div>Orders</div>
						</a>
					</div>

					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/inventory.png')?>" alt="s">
							<div>Inventory</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/supplier.png')?>" alt="s">
							<div>Supplier </div>
						</a>
					</div>
					<div class="col-md-2" style="padding:0px">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/human_resources.png')?>" alt="s">
							<span>Human Resources</span>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/accounts.jpg')?>" alt="s">
							<div>Account</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/e-commerce.jpg')?>" alt="s">
							<p>E-commerce</p>
						</a>
					</div>
				</div>
				<!-- third line	 -->
				<div class="col-md-12">
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/warehouse.png')?>" alt="s">
							<div>Warehousing</div>
						</a>
					</div>

					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/delivery.png')?>" alt="s">
							<div>Delivery</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/budget.png')?>" alt="s">
							<p>Budget vs Sales </p>
						</a>
					</div>
					<div class="col-md-2" style="padding:0px">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/project.png')?>" alt="s">
							<div>Projects</div>
						</a>
					</div>
					<div class="col-md-2">
						<a href="" class="img_height">
							<img src="<?php echo base_url('assets/nevigation/marketing.png')?>" alt="s">
							<div>Marketing</div>
						</a>
					</div>

				</div>

			</div>
			<div class="col-md-4">
				<div class="rightside">
					
					<div class="rightsidemargin">
						<div class='text-center right_text'> CMSN BUSSINESS ERP </div>
						
						<div class="panel panel-default " style="padding:35px 30px 30px 30px;">
							<div class="panel-body">
								<form role="form" action="http://localhost/cmsnposbangladesh/admin/nevigation" method="POST"
									accept-charset="UTF-8">

									<fieldset>
										<div class="form-group ">
											<div class="input-group">
												<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
												<input class="form-control" placeholder="Account Number" name="number"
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

										<button type="submit" class="btn btn-primary btn-block">Login</button>
									</fieldset>
								</form>
								<p> <a href="" style="color:#fff;">Forget Password</a> </p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>

</html>
