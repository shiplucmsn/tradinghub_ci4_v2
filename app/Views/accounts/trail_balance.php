<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>

<?php 
	$from_date=$this->input->get('from_date');
	$to_date=$this->input->get('to_date');
?>
	<div class="row">
	<br/>
		<div class="col-md-8 col-md-offset-2 printsearching">
			<table width="100%" >
				<tr>
					<form action="<?php echo base_url('AccountController/trailBalance');?>" method="get" accept-charset="utf-8">						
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
							<a href="<?php echo base_url("AccountController/trailBalance"); ?>" class="btn btn-danger">X</a>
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
		thead>tr>th{color:#716f6e;}
	.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
		padding: 5px 5px;
		line-height: 1.4384616;
		vertical-align: top;
		border-top: 1px solid #ddd;
		font-size:14px;
	}
	.table>thead:first-child>tr:first-child>th {
		font-weight:600;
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
				<h2 class="text-center" style="font-size:17px; font-weight:400; margin-top: -9px;">
					<span style="border-bottom: 2px solid;">Trail Balance</span>
				</h2>
				<?php 
					// print "<pre>";
					// print_r($viewdata['salesdata']->totalSalesPrice);
					//echo $viewdata[0]->salesdata;
				?>
				 <table class="table">
                <thead>
                    <tr>                    
                    <th scope="col">Account Title</th>
					<th scope="col">Debit</th>
                    <th scope="col">Credit</th>
                    </tr>
                </thead>
                <tbody> 
				<?php 
				$debitAmount = 0;
				$creditAmount = 0;
				?>
			    	<tr>
                        <td>Total Sales</td>
						<td><?php echo round((($viewdata['salesdata'])? $viewdata['salesdata']->totalSalesPrice : 0), 2); 
						$debitAmount += round((($viewdata['salesdata'])? $viewdata['salesdata']->totalSalesPrice : 0), 2);
						?></td>
                        <td>-</td>
                    </tr> 
				 <tr>                       
                        <td>Sales Cash Received</td>
						<td><?php echo round(($viewdata['salesdata'])? $viewdata['salesdata']->chashAmount : 0, 2); 
						$debitAmount += ($viewdata['salesdata'])? $viewdata['salesdata']->chashAmount : 0;
						?></td>
                        <td>-</td>
                    </tr>  
				   <tr>                       
                        <td>Sales EFT Received</td>
						<td><?php echo round(($viewdata['esalesdata'])? $viewdata['esalesdata']->totalSalesPrice : 0, 2); 
						$debitAmount += ($viewdata['esalesdata'])? $viewdata['esalesdata']->totalSalesPrice : 0;
						?></td>
                        <td>-</td>
                    </tr>  
				    <tr>                       
                        <td>Bank</td>
						<td><?php echo ($viewdata['bankdata'])? $viewdata['bankdata']->bankAmount: 0;
						$debitAmount += ($viewdata['bankdata'])? $viewdata['bankdata']->bankAmount: 0;
						?></td>
                        <td>-</td>
                    </tr> 
					
					<tr>
                        <td>Purchase</td>
                        <td>-</td>
                        <td>-</td>
                    </tr> 
					<?php 
					$categorydata = $viewdata['categorydata'];
					foreach($categorydata as $key=>$value){
					?>
                    <tr>                       
                        <td><?php echo $value->cat_name; ?></td>
						<td><?php					
						if($value->debitCredit == 'Debit'){
							echo $value->grandTotal;
							$debitAmount += $value->grandTotal;
						}else{
							$debitAmount += 0;
							echo '-';
						}
						 ?></td>
                        <td>
						<?php
						if($value->debitCredit == 'Credit'){
						echo $value->grandTotal;
							$creditAmount += $value->grandTotal;
						}else{
							$creditAmount += 0;
							echo '-';
						}
						 ?>
						</td>
                    </tr>
					<?php } ?> 
                     <!-- <tr>
                        <td>Account Receivable</td>
                        <td>-</td>
                        <td>21000</td>
                    </tr>
                     <tr>
                        <td>Office Suppliers</td>
                        <td>-</td>
                        <td>3455</td>
                    </tr> 
					<tr>
                        <td>Office Equipment</td>
                        <td>3455</td>
                        <td>-</td>
                    </tr>
					<tr>
                        <td>Bank Loan</td>
                        <td>3455</td>
                        <td>-</td>
                    </tr>
					 
					<tr>
                        <td>Depreciation expense</td>
                        <td>3455</td>
                        <td>-</td>
                    </tr> 
					<tr>
                        <td>Rent expense</td>
                        <td>3455</td>
                        <td>-</td>
                    </tr>
					<tr>
                        <td>Other expense</td>
                        <td>3455</td>
                        <td>-</td>
                    </tr> -->
					<tr>
                        <td>&nbsp;</td>
                        <td style="border-bottom: double"><b><?php echo $debitAmount; ?></b></td>
                        <td style="border-bottom: double"><b><?php echo $creditAmount; ?></b></td>
                    </tr>                          
                </tbody>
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
		 

