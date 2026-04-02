<div >
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					<div class="col-md-12"  style="border-bottom: 1px solid #4caf506b;padding-bottom: 20px;">
						<a data-toggle="modal" onclick="getCurrency();" data-target="#currencyModal"class="btn btn-success  pull-right">Currency List
						</a>
					</div>
					<div class="col-md-12" style="padding: 10px 0px;">
						<form name="add_name" id="add_name">
							<div class="input_fields_wrap">
								<div class="col-md-12">
									<div class="col-md-6">
										<button class="btn btn-success" id="add_field_button">Add More Currency</button>
									</div>
								</div>
								<div class="col-md-12">
									<div class="col-md-5 ">
										<input type="number" name="currencyValue[]" value="" class="form-control" placeholder="Currency Value Such As:100">
									</div>
									<div class="col-md-5">
										<input type="text" value="" name="currencyName[]" class="form-control" placeholder="Currency Field">
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<input type="button" name="submit" id="submit" class="btn btn-success pull-right" value="Submit" />
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!--  ************************************************************** 
	// *                       Curreny Modal                        *
	// ************************************************************** -->
<div id="currencyModal" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header" style="background: #4caf50;">
				<button type="button" class="close" data-dismiss="modal"> <span style="color:red;">X</span></button>
				<h4 class="modal-title" style="color:white;">Currency List</h4>
			</div>
			<div class="modal-body" id="currencyList">
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-default" data-dismiss="modal"
					style="background: #4caf50; color: white;border-radius: 5px;">Close</button>
			</div>
		</div>
	</div>
</div>


<?php include "paddycashjs.php"; ?>
