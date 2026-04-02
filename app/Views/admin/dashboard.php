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
	<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 8px;">
	<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
		<a style="text-decoration:none;" href="<?php echo base_url('admin/clarkindex'); ?>"><button class="btn btn-info btn-lg btn-block topbutton"><i class="fa fa-users"></i> Clark</button></a>
	</div>
	<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
		<a style="text-decoration:none;" href="<?php echo base_url('admin/terminalindex'); ?>"><button class="btn btn-info btn-lg btn-block topbutton"><i class="fa fa-plus"></i> Terminal Create</button></a>
	</div>
	<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
		<a style="text-decoration:none;" href="<?php echo base_url('admin/possalesindex'); ?>"><button class="btn btn-info btn-lg btn-block topbutton"><i class="fa fa-shopping-cart"></i> Sales</button></a>
	</div>
	<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
		<a style="text-decoration:none;" href="<?php echo base_url('admin/sattlementindex'); ?>"><button class="btn btn-info btn-lg btn-block topbutton"><i class="fa fa-desktop"></i> Sattlement</button></a>	
	</div>
	<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
		<a style="text-decoration:none;" href="<?php echo base_url('admin/posreportindex'); ?>"><button class="btn btn-info btn-lg btn-block topbutton"><i class="fa fa-area-chart"></i> Reports</button></a>	
	</div>
	<div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
		<a style="text-decoration:none;" href="<?php echo base_url('posmanager/openingamountreport'); ?>"><button class="btn btn-info btn-lg btn-block topbutton"><i class="fa fa-user"></i> Accounts</button></a>	
	</div>
	</div>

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
	
	<!---------------- Start Fourth rows--------------->
	<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
 <!------------- Start chart------------>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">

