<link href="<?php
$db = \Config\Database::connect(); echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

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
						<li class="active"><a  href="<?php echo base_url('AccountController/blanceSheet');?>"><img src="<?php echo base_url('assets/icons/balance-symbol.png'); ?>" width="24"> Balance Sheet <span class="label label-info pull-right" id="inbox"></span></a></li>                  
						<li ><a href="<?php echo base_url('AccountController/profitAndLoss');?>"><img src="<?php echo base_url('assets/icons/economic-improvement.png'); ?>" width="24"> Profit and Loss <span class="label label-info pull-right" id="inbox"></span></a></li>						
					</ul> -->
				
				</div>
			</div>
		</div>
	</div><br/>
	</div>

	
	<div class="col-md-8 col-md-offset-2 printsearching">
	<table width="101%" >
				<tr>
					<form action="<?php echo base_url('AccountController/blanceSheet'); ?>" method="get" accept-charset="utf-8">
						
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
							<a href="<?php echo base_url("AccountController/blanceSheet"); ?>" class="btn btn-danger">X</a>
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
			
			<script>
			function printProfitAndLoss(){
				//Hide all other elements other than printarea.
				$("#printarea").show();
				window.print();
			}
			</script>
			<style>
			@media print {
				.printfullwidth { width: 100%; }
				.printleft { display: none; }
				.printbutton { display: none; }
				.printsearching { display: none; }
				.footeroptions { display: none; }
				.toptab { display: none; }
			}
			/* printleft */
			</style>
			<div class="x_panel" id="printarea">
				<!-- <h2 class="text-center" style="font-size:25px; font-weight:800;"><?php //echo $cname; ?></h2> -->
				<img style="display:block; margin:auto;" src="<?php echo base_url('uploads/images/company/').$clogo;?>" width="180px">
				<h6 class="text-center">
					Mobile: <?php echo $cmob; ?><br />
					Email: <?php echo $cem; ?><br />
					Address: <?php echo $cadd; ?><br />
				</h6>
				<div class="x_content">
				<h2 class="text-center" style="font-size:20px; font-weight:500; margin-top: -9px;">
					<span style="border-bottom: 2px solid;">Balance Sheet</span>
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
				
				<form method="post" action="<?php echo base_url("Sell/sattlementstore/").$this->uri->segment(3); ?>">
					<div style="padding:5px;">
						<div>
						<?php 
						$netTotal = 0;
						$root = 1;
						$subOne = 1;
						//$rootAmount = 0;
						foreach($viewdata as $catvalue){
							$catId = $catvalue->cat_id;
							$db->select("account_payable.*,account_type.type_name");
							$db->join("account_type","account_type.id = account_payable.type_id",'left');
							$db->from('account_payable');	
							$db->where("account_payable.cat_id",$catId);
							if($from_date && $to_date){
								$db->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
							}
							$db->group_by('account_payable.type_id');			
							$querytype = $db->get();
							$typedata = $querytype->getResult();


							$db->select_sum('amount');
							$db->where('cat_id',$catId);
							$resultCatAmount = $db->get('account_payable')->getRow();  
							
						?>
							<!-- Revenue Summery -->
							<div class="row" style="padding:0px">
								<span style="font-size:18px;"> 
								<!-- <img width="25" class="iconP<?php //echo $root; ?>" src="<?php //echo base_url('assets/icons/plus.png'); ?>"> 
								<img width="25" class="iconM<?php //echo $root; ?>" style="display:none" src="<?php //echo base_url('assets/icons/minus.png'); ?>"> -->
								<?php echo $catvalue->cat_name; ?> </span> <br/>
								<?php
								$subTwo = 1;
								$categoryTotal = 0;
								foreach($typedata as $key=>$typevalue){ 									
									$typeIdd = $typevalue->type_id;
									$db->select_sum('amount');
									$db->where('cat_id',$catId);
									$db->where('type_id',$typeIdd);
									if($from_date && $to_date){
										$db->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
									}
									$resultSubCatAmount = $db->get('account_payable')->getRow();  

									$db->select("account_payable.*,account_name.accountName");
									$db->join("account_name","account_name.id = account_payable.name_id",'left');
									$db->from('account_payable');	
									$db->where("account_payable.cat_id", $catId);
									$db->where("account_payable.type_id", $typeIdd);
									if($from_date && $to_date){
										$db->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
									}
									$db->group_by('account_payable.name_id');			
									$queryName = $db->get();
									$namedata = $queryName->getResult();
									?>
									<div class="subCatOne<?php echo $root; ?>">
									
								  <span  onclick="subCatOneFunction(<?php echo $subOne; ?>)">  
								  <!-- <img width="25" class="iconSubOneP<?php //echo $subOne; ?>" src="<?php //echo base_url('assets/icons/plus.png'); ?>"> 
								<img width="25" class="iconSubOneM<?php echo $subOne; ?>" style="display:none" src="<?php //echo base_url('assets/icons/minus.png'); ?>"> -->
								 <table style="width:100%;">
									<tr>
										<td><?php echo $typevalue->type_name; ?></td>
										<td class="text-right"> <?php echo  round($resultSubCatAmount->amount, 2); ?></td>
									</tr>
								 </table>
								   </span> 
								     
									  <?php 
									  foreach($namedata as $k=>$namevalue){
										  $nameId = $namevalue->name_id;
										  $db->select("account_payable.*, SUM(account_payable.amount) as totalAmount, account_chart.remarks as acRemarks");
										  $db->join("account_chart","account_chart.id = account_payable.chart_id",'left');
										  $db->from('account_payable');	
										  $db->where("account_payable.cat_id", $catId);
										  $db->where("account_payable.type_id", $typeIdd);
										  $db->where("account_payable.name_id", $nameId);
										  if($from_date && $to_date){
										  	$db->where("account_payable.appointDate BETWEEN '{$from_date}' AND '{$to_date}'");
										  }
										  $db->group_by('account_payable.chart_id');			
										  $queryChart = $db->get();
										  $chartdata = $queryChart->getResult();										 
										 ?>
										 <div class="subCatTwo<?php echo $subOne; ?>" style="display:none;">
									  <span style="" class="" onclick="subCatTwoFunction(<?php echo $nameId; ?>)" class="collapse collapse2">

									  <!-- <img width="25" class="iconCatTwoP<?php //echo $nameId; ?>" src="<?php //echo base_url('assets/icons/plus.png'); ?>"> 
										<img width="25" class="iconCatTwoM<?php //echo $nameId; ?>" style="display:none" src="<?php //echo base_url('assets/icons/minus.png'); ?>"> -->
									  
									  <?php //echo $this->currency;?> <?php 
									     $amountValuePrint = 0;											
											foreach($chartdata as $chartvalue){ 
												$amountValuePrint += $chartvalue->totalAmount;
											}
											 $amountValuePrint;
										?>
										<table style="width:100%;">										
											<tr>											
												<td><?php echo $namevalue->accountName; ?></td>
												<td class="text-right"> <?php echo  round($amountValuePrint, 2); ?></td>
											</tr>
										</table>
										</span>
										<?php
										$countvalue = count($namedata);
										if($k == ($countvalue -1)){ ?>
										<table style="width:100%;">
												<tbody>									
													<tr> 
														<td style="width:60%; color:#000;"></td>
														<td style="width:20%;text-align: right;"></td>
														<td style="width:20%;text-align: right; border-top: 1px solid #607D8B;"><?php echo  round($resultSubCatAmount->amount, 2); ?></td>								
													</tr>
												</tbody>
											</table> 
										<?php }
										?>

									    <table style="width:100%; display:none" class="subCatThree<?php echo $nameId; ?>">
											<tbody>
											<?php
											 $amountValue = 0;
											
											foreach($chartdata as $chartvalue){ 
												$amountValue += $chartvalue->totalAmount;
												?>
												<tr>
													<td>
													<?php echo $chartvalue->acRemarks; ?> </span> </td>
													<td class="text-right"> <?php echo round($chartvalue->totalAmount,2); ?></td>
													
												</tr>
											<?php
											
											}
											$categoryTotal += $amountValue;
											?>
											
											</tbody>
											
										</table>
										
										</div>
										
																				
										
									<?php 
									$subTwo++;
								}									
									$netTotal += $categoryTotal;
									?>								
									
									</div>
								
								<?php 
							$subOne++;
							}  ?>
							
							</div><br/>
							
							<!--------------- category wise sum ----------->
							<table style="width:102%;">
								<tbody>									
									<tr> 
										<td style="width:80%;"></td>
										<td class="text-right" style="width:20%; border-top: 1px solid #607D8B;"><?php echo  round($resultCatAmount->amount,2); ?></td>								
									</tr>
								</tbody>
							</table>

							<br/>
						<?php
					$root++;
					} ?>

					
								<!-- Sales Categories -->
								<div class="row" style="padding:0px">
								<table style="width:100%;">
											<tbody>
										        <tr>
													<td>Sales (<?php echo $gstorvatname; ?>)</td>
													<td class="text-right" style="width:20%; border-top: 1px solid #607D8B;"> <?php echo round($totalGST->totalGST,2); ?></td>													
												</tr>
											</tbody>
										</table>
									<br/><br/>
									<table style="width:101%;">

                                        <tfoot style="width:100%;border-top: 1px solid #607D8B; color:#607D8B;">
											<tr>
												<td style="width:80%;font-weight: 600;">Net Amount Before</td>
												<td style="width:20%;text-align: right;font-weight: 600;">
												<?php echo $this->currency;?> <?php echo round(($netTotal + $totalGST->totalGST), 2); ?>
												</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>
					</form>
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
</style>

