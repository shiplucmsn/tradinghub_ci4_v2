<div id="">
	<br>
	<!-- /.row -->
	<div class="row">
		<div class="col-lg-3 col-md-6">
			<div class="panel panel-primary">
				<div class="panel-heading">
					<div class="row">
						<div class="col-xs-3">
							<i class="fa fa-pie-chart fa-5x" aria-hidden="true"></i>
						</div>
						<div class="col-xs-9 text-right">
							<div class="huge"><?php echo $sell;?></div>
							<div>Today's Sales</div>
						</div>
					</div>
				</div>
				<a href="<?php echo base_url("sell/dailysalesreport")?>">
					<div class="panel-footer">
						<span class="pull-left">View Details</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="col-lg-3 col-md-6">
			<div class="panel panel-green">
				<div class="panel-heading">
					<div class="row">
						<div class="col-xs-3">
						<i class="fa fa-product-hunt fa-5x" aria-hidden="true"></i>
						</div>
						<div class="col-xs-9 text-right">
							<div class="huge"><?php echo $products;?></div>
							<div>Total Product</div>
						</div>
					</div>
				</div>
				<a href="<?php echo base_url("posmanager/productlistreport"); ?>">
					<div class="panel-footer">
						<span class="pull-left">View Details</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="col-lg-3 col-md-6">
			<div class="panel panel-yellow">
				<div class="panel-heading">
					<div class="row">
						<div class="col-xs-3">
						 	
							<i class="fa fa-clock-o fa-5x" aria-hidden="true"></i>
						</div>
						<div class="col-xs-9 text-right">
							<div class="huge"><?php echo $expiredsoon;?></div>
							<div>Expiring  Soon</div>
						</div>
					</div>
				</div>
				<a href="<?php echo base_url('posmanager/expiredsoonproductreport'); ?>">
					<div class="panel-footer">
						<span class="pull-left">View Details</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="col-lg-3 col-md-6">
			<div class="panel panel-red">
				<div class="panel-heading">
					<div class="row">
						<div class="col-xs-3">
							<i class="fa fa-trash fa-5x"></i>
						</div>
						<div class="col-xs-9 text-right">
							<div class="huge"><?php echo $Expiredproduct; ?></div>
							<div>Expired Product</div>
						</div>
					</div>
				</div>
				<a href="<?php echo base_url("posmanager/expiredproductreport")?>">
					<div class="panel-footer">
						<span class="pull-left">View Details</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
	</div>
	<div class="row" style="margin-bottom: 10px;">
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a target="_blank" href="<?php echo base_url("sell");?>">
					<div class="dashboardicon" style="color: #eab76d;">
						<i class="fa fa-shopping-cart"></i>
					</div>
					<div class="text-center">
						POS
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel" >
				<a  href="<?php echo base_url('sell/dailysalesreport');?>" >
					<div class="dashboardicon" style="color:#9a2121 ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Daily Sales Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a  href="<?php echo base_url('sell/clarksalesreport');?>">
					<div class="dashboardicon" style="color:#5cb85c ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Clark Sales Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/termnialsalesreport');?>">
					<div class="dashboardicon" style="color: #383a3c">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Terminal Sales Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/categorysalesreport');?>">
					<div class="dashboardicon" style="color:#227d7d ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Category Sales Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/salesreturn');?>">
					<div class="dashboardicon" style="color:#d9534f ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Return Products Reports
					</div>
				</a>
			</div>
		</div>
	</div>
	<div class="row" style="margin-bottom: 10px;">

		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/sattlementlist')?>">
					<div class="dashboardicon" style="color:#020202 ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Sattlement Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('posmanager/countcashreport')?>">
					<div class="dashboardicon" style="color:#673AB7 ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Count Cash Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('posmanager/openingamountreport')?>">
					<div class="dashboardicon" style="color:#009688 ">
					<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Opening Amount Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/employeeRegistration');?>">
					<div class="dashboardicon" style="color:#FF9800">
						<i class="fa fa-user" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Clark Create
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/clark_list');?>">
					<div class="dashboardicon" style="color:#342d42 ">
						<i class="fa fa-users" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Clark List
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url("posmanager/profitandlosereport");?>">
					<div class="dashboardicon" style="color: ">
						<i class="fa fa-line-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Profit & Lose Reports
					</div>
				</a>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="">
					<div class="dashboardicon" style="color: #630273 ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Online Sales Reports 
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="">
					<div class="dashboardicon" style="color:#E91E63 ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						POS Sales Reports
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="">
					<div class="dashboardicon" style="color: ">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Combine Sales Reports
					</div>
				</a>
			</div>
		</div>

		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="">
					<div class="dashboardicon" style="color: ">
						<i class="fa fa-sign-in" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Daily Expense  
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="">
					<div class="dashboardicon" style="color: #8BC34A">
						<i class="fa fa-bar-chart" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Daily Expense Reports 
					</div>
				</a>
			</div>
		</div>
		<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="">
					<div class="dashboardicon" style="color: #a9043c">
						<i class="fa fa-sign-in" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Login Reports
					</div>
				</a>
			</div>
		</div>
	</div>
	<div class="row">
	<div class="col-md-2">
			<div class="dashboardpanel">
				<a href="<?php echo base_url('sell/poslogout')?>">
					<div class="dashboardicon" style="color: #a9043c">
						<i class="fa fa-sign-out" aria-hidden="true"></i>
					</div>
					<div class="text-center">
						Log Out
					</div>
				</a>
			</div>
		</div>
	</div>

</div>
<!-- /#page-wrapper -->
