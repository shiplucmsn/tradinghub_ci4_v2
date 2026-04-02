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
<br/>
<div class="right_col" role="main">
<div class="col-xs-12 col-md-12 col-lg-12">
<div class="box">
    <div class="box-body"><br/>
        <div class="row">
           
 <div class="col-md-12 col-lg-12">
 <script>
 	function onchangediscountsales(val){
        $("#loadingpage").show();
            $.post("<?php echo base_url("AccountController/ajaxdiscountsales/"); ?>"+val, function(res){
                objecdata = JSON.parse(res);
                if(objecdata.status === 'week'){
                    totalPaid = parseFloat(objecdata.grap_sunday.totalPaid).toFixed(2);
                    grandTotal = parseFloat(objecdata.grap_sunday.grandTotal).toFixed(2);
                    totalpay = parseFloat(objecdata.grap_sunday.totalpay).toFixed(2);
                    totalDue = parseFloat(objecdata.grap_sunday.totalDue).toFixed(2);
                    $(".daysId").html("LAST 1 Week");  
                    $(".grandTotal").html(grandTotal);  
                    $(".totalPaid").html(totalPaid);  
                    $(".totalDue").html(totalDue);  
                    $(".totalpay").html(totalpay);  
                }else if(objecdata.status === 'month'){						
                    totalPaid = parseFloat(objecdata.grap_sunday.totalPaid).toFixed(2);
                    grandTotal = parseFloat(objecdata.grap_sunday.grandTotal).toFixed(2);
                    totalpay = parseFloat(objecdata.grap_sunday.totalpay).toFixed(2);
                    totalDue = parseFloat(objecdata.grap_sunday.totalDue).toFixed(2);
                    $(".daysId").html("LAST 1 Month");
                    $(".grandTotal").html(grandTotal);  
                    $(".totalPaid").html(totalPaid);  
                    $(".totalDue").html(totalDue);  
                    $(".totalpay").html(totalpay);    
                }else if(objecdata.status === 'year'){
                    totalPaid = parseFloat(objecdata.grap_sunday.totalPaid).toFixed(2);
                    grandTotal = parseFloat(objecdata.grap_sunday.grandTotal).toFixed(2);
                    totalpay = parseFloat(objecdata.grap_sunday.totalpay).toFixed(2);
                    totalDue = parseFloat(objecdata.grap_sunday.totalDue).toFixed(2);
                    $(".daysId").html("LAST 365 DAYS"); 
                    $(".grandTotal").html(grandTotal);  
                    $(".totalPaid").html(totalPaid);  
                    $(".totalDue").html(totalDue);  
                    $(".totalpay").html(totalpay);                          
                }else if(objecdata.status === 'allyear'){
                    totalPaid = parseFloat(objecdata.grap_sunday.totalPaid).toFixed(2);
                    grandTotal = parseFloat(objecdata.grap_sunday.grandTotal).toFixed(2);
                    totalpay = parseFloat(objecdata.grap_sunday.totalpay).toFixed(2);
                    totalDue = parseFloat(objecdata.grap_sunday.totalDue).toFixed(2); 
                    $(".daysId").html("All Years");
                    $(".grandTotal").html(grandTotal);  
                    $(".totalPaid").html(totalPaid);  
                    $(".totalDue").text(totalDue);  
                    $(".totalpay").html(totalpay);  
                }
            
                $("#loadingpage").hide();  

            });				
        }
     
    </script>
 <div class="x_content">
		<!------------------------ invoice dashboard ------------------>					
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="panel panel-default">               
                <div class="panel-heading">
                <div class="panel-title pull-right">
			      <select onchange="onchangediscountsales(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
						<option value="a">All Year</option>
					</select>
				</div>
                    <h1 class="commoncolor">Invoices</h1>
                 <!---------------- first Section ------------->
                    <p style="font-size:14px;" class="commoncolor"><b><?php echo $currency; ?><span class="totalDue"><?php echo round($grap_sunday->totalDue, 2); ?></span> UNPAID</b> <span class="daysId">LAST 1 WEEK</span></p>
                    <table class="table commoncolor">
                        <tr>
                            <td style="font-size:16px;">
                            <?php echo $currency; ?><span class="totalDue"><?php echo round($grap_sunday->totalDue, 2); ?></span><br/>
                             OVER DUE
                            </td>
                            <td class="text-center" style="font-size:16px;">
                            <?php echo $currency; ?><span class="totalDue"><?php echo round($grap_sunday->totalDue, 2); ?></span><br/>
                             NOT DUE YET
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <div class="progress">
                                    <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="min-width:2em;width: 60%;">
                                
                                    </div>
                                </div>
                            </td>                            
                        </tr>
                    </table>

                    <!---------------- Second Section ------------->
                    <p style="font-size:14px;" class="commoncolor"><b> <?php echo $currency; ?><span class="totalPaid"><?php echo round($grap_sunday->totalPaid, 2); ?></span> PAID</b> <span class="daysId">LAST 1 WEEK</span></p>
                    <table class="table commoncolor">
                        <tr>
                            <td style="font-size:16px;">
                             <?php echo $currency; ?><span class="totalDue"><?php echo round($grap_sunday->totalDue, 2); ?></span><br/>
                             NOT DEPOSITED
                            </td>
                            <td class="text-center" style="font-size:16px;">
                            <?php echo $currency; ?><span class="totalPaid"><?php echo round($grap_sunday->totalPaid, 2); ?></span><br/>
                              DEPOSITED
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <div class="progress">
                                    <div class="progress-bar progress-bar-primary " role="progressbar" aria-valuenow="20"
                                    aria-valuemin="0" aria-valuemax="100" style="width:100%">
                                   
                                    </div>

                                    <div class="progress-bar progress-bar-success active" role="progressbar" aria-valuenow="15"
                                    aria-valuemin="0" aria-valuemax="100" style="width:40%">
                               
                                    </div>
                                    </div>
                            </td>                            
                        </tr>
                    </table>
                   
                </div>
               
            </div>
        </div>
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <script>
              
           function onchangeAccounts(val){
                   $("#loadingpage").show();  
                   $.post("<?php echo base_url("AccountController/ajaxAccounts/"); ?>"+val, function(res){                   
                    objecdata = JSON.parse(res);                    
                    var dataRows = [['Category', 'Value']];
                    for (var i = 0; i < objecdata.length; i++) {
                        dataRows.push([objecdata[i].cat_name, parseFloat(objecdata[i].grandTotal)]);                 
                    }                                
                    google.charts.load("current", {packages:["corechart"]});
                    google.charts.setOnLoadCallback(drawChart); 
                    function drawChart() {                             
                        data =  google.visualization.arrayToDataTable(dataRows);
                        var options = {
                        title: 'Expenses',
                        pieHole: 0.4,
                        };

                        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
                        chart.draw(data, options);
                    } 
                       $("#loadingpage").hide();  
                       
                    });
               }             
           </script>

        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                <div class="panel-title pull-right">
			      <select onchange="onchangeAccounts(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
						<option value="a">All Year</option>
					</select>
				</div>

                    <h1 class="commoncolor">Accounts</h1>
                 <!---------------- first Section ------------->
                    <!---------------- Second Section ------------->
                        <script type="text/javascript">                                  
                        google.charts.load("current", {packages:["corechart"]});
                            google.charts.setOnLoadCallback(drawChart); 
                            function drawChart() {                             
                                data =  google.visualization.arrayToDataTable([['Category', 'Value'],
                               <?php foreach($accountsdata as $value){ ?>
                                ["<?php echo $value->cat_name; ?>", <?php echo $value->grandTotal; ?>],
                               <?php } ?>
                                ]);
                                var options = {
                                title: 'Accounts',
                                pieHole: 0.4,
                                };

                                var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
                                chart.draw(data, options);
                            }     
                            
                        </script>
                 <div id="donutchart" style="width: 300px; height: 280px;"></div>
                   
                </div>
                <style>
                    .table>tbody>tr>td{
                        border-top: 1px solid #ffffff;
                        padding: 0px 0px;
                    }
                  .commoncolor{color:#445265}
                </style>

           
                
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <!-- <div class="panel-title pull-right">
                    <select onchange="onchangediscountsales3(this.value)">
                            <option value="w">Weekly</option>
                            <option value="m">Monthly</option>
                            <option value="y">Yearly</option>
                            <option value="a">All Year</option>
                        </select>
                    </div> -->
                    <h1 class="commoncolor">Bank Acconts</h1>
                 <!---------------- first Section ------------->
                 <?php 
                //  print "<pre>";
                //  print_r($payabledatabank); 
                    foreach($payabledatabank as $value){ ?>
                    <p style="font-size:17px;" class="commoncolor"><b><?php echo $value->bank_name; ?></b><br/>
                    <small>Updated <?php echo $value->appointDate; ?>
                   </small></p>
                    
                    <table class="table commoncolor">
                        <tr>
                            <td style="font-size:13px;">
                             Bank Blance <br/>
                             In QuickBooks
                            </td>
                            <td class="text-center" style="font-size:13px;">
                            <?php echo $currency; ?><?php echo $value->amount; ?><br/>
                            <?php echo $currency; ?><?php echo $value->paidAmount; ?>
                            </td>
                            <td class="text-center" style="font-size:16px;">
                            <?php echo $value->amount; ?><br>
                             <a href="#">Total View</a>
                            </td>
                        </tr>
                    </table>
                    <hr/>
                    <?php } ?>
                    <!---------------- Second Section ------------->
                    
                   
                </div>
               
            </div>
        </div>

    </div>
    <!------------ second  row ------------------->
    <div class="x_content">
    <script>
 	function onchangeProfitLoss(val){
        $("#loadingpage").show();
            $.post("<?php echo base_url("AccountController/onchangeProfitLoss/"); ?>"+val, function(res){
                objecdata = JSON.parse(res);
                console.log(objecdata);
                if(objecdata.status === 'week'){
                    grandTotal = parseFloat(objecdata.payabledata.grandTotal).toFixed(2);                   
                    $(".costValuehere").html(grandTotal); 
                    totalSalesPrice = parseInt(objecdata.profitData.totalSalesPrice);                   
                    totalPurchaseQty = parseInt(objecdata.profitData.totalPurchaseQty); 
                    profit = parseFloat(totalSalesPrice - totalPurchaseQty).toFixed(2);    
                  //  console.log(profit);              
                    $(".ProfitValue").html(profit); 
                }else if(objecdata.status === 'month'){						
                    grandTotal = parseFloat(objecdata.payabledata.grandTotal).toFixed(2);                   
                    $(".costValuehere").html(grandTotal); 
                    totalSalesPrice = parseInt(objecdata.profitData.totalSalesPrice);                   
                    totalPurchaseQty = parseInt(objecdata.profitData.totalPurchaseQty); 
                    profit = parseFloat(totalSalesPrice - totalPurchaseQty).toFixed(2);                  
                    $(".ProfitValue").html(profit); 
                }else if(objecdata.status === 'year'){
                    grandTotal = parseFloat(objecdata.payabledata.grandTotal).toFixed(2);                   
                    $(".costValuehere").html(grandTotal); 
                    totalSalesPrice = parseInt(objecdata.profitData.totalSalesPrice);                   
                    totalPurchaseQty = parseInt(objecdata.profitData.totalPurchaseQty); 
                    profit = parseFloat(totalSalesPrice - totalPurchaseQty).toFixed(2);                  
                    $(".ProfitValue").html(profit);                      
                }else if(objecdata.status === 'allyear'){
                    grandTotal = parseFloat(objecdata.payabledata.grandTotal).toFixed(2);                   
                    $(".costValuehere").html(grandTotal); 
                    totalSalesPrice = parseInt(objecdata.profitData.totalSalesPrice);                   
                    totalPurchaseQty = parseInt(objecdata.profitData.totalPurchaseQty); 
                    profit = parseFloat(totalSalesPrice - totalPurchaseQty).toFixed(2);                  
                    $(".ProfitValue").html(profit); 
                }
               
                $("#loadingpage").hide();  

            });				
        }
     
    </script>

		<!------------------------ invoice dashboard ------------------>					
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                <div class="panel-title pull-right">
                 <select onchange="onchangeProfitLoss(this.value)">
						<option value="w">Weekly</option>
						<option value="m">Monthly</option>
						<option value="y">Yearly</option>
						<option value="a">All Year</option>
					</select>
				</div>
                    <h1 class="commoncolor">Profit and Loss</h1>
                 <!---------------- first Section ------------->
                 <?php 
                  $costValue = $payabledata->grandTotal;                   
                  $totalSalesPrice = $profitData->totalSalesPrice;                   
                  $totalPurchaseQty = $profitData->totalPurchaseQty;; 
                  $profit = round(($totalSalesPrice -$totalPurchaseQty), 2); 
                 
                 ?>
                    <p style="font-size:16px;" class="commoncolor"><b><?php echo $currency; ?><span class="ProfitValue"><?php echo $profit ?></span></b><br/>
                     BUSINESS PROFIT</p>
                    <table class="table commoncolor">
                        <tr>
                            <td style="font-size:16px;">
                            <?php echo $currency; ?><span class="ProfitValue"><?php echo $profit ?></span><br/>
                             Income
                            </td>
                            <td class="text-center" style="font-size:16px;">
                             &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <div class="progress">
                                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="min-width:2em;width: 100%;">
                                
                                    </div>
                                </div>
                            </td>                            
                        </tr>
                    </table>
                    <!---------------- Second Section ------------->
                    <table class="table commoncolor">
                        <tr>
                            <td style="font-size:16px;">
                            <?php echo $currency; ?><span class="costValuehere"><?php echo $costValue ?></span><br/>
                             Spending
                            </td>
                            <td class="text-center" style="font-size:16px;">
                             &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <div class="progress">
                                    <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="min-width:2em;width: 100%;">
                                
                                    </div>
                                </div>
                            </td>                            
                        </tr>
                    </table>
                </div>               
            </div>
        </div>

        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="panel panel-default">
			<div class="panel-heading">
				<div class="panel-title pull-left">
					Sales (<?php echo date('M'); ?> - <?php echo date('Y'); ?>)
				</div>
				<div class="panel-title pull-right">
			      <select onchange="ajaxSalesGraph(this.value)">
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
        <script>
        
         google.charts.load("current", {packages:["corechart"]});
            google.charts.setOnLoadCallback(drawChartrrr); 

		function drawChartrrr() {
			var data = google.visualization.arrayToDataTable([
				['Week', 'Total Sales'],
				['Sunday',     <?php echo ($grap_sundaysales->toalSales)?$grap_sundaysales->toalSales:0; ?>],
				['Monday',     <?php echo ($grap_monday->toalSales)?$grap_monday->toalSales:0; ?>],
				['Tuesday',    <?php echo ($grap_tuesday->toalSales)?$grap_tuesday->toalSales: 0; ?> ],
				['Wednesday',  <?php echo ($grap_wednesday->toalSales)?$grap_wednesday->toalSales:0; ?>],
				['Thursday',   <?php echo ($grap_thursday->toalSales)?$grap_thursday->toalSales:0; ?>],
				['Friday',     <?php echo ($grap_friday->toalSales)?$grap_friday->toalSales:0; ?>],
				['Saturday',   <?php echo ($grap_saturday->toalSales)?$grap_saturday->toalSales:0; ?>],
			]);

			var options = {
			bars: 'vertical', // Required for Material Bar Charts vertical horizontal.
			hAxis: {format: 'decimal'},
			colors: ['#1b9e77', '#d95f02', '#7570b3']
			};
					var chart = new google.visualization.AreaChart(document.getElementById('chart_divbar'));
                    chart.draw(data, options);

			
		}
        function ajaxSalesGraph(val){
            $("#loadingpage").show();  
				$.post("<?php echo base_url("AccountController/ajaxSalesGraph/"); ?>"+val, function(res){
                   
					objecdata = JSON.parse(res);
					if(objecdata.status === 'week'){
					/* value */ 
					var sun_val = (objecdata.grap_sunday.toalSales ? objecdata.grap_sunday.toalSales: 0);
					var mon_val = (objecdata.grap_monday.toalSales ? objecdata.grap_monday.toalSales: 0);
					var tue_val = (objecdata.grap_tuesday.toalSales ? objecdata.grap_tuesday.toalSales: 0);
					var wed_val = (objecdata.grap_wednesday.toalSales ? objecdata.grap_wednesday.toalSales: 0);
					var thus_val = (objecdata.grap_thursday.toalSales ? objecdata.grap_thursday.toalSales: 0);
					var fri_val = (objecdata.grap_friday.toalSales ? objecdata.grap_friday.toalSales: 0);
					var sat_val = (objecdata.grap_saturday.toalSales ? objecdata.grap_saturday.toalSales: 0);

					

					dd = [['Year', 'Total Sales'],
							['Sunday',  parseInt(sun_val)],
							['Monday',  parseInt(mon_val)],
							['Tuesday',  parseInt(tue_val)],
							['Wednesday',  parseInt(thus_val)],
							['Thursday', parseInt(thus_val)],
							['Friday',  parseInt(fri_val)],
							['Saturday',  parseInt(sat_val)]
						];
					}else if(objecdata.status === 'month'){
						var htmlweeK = [['Date', 'Total Sales']];
						Object.values(objecdata).map(function(value, index) {
							datedata = value.date;
							if(datedata){
							tpay = (value.totalpay ? value.totalpay : 0 );
							htmlweeK.push([value.date,  parseInt(tpay)]);
							}
							});
							dd = htmlweeK;
							
					}else if(objecdata.status === 'year'){
						var htmlyar = [['Year', 'Total Sales Amount']];
						Object.values(objecdata).map(function(value, index) {
							monthname = value.monthname;
							if(monthname){
							tpay = (value.totalpay ? value.totalpay : 0 );
							htmlyar.push([monthname,  parseInt(tpay)]);
							}
							});
							dd = htmlyar;							
					}else if(objecdata.status === 'allyear'){
						var htmle = [['All', 'Total Sales']];
						Object.values(objecdata).map(function(value, index) {
							year_name = value.yearname;
							if(year_name){
							tpay = (value.totalpay ? value.totalpay : 0 );
							htmle.push([value.yearname,  parseInt(tpay)]);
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

                    $("#loadingpage").hide();  	

				});				
			}
        </script>

    </div>

        </div>
    </div>
</div>

    </div>

</div>
