 <?php   echo view('includes/admin_tophead.php');?>
 <script>
 	$(document).ready(function () {
 		//alert('dfd');
 		$("#instock_menu").click(function () {
 			$("#instock_item").slideToggle();
 		});
 		$("#prestock_menu").click(function () {
 			$("#prestock_item").slideToggle();
 		});
 	});

 </script>
 <style>
 	.sidebar {
		width: 225px; 
		min-height: 1165px;
		margin: 0;
		background-repeat: no-repeat;
		background-attachment: fixed;
		background: #053361;
		color: white;
 
 	}

 	.navbar-toggle .icon-bar {
 		display: block;
 		width: 22px;
 		height: 2px;
 		border-radius: 1px;
 		background: black;
 	}

 	.navbar-brand,
 	.navbar-nav>li>a {
 		font-weight: 500;
 		color: #000000 !important;
 		margin-left: 0 !important;
 		line-height: 32px;
	 }
	 .nav>li>a { 
    	color: white;
	}
	 
	.sidebar ul li a.active {
	    background-color: #053361;
	}
	.sidebar ul li {
    	border-bottom: none;
	}
	.nav_menu {
		float: left;
		border-bottom: 1px solid #053361;
		width: 100%;
		background: #053361;
	}

 </style>


 <body class="nav-md">
 	<!-- admin top header  -->
 	<div class="top_nav">
 		<div class="nav_menu">
 			<div class="navbar-header col-lg-2 col-md-2 col-sm-3 col-xs-12"
 				style="height: 58px; background:none repeat scroll 0 0 #607d8b38;">
 				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
 					<span class="sr-only">Toggle navigation</span>
 					<span class="icon-bar"></span>
 					<span class="icon-bar"></span>
 					<span class="icon-bar"></span>
 				</button>
 				<a class="navbar-brand" href="<?php echo base_url('admin/Customerdashboard/')?>">
 					<img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
 						src="<?php echo base_url('uploads/images/company/'.$clogo);?>" alt="<?php echo $cname;?>">
 				</a>

 			</div>
 			<div class="navbar-btn sidebar-toggle navbar-brand" id="clickleftber">
 				<img width="33" class="switchingicon"
 					src="<?php echo base_url('assets/icons/slide-left-on-a-row.png'); ?>">
 			</div>

 			<ul class="nav navbar-top-links navbar-right">

 				<!-- /.dropdown -->
 				<li class="dropdown">
 					<a class="dropdown-toggle" data-toggle="dropdown" href="#">
 						<i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
 					</a>
 					<ul class="dropdown-menu dropdown-user">
 						<li><a href="#"><i class="fa fa-user fa-fw"></i>
 								<?php echo session()->get('AdminAccessName');?></a></li>
 						<li class="divider"></li>
 						<li><a href="<?php echo base_url('Admin/logout');?>"><i class="fa fa-sign-out fa-fw"></i>
 								Logout</a></li>
 					</ul>
 					<!-- /.dropdown-user -->
 				</li>
 				<!-- /.dropdown -->
 			</ul>
 			<!-- /.navbar-top-links -->

 		</div>
 	</div>
 	<!-- left side bar  -->
 	<div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side"
 		style="margin:0; padding:0;background: #ededed;">
 		<div class="navbar-default sidebar" role="navigation">
 			<div class="sidebar-nav navbar-collapse">
 				<ul class="nav" id="side-menu">
 					 
 					<li>
						 <a href="<?php echo base_url('Admin/Customerdashboard')?>">
						 <img src="<?php echo base_url('assets/icons/dashboard.png'); ?>" width="30">
						 Dashboard</a>
 					</li>
 					<li  class="active">
 						<a href="#"><img src="<?php echo base_url('assets/icons/customer-insight.png'); ?>" width="22"> Customer<span class="fa arrow"></span></a>
 						<ul class="nav nav-second-level">
 							<li>
								 <a href="<?php echo base_url('Admin/Customerdashboard');?>">
									 <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									 Manage Customer
								</a>
							 </li>
							 <li>
								 <a href="<?php echo base_url('Admin/customerTypeList');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									Manage Customer Type
								</a>
 							</li>
 							 
 						</ul>
 						<!-- /.nav-second-level -->
 					</li>
 					 
 					<li  class="active">
 						<a href="#"><img src="<?php echo base_url('assets/icons/customer-insight.png'); ?>" width="22"> Reports<span class="fa arrow"></span></a>
 						<ul class="nav nav-second-level">
 							<li>
								<a href="<?php echo base_url('Admin/CustomerDetailsList');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									Customer Details
								</a>
 							</li>
							 <li>
 								<a href="<?php echo base_url('Admin/customerTypeListreport');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									Customer Type
								 </a>
 							</li>
							 <li>
 								<a href="<?php echo base_url('Admin/posCustomers');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									Customer Payment History
								 </a>
 							</li>
							 <li>
 								<a href="<?php echo base_url('Admin/allInvoice');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									Invoice Details
								 </a>
							 </li>
							 <li>
 								<a href="<?php echo base_url('Admin/dueInvoice');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									Due Details
								 </a>
							 </li>
							 
 							 
 						</ul>
 						<!-- /.nav-second-level -->
 					</li>
 					 
 					 
 				</ul>
 			</div>
 			<!-- /.sidebar-collapse -->
 		</div>
 	</div>


 	<script>
 		$('#clickleftber').on('click', function () {
 			// $('.printleft').removeClass('current');
 			$('.printleft').toggleClass('collapse-left');
 			$('.right-side').toggleClass('strech');
 			$(".switchingicon").toggleClass("switchingiconCss");
 		});

 		/* for message timeout */
 		$(document).ready(function () {
 			$(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function () {
 				$(".alertDismissible").slideUp(1000);
 			});
 		});

 	</script>
 	<style>
 		.left-side {
 			display: block;
 		}

 		.switchingiconCss {
 			transform: rotate(180deg);
 		}

 		@media screen and (min-width: 992px) {
 			.left-side.collapse-left {
 				display: none;
 				-webkit-animation: slide-down .3s ease-out;
 				-moz-animation: slide-down .3s ease-out;
 			}
 		}

 		@media screen and (min-width: 992px) {
 			.right-side.strech {
 				margin-left: 0;
 				width: 100%;
 			}
 		}

 	</style>


 	<!-- content -->
 	<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 right-side">
