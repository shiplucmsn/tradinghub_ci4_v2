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
		<div class="navbar-header col-lg-2 col-md-2 col-sm-3 col-xs-12" style="height: 58px; background:none repeat scroll 0 0 #607d8b38;  ">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse" >
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="<?php echo base_url('Customer/profile/')?>" >
					<img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
						src="<?php echo base_url('uploads/images/company/'.$clogo);?>" alt="<?php echo $cname;?>">
				</a>
				
			</div>
			<div class="navbar-btn sidebar-toggle navbar-brand" id="clickleftber">
			<img width="33" class="switchingicon" src="<?php echo base_url('assets/icons/slide-left-on-a-row.png'); ?>">
			</div>

			<ul class="nav navbar-top-links navbar-right">
				
				<!-- /.dropdown -->
				<li class="dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" href="#">
						<i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
					</a>
					<ul class="dropdown-menu dropdown-user">
						<li><a href="#"><i class="fa fa-user fa-fw"></i>
								<?php echo session()->get('customername');?></a></li>
						<li class="divider"></li>
						<li><a href="<?php echo base_url('Customer/logout');?>"><i
									class="fa fa-sign-out fa-fw"></i> Logout</a></li>
					</ul>
					<!-- /.dropdown-user -->
				</li>
				<li><a href=" <?php echo base_url('/');?>">Home</a></li>
				<!-- /.dropdown -->
			</ul>
			<!-- /.navbar-top-links -->

		</div>
	</div>
	<!-- left side bar  -->
	<div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side" style="margin:0; padding:0;background: #ededed;min-height:">
		<div class="leftsidebar navbar-collapse" role="navigation" style="border-right: 1px solid #e1e5e6;">
			<ul class="nav" id="side-menu">
				<!-- Dashboard -->
				<li>
					<a href="<?php echo base_url('Customer/dashboard')?>">
					<img src="<?php echo base_url('assets/icons/dashboard.png'); ?>" width="30">
						Dashboard</a>
				</li>
				<!-- customer -->			
				<li>
					<a href="<?php echo base_url('Customer/profile/');?>">
					<img src="<?php echo base_url('assets/icons/invoice.png'); ?>" width="30">
					Order</a>
				</li>
				<li>
					<a href="<?php echo base_url('Customer/profileedit/');?>">
					<img src="<?php echo base_url('assets/icons/customer.png'); ?>" width="30">
					Profile</a>
				</li>
				<li>
					<a href="<?php echo base_url('Customer/claim/');?>">
					<img src="<?php echo base_url('assets/icons/invoice.png'); ?>" width="30">
					Claim</a>
				</li>
			 
             </ul>
                <!-- accounts -->
            </li>
			</ul>

		</div>
	</div>

	
	<script>
		$('#clickleftber').on('click', function(){
			// $('.printleft').removeClass('current');
			$('.printleft').toggleClass('collapse-left');
			$('.right-side').toggleClass('strech');
			$(".switchingicon").toggleClass("switchingiconCss");
		});
		
		/* for message timeout */
		$(document).ready(function(){	
			$(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function(){
			$(".alertDismissible").slideUp(1000);
			});
		});
		
		</script>
		<style>
		.left-side {
			display:block;				
		}
		.switchingiconCss{                   
			transform: rotate(180deg);
		}
		@media screen and (min-width: 992px){
			.left-side.collapse-left {				
				display:none;
				-webkit-animation: slide-down .3s ease-out;
				-moz-animation: slide-down .3s ease-out;
			}
		}

		@media screen and (min-width: 992px){
		.right-side.strech {
			margin-left: 0;
			width:100%;
		}
		}
		
		</style>
	<!-- content -->
	<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 right-side">
