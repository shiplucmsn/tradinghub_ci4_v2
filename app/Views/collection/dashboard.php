<div class="right_col">
	<br/>
	<style>
		.huge{font-size: 25px; font-family: 'Lato', sans-serif;}
		.hugefontsize {font-size:15px; margin: 13px 0 0 0; font-weight: bold; font-family: 'Lato', sans-serif;}
		.panel-success>.panel-heading{}
		.panel-primary>.panel-heading{ }
		.panel-info>.panel-heading{ background-image: linear-gradient(-62deg, #49bf82 0%, #faac88 100%);}
		.panel-default>.panel-heading{ background:radial-gradient( circle 328px at 2.9% 15%, rgb(191, 224, 251) 0%, rgb(232, 233, 251) 25.8%, rgb(252, 239, 250) 50.8%, rgb(234, 251, 251) 77.6%, rgb(240, 251, 244) 100.7% )}
		.panel-danger>.panel-heading{ background-image: linear-gradient(-62deg, #49bf82 0%, #faac88 100%);}
		.panel-warning>.panel-heading{ background-image: linear-gradient(-62deg, #49bf82 0%, #faac88 100%);}
		.buttonicons { font-size: 18px; box-shadow: 3px 5px 9px grey; border-radius: 15%; padding: 11px; font-family: 'Lato', sans-serif; margin-bottom: 15px; }
		.topbutton{ font-family: 'Lato', sans-serif; font-weight:600;}
		.panel-heading { border-top-right-radius: 2px; border-top-left-radius: 2px;  padding: 10px 15px;  border-bottom: 1px solid transparent;  font-family: 'Lato', sans-serif;}
		.table { font-family: 'Lato', sans-serif;}
	</style>
	

		<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
		<!--------------- start Second rows------------------------>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
							<?php $totaysales =  ($countselltodaypos->totalpaytotal)?$countselltodaypos->totalpaytotal:0; ?>
							
								<div class="huge"> <?php echo round($totaysales, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Today's Sales</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($countorderecomtoday->totalpaytotal)?$countorderecomtoday->totalpaytotal:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Today's E-commerce</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6"  style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($countselltodaypos->totalpaytotal)?$countselltodaypos->totalpaytotal:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Today's POS</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6"  style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
							<?php $totalmontylysales = ($countsellposmonth->totalpaytotalmonth)?$countsellposmonth->totalpaytotalmonth:0; ?>
							
								<div class="huge"><?php echo round($totalmontylysales, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Monthly Sales</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6"  style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($countorderecommonth->totalpaytotalmonth)?$countorderecommonth->totalpaytotalmonth:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Monthly E-commerce</h5>
						</div>
					</div>					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6"  style="padding-right: 1px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($countsellposmonth->totalpaytotalmonth)?$countsellposmonth->totalpaytotalmonth:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Monthly POS</h5>
						</div>
					</div>
					
				</div>
			</div>
	<!------------------ end Second rows --------------------------->
	<!------------------ Start Third rows --------------------------->
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($totalcategory->totoalcat)?$totalcategory->totoalcat:0,2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Total Category</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
								<!-- <i class="fa fa-pie-chart fa-3x" aria-hidden="true"></i> -->
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($totalsubcategory->totoalsubcat)?$totalsubcategory->totoalsubcat:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Total Sub-category</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
								<i class="fa fa-users fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($totalcustomer->totalcustomer)?$totalcustomer->totalcustomer:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Total customer</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-tasks fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($totalproduct->totalproduct)?$totalproduct->totalproduct:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Total product</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-archive fa-3x" aria-hidden="true"></i>
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge"><?php echo round(($totalproduct->totalqty)?$totalproduct->totalqty:0, 2); ?></div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Available stocks</h5>
						</div>
					</div>
					
				</div>
			</div>
			<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 1px; padding-left: 3px;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="row">
							<div class="col-xs-3">
							<i class="fa fa-empire fa-3x" aria-hidden="true"></i>
								<!-- <i class="fa fa-pie-chart fa-3x" aria-hidden="true"></i> -->
							</div>
							<div class="col-xs-9 text-right">
								<div class="huge">--</div>								
							</div>
							<div style="clear:both"></div>
							<h5 class="hugefontsize text-center">Expired product</h5>
						</div>
					</div>
					
				</div>
			</div>
	<!---------------- end third rows--------------->		
		</div>
	

  <!------------- End Sixth------------> 

		<script type="text/javascript">
			$(document).ready(function () {
				$('.date-picker').daterangepicker({
					singleDatePicker: true,
					calender_style: "picker_4"
				}, function (start, end, label) {
					//console.log(start.toISOString(), end.toISOString(), label);
				});
			});

		</script>

	</div>
</div>
