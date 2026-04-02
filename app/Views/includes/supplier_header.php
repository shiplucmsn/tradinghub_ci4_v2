<?php include('admin_tophead.php');?>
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
		width: 234px;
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

</style>


<body class="nav-md" onload="paddyCashOpen();">
	<!-- admin top header  -->
	<div class="top_nav">
		<div class="nav_menu">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="<?php echo base_url('Supplier/dashboard/')?>">
					<img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
						src="<?php echo base_url('uploads/images/company/'.$clogo);?>" alt="<?php echo $cname;?>">
				</a>
			</div>
			<!-- /.navbar-header -->

			<ul class="nav navbar-top-links navbar-right">

				<!-- /.dropdown -->
				<li class="dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" href="#">
						<i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
					</a>
					<ul class="dropdown-menu dropdown-user">
						<li><a href="#"><i class="fa fa-user fa-fw"></i>
								<?php echo session()->get('SupplierAccessName');?></a></li>
						<li class="divider"></li>
						<li><a href="<?php echo base_url('administration/logout');?>"><i
									class="fa fa-sign-out fa-fw"></i> Logout</a></li>
					</ul>
					<!-- /.dropdown-user -->
				</li>
				<!-- /.dropdown -->
			</ul>
			<!-- /.navbar-top-links -->

		</div>
	</div>
	<!-- left side bar  -->
	<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 printleft" style="margin:0; padding:0;background: #ededed;">
		<div class="leftsidebar navbar-collapse" role="navigation">
			<ul class="nav" id="side-menu">
				<!-- Dashboard -->
				<!-- <li>
					<a href="<?php echo base_url('Supplier/dashboard')?>"><i class="fa fa-dashboard fa-fw"></i>Dashboard</a>
				</li> -->
				<li>
							<a href="<?php echo base_url('Supplier/purchaseorderlist');?>" style="font-weight:700">Dashboard</a>
						</li>
				<!-- customer -->
				<li>
					<a href="#">Products<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
				    	
						<li>
							<a href="<?php echo base_url('Supplier/products');?>">Product Add</a>
						</li>
						<li>
							<a href="<?php echo base_url('Supplier/productlist');?>">Products List</a>
						</li>
					</ul>
				</li>
				<!-- <li>
					<a href="#">Order/Invoice<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('Supplier/purchaseorderlist');?>">Order</a>
						</li>
						 
					</ul>
				</li> -->
             </ul>
                <!-- accounts -->
            </li>
			</ul>

		</div>
	</div>

	<!-- content -->
	<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
