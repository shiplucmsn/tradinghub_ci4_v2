<div >
	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-6">
				<h1 class="">Paddy Cash</h1>
			</div>
			<div class="col-md-6">
				<a href="<?php echo base_url('sell/paddycashlist');?>" onclick="OpeningAmountList();"
					class="btn btn-success pull-right" style="margin-top: 30px;margin-left: 10px;">Opening Amount
					List</a>
				<a href="<?php echo base_url('sell/paddycashsetup');?>" class="btn btn-success pull-right"
					style="margin-top: 30px;">Currency Setup</a>
			</div>
			<div class="openAmountMessages">
				<p> Add Opening Amount Succesfully!!</p>
			</div>
			<div class="AmountMessages">
				<p> Please, Add Paddy Cash !!</p>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>

	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					<div class="panel-body">
						<div class="col-md-12" style="padding-bottom: 20px;">
							<div class="col-md-6">
								<div class="col-md-3">
									<label class="control-label" for="terminal">Termianl<span class="required"
											style="color:red;">*</span> </label>
								</div>
								<div class="col-md-9">
									<?php if($getTermialData) { ?>
									<select name="terminalid" id="terminalid" class="form-control"
										onchange="paddyCashLastAmount(this.value);">
										<?php foreach($getTermialData as $values){ ?>
										<option value="<?php echo $values['id'] ?>">
											<span><?php echo $values['terminalname'] ?></option>
										<?php  } ?>
									</select>
									<?php } ?>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-3">
									<label class="control-label" for="terminalposition">Clark</label>
								</div>
								<div class="col-md-9">
									<?php if($getClarkData) { ?>
									<select name="clarkid" id="clarkid" class="form-control">
										<?php foreach($getClarkData as $value){ ?>
										<option value="<?php echo $value['id'] ?>">
											<span><?php echo $value['username'] ?>
												(<?php echo $value['id'] ?>)</span></option>
										<?php  } ?>
									</select>
									<?php } ?>
								</div>
							</div>
						</div>
						<div class="col-md-12" style="padding: 10px 0px;">
							<table style="width:100%;">
								<tbody id="currencyListPaddycash">

								</tbody>
							</table>
						</div>
						<div class="col-md-12">
							<div class="col-md-6">
								<div class="col-md-12" style="margin-top: 5px;">
									<div class="col-md-4">
										<label for="" class="control-label"
											style="text-align: center; padding-top: 10px;"> Opening
											Amount</label>
									</div>

									<div class="col-md-8">
										<input type="number" id="countTotal" value="" class="form-control"
											placeholder="0.00">
									</div>
								</div>
							</div>

						</div>
					</div>
					<div class="form-group">
						<div class="col-md-12 col-xs-12">
							<input type="submit" name="registration" class="btn btn-success pull-right"	onclick="savePaddyCash();" value="Submit">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<br>

<script>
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
