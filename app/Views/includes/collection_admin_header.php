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
	.form-control {
	 
		border-bottom: 1px solid #3d9ea0;
	}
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
			<div class="navbar-header col-lg-2 col-md-2 col-sm-3 col-xs-12" style="height: 58px; background:none repeat scroll 0 0 #607d8b38;">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse" >
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="<?php echo base_url('collection/dashboard/')?>">
					<img width="138" style="width:138px; height:34px;" height="34" class="admin-logo"
						src="<?php echo base_url('uploads/images/company/'.$clogo);?>" alt="<?php echo $cname;?>">
				</a>
				
			</div>
			<div class="navbar-btn sidebar-toggle navbar-brand" id="clickleftber">
				<img width="33" class="switchingicon" src="<?php echo base_url('assets/icons/slide-left-on-a-row.png'); ?>">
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
								<?php echo session()->get('AdminAccessName');?></a></li>
						<li class="divider"></li>
						<li><a href="<?php echo base_url('collection/logout');?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
					</ul>
					<!-- /.dropdown-user -->
				</li>

				<li class="dropdown">
					<a target="_blank" href="<?php echo base_url('index'); ?>" class="dropdown-toggle" data-toggle="tooltip" data-placement="bottom" title="Visit WebSite">
						<!-- <i class="fa fa-globe"></i> -->
						<img width="25" src="<?php echo base_url('assets/icons/domain.png'); ?>">
					</a>
				</li>
				<!-- /.dropdown -->
			</ul>
			<!-- /.navbar-top-links -->
		</div>
	</div>
	<!-- left side bar  -->
	<div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 printleft left-side" style="margin:0; padding:0;background: #ededed;">
		<div class="leftsidebar navbar-collapse" role="navigation" style="border-right: 1px solid #e1e5e6;">
			<ul class="nav" id="side-menu">
				<!-- Dashboard -->
				<li>
					<a href="<?php echo base_url('collection/dashboard')?>">
					<img src="<?php echo base_url('assets/icons/dashboard.png'); ?>" width="22">
						Dashboard</a>
				</li>
				<!-- settings -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/main_settings.png'); ?>" width="22">
					Settings<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('collection/config');?>"> 
								<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Configuration</a>
						</li>
						
					
					</ul>
				</li>
		
			

			
				<!-- E-Commerce Reports  -->
				<li>
					<a href="<?php echo base_url('collection/posreportindex');?>">
					<img src="<?php echo base_url('assets/icons/main_report.png'); ?>" width="22">
						Reports</a>
				</li>
			
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/shopping-basket.png'); ?>" width="22">
					Online Application<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('adminproducts/vettingCategory');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Vetting Category</a>
						</li>
						<li>
							<a href="<?php echo base_url('adminproducts/applicatinList');?>"> 
							<img src="<?php echo base_url('assets/icons/main_report.png'); ?>" width="22">
							Applications </a>
						</li>
					</ul>
				</li>

				
			</ul>

		</div>
	</div>

	<script>
			$('#clickleftber').on('click', function(){
				// $('.printleft').removeClass('current');
				$(".switchingicon").toggleClass("switchingiconCss");
				$('.printleft').toggleClass("collapse-left", 10000);
				$(".right-side").toggleClass("strech", 10000);				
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
			.right-side{
				width:80%;
			}
			.left-side{
				width:20%;
			}
			.navbar-header{
				width:20%;
			}
			@media screen and (max-width: 870px){
				.right-side{
				width:100%;
				}
				.left-side{
					width:100%;
				}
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
