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
					<form action="<?php echo base_url('AccountController/generalLedgerDetails');?>" method="get" accept-charset="utf-8">						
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
							<a href="<?php echo base_url("AccountController/generalLedger"); ?>" class="btn btn-danger">X</a>
							<?php } ?>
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
		<div class="col-md-10 col-md-offset-1 printfullwidth">
			
			<div class="x_panel" >
            <?php foreach($viewdata as $kay=>$value){ ?>
			<div class="col-md-2 pull-right">
				<button type="button" onclick="printProfitAndLoss(<?php echo (int)$kay+1; ?>)" class="btn btn-primary btn-block pull-right printbutton">
				<span class="glyphicon glyphicon-print"></span> Print
				</button>
			</div>
			<div style="clear:both"></div>
			<div class="printarea printarea<?php echo (int)$kay+1; ?>" id="printarea<?php echo (int)$kay+1; ?>" >
			 <!--------------- Header -------------->
			  <img style="display:block; margin:auto;" src="<?php echo base_url('uploads/images/company/').$clogo;?>" width="180px">
				<h6 class="text-center">
					Mobile: <?php echo $cmob; ?><br />
					Email: <?php echo $cem; ?><br />
					Address: <?php echo $cadd; ?><br />
				</h6>
				<div class="x_content">
				<h2 class="text-center" style="font-size:17px; font-weight:400; margin-top: -9px;">
					<span style="border-bottom: 2px solid;">General Ledger Details</span>
				</h2>				
			<!--------------- End Header -------------->
				<br/>
                
                <h3><i>Date: <?php echo $value->appointDate; ?></i></h3>
                <?php foreach($value->catData as $cKey=>$cValue){ ?>
                <h2><?php echo $cValue->cat_name; ?></h2>
                <table class="table">
                <thead>
                    <tr>                    
                    <th scope="col">Name</th>
                    <th scope="col">Type</th>
                    <th scope="col">Chart Of account</th>
					<th scope="col">Debit</th>
                    <th scope="col">Credit</th>
                    </tr>
                </thead>
                <tbody>
				 <?php
					 $debitAmount = 0;
					 $creditAmount = 0;
				 foreach($cValue->payDate as $pKey=>$pValue){ ?>               
                    <tr>                       
                        <td><?php echo $pValue->accountName; ?></td>
                        <td><?php echo $pValue->type_name; ?></td>
                        <td><?php echo $pValue->remarks; ?></td>
                        <td>
						<?php 
					
						 if($cValue->debitCredit == 'Debit'){
							 echo $pValue->amount; 
							 $debitAmount += $pValue->amount;
							}else{ 
								$debitAmount += 0;
								echo "-";
							} ?>
						</td>
						<td><?php 
						
						if($cValue->debitCredit == 'Credit'){
							 echo $pValue->amount; 
							  $creditAmount += $pValue->amount;
							}else{ 
								$creditAmount += 0;
								echo "-";
							} ?>
						</td>
                    </tr>
                 <?php } ?>                  
                
                       <tr> 
                            <td style="border-top:1px solid #fff;"></td>
                            <td style="border-top:1px solid #fff;"></td>
                            <td style="border-top:1px solid #fff;"></td>
                            <td style="border-top:double; color:#607D8B; font-size:16px; font-weight:500;"> <?php echo $debitAmount; ?></td>								
                            <td style="border-top:double; color:#607D8B; font-size:16px; font-weight:500;"> <?php echo $creditAmount; ?></td>								
                        </tr>
                    </tbody>
                </table>
                 
                 <?php } ?>
				<br/>
               
				</div>
				</div>
				<div class="hrdotted">
					<table style="width:100%; color:#607D8B; font-size:14px">
					</table>
					<hr/>
				</div>
			<?php } ?>
				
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
		.printarea { display: none; }
		.hrdotted { display: none; }
		
		
	}
    h3{
        color: #607D8B;
		font-weight:400;
    }
	h2{
        color: #5b727d;
        margin-bottom: -7px;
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
	hr{ border-top: 1px dotted #ddd;}
</style>
<script>
	function printProfitAndLoss(id){
		 $("#printarea"+id).removeClass("printarea");
		$("#printarea"+id).show();
		window.print();
		 $("#printarea"+id).addClass("printarea");
	}
</script>
		 