google.charts.load('current', {'packages':['corechart', 'bar']});
      	google.charts.setOnLoadCallback(drawChart);

		function drawChart() {
			var data = google.visualization.arrayToDataTable([
				['Week', 'Total Sales Amount', 'Discount Amount'],
				['Sunday',     <?php echo ($grap_sunday->totalpay)?$grap_sunday->totalpay:0; ?>,      <?php echo ($grap_sunday->totaldiscount)?$grap_sunday->totaldiscount:0; ?>],
				['Monday',     <?php echo ($grap_monday->totalpay)?$grap_monday->totalpay:0; ?>,      <?php echo ($grap_monday->totaldiscount)?$grap_monday->totaldiscount:0; ?>],
				['Tuesday',    <?php echo ($grap_tuesday->totalpay)?$grap_tuesday->totalpay: 0; ?>,     <?php echo ($grap_tuesday->totaldiscount)?$grap_tuesday->totaldiscount:0; ?>],
				['Wednesday',  <?php echo ($grap_wednesday->totalpay)?$grap_wednesday->totalpay:0; ?>,     <?php echo ($grap_wednesday->totaldiscount)?$grap_wednesday->totaldiscount:0; ?>],
				['Thursday',   <?php echo ($grap_thursday->totalpay)?$grap_thursday->totalpay:0; ?>,     <?php echo ($grap_thursday->totaldiscount)?$grap_thursday->totaldiscount:0; ?>],
				['Friday',     <?php echo ($grap_friday->totalpay)?$grap_friday->totalpay:0; ?>,       <?php echo ($grap_friday->totaldiscount)?$grap_friday->totaldiscount:0; ?>],
				['Saturday',   <?php echo ($grap_saturday->totalpay)?$grap_saturday->totalpay:0; ?>,     <?php echo ($grap_saturday->totaldiscount)?$grap_saturday->totaldiscount:0; ?>],
			]);

			var options = {
			bars: 'vertical', // Required for Material Bar Charts vertical horizontal.
			hAxis: {format: 'decimal'},
			colors: ['#1b9e77', '#d95f02', '#7570b3']
			};
			var chart = new google.visualization.AreaChart(document.getElementById('chart_divbar'));
         chart.draw(data, options);

			
		}


			function onchangediscountsales(val){
				$.post("<?php echo base_url("administration/ajaxdiscountsales/"); ?>"+val, function(res){
					objecdata = JSON.parse(res);
					if(objecdata.status === 'week'){
					/* value */ 
					var sun_val = (objecdata.grap_sunday.totalpay ? objecdata.grap_sunday.totalpay: 0);
					var mon_val = (objecdata.grap_monday.totalpay ? objecdata.grap_monday.totalpay: 0);
					var tue_val = (objecdata.grap_tuesday.totalpay ? objecdata.grap_tuesday.totalpay: 0);
					var wed_val = (objecdata.grap_wednesday.totalpay ? objecdata.grap_wednesday.totalpay: 0);
					var thus_val = (objecdata.grap_thursday.totalpay ? objecdata.grap_thursday.totalpay: 0);
					var fri_val = (objecdata.grap_friday.totalpay ? objecdata.grap_friday.totalpay: 0);
					var sat_val = (objecdata.grap_saturday.totalpay ? objecdata.grap_saturday.totalpay: 0);

					/* discount */
					var sun_dis = (objecdata.grap_sunday.totaldiscount ? objecdata.grap_sunday.totaldiscount: 0);
					var mon_dis = (objecdata.grap_monday.totaldiscount ? objecdata.grap_monday.totaldiscount: 0);
					var tue_dis = (objecdata.grap_tuesday.totaldiscount ? objecdata.grap_tuesday.totaldiscount: 0);
					var wed_dis = (objecdata.grap_wednesday.totaldiscount ? objecdata.grap_wednesday.totaldiscount: 0);
					var thus_dis = (objecdata.grap_thursday.totaldiscount ? objecdata.grap_thursday.totaldiscount: 0);
					var fri_dis = (objecdata.grap_friday.totaldiscount ? objecdata.grap_friday.totaldiscount: 0);
					var sat_dis = (objecdata.grap_saturday.totaldiscount ? objecdata.grap_saturday.totaldiscount: 0);
					

					dd = [['Year', 'Total Sales Amount', 'Discount Amount'],
							['Sunday',  parseInt(sun_val),    parseInt(sun_dis)],
							['Monday',  parseInt(mon_val),    parseInt(mon_dis)],
							['Tuesday',  parseInt(tue_val),   parseInt(tue_dis)],
							['Wednesday',  parseInt(thus_val),     parseInt(wed_dis)],
							['Thursday', parseInt(thus_val),     parseInt(thus_dis)],
							['Friday',  parseInt(fri_val),  parseInt(fri_dis)],
							['Saturday',  parseInt(sat_val),   parseInt(sat_dis)]
						];
					}else if(objecdata.status === 'month'){
						var htmlweeK = [['Date', 'Total Sales Amount', 'Discount Amount']];
						Object.values(objecdata).map(function(value, index) {
							datedata = value.date;
							if(datedata){
							tpay = (value.totalpay ? value.totalpay : 0 );
							tdis = (value.totaldiscount ? value.totaldiscount : 0 );
							htmlweeK.push([value.date,  parseInt(tpay), parseInt(tdis)]);
							}
							});
							dd = htmlweeK;
							
					}else if(objecdata.status === 'year'){
						var htmlyar = [['Year', 'Total Sales Amount', 'Discount Amount']];
						Object.values(objecdata).map(function(value, index) {
							monthname = value.monthname;
							if(monthname){
							tpay = (value.totalpay ? value.totalpay : 0 );
							tdis = (value.totaldiscount ? value.totaldiscount : 0 );
							htmlyar.push([monthname,  parseInt(tpay), parseInt(tdis)]);
							}
							});
							dd = htmlyar;							
					}else if(objecdata.status === 'allyear'){
						var htmle = [['All', 'Total Sales Amount', 'Discount Amount']];
						Object.values(objecdata).map(function(value, index) {
							year_name = value.yearname;
							if(year_name){
							tpay = (value.totalpayyear ? value.totalpayyear : 0 );
							tdis = (value.totaldiscountyear ? value.totaldiscountyear : 0 );
							htmle.push([value.yearname,  parseInt(tpay), parseInt(tdis)]);
							}
							});
							dd = htmle;							
					}
					var options = {
					bars: 'vertical', // Required for Material Bar Charts vertical horizontal.
					hAxis: {format: 'decimal'},
					colors: ['#1b9e77', '#d95f02', '#7570b3']
					};
					var data = google.visualization.arrayToDataTable(dd);
					var chart = new google.visualization.AreaChart(document.getElementById('chart_divbar'));
                    chart.draw(data, options);

						

				});				
			}
     
    </script>
	<div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="panel-title pull-left">
					Discount sales (<?php echo date('M'); ?> - <?php echo date('Y'); ?>)
				</div>
				<div class="panel-title pull-right">
			      <select onchange="onchangediscountsales(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
						<option value="a">All Year</option>
					</select>
				</div>
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
				<div id="chart_divbar" style="width: 100%; height: 350px"></div>
			</div>
		</div>		
	</div>
	
    <script type="text/javascript">
	 google.charts.load('current', {'packages':['corechart', 'bar']});
      google.charts.setOnLoadCallback(drawChartCustomer);
      function drawChartCustomer(){
        var data = google.visualization.arrayToDataTable([
         	['Week', 'Register User List'],
         	['Sunday',     <?php echo ($grapcustomer_sunday->totalcustomer)?$grapcustomer_sunday->totalcustomer:0; ?>],   
			['Monday',     <?php echo ($grapcustomer_monday->totalcustomer)?$grapcustomer_monday->totalcustomer:0; ?> ], 
			['Tuesday',    <?php echo ($grapcustomer_tuesday->totalcustomer)?$grapcustomer_tuesday->totalcustomer: 0; ?>],
			['Wednesday',  <?php echo ($grapcustomer_wednesday->totalcustomer)?$grapcustomer_wednesday->totalcustomer:0; ?>],
			['Thursday',   <?php echo ($grapcustomer_thursday->totalcustomer)?$grapcustomer_thursday->totalcustomer:0; ?> ],
			['Friday',     <?php echo ($grapcustomer_friday->totalcustomer)?$grapcustomer_friday->totalcustomer:0; ?>],    
			['Saturday',   <?php echo ($grapcustomer_saturday->totalcustomer)?$grapcustomer_saturday->totalcustomer:0; ?>]
        ]);

        var options = {
          bars: 'vertical', // Required for Material Bar Charts.
          hAxis: {format: 'decimal'},
          colors: ['#7570b3', '#1b9e77', '#d95f02']
        };

		var chart = new google.visualization.AreaChart(document.getElementById('chart_div'));
         chart.draw(data, options);
       
      }

	  function ajaxcustomerregister(val){
				$.post("<?php echo base_url("administration/ajaxcustomerregister/"); ?>"+val, function(res){
					objecdata = JSON.parse(res);
					if(objecdata.status === 'week'){
					/* value */ 
					var sun_val = (objecdata.grapcustomer_sunday.totalcustomer ? objecdata.grapcustomer_sunday.totalcustomer: 0);
					var mon_val = (objecdata.grapcustomer_monday.totalcustomer ? objecdata.grapcustomer_monday.totalcustomer: 0);
					var tue_val = (objecdata.grapcustomer_tuesday.totalcustomer ? objecdata.grapcustomer_tuesday.totalcustomer: 0);
					var wed_val = (objecdata.grapcustomer_wednesday.totalcustomer ? objecdata.grapcustomer_wednesday.totalcustomer: 0);
					var thus_val = (objecdata.grapcustomer_thursday.totalcustomer ? objecdata.grapcustomer_thursday.totalcustomer: 0);
					var fri_val = (objecdata.grapcustomer_friday.totalcustomer ? objecdata.grapcustomer_friday.totalcustomer: 0);
					var sat_val = (objecdata.grapcustomer_saturday.totalcustomer ? objecdata.grapcustomer_saturday.totalcustomer: 0);

					
					dd = [['Year', 'Total Sales Amount'],
							['Sunday',  parseInt(sun_val)],
							['Monday',  parseInt(mon_val)],
							['Tuesday',  parseInt(tue_val)],
							['Wednesday',  parseInt(thus_val)],
							['Thursday', parseInt(thus_val)],
							['Friday',  parseInt(fri_val)],
							['Saturday',  parseInt(sat_val)]
						];
					}else if(objecdata.status === 'month'){
						var html = [['Date', 'Registered Customer']];
						Object.values(objecdata).map(function(value, index) {
							datedata = value.date;
							if(datedata){
							tpay = (value.totalcustomer ? value.totalcustomer : 0 );
							html.push([value.date,  parseInt(tpay)]);
							}
							});
							dd = html;
							
					}else if(objecdata.status === 'year'){
						var html = [['Year', 'Registered Customer']];
						Object.values(objecdata).map(function(value, index) {
							monthname = value.monthname;
							if(monthname){
							tpay = (value.totalcustomer ? value.totalcustomer : 0 );
							html.push([monthname,  parseInt(tpay)]);
							}
							});
							dd = html;							
					}
						
					
						// google.charts.on('current', {'packages':['corechart']});
						// google.charts.setOnLoadCallback(drawChart);
						google.charts.load('current', {'packages':['corechart', 'bar']});
                        google.charts.setOnLoadCallback(drawChart);
						function drawChart() {
						var data = google.visualization.arrayToDataTable(dd);

						var options = {
						bars: 'vertical', // Required for Material Bar Charts vertical horizontal.
						hAxis: {format: 'decimal'},
						colors: ['#7570b3', '#1b9e77', '#d95f02']
						};

						var chart = new google.visualization.AreaChart(document.getElementById('chart_div'));
                        chart.draw(data, options);
						
					}

				});
				
			}

  </script>
	<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
		<div class="panel panel-default">
		<div class="panel-heading">
				<div class="panel-title pull-left">
					Customer Count
				</div>
				<div class="panel-title pull-right">
				<select onchange="ajaxcustomerregister(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
					</select>
				</div>
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
				<!-- <div id="line_top_x" style="width: 100%; height: 350px"></div> -->
				<div id="chart_div" style="width: 100%; height: 410px"></div>
			</div>
		</div>		
	</div>

	
	<script type="text/javascript">
     google.charts.load('current', {'packages':['corechart', 'bar']});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Company Information', 'Total Amount'],
          ['Total Sales',     <?php echo $piegraphtotal->totalpay; ?>]
        ]);

        var options = {
          title: '',
          is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);
      }

	  function ajaxpiesales(val){
				$.post("<?php echo base_url("administration/ajaxpiesales/"); ?>"+val, function(res){
					objecdata = JSON.parse(res);
					if(objecdata.status === 'week'){
					/* value */ 
					var sun_val = (objecdata.piegraphtotal.totalpay ? objecdata.piegraphtotal.totalpay: 0);
				
					dd = [['Company Information', 'Total Amount'],
							['Total Sales',  parseInt(sun_val)]
						];
					}else if(objecdata.status === 'month'){
						var html = [['Company Information', 'Total Amount']];
						Object.values(objecdata).map(function(value, index) {
							totalpaydata = value.totalpay;							
							if(totalpaydata){
							tpay = (value.totalpay ? value.totalpay : 0 );
							html.push(['Total Sales',  parseInt(tpay)]);
							}
							});
							dd = html;
							
					}else if(objecdata.status === 'year'){
						var html = [['Company Information', 'Total Amount']];
						Object.values(objecdata).map(function(value, index) {
							totalpaydata = value.totalpay;
							if(totalpaydata){
							tpay = (value.totalpay ? value.totalpay : 0 );
							html.push(['Total Sales',  parseInt(tpay)]);
							}
							});
							dd = html;							
					}
						
					google.charts.load('current', {'packages':['corechart', 'bar']});
					google.charts.setOnLoadCallback(drawChart);
					function drawChart() {
						var data = google.visualization.arrayToDataTable(dd);

						var options = {
						title: '',
						is3D: true,
						};

						var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
						chart.draw(data, options);
					}

				});
				
			}
    </script>
	<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
		<div class="panel panel-default">
		<div class="panel-heading">
				<div class="panel-title pull-left">
					Sales by outlet
				</div>
				<div class="panel-title pull-right">
				<select onchange="ajaxpiesales(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
					</select>
				</div>			
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
				<div id="piechart_3d" style="width: 100%; height: 350px"></div>
			</div>
		</div>		
	</div>

	<script type = "text/javascript">
         google.charts.load('current', {'packages':['corechart', 'bar']});  
         function drawChart() {
            // Define the chart to be drawn.
            var data = google.visualization.arrayToDataTable([
               ['Week', 'Sales'],
               ['<?php echo date('Y-m-d'); ?>',  <?php echo ($grap_day_1->totalpay)?$grap_day_1->totalpay:0; ?>],             
               ['<?php echo date('Y-m-d',strtotime("-1 days")); ?>',  <?php echo ($grap_day_2->totalpay)?$grap_day_2->totalpay:0; ?>],
               ['<?php echo date('Y-m-d',strtotime("-2 days")); ?>',  <?php echo ($grap_day_3->totalpay)?$grap_day_3->totalpay:0; ?>],
               ['<?php echo date('Y-m-d',strtotime("-3 days")); ?>',  <?php echo ($grap_day_4->totalpay)?$grap_day_4->totalpay:0; ?>],
               ['<?php echo date('Y-m-d',strtotime("-4 days")); ?>',  <?php echo ($grap_day_5->totalpay)?$grap_day_5->totalpay:0; ?>],
               ['<?php echo date('Y-m-d',strtotime("-5 days")); ?>',  <?php echo ($grap_day_6->totalpay)?$grap_day_6->totalpay:0; ?>],
               ['<?php echo date('Y-m-d',strtotime("-6 days")); ?>',  <?php echo ($grap_day_7->totalpay)?$grap_day_7->totalpay:0; ?>],
            ]);

            var options = {title: 'This Week Sales Report'}; 

            // Instantiate and draw the chart.
            var chart = new google.visualization.BarChart(document.getElementById('container'));
            chart.draw(data, options);
         }
         google.charts.setOnLoadCallback(drawChart);
      </script>
	<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
		<div class="panel panel-default">
		<div class="panel-heading">
				<div class="panel-title pull-left">
					This Week Sales
					
				</div>
				
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
			<div id = "container" style = "width: 100%; height: 350px; margin: 0 auto">
			</div>
		</div>		
	</div>
	
	</div>
 <!------------- end Fourth------------>

 <!---------------- Start Five rows--------------->
 <div class="col-md-12 col-sm-12 col-xs-12">    
	<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="panel-title pull-left">
					Top Sales Product
				</div>
				<div class="panel-title pull-right">
					<select onchange="onchangetopsales(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
					</select>
				</div>
				<script>
					function onchangetopsales(val){
						$.post("<?php echo base_url("administration/ajaxtopsales/"); ?>"+val, function(res){
							
							 objecdata = JSON.parse(res);
						var htmlval = '';
							objecdata.forEach(function(value,index){
								htmlval +=`<tr>
									<td>${value.productname}</td>
									<td>${value.price}</td>
									<td>${value.totalqty}</td>
									<td>${value.totalprice}</td>
								</tr>`;
							});
							htmlval +='';
							$("#topsalesdata").html(htmlval);
						});
					}

				</script>
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
				<table class="table">
					<thead>
					<tr>
						<th>Name</th>
						<th>Price</th>
						<th>Qty</th>
						<th>Total value</th>
					</tr>
					</thead>
					<tbody id="topsalesdata">
					<?php foreach($toproductsales as $key=>$value){ ?>
					<tr>
						<td><?php echo $value->productname; ?></td>
						<td><?php echo $value->price; ?></td>
						<td><?php echo $value->totalqty; ?></td>
						<td><?php echo $value->totalprice; ?></td>
					</tr>
					<?php } ?>
					</tbody>
				</table>
				<a class="pull-right" href="">See more </a>
			</div>
		</div>		
	</div>	
    
	<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
		<div class="panel panel-default">
		<div class="panel-heading">
				<div class="panel-title pull-left">
				Top Selling Category
				</div>
				<div class="panel-title pull-right">
				   <select onchange="onchangetopsalescategory(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
					</select>
				</div>
				<script>				
				function onchangetopsalescategory(val){
						$.post("<?php echo base_url("administration/ajaxtopsalescategory/"); ?>"+val, function(res){
						
							 objecdata = JSON.parse(res);
						var htmlval = '';
							objecdata.forEach(function(value,index){
								htmlval +=`<tr>
									<td>${value.cat_id}</td>
									<td>${value.price}</td>
									<td>${value.totalqty}</td>
									<td>${value.totalprice}</td>
								</tr>`;
							});
							htmlval +='';
							$("#topsalesdatacategory").html(htmlval);
						});
					}
				</script>
				<div class="clearfix"></div>
			</div>
			<div class="panel-body">
			<table class="table">
					<thead>
					<tr>
						<th>Name</th>
						<th>Price</th>
						<th>Qty</th>
						<th>Total value</th>
					</tr>
					</thead>
					<tbody id="topsalesdatacategory">
					<?php foreach($toproductsalescategory as $key=>$value){ ?>
					<tr>
						<td><?php echo $value->cat_id; ?></td>
						<td><?php echo $value->price; ?></td>
						<td><?php echo $value->totalqty; ?></td>
						<td><?php echo $value->totalprice; ?></td>
					</tr>
					<?php } ?>
					</tbody>
				</table>
				<a class="pull-right" href="">See more </a>
			</div>
		</div>		
	</div>
	
	
	
	</div>
 <!------------- end Fiveth------------>

 <!------------- Start Sixth------------>
 <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12"> 
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url("admin/possalesindex"); ?>">
	  		<button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-shopping-cart fa-3x" aria-hidden="true"></i> 
			   <p> POS </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	  		<a href="<?php echo base_url("sell/dailysalesreport"); ?>">
				<button  class="btn btn-default btn-block btn-lg text-center buttonicons"><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
					<p> Daily report  </p>
				</button>
		   </a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
		<a href="<?php echo base_url("sell/clarksalesreport"); ?>">
			<button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
			<p> Clark report  </p>
			</button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url("sell/termnialsalesreport"); ?>">
		<button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
			<p> Terminal Report  </p>
		</button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url("sell/categorysalesreport"); ?>">
	       <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		    <p> Category Report  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url("sell/salesreturn"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Return report  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	  <a href="<?php echo base_url("admin/sattlementindex"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Sattlement Rep </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	  <a href="<?php echo base_url("sell/termnialsalesreport"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Terminal Sales  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url("posmanager/countcashreport"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Countcash Report  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url("posmanager/openingamountreport"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Opening Amount  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url("sell/employeeRegistration"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Clark Create  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url("sell/clark_list"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Clark List  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url("posmanager/profitandlosereport"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Profit & Lose  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url("admin/ecommercereportindex"); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> E-commerce Rep  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url("admin/posreportindex"); ?>">
	  	   <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		    <p> POS Report  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	   <a href="<?php echo base_url(""); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Combine Reports  </p>
		   </button>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url(""); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Daily Expense  </p>
		   </button>
		</a>
	  </div>
	  <div class="col-md-2 col-lg-2 col-sm-6 col-xs-6">
	    <a href="<?php echo base_url(""); ?>">
	  	 <button class="btn btn-default btn-block btn-lg text-center buttonicons" ><i class="fa fa-bar-chart fa-3x" aria-hidden="true"></i>
		   <p> Log Activities  </p>
		   </button>
		</a>
	  </div>
	 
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
