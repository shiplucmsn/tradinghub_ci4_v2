<!DOCTYPE html>
<html lang="en">

<head>

	<title>
		<?php echo $title; ?>
	</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="description" content="<?php echo $cname; ?>" />
	<meta name="keywords" content="<?php echo $cname; ?>" />
	<link rel="canonical" href="<?php echo base_url(); ?>" />
	<meta name="distribution" content="global" />
	<meta name="coverage" content="Worldwide" />
	<meta name="revisit-after" content="1 hour">
	<meta property="og:url" content="<?php echo base_url(); ?>">
	<meta property="og:site_name" content="<?php echo $cname; ?>" />
	<meta property="og:title" content="<?php echo $cname; ?>" />
	<meta property="og:description" content="<?php echo $cname; ?>" />
	<meta property="og:image" content="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>" />
	<meta name="twitter:image:src" content="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>">
	<meta name="theme-color" content="#ffffff">
	<meta name="google-site-verification" content="dQzYgcofVWgAl8CLUD48i4jE9uQrjDnA5ISxOnf7A2I" />

	<script src="<?php echo base_url(); ?>assets/javascript/jquery-3.4.1.min.js" type="text/javascript"></script>
	<!-- Bootstrap Core CSS -->
	<link href="<?php echo base_url()?>assets/pos/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- MetisMenu CSS -->
	<link href="<?php echo base_url()?>assets/pos/vendor/metisMenu/metisMenu.min.css" rel="stylesheet">
	<!-- Custom CSS -->
	<link href="<?php echo base_url()?>assets/pos/dist/css/sb-admin-2.css" rel="stylesheet">
	<link href="<?php echo base_url()?>assets/pos/dist/css/custom.css" rel="stylesheet">
	<!-- Morris Charts CSS -->
	<link href="<?php echo base_url()?>assets/pos/vendor/morrisjs/morris.css" rel="stylesheet">
	<!-- Custom Fonts -->
	<link href="<?php echo base_url()?>assets/pos/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet"
		type="text/css">

		<style>

			.nav>li>a { 
				color: #ffff;
			}

		</style>

</head>

<body>
	<div id="wrapper">
		<!-- Navigation -->
		<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
			<div class="col-md-2">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<a class="navbar-brand" href="<?php echo base_url("posmanager/posdashboard")?>">
						<img class="admin-logo" src="<?php echo base_url('uploads/images/company/'.$clogo);?>"
							alt="<?php echo $cname;?>"></a>
				</div>
				<!-- /.navbar-header -->
			</div>
			<div class="col-md-10">
				<ul class="nav navbar-top-links navbar-right">
					<!-- /.dropdown -->
					<li class="dropdown">
						<a class="dropdown-toggle" data-toggle="dropdown" href="#">
							<i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
						</a>
						<ul class="dropdown-menu dropdown-user">
							<li><a href="#"><i class="fa fa-user fa-fw"></i>
									<?php echo session()->get('managerAccessName')?></a>
							</li>

							<li class="divider"></li>
							<li><a href="<?php echo base_url('posmanager/poslogout')?>"><i class="fa fa-sign-out fa-fw"></i>
									Logout</a>
							</li>
						</ul>
						<!-- /.dropdown-user -->
					</li>
					<!-- /.dropdown -->
				</ul>
				<!-- /.navbar-top-links -->
			</div>
		</nav>
		<div class="col-md-2" style="padding:0px">
			<div class="navbar-default sidebar" role="navigation">
				<div class="sidebar-nav navbar-collapse">
					<ul class="nav" id="side-menu">
						<li>
							<a href="<?php echo base_url("posmanager/posdashboard")?>">
								<i class="fa fa-home fonticon" ></i>
								<span class="fontText">Homes</span> </a>
						</li> 
						<li>
							<a href="<?php echo base_url("posmanager/branchcreate")?>">
								<i class="fa fa-plus fonticon" ></i>
								<span class="fontText"> Create New Branch</span></a>
						</li>
						<li>
							<a href="<?php echo base_url("posmanager/posdashboard")?>">
								<i class="fa fa-file-text-o fonticon" ></i>
								<span class="fontText"> Request Documents</span></a>
						</li>
						<li>
							<a href="<?php echo base_url("posmanager/posdashboard")?>">
								<i class="fa fa-file-text-o fonticon"  ></i>
								<span class="fontText">Print Documents</span> </a>
						</li>
					</ul>
				</div>
				<!-- /.sidebar-collapse -->
			</div>
		</div>
<<<<<<< HEAD

		<style>
			.sidebar ul li {
				border-bottom: none;
			}
			.fonticon{
				font-size: 20px;
			}
			.fontText {
				padding: 10px 10px;
				font-size: 15px;
			}
			.sidebar{
				width:100%;
			}

			.sidebar .sidebar-nav.navbar-collapse {
				padding-left: 0;
				padding-right: 0;
				background: #2A3A4E !important;
				min-height: 700px;
			}

			#side-menu>li>a {
				color: #fff;
			}

			.sidebar ul li a.active {
				background-color: #2A3A4E;
				background: #2A3A4E !important;
			}
			.nav ul li :hover {
				background-color: #3d9ea0;
				background: #3d9ea0 !important;
			}

			.navbar-brand {
				height: 70px;
			}

			.admin-logo {
				height: 70px;
				margin-top: -15px;
			}
		</style>
=======
 
>>>>>>> 5f898b66981a54d2a136307f6c1749d2c1565b94
