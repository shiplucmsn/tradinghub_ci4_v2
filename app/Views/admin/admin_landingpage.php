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
	 
	<link rel="stylesheet" href="<?php echo base_url('/');?>assets/landingpage/css/animate.css">
	<link rel="stylesheet" href="<?php echo base_url('/');?>assets/landingpage/css/style.css">
	<!-- fonts -->
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic|Roboto+Condensed:300italic,400italic,700italic,400,300,700|Oxygen:400,300,700'
		rel='stylesheet'>

</head>
<style>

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
 .containersize{
	min-height:605px;
 }
 
 @media only screen and (max-width: 768px) {
	
	.containersize{
	min-height:450px;
 } 
 }
</style>

<body>
	<section id="banner">
		<div class="header_text text-center">
			<h1 class="wow animated fadeInDown"><?php echo $cname; ?> Business ERP </h1>
		</div>
		<section class="container" id="home">	
			<section class="row containersize">
			<br><br> <br>
				<div class="col-md-7">
					<div class="leftsde">
						<div class="row">
							<div class="col-md-8 col-sm-8 col-lg-8 col-xs-12 col-md-offset-2 col-sm-offset-2">
								<div class="panel panel-default" style="padding:35px 30px 30px 30px;">
									<div class="panel-body">
										<form role="form" action="<?php echo base_url('admin/nevigationlogin');?>"	method="POST" accept-charset="UTF-8">
									 
											<fieldset>
												<div class="form-group ">
													<div class="input-group"> 
														<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
														<input class="form-control" placeholder="Account Number"
															name="accountno" type="text" autofocus="" autocomplete="off">
													</div>			
												</div>
												<div class="form-group">
													<div class="input-group"> 
														<span class="input-group-addon"><i class="glyphicon glyphicon-eye-close"></i></span>
														<input class="form-control" placeholder="Password" name="password"
														type="password" autocomplete="off">
													</div>
												</div>
												 
												<button type="submit" class="btn btn-primary btn-block">Login</button>
											</fieldset>
										</form>
										<p > <a href="" style="color:#fff;">Forget Password</a>	</p>
									</div>
								</div>
								 
							</div>

						</div>
					</div>
				</div>
				<div class="col-md-5 hidden-xs hidden-sm">
					<div class="hand-container">
						<img class="iphone-hand img_res wow animated bounceInUp" data-wow-duration="1.2s"
							src="<?php echo base_url('/');?>assets/landingpage/img/cmsn-pos-software-slider.png"></img>
						<div class="clearfix"></div>
					</div>
				</div>
			</section>

		</section>
	</section>
</body>

</html>
