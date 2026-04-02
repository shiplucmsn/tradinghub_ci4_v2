<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $cname; ?></title>

	<!-- meta -->
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- css -->
	<link rel="stylesheet" href="assets/landingpage/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/landingpage/css/ionicons.min.css">
	<link rel="stylesheet" href="assets/landingpage/css/animate.css">
	<link rel="stylesheet" href="assets/landingpage/css/style.css">

	<!-- fonts -->
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic|Roboto+Condensed:300italic,400italic,700italic,400,300,700|Oxygen:400,300,700' rel='stylesheet'>

	
</head>
<body id="home">

 <section id="banner" >
		<section class="container">
		  <div style="color:#fff" class="text-center">
				<h1 class="wow animated fadeInDown" ><?php echo $cname; ?> AUTOMATION </h1>
				<p class="wow animated fadeInLeft">WELCOME TO <?php echo $cname; ?> AUTOMATION</p>
			</div>
			<br/><br/>  
			<section class="row">			
				<div class="col-md-6">
					<div class="headings">						
						<div class="row">
							<div class="col-md-12">
								<div>
									<a href="<?php echo base_url('poslogin'); ?>" class="polo-btn store wow animated bounceInUp"><i class="ion-ios-calculator-outline"></i> POS SALES LOGIN  &nbsp; &nbsp; <i class="ion-ios-arrow-right"></i></a>
								</div>
							</div>
							<!-- <div class="col-md-12">
								<div>
									<a href="<?php //echo base_url('posmanager'); ?>" class="polo-btn store wow animated bounceInUp"><i class="ion-ios-people-outline"></i> POS MANAGER LOGIN  &nbsp; &nbsp; <i class="ion-ios-arrow-right"></i></a>
								</div>
							</div> -->
							<div class="col-md-12">
								<div>
									<a href="<?php echo base_url('administration'); ?>" class="polo-btn store wow animated bounceInUp"><i class="ion-ios-locked-outline"></i> SUPPER ADMIN LOGIN  &nbsp; &nbsp; <i class="ion-ios-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-12">
								<div>
									<a href="<?php echo base_url('customer'); ?>" class="polo-btn store wow animated bounceInUp"><i class="ion-ios-people-outline"></i> POS CUSTOMER LOGIN  &nbsp; &nbsp; <i class="ion-ios-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-12">
								<div>
									<a href="<?php echo base_url('supplier'); ?>" class="polo-btn store wow animated bounceInUp"><i class="ion-ios-people-outline"></i> POS SUPPLIER LOGIN  &nbsp; &nbsp; <i class="ion-ios-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-12">
								<div>
									<a href="<?php echo base_url('marketing'); ?>" class="polo-btn store wow animated bounceInUp"><i class="ion-ios-people-outline"></i> Marketing LOGIN  &nbsp; &nbsp; <i class="ion-ios-arrow-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6 hidden-xs hidden-sm">
					<div class="hand-container">
					<img class="iphone-hand img_res wow animated bounceInUp" data-wow-duration="1.2s" src="assets/landingpage/img/cmsn-pos-software-slider.png"></img>
					<div class="clearfix"></div>
					</div>
				</div>
			</section>
			<br/>
			<br/>
		</section>
	</section>
	
</body>
</html>
