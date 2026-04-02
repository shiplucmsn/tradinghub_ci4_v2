<!DOCTYPE html>
<html lang="en">

<head>
	<title><?php echo $title; ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/css/loginpage.css');?>">
</head>

<body>
	<div class="container-fluid">
		<div class="row" id="block-one">
			<div class="col-md-5 col-xs-12">
		 		<div class="logolefttext">
					<h2 style="text-align: center;color:#22B14C"><b>Business Network</b></h2>
					<p style="text-align: center;"><b>Get Connected with your business buddies</b></p>
				</div>
			</div>
			<div class="col-md-6 col-xs-12 logocover">
				<div class="col-md-4 col-xs-12 loginlogo"> 
					<img src="<?php echo base_url('uploads/images/company/'.$clogo)?>" alt="home-logo">
				</div>

				<div class="col-md-7 col-xs-12">
					<?php if (session()->getFlashdata('msg')) : ?>
                        <?php echo session()->getFlashdata('msg');?>
                    <?php endif; ?>
					<form role="form" action="<?php echo base_url("administration/userLogin"); ?>" method="POST"
						accept-charset="UTF-8">

						<div class="form-group">
							<h2 style="text-align: center; color: #3d9ea0;">Super Admin Log In</h2>
						</div>

						<div class="form-group">
							<input type="text" name="username" class="form-control" id="username" placeholder="Enter Your Username"
								autocomplete="off">
						</div>

						<div class="form-group">
							<input type="password" name="password" class="form-control" id="password" placeholder="Password"
								autocomplete="off">
						</div>
						<div class="checkbox col-md-offset-5" id="textcenter">
							<label><input type="checkbox">Remember me </label>
						</div>

						<div class="form-group">
							<input type="submit" name="name" class="form-control btn btn-primary btn-sm modifybtn" id="name" value="Login">
						</div>

						<div class="form-group">
							<p style="text-align: center">Dont have account?<a href="">Register now</a></p>
						</div>
					</form>
				</div>
			</div>
			<div class="col-md-2"></div>
		</div>

		<!-- quates and footer code -->
		<div class="row">
			<div class="col-md-12">
				<div class="quates">
					<div class="col-md-4 col-md-offset-4 col-xs-12">
						<p class="quatestext">Have something to do? Get it done today.</p>
						<a class="quateslink" href=""> Get quates now</a>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="col-md-3 col-xs-6">
					<h3>Customer</h3>
					<ul class="footer-gd-16">
						<li><a href="<?php echo base_url('')?>">Post a Job</a></li>
						<li><a href="<?php echo base_url('')?>">Business Directory</a></li>
						<li><a href="<?php echo base_url('')?>">Find a Business</a></li>
						<li><a href="<?php echo base_url('')?>">Job cost guides</a></li>
						<li><a href="<?php echo base_url('')?>">Inspiration</a></li>
					</ul>
				</div>
				<div class="col-md-3 col-xs-6">
					<h3>Businesses</h3>
					<ul class="footer-gd-16">
						<li><a href="<?php echo base_url('')?>">Register my Business</a></li>
						<li><a href="<?php echo base_url('')?>">Awards</a></li>
						<li><a href="<?php echo base_url('')?>">Win work guide</a></li>
						<li><a href="<?php echo base_url('')?>">Help</a></li>
					</ul>
				</div>
				<div class="col-md-2 col-xs-12">
					<h3>About</h3>
					<ul class="footer-gd-16">
						<li><a href="<?php echo base_url('')?>">About</a></li>
					</ul>
				</div>
				<div class="col-md-4 col-xs-12">
					<h3 style="font-weight:700;color:black">Support</h3>
					<div style="font-weight:700;color:black">Phone # <?php echo $cmob;?></div>
					<div style="font-weight:700;color:black">Email # <?php echo $cem;?></div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
