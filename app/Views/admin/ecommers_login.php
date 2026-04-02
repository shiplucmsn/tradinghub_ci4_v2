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
<div class="col-md-10 col-md-offset-1" style="margin-top: 3%;">
        <div ><?php echo session()->getFlashdata('successMsg');?></div>
        <div style="clear:both"></div>
    </div>
	<div class="container-fluid">
		<!-- Modal -->
		<div id="login_module" class="modal fade in" role="dialog" data-keyboard="false" data-backdrop="static">
			<div class="modal-dialog">
				<!-- Modal content-->
				<div class="modal-content" style="margin-top: 20%;">                
					<div class="modal-body" style="padding:0px;">
						<div class="col-md-6">
							<p class="modulelogin"> <span id="modulename"></span> Ecommerce Admin Login</p>
						</div>						
						<div class="panel panel-default" style="padding:35px 30px 30px 30px; margin-bottom:0px;">							
							<div class="panel-body">
								<form role="form" action="<?php echo base_url('admin/ecommerceLogin');?>" method="POST" accept-charset="UTF-8">
									<fieldset>
										<div class="form-group ">
											<div class="input-group">
												<span class="input-group-addon"><i	class="glyphicon glyphicon-user"></i></span>
												<input class="form-control" id="username" placeholder="User Name / Email / Account Number" name="accountno"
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
        <script type="text/javascript">
            $(window).on('load',function(){
                $('#login_module').modal('show');                
            });
        </script>
	</div>
	
</body>

</html>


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
