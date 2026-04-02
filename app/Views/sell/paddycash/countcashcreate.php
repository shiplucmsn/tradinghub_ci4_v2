<div>

	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-6">
				<h1 class="">Count Cash</h1>
			</div>
			<div class="col-md-6">
				<a href="<?php echo base_url('sell/countcashlist');?>" onclick="OpeningAmountList();"
					class="btn btn-success pull-right" style="margin-top: 30px;margin-left: 10px;">Count Cash List</a>
				<a href="<?php echo base_url('sell/paddycashsetup');?>" class="btn btn-success pull-right"
					style="margin-top: 30px;">Currency Setup</a>
			</div>
			<div class="openAmountMessages">
				<p> Add Count Cash Succesfully!!</p>
			</div>
			<div class="AmountMessages">
				<p> Please, Add Count Cash !!</p>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>

	<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-6 col-xs-6">
			<div class="x_panel">
				<div class="x_content">
					<div class="panel-body">
						<div class="row" style="padding-bottom: 20px;">
							<div class="col-md-6">
								<div class="col-md-12">
									<label class="control-label" for="terminal">Termianl<span class="required"
											style="color:red;">*</span> </label>
								</div>
								<div class="col-md-12">
									<?php if($getTermialData) { ?>
									<select name="terminalid" id="terminalid" class="form-control" onchange="paddyCashLastAmount(this.value);">
										<option value="0">Choose Terminal</option>
										<?php foreach($getTermialData as $values){ ?>
										<option value="<?php echo $values['id'] ?>"><?php echo $values['terminalname'] ?></option>
										<?php  } ?>
									</select>
									<?php } ?>
								</div>
								
							</div>
							
							<div class="col-md-6">
								<div class="col-md-12">
									<label class="control-label" for="terminalposition">Clark</label>
								</div>
								<div class="col-md-12">
									<?php if($getClarkData) { ?>
									<select name="clarkid" id="clarkid" class="form-control clarkid">
										<?php foreach($getClarkData as $value){ ?>
										<option class="<?php echo $value['id'] ?>" value="<?php echo $value['id'] ?>">
											<?php echo $value['username'] ?> (<?php echo $value['id'] ?>)
										</option>
										<?php  } ?>
									</select>
									<?php } ?>
								</div>
							</div>
						</div>
						<div class="row">
							<table style="width:100%;">
								<tbody id="currencyListPaddycash">

								</tbody>
							</table>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="col-md-12" style="margin-top: 5px;">
									<div class="col-md-10">
										<label for="" class="control-label"	style="text-align: center; padding-top: 10px;"> Opening Balance = <span id="openingblance"></span></label>
									
									</div>

								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12" style="margin-top: 5px;">
									<div class="col-md-12">
										<label for="" class="control-label"
											style="text-align: center; padding-top: 10px;"> Closing Cash</label>
									</div>

									<div class="col-md-12">
										<input type="number" id="countTotal" value="" class="form-control"
											placeholder="0.00">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-md-12 col-xs-12">
							<input type="submit" name="registration" class="btn btn-success pull-right" onclick="saveCountCash();" value="Submit">
						 
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-6 col-sm-6 col-lg-6" id="sattlementview"></div>
	</div>
</div>
<br>

<script>
	$(document).ready(function(){
		$("#terminalid").change(function(){
			var id = $(this).val();
			$.post("<?php echo base_url("SellajaxController"); ?>/terminalgetdata/"+id,function(res){
				$('#clarkid option[value='+res+']').prop('selected', true);
			});
			$.post("<?php echo base_url("SellajaxController"); ?>/terminalgetdatasecond/"+id,function(ress){
				$("#openingblance").text(ress);
				//console.log(ress);
			});
			$.post("<?php echo base_url("SellajaxController"); ?>/salesblance/"+id,function(ress){
				//$("#openingblance").text(ress);
				//console.log(response);
			});
			$.post("<?php echo base_url("SellajaxController"); ?>/sattlementview/"+id,function(sattlement){	
				$("#sattlementview").html(sattlement);
				//console.log(response);
			});
		});
	});
						
	jQuery(window).on(function () {
		paddyCashOpen();

	});
	

</script>
<style>
	.openAmountMessages {
		position: absolute;
		z-index: 19999;
		margin-top: 5px;
		margin-left: 2%;
		font-size: 50px;
		color: #ffffff;
		background: #53b700;
		width: 90%;
		text-align: center;
		border-radius: 28px;
		display: none;
	}

	.AmountMessages {
		position: absolute;
		z-index: 19999;
		margin-top: 5px;
		margin-left: 2%;
		font-size: 50px;
		color: #ffffff;
		background: #690505f2;
		width: 90%;
		text-align: center;
		border-radius: 28px;
		display: none;
	}

</style>
<?php include "paddycashjs.php"; ?>
