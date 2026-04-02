<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
			   data: "deleteId="+pid,
			   success: function() {
				  alert("Successfully Delete");
				  window.location.reload(true);
				},
				error: function() {
				  alert("There was an error. Try again please!");
			}
		 });
	}
	else{
	 return;
	}
	 
}
</script>
<br />
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="col-md-12">
					<div class="alert alert-success" role="alert">
						Welcome to Employee Dashboard!
					</div>
				</div><br />
				<div class="col-md-10">
					<?php echo session()->getFlashdata('successMsg');?>
				</div>
				<div class="x_panel">

					<div class="x_content">
						<!------------------------ invoice dashboard ------------------>
							<!-- company  -->
						<div class="col-md-12">
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#766aed;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($TodayCompany)){echo $TodayCompany;}else{echo 0;} ?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Today's Company Records</h5>
										</div>
									</div>

								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#fb9d3b;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<div class="huge">
														<?php if(!empty($WeeklyCompany)){echo $WeeklyCompany;}else{echo 0;} ?>
													</div>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center"> Weekly Company Records</h5>
										</div>
									</div>

								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#09b549;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($MonthlyCompany)){echo $MonthlyCompany;}else{echo 0;} ?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Monthly Company Records</h5>
										</div>
									</div>

								</div>
							</div>
						</div>
						<!-- Business  -->
						<div class="col-md-12">
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#766aed;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($TodayBusiness)){echo $TodayBusiness;}else{echo 0;} ?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Today's Business Records</h5>
										</div>
									</div>

								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#fb9d3b;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($WeeklyBusiness)){echo $WeeklyBusiness;}else{ echo 0;}?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Weekly Business Records</h5>
										</div>
									</div>

								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#09b549;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($MonthlyBusiness)){echo $MonthlyBusiness;}else{ echo 0;}?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Monthly Business Records</h5>
										</div>
									</div>

								</div>
							</div>
						</div>

						<!-- Service  -->
						<div class="col-md-12">
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#766aed;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($TodayService)){echo $TodayService;}else{echo 0;} ?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Today's Service Records</h5>
										</div>
									</div>

								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#fb9d3b;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($WeeklyService)){echo $WeeklyService;}else{ echo 0;}?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Weekly Service Records</h5>
										</div>
									</div>

								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-6 col-xs-6"
								style="padding-right: 3px; padding-left: 6px;">
								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row" style="color:#09b549;">
											<div class="col-xs-3">
												<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
											</div>
											<div class="col-xs-9 text-right">
												<div class="huge">
													<?php if(!empty($MonthlyService)){echo $MonthlyService;}else{ echo 0;}?>
												</div>
											</div>
											<div style="clear:both"></div>
											<h5 class="hugefontsize text-center">Monthly Service Records</h5>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
	<style>
		.panel-default>.panel-heading {
			background: radial-gradient(circle 328px at 2.9% 15%, rgb(191, 224, 251) 0%, rgb(232, 233, 251) 25.8%, rgb(252, 239, 250) 50.8%, rgb(234, 251, 251) 77.6%, rgb(240, 251, 244) 100.7%);
		}

		.notification .badge {
			border-radius: 45%;
			background: #d80a0a;
			color: white;
			font-weight: 700;
		}
	</style>
