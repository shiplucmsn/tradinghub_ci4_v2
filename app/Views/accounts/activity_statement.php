<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>

<?php 
	$statement=$this->input->get('statement');
	$mSelected = '';
	$qSelected = '';
	if($statement){
		if($statement == "Monthly"){
			$mSelected = 'selected';
		}
		if($statement == "Quarter"){
			$qSelected = 'selected';
		}
	}
?>
	<div class="row">
	<br/>
		<div class="col-md-8 col-md-offset-2 printsearching">
			<table width="100%" >
				<tr>
					<form action="<?php echo base_url('AccountController/activityStatement');?>" method="get" accept-charset="utf-8">						
				    	<td>
							<select class="form-control" required="" name="statement" id="statement">								
								<option <?php echo $mSelected; ?> value="Monthly"> Monthly </option>
								<option <?php echo $qSelected; ?> value="Quarter"> Quarter </option>                                                              
							</select>
						</td>
						<td>
							<select class="form-control" name="monthly" id="monthly">
								<option value="January"> January </option>
								<option value="February"> February </option>                                                              
								<option value="March"> March </option>                                                              
								<option value="April"> April </option>                                                              
								<option value="May"> May </option>                                                              
								<option value="Jun"> Jun </option>                                                              
								<option value="July"> July </option>                                                              
								<option value="August"> August </option>                                                              
								<option value="September"> September </option>                                                              
								<option value="October"> October </option>                                                              
								<option value="November"> November </option>                                                              
								<option value="December"> December </option>                                                              
							</select>
							<select class="form-control" name="quarter" id="quarter" style="display:none">
								<option value="Jan-Mar"> Jan - Mar</option>
								<option value="Apr-Jun"> Apr - Jun</option>
								<option value="Jul-Sep"> Jul - Sep</option>
								<option value="Oct-Dec"> Oct - Dec</option>       
							</select>
							
						</td>
						
						<td>
							<button type="submit" style="margin-top:4px;" class="btn btn-success" value="Search"><img src="<?php echo base_url('assets/icons/search-more.png'); ?>" width="18"> Search</button>
							<?php if($statement){ ?>
							<a href="<?php echo base_url("AccountController/activityStatement"); ?>" class="btn btn-danger">X</a>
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
		<script>
			$(document).ready(function(){
				$("#statement").change(function(){
					$("#loadingpage").show();
				var value = $(this).val();
				if(value === 'Monthly'){
					$("#quarter").hide();
					$("#monthly").show();
					$("#loadingpage").hide();
				}
				if(value === 'Quarter'){					
					$("#quarter").show();
					$("#monthly").hide();
					$("#loadingpage").hide();
				}
				})
			});
		</script>
		<style>
		.btn-success {
			color: #fff;
			background-color: #999 !important;
			border-color: #999 !important;
		}
		</style>
		<div class="col-md-8 col-md-offset-2 printfullwidth">
			
			<div class="x_panel" id="printarea">
			  <!-- <img style="display:block; margin:auto;" src="<?php echo base_url('uploads/images/company/').$clogo;?>" width="180px"> -->
				<h2 class="text-center">
				
				<h2>
				<h5 class="text-center" style="font-weight:500; font-size:18px;">
					<span style="font-weight:600; font-size:20px;">
					<?php echo $cname; ?></span><br/>
					ABN: <?php echo $cmob; ?><br/>	
					<!-- BAS September Quarter 2020	 -->
					BAS <?php echo date('F'); ?> <?php echo $statement; ?> <?php echo date('Y'); ?>	
				</h5>
				
				<div class="x_content">
				<h2 class="text-center" style="font-size:17px; font-weight:400; margin-top: -9px;">
					<span style="border-bottom: 2px solid;">Activity Statement</span>
				</h2>	
				<table class="table">
                <thead>
                    <tr>                    
                    <th scope="col">Details</th>
                    <th scope="col">Gross</th>
                    <th scope="col">GST</th>
					<th scope="col">Net</th>
                    </tr>
                </thead>
                <tbody>  
					<?php 
					$paytotal = 0;
					$paidvalue = 0;
					$gst = 0;
					$gstWithValu = 0;
					$gstFreeValu = 0;
					// print "<Pre>";
					// print_r($viewdata);
					// die;
					foreach($viewdata as $key=>$value){
					 $paytotal += $value->paytotal;
					 $paidvalue += $value->paidvalue;
					 $gst += $value->gst;
					 $gstWithValu += $value->gstWithValue;
					 $gstFreeValu += $value->gstFreeValue;
					}
					?>
                    <tr>                       
                        <td>Sales</td>
                        <td><?php echo $gstWithValu; ?></td>
                        <td><?php echo $gst; ?></td>
                        <td><?php echo ($gstWithValu + $gst); ?></td>
                    </tr>
					<tr>                       
                        <td>GST Free Sales</td>
                        <td><?php echo $gstFreeValu; ?></td>
                        <td>-</td>
                        <td><?php echo $gstFreeValu; ?></td>
                    </tr>
					<tr>                       
                        <td><b>Total Sales</b></td>
                        <td style="border-top: 1px solid #2f2b2b; border-bottom: 1px solid #2f2b2b;"><b><?php echo ($gstWithValu + $gstFreeValu); ?></b></td>
                        <td style="border-top: 1px solid #2f2b2b; border-bottom: 1px solid #2f2b2b;"><b><?php echo $gst; ?></b></td>
                        <td style="border-top: 1px solid #2f2b2b; border-bottom: 1px solid #2f2b2b;"><b><?php echo ($gstWithValu + $gst) + $gstFreeValu; ?></b></td>
                    </tr>
					<tr>                       
                        <td>&nbsp;</td>
                    </tr>
					<tr>                       
                        <td>Purchase</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
					<tr>                       
                        <td>GST Free Purchase</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
					<?php 
					// print "<pre>";
					// print_r($viewdataCat);
					foreach($viewdataCat as $key=>$value){
					foreach($value->typeData as $k=>$v){
					?>

					<tr>                       
                        <td><?php echo $v->type_name; ?></td>
                        <td><?php echo $v->totalAmount; ?></td>
                        <td>-</td>
                        <td><?php echo $v->totalAmount; ?></td>
                    </tr>
					<?php } ?>
					<!-- <tr>                       
                        <td>Tel and Internet</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
					<tr>                       
                        <td>Domain</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
					<tr>                       
                        <td>Fuel</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
					<tr>                       
                        <td>Printing & Stationary</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
					<tr>                       
                        <td>Electricity</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr> -->
					<tr>                       
                        <td>&nbsp;</td>
                    </tr>
					<tr>                       
                        <td><b>Total Expense</b></td>
                        <td style="border-top: 1px solid #2f2b2b; border-bottom: 1px solid #2f2b2b"><b><?php echo $value->grandTotal; ?></b></td>
                        <td style="border-top: 1px solid #2f2b2b; border-bottom: 1px solid #2f2b2b;"><b>-</b></td>
                        <td style="border-top: 1px solid #2f2b2b; border-bottom: 1px solid #2f2b2b;"><b><?php echo $value->grandTotal; ?></b></td>
                    </tr>
					<?php  }  ?>
					<tr>                       
                        <td>&nbsp;</td>
                    </tr>

					<tr>                       
                        <td>GST Payable</td>
                        <td></td>
                        <td><?php echo $gst; ?></td>
                        <td></td>
                    </tr>
					<tr>                       
                        <td>Wages</td>
                        <td>-</td>
                        <td></td>
                        <td></td>
                    </tr>
					<tr>                       
                        <td>PAYG Withheld</td>
                        <td></td>
                        <td>210000</td>
                        <td></td>
                    </tr>
					<tr>                       
                        <td>GST and PAYG Payable</td>
                        <td></td>
                        <td style="border-bottom: double"> <b>9010000</b></td>
                        <td></td>
                    </tr>
                </tbody>
                </table>

				<style>
				
				.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
						padding: 3px 3px;
						line-height: 1.2384616;
						vertical-align: top;
						border-top: 1px solid #fff;
						font-size:15px;
					}
				thead>tr>th{color:#716f6e;}
				
				.table>thead:first-child>tr:first-child>th {
					font-weight:600;
				}
				
				</style>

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
		 

