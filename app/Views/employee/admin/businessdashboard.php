 <div class="right_col" role="main">
 	<div class="row">
 		<div class="col-md-12 col-sm-12 col-xs-12" style="margin-top:10px">
 			<div class="container">
			 	<div class="col-md-3"></div>
				 <div class="col-md-6" style="padding:5px;">
 					<div class="col-md-10 reportbox">
						<div class="col-md-8 col-md-offset-2 businesslistdetails">
							<div class="col-md-12 col-xs-12 reportscount">
								<div class="col-md-8 col-xs-8">
									<p>Daily Count </p>
								</div>
								<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($TotalBusinessToday)){ echo $TotalBusinessToday;}else{ echo 0;}?>)</span> </div>
							</div>
							<div class="col-md-12 col-xs-12 reportscount">
								<div class="col-md-8 col-xs-8">

									<p>Last Day Count</p>
								</div>
								<div class="col-md-4 col-xs-4"> <span>(<?php if(!empty($TotalBusinessLastDay)){ echo $TotalBusinessLastDay;}else{ echo 0;}?>)</span> </div>
							</div>
							<div class="col-md-12 col-xs-12 reportscount">
								<div class="col-md-8 col-xs-8">
									<p>Weekly Count </p>
								</div>
								<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($TotalBusinessWeekly)){ echo $TotalBusinessWeekly;}else{ echo 0;}?>)</span> </div>
							</div>
							<div class="col-md-12 col-xs-12 reportscount">
								<div class="col-md-8 col-xs-8">
									<p>Monthly Count</p>
								</div>
								<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($TotalBusinessMonthly)){ echo $TotalBusinessMonthly;}else{ echo 0;}?>)</span> </div>
							</div>
						</div>
 						 
 					</div>
 				</div>
				 <div class="col-md-3">
				 <a href="<?php echo base_url('admin/exportTableFromdatabase/'.'Allbusiness')?>" class="btn btn-link btn-float has-text pull-right"> <i class="glyphicon glyphicon-download"></i> Export All Business</a>
				
				 </div>
 				<?php if(!empty($employeeData)){ foreach($employeeData as $value){
						$emp_id= $value->id;
						$perEmBusToday = count($this->Admin_model->PerEmployeeBusinessToday($emp_id));  
						$perEmBusLastDay = count($this->Admin_model->PerEmployeeBusinessLastDay($emp_id));  
						$perEmBusWeekly = count($this->Admin_model->PerEmployeeBusinessweekly($emp_id));  
						$perEmBusMonthly = count($this->Admin_model->PerEmployeeBusinessMonthly($emp_id));
					//  echo "<pre>";
					//  print_r($value);
					 ?>
 				<div class="col-md-6" style="padding:5px;">
 					<div class="col-md-12 col-xs-12 reportbox">
 						<div class="col-md-10 col-xs-10" style="min-height:200px">
 							<div class="businesslistname">
 								<a class="text-justify"href="#"> <?php echo $value->username;?>
 								</a>
 							</div>
 							<div class="businesslistlocation text-justify">
							 <?php echo $value->clark_mobile;?>
 								<p> <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $value->address;?></p>
 							</div>
 							<div class="col-md-4 col-xs-4 businesslistimage">							 	 
							 <?php if(!empty($value->employeeImage)){?>
									<img src="<?php echo base_url() ?>uploads/images/employee/<?php echo $value->employeeImage; ?>"
										style="height:120px; width:100px;" />
								  <?php }else{?>
 								<img src="<?php echo base_url('asset/images/user.png');?>"
 									style="height:120px; width:100px" alt="">
								  <?php }?>
 							</div>
 							<div class="col-md-8 col-xs-8 businesslistdetails">
 								<div class="col-md-12 col-xs-12 reportscount">
 									<div class="col-md-8 col-xs-8 ">
 										<p>Daily Count </p>
 									</div>
 									<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($perEmBusToday)){ echo $perEmBusToday;}else{ echo 0;}?>)</span> </div>
 								</div>
 								<div class="col-md-12 col-xs-12 reportscount">
 									<div class="col-md-8 col-xs-8">

 										<p>Last Day Count</p>
 									</div>
 									<div class="col-md-4 col-xs-4 "> <span>(<?php if(!empty($perEmBusLastDay)){ echo $perEmBusLastDay;}else{ echo 0;}?>)</span> </div>
 								</div>
 								<div class="col-md-12 col-xs-12 reportscount">
 									<div class="col-md-8 col-xs-8">
 										<p>Weekly Count </p>
 									</div>
 									<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($perEmBusWeekly)){ echo $perEmBusWeekly;}else{ echo 0;}?>)</span> </div>
 								</div>
 								<div class="col-md-12 col-xs-12 reportscount">
 									<div class="col-md-8 col-xs-8">
 										<p>Monthly Count</p>
 									</div>
 									<div class="col-md-4 col-xs-4"><span>(<?php if(!empty($perEmBusMonthly)){ echo $perEmBusMonthly;}else{ echo 0;}?>)</span> </div>
 								</div>
 							</div>
 						</div>
 						<div class="col-md-2 col-xs-2" style="padding:0;">
 							<div class="view">
 								<div class="viewdetails">
 									<br> <br> <br>
 									<a href="<?php echo base_url('admin/allbusinesslistExcelbyEmployee/') ?>">View</a>
 								</div>
 							</div>
							 <div class="mobileview">
								<a class="btn btn-primary btn-block btnview"
									href="<?php echo base_url('admin/allbusinesslistExcelbyEmployee/') ?>">View</a>
							</div>

 						</div>
 					</div>
 				</div>
				 <?php }} ?>
 			</div>
 		</div>
 	</div>
 </div>




 <style>
 	.reportbox {
 		border: 1px solid #3d9ea0;
 		padding: 10px;

 	}

 	.reportscount {
 		font-size: 14px;
 		font-weight: 600;
 	}

 	.viewdetails {
 		/* margin-top: 100px; */
 		text-align: center;
 	}

 	.thumnailimg {
 		height: 100px !important;
 		width: 100% !important;
 	}

 	.view {
 		background: #3d9ea0;
 		min-height: 190px;
 		cursor: pointer;
 	}

 	.view a {
 		color: #fff;
 	}

 	.businesslistcat>a {
 		font-family: NationalBold, 'Helvetica Neue', Helvetica, Arial, sans-serif;
 		font-size: 14px;
 		line-height: 24px;
 		color: #807e80;
 		text-transform: uppercase;
 		margin-bottom: 12px;
 	}

 	form.example input[type=text] {
 		padding: 22px;
 		font-size: 17px;
 		border-top: none;
 		border-left: none;
 		border-bottom: 1px solid #3d9ea0;
 		float: left;
 		width: 80%;
 		background: #f1f1f1;
 	}


 	input[type=text] {
 		background-color: yellow;
 	}


 	form.example button {
 		float: left;
 		width: 20%;
 		padding: 22px;
 		background: #3D9EA0;
 		color: white;
 		font-size: 17px;
 		border: 1px solid grey;
 		border-left: none;
 		cursor: pointer;
 	}

 	form.example button:hover {
 		background: #e72732;
 	}

 	form.example::after {
 		content: "";
 		clear: both;
 		display: table;
 	}

 	::placeholder {
 		color: #3D9EA0;
 		opacity: 1;
 		/* Firefox */
 	}

 	.btnview {
 		background-color: #3d9ea0;
 		border-color: #2e6da4;
 		color: #fff !important;
 		border: 1px solid;
 	}

 	@media screen and (max-width: 768px) {
 		.view {
 			display: none;
 		}

 		.btnview {
 			display: block;
 		}

 		.thumnailimg {
 			height: 100px !important;
 			width: 200px !important;
 		}


 	}

 	@media screen and (min-width: 768px) {

 		.btnview {
 			display: none;
 		}

 	}

 	iframe {
 		height: 200px !important;
 		border: none !important;
 		width: 100% !important;
 	}

 	.businesslistname>a {
 		font-family: NationalBold, 'Helvetica Neue', Helvetica, Arial, sans-serif;
 		font-weight: 700;
 		color: #3d9ea0;
 		overflow: visible;
 		font-size: 28px;
 		line-height: 21px;
 	}

 	.searchmargin {
 		padding-top: 100px;
 		margin-bottom: 100px;
 	}
 </style>
