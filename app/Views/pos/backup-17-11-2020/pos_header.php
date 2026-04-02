<?php include('pos_tophead.php');?>
 
<body>

<div id="wrapper">
	<!-- Navigation -->
	<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
		<div class="navbar-header">
			<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			<a class="navbar-brand" href="<?php echo base_url("posmanager/posdashboard")?>"><img class="admin-logo" style="height: 30px;" src="<?php echo base_url('uploads/images/company/'.$clogo);?>" alt="<?php echo $cname;?>"></a>
		</div>
		<!-- /.navbar-header -->

		<ul class="nav navbar-top-links navbar-right">
			 
			<!-- /.dropdown -->
			<li class="dropdown">
				<a class="dropdown-toggle" data-toggle="dropdown" href="#">
					<i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
				</a>
				<ul class="dropdown-menu dropdown-user">
					<li><a href="#"><i class="fa fa-user fa-fw"></i> <?php echo session()->get('managerAccessName')?></a>
					</li>
					 
					<li class="divider"></li>
					<li><a href="<?php echo base_url('sell/poslogout')?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
					</li>
				</ul>
				<!-- /.dropdown-user -->
			</li>
			<!-- /.dropdown -->
		</ul>
		<!-- /.navbar-top-links -->

		<div class="navbar-default sidebar" role="navigation">
			<div class="sidebar-nav navbar-collapse">
				<ul class="nav" id="side-menu">
					<li>
						<a href="<?php echo base_url("posmanager/posdashboard")?>"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
					</li>
					<li>
						<a href="#"><i class="fa fa-users"></i> Clark<span class="fa arrow"></span></a>
						<ul class="nav nav-second-level">
							<li><a href="<?php echo base_url('sell/clark_list');?>">Clark List</a></li>
							<li><a href="<?php echo base_url('sell/employeeRegistration');?>">New Clark</a></li>
						</ul>
						<!-- /.nav-second-level -->
					</li>	
					<li>
						<a href="<?php echo base_url('sell/terminalcreate')?>"><i class="fa fa-desktop"></i> Terminal Create</a>
					</li>
				 
					<li>
						<a href="#"><i class="fa fa-desktop"></i> Sales<span class="fa arrow"></span></a>
						<ul class="nav nav-second-level">
							<li ><a href="<?php echo base_url('sell/nosaleslist')?>"><i class="fa fa-desktop"></i>No Sales</a></li>
							<li ><a href="<?php echo base_url('sell/countcash')?>"><i class="fa fa-money"></i>Count Cash</a></li>
							<li ><a href="<?php echo base_url('sell/paddycash')?>"><i class="fa fa-money"></i>Opening Amount</a></li>
						</ul>
						<!-- /.nav-second-level -->
					</li>
					<li>
						<a href="#"><i class="fa fa-sitemap fa-fw"></i> Sattlement<span
								class="fa arrow"></span></a>
						<ul class="nav nav-second-level">
								<li ><a href="<?php echo base_url('sell/createsattlement')?>"><i class="fa fa-desktop"></i>Create</a></li>
								<li ><a href="<?php echo base_url('sell/sattlementlist')?>"><i class="fa fa-desktop"></i>Sattlement Print</a></li>
								 
						</ul>
						<!-- /.nav-second-level -->
					</li>
					<li>
						<a href="#"><i class="fa fa-files-o fa-fw"></i>Reports<span
								class="fa arrow"></span></a>
						<ul class="nav nav-second-level">
							<li><a href="<?php echo base_url('sell/dailysalesreport');?>"><i class="fa fa-bar-chart"></i>Daily Reports</a></li>
							<li><a href="<?php echo base_url('sell/clarksalesreport');?>"><i class="fa fa-bar-chart"></i>Clark Reports</a></li>
							<li><a href="<?php echo base_url('sell/termnialsalesreport');?>"><i class="fa fa-bar-chart"></i>Terminal Reports</a></li>
							<li><a href="<?php echo base_url('sell/categorysalesreport');?>"><i class="fa fa-bar-chart"></i>Category Reports</a></li>
							<li><a href="<?php echo base_url('sell/salesreturn');?>"><i class="fa fa-bar-chart"></i>Return Reports</a></li>
							<li><a href="<?php echo base_url('posmanager/openingamountreport');?>"><i class="fa fa-bar-chart"></i>Opening Amount Reports</a></li>
							<li><a href="<?php echo base_url('posmanager/countcashreport');?>"><i class="fa fa-bar-chart"></i>Count Cash Reports</a></li>
							<li><a href="<?php echo base_url('posmanager/productlistreport');?>"><i class="fa fa-bar-chart"></i>Product Reports</a></li>
							<li><a href="<?php echo base_url('posmanager/expiredproductreport');?>"><i class="fa fa-bar-chart"></i>Expired Product Reports</a></li>
							<li><a href="<?php echo base_url('posmanager/expiredsoonproductreport');?>"><i class="fa fa-bar-chart"></i>Expired Soon Product Reports</a></li>
							<li><a href="<?php echo base_url('posmanager/profitandlosereport');?>"><i class="fa fa-bar-chart"></i>Profit and lose</a></li>
						</ul>
						
						<!-- /.nav-second-level -->
					</li>
				</ul>
			</div>
			<!-- /.sidebar-collapse -->
		</div>
		<!-- /.navbar-static-side -->
	</nav>
