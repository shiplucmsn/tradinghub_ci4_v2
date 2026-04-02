<!DOCTYPE html>
<html lang="en">
<head>
	<title>
		<?php echo $title; ?>
	</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"> 
	<link href="<?php echo base_url()?>assets/pos/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet"> 
	<link href="<?php echo base_url()?>assets/pos/dist/css/sb-admin-2.css" rel="stylesheet"> 
	<style>
		body {
			background-image: linear-gradient(-62deg, #3ca8f5 0%, #5c2d73 100%);
			height: 100%;
			margin: 0;
			background-repeat: no-repeat;
			background-attachment: fixed;
			padding-top: 80px;
		}
	</style>
</head>
<body>
	<div class="container">
											 
		<div class="row">
			<h1 class="text-center" style="color:white;">WELCOME TO <?php echo $cname; ?> SUPER ADMIN</h1>
			<br /><br />
			<div class="col-md-4 col-sm-6 col-lg-4 col-xs-12 col-md-offset-4 col-sm-offset-3">
				<div class=" panel panel-default" style="padding:20px 15px 15px 15px;">
					<div class="panel-body">
						<?php echo session()->getFlashdata('msg');?>
						<form role="form" action="<?php echo base_url("administration/userLogin"); ?>" method="POST"
							accept-charset="UTF-8">
							<fieldset>
								<div class="form-group">
									<input class="form-control" placeholder="Email Address"  name="username"  type="email" autofocus autocomplete="off">
								</div>
								<div class="form-group">
									<input class="form-control" placeholder="Password" name="password"  type="password"  autocomplete="off">
								</div>
								<!-- Change this to a button or input when using this as a form -->
								<button type="submit" class="btn   btn-success btn-block">Login</button>
							</fieldset>
						</form>
					</div>
				</div>
				<div style="color:white">
					<h5> Email: admin@cmsn.com </h5>
					<h5> password: 123456</h5>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
