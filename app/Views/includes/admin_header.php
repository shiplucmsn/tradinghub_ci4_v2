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
				<a class="navbar-brand" href="<?php echo base_url('administration/dashboard/')?>">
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
						<li><a href="<?php echo base_url('administration/logout');?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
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
					<a href="<?php echo base_url('administration/dashboard')?>">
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
							<a href="<?php echo base_url('configuration/config');?>"> 
								<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Configuration</a>
						</li>
						<li>
							<a href="<?php echo base_url('sms/smssettings');?>"> 
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								SMS Settings</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/adminindex');?>"> 
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Administration</a>
						</li>
						<li>
							<a href="<?php echo base_url('administration/storecreate');?>"> 
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Store</a>
						</li>
					</ul>
				</li>
				<!-- POS -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/pos-terminal.png'); ?>" width="22">
					POS<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">

						<li>
							<a href="<?php echo base_url('admin/terminalindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Terminal</a>
						</li>
						<li>
							<a href="<?php echo base_url('sell/nosaleslist');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								No Sale</a>
						</li>
						<li>
							<a href="<?php echo base_url('sell/countcash');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Count Cash</a>
						</li>
						<li>
							<a href="<?php echo base_url('sell/paddycash');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Opening Amount</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/sattlementindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									 Sattlement </a>
						</li>
						<!-- <li>
							<a href="<?php echo base_url('admin/posreportindex');?>"><i class="fa fa-files-o fa-fw"></i>
								Reports</a>
						</li> -->
					</ul>
				</li>
				<!-- Business -->
				<li>
					<a href="#">
						<img src="<?php echo base_url('assets/icons/business.png'); ?>" width="22">
						 Business<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('admin/businesscategorylist');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Business Main Category</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/businesssubcategorylist');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Business Sub Category</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/allbusinesslist');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								All Business List</a>
						</li>
						<!--<li>-->
						<!--	<a href="<?php echo base_url('admin/allbusinesslistEmail');?>">-->
						<!--	<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">-->
						<!--		Business With Emails</a>-->
						<!--</li>-->
						<!--<li>-->
						<!--	<a href="<?php echo base_url('admin/allbusinesslistExcel');?>">-->
						<!--	<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">-->
						<!--		Business Excel Download</a>-->
						<!--</li>-->
						<li>
							<a href="#">
								<img src="<?php echo base_url('assets/icons/documents.png'); ?>" width="22">
								Reports<span class="fa arrow"></span></a>
							<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
								<li>
									<a href="<?php echo base_url('admin/companydashboard');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">Company</a>
								</li>
								<li>
									<a href="<?php echo base_url('admin/businessdashboard');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Businesses</a>
								</li>
								<li>
									<a href="<?php echo base_url('admin/servicesdashboard');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Services</a>
								</li> 
							</ul>
						</li>  
					</ul>
				</li>
				
				<li>
					<a href="#">
						<img src="<?php echo base_url('assets/icons/business.png'); ?>" width="22">
						 Jobs<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('JobsController/index');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Jobs </a>
						</li>
						 
					</ul>
				</li>
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/used-product.png'); ?>" width="22">
					Products<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('admin/categoryindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Category,color,size </a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/productindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Product</a>
						</li>
						<li>
							<a href="<?php echo base_url('barcode/index');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Barcode Print</a>
						</li>
					</ul>
				</li>
				<!-- Shipping charge -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/shipping.png'); ?>" width="22"> Shipping Charge<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						 
						<li><a href="<?php echo base_url('administration/shipping_charge_list');?>"><img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Shipping Charge List</a></li>
						<li><a href="<?php echo base_url('administration/shipping_charge_registration');?>"><img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">New Charge Entry</a></li>
					</ul>
				</li>
				<!-- suppliers --> 
				<li>
					<a href="<?php 	echo base_url('admin/supplierindex');?>">
					<img src="<?php echo base_url('assets/icons/supplier.png'); ?>" width="22"> Supplier Create</a>
				</li>
				<!-- <li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/supplier.png'); ?>" width="22">
					Suppliers<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php 	echo base_url('admin/supplierindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Create/ update/ Product Entry</a>
						</li>
						<li>
							<a href="<?php echo base_url('OrderController/purchaseorderlist');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Order/Invoice</a>
						</li>
						<li>
							<a href="<?php echo base_url('OrderController/claimlist');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Claim</a>
							 
						</li>
					</ul>
				</li> -->
				<!-- purchase -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/purchase-order.png'); ?>" width="22">
					Purchase<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('OrderController/purchaseorder');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Purchase Order</a>
						</li>
						<li>
							<a href="<?php echo base_url('OrderController/recievedpurchaseorder');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Recieved Purchase Order</a>
						</li>
						   <!-- <li><a href="<?php echo base_url('OrderController/purchasereport');?>">
						   <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
						    Purchase Report</a></li>  -->
						<!-- <li><a href="<?php echo base_url('');?>"> Return Request</a></li> -->
						<!-- <li><a href="<?php echo base_url('');?>"> Credit Request</a></li>  -->
					</ul>
				</li>
				<!-- sales -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/total-sales-1.png'); ?>" width="22">
					Sales<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<!-- <li>
							<a href="<?php echo base_url('Posmanager/invoicereport');?>"><i class="fa fa-file-o" aria-hidden="true"></i> Manage Due</a>
						</li> -->
						<li>
							<a href="<?php echo base_url('poslogin/clarkLogin');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Sales</a>
						</li>
						<!-- <li>
							<a href="<?php echo base_url('admin/possalesindex');?>"><i class="fa fa-desktop"></i>
								Sales</a>
						</li> -->
						<li>
							<a href="<?php echo base_url('Posmanager/createinvoice');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> 
							Create Invoice</a>
						</li>
						<li>
							<a href="<?php echo base_url('Posmanager/allInvoice');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							 All Invoice</a>

							<a href="<?php echo base_url('Posmanager/dueInvoice');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							 Due Invoice</a>
							 
							<!-- <a href="<?php echo base_url('Posmanager/salesReports');?>"><i class="fa fa-files-o" aria-hidden="true"></i> Whthout Installment </a>
							<a href="<?php echo base_url('Posmanager/salesReports');?>"><i class="fa fa-files-o" aria-hidden="true"></i> With Installment</a> -->
						</li>

						
						<!-- <li>
							<a href="<?php echo base_url('Posmanager/createquotation');?>"><i class="fa fa-files-o" aria-hidden="true"></i> Quotation</a>
						</li>						
					
						<li>
							<a href="<?php echo base_url('Posmanager/manageInvoice');?>"><i class="fa fa-file-o" aria-hidden="true"></i> Manage Invoice</a>
						</li>	
						<li>
							<a href="<?php echo base_url('Posmanager/mangeQuotation');?>"><i class="fa fa-file" aria-hidden="true"></i> Manage Quotation</a>
						</li>							 -->
					</ul>
				</li>
				<!-- order -->
				<!-- <li>
					<a href="#"> Order<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">

						<li>
							<a href="<?php //echo base_url('admin/orderindex');?>"><i class="fa fa-shopping-cart"></i>
								Order</a>
						</li>
						 <li>
							<a href="<?php //echo base_url('admin/purchaseorderindex');?>"><i
									class="fa fa-shopping-cart"></i> Purchase Order</a>
						</li> 

					</ul>
				</li>  -->
				<!-- customer -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/customer-insight.png'); ?>" width="22">
					Customer<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
				    	<li>
							<a href="<?php echo base_url('CustomerController/customerTypeList');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Customer Type</a>
						</li>
						<li>
							<a href="<?php echo base_url('CustomerController/customers');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							 Customers</a>
						</li>						
						<li>
							<a href="<?php echo base_url('CustomerController/posCustomers');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							 Customer Payment History</a>
						</li>
					</ul>
				</li>

				<!-- Employee -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/users.png'); ?>" width="22">
					Employee<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('AccountController/commission');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Commission </a>
						</li>
						<li>
							<a href="<?php echo base_url('Payroll/monthlyEmpTarget');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Monthly Commission Target </a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/clarkindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Manage Employee</a>
						</li>
						<!-- <li>
							<a href="<?php echo base_url('CustomerController/posCustomers');?>"><i
									class="fa fa-users"></i>
								Customer</a>
						</li> -->
					</ul>
				</li>	

				<!-- <li>
					<a href="#">
					<img src="<?php //echo base_url('assets/icons/main_payroll.png'); ?>" width="22">
					Payroll<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php //echo base_url('Payroll/makePayroll');?>">
							<img src="<?php //echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Make Payment</a>
						</li>
					</ul>
				</li>		 -->


				

				<!-- accounts -->			
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/positive-dynamic--v1.png'); ?>" width="25">
					<!-- <img src="http://localhost/limpid//assets/icons/account.png" width="22"> -->
					 Accounts <span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
					    <li>
					    	<a href="<?php echo base_url('AccountController/index'); ?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Dashboard</a>
						</li>
						<li>
							<a href="<?php echo base_url('AccountController/chartOfAccount'); ?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Chart of accounting</a>	
						</li>	
						<li>
							<a href="<?php echo base_url('Posmanager/invoicereport');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Receivable</a>

						</li>					
							<!-- <a href="<?php echo base_url('AccountController/receivable'); ?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Receivable</a> -->
						<li>
							<a href="<?php echo base_url('AccountController/payable'); ?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Payable</a>
						</li>
						<!-- <li>
							<a href="<?php echo base_url('AccountController/blanceSheet'); ?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Reports</a>
						</li> -->
						<li>										
						<li>
							<a href="#">
							<img src="<?php echo base_url('assets/icons/create-icon.png'); ?>" width="28"/>
							Reports <span class="fa arrow"></span></a>
							 <ul class="nav nav-third-level collapse" style="background: #eaeaea;">
									<li>
								<a href="<?php echo base_url('AccountController/blanceSheet'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"/>
								Balance Sheet</a>
							</li>
							<li>
								<a href="<?php echo base_url('AccountController/profitAndLoss'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Profit and Loss</a>
							</li>
							<li>
								<a href="<?php echo base_url('AccountController/categoryWiseReport'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Chart of accounts Report</a>
							</li>
							<li>
								<a href="<?php echo base_url('AccountController/generalLedger'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								General Ledger</a>
							</li>
							<li>
								<a href="<?php echo base_url('AccountController/generalLedgerDetails'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Detailed General Ledger</a>
							</li>
							<li>
								<a href="<?php echo base_url('AccountController/trailBalance'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Trial Balance</a>
							</li>
							<li>
								<a href="<?php echo base_url('AccountController/activityStatement'); ?>">
								&nbsp;&nbsp; <img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Activity Statement</a>
							</li>								
							</ul>
							<!-- /.nav-third-level -->
						</li>

						
						<!-- <li>
							<a href="<?php //echo base_url('Posmanager/profitandlosereport'); ?>">
							<img src="<?php //echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
							Profit and Loss</a>
						</li> -->
					</ul>
				</li>
					<!-- SMS -->
				<li>
					<a href="#"><img src="<?php echo base_url('assets/icons/sms.png'); ?>" width="22"> SMS<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('sms/smsdashboard');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Dashboard</a>
						</li>
						<li>
							<a href="<?php echo base_url('sms/smspanel');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								SMS Panel</a>
						</li>
						<li>
							<a href="<?php echo base_url('sms/smstemplate');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								SMS Template</a>
						</li>
						<li>
							<a href="<?php echo base_url('sms/smssettings');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								SMS Settings</a>
						</li>
						 
						<li>
							<a href="#"><img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22"> Reports<span class="fa arrow"></span></a>
							<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
								<li>
									<a href="<?php echo base_url('sms/smsdailyreport');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
										Daily Report</a>
								</li>
								<li>
									<a href="<?php echo base_url('sms/datewisereport');?>">
									<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
										Date wise Report</a>
								</li>
							</ul>
						</li>				 
					</ul>
				</li>
				<!-- E-Commerce Reports  -->
				<li>
					<a href="<?php echo base_url('admin/posreportindex');?>">
					<img src="<?php echo base_url('assets/icons/main_report.png'); ?>" width="22">
						Reports</a>
				</li>
				<!-- E-Commerce -->
				<li>
					<a href="#">
					<img src="<?php echo base_url('assets/icons/shopping-basket.png'); ?>" width="22">
					E-Commerce<span class="fa arrow"></span></a>
					<ul class="nav nav-second-level" style="padding: 0px 0px 0px 12px;background: rgb(248, 248, 248);">
						<li>
							<a href="<?php echo base_url('admin/bannerindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Banner</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/offerindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Offer</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/couponindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Cupon</a>
						</li>
						<li>
							<a href="<?php echo base_url('admin/customerindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Customer</a>
						</li>

						<li>
							<a href="<?php echo base_url('admin/reviewmanageindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Review Manage </a>
						</li>

						<li>
							<a href="<?php echo base_url('admin/subcriptionmanageindex');?>"> 
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
									 Subcription Manage</a>
						</li>

						<li>
							<a href="<?php echo base_url('admin/orderindex');?>">
							<img src="<?php echo base_url('assets/icons/sub_arrow.png'); ?>" width="22">
								Order</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="<?php echo base_url('admin/ecommercereportindex');?>"> 
					<img src="<?php echo base_url('assets/icons/main_report.png'); ?>" width="22">
					E-Commerce Reports </a>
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
