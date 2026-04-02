<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>

<?php 
	$from_date=$this->input->get('from_date');
	$to_date=$this->input->get('to_date');
?>
	<div class="row">
	<div class="col-md-8 col-md-offset-2">
	<div class="container toptab">
		<div class="row">
			<div class="col-md-12"><br/>
				<div class="tab" role="tabpanel">
					<!-- Nav tabs -->
					<!-- <ul class="nav nav-tabs" role="tablist">
						<li ><a  href="<?php echo base_url('AccountController/blanceSheet');?>"><img src="<?php echo base_url('assets/icons/balance-symbol.png'); ?>" width="24"> Balance Sheet <span class="label label-info pull-right" id="inbox"></span></a></li>                  
						<li class="active" ><a href="<?php echo base_url('AccountController/profitAndLoss');?>"><img src="<?php echo base_url('assets/icons/economic-improvement.png'); ?>" width="24"> Profit and Loss <span class="label label-info pull-right" id="inbox"></span></a></li>						
					</ul> -->
				
				</div>
			</div>
		</div>
	</div><br/>
	</div>

		<div class="col-md-8 col-md-offset-2 printsearching">
			<table width="100%" >
				<tr>
					<form action="<?php echo base_url('AccountController/profitAndLoss');?>" method="get" accept-charset="utf-8">						
				    	<td>
							<input name="from_date" autocomplete="off" value="<?php echo $from_date; ?>" class="form-control date-picker"  type="text" 
								placeholder="Search From Date" />
						</td>
						<td>
							<input name="to_date" autocomplete="off" value="<?php echo $to_date; ?>"	class="form-control date-picker"  type="text" id="to_date"
								placeholder="Search To Date">
						</td>
						<td>
							<button type="submit" style="margin-top:4px;" class="btn btn-success" value="Search"><img src="<?php echo base_url('assets/icons/search-more.png'); ?>" width="18"> Search</button>
							<?php if($from_date){ ?>
							<a href="<?php echo base_url("AccountController/profitAndLoss"); ?>" class="btn btn-danger">X</a>
							<?php } ?>
						</td>
						<td>
						<button type="button" onclick="printProfitAndLoss()" class="btn btn-primary btn-block pull-right printbutton">
						<span class="glyphicon glyphicon-print"></span> Print
						</button>
						</td>
					</form>
				</tr>
			</table>
		</div>
		<style>
		.btn-success {
			color: #fff;
			background-color: #999 !important;
			border-color: #999 !important;
		}
		</style>
		<div class="col-md-8 col-md-offset-2 printfullwidth">
			
			<div class="x_panel" id="printarea">
			  <img style="display:block; margin:auto;" src="<?php echo base_url('uploads/images/company/').$clogo;?>" width="180px">
				<h6 class="text-center">
					Mobile: <?php echo $cmob; ?><br />
					Email: <?php echo $cem; ?><br />
					Address: <?php echo $cadd; ?><br />
				</h6>
				<div class="x_content">
				<h2 class="text-center" style="font-size:20px; font-weight:500; margin-top: -9px;">
					<span style="border-bottom: 2px solid;">Profit & Loss</span>
				</h2>
				<script>
					function rootFunction(id){
						// $(".subCatOne"+id).toggle(1000);
						// $(".iconP"+id).toggle(500);
						// $(".iconM"+id).toggle(500);
					}

					function subCatOneFunction(id){
						$(".subCatTwo"+id).toggle(1000);
						$(".iconSubOneP"+id).toggle(500);
						$(".iconSubOneM"+id).toggle(500);
					}

					function subCatTwoFunction(id){
						$(".subCatThree"+id).toggle(1000);
						$(".iconCatTwoP"+id).toggle(500);
						$(".iconCatTwoM"+id).toggle(500);
					}
				</script>
				<br/>
					<?php 
					$totalSalesRevenue = $salesRevenue->totalSalesPrice - $salesRevenue->totalPurchasePrice; 
					// print "<pre>";
					// print_r($salesRevenue);
					?>
					<table style="width:100%; color:#607D8B; font-size:14px">
						<tbody>
							<tr>
								<td>Gross Sales</td>
								<td  style="text-align: right;"><?php echo $currency; ?> <?php echo round($totalSalesRevenue, 2); ?></td>
							</tr>
							<tr> 
								<td style="color:#000; width:80%;">Net Sales</td>
								<td  style="text-align: right; border-top: 2px solid; width:20%;"><?php echo $currency; ?> <?php echo round($totalSalesRevenue, 2); ?></td>								
							</tr>
						</tbody>
					</table>
					<br>
					<span style="font-size: 16px;">Cost of Goods Solid:</span>
					<table style="width:100%;color:#607D8B; font-size:14px">
						<tbody>
							<tr>
								<td>Begining Inventory</td>
								<td style="text-align: right;">$0.00</td>
							</tr>
							<tr>
								<td>Add: Purchase</td>
								<td style="text-align: right;"><?php echo $currency; ?> <?php echo round($salesRevenue->totalPurchasePrice, 2); ?></td>
														
							</tr>
							<tr> 
								<td>Freight-in</td>
								<td style="text-align: right;">$0.00</td>								
							</tr>
							<tr> 
								<td>Direct Labor</td>
								<td  style="text-align: right;">$0.00</td>							
							</tr>
							<tr> 
								<td>Indirect Expenses</td>
								<td  style="text-align: right;">$0.00</td>									
							</tr>
							<tr> 
								<td style=" color:#000; width:80%;"></td>
								<td  style="text-align: right; border-top: 2px solid; width:20%;"><?php echo $currency; ?> <?php echo round($salesRevenue->totalPurchasePrice, 2); ?></td>								
								
							</tr>							
						</tbody>
					</table>
					<table style="width:100%; color:#607D8B; font-size:14px">
						<tfoot>
							<tr> 
								<td style="color:#000; width:80%;">Less: Ending Inventory</td>
								<td style="text-align: right; border-bottom: 2px solid; width:20%;">$0.00</td>
							</tr>
							<tr> 
								<td style="color:#000; width:80%;">Cost of Goods Sold</td>
								<td  style="text-align: right; border-bottom: 2px solid; width:20%;">$0.00</td>								
							</tr>
						 
							<tr> 
								<td style="color:#000; width:80%;">Gross Profit (Loss)</td>
								<td  style="text-align: right; width:20%;">$0.00</td>								
							</tr>
						</tfoot>
					</table> 
					<br>
					<span style="font-size: 16px; ">Expenses:</span>
					<table style="width:100%; color:#607D8B; font-size:14px">
					
						<tbody>
						<?php
						$totalExpense = 0;
						 foreach($viewdata as $value){ 
							$totalExpense += $value->grandTotal;
							 ?>
							<tr>
								<td><?php echo $value->acRemarks; ?></td>
								<td style="text-align: right;"><?php echo $currency; ?> <?php echo round($value->grandTotal, 2); ?></td>
							</tr>
						 <?php } ?>
													 
						</tbody>
					</table>
					<table style="width:100%; color:#607D8B; font-size:14px">
						<tfoot>
							<tr> 
								<td style="width:80%; color:#000;">Total Expenses</td>
								<td  style="width:20%;text-align: right; border-bottom: 2px solid;"><?php echo $currency; ?> <?php echo round($totalExpense, 2); ?></td>								
								
							</tr>
							<tr> 
								<td style="width:80%; color:#000;"></td>
								<td  style="width:20%;text-align: right; border-bottom: 2px solid;"><?php echo $currency; ?> <?php echo round($totalSalesRevenue, 2); ?></td>								
							</tr>
							<tr> 
								<td style="width:80%; color:#000;  font-weight:600;">Net Operating System</td>
								<td  style="width:20%;text-align: right;"><?php echo $currency; ?> <?php echo round(($totalSalesRevenue - $totalExpense), 2); ?></td>								
							</tr>	
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
<style>
	.sattlement-header {
		text-transform: uppercase;
		font-weight: 500;
		font-size: 16px;
	}
	@media print {
		.sidebar{
			display:none;
		}
		.nav_menu{
			display:none;
		}
	}
	@media print {
		.printfullwidth { width: 100%; }
		.printleft { display: none; }
		.printbutton { display: none; }
		.printsearching { display: none; }
		.footeroptions { display: none; }
		.toptab { display: none; }
	}
</style>
<script>
	function printProfitAndLoss(){
		//Hide all other elements other than printarea.
		$("#printarea").show();
		window.print();
	}
</script>
		 

