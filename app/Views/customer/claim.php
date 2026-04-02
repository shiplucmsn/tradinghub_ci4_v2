<br>
<div class="col-md-12">
	<a href="<?php echo base_url('Customer/claimlist/'); ?>" class="btn btn-success btn-sm pull-right">
	  <span class="glyphicon glyphicon-list" ></span> Claim List
	</a>
 </div>
<div class="row" style="width:100%; background:#FFF;  z-index:1; position:relative; float:left">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<form action="<?php echo base_url('Customer/claimsave'); ?>" method="post" enctype="multipart/form-data">
					<div class="col-sm-8 col-sm-offset-2 ">
						<div class="panel panel-default">
							<div class="panel-body">
								 
								<div class="">
									<div class="form-group">
										<label for="name">Product Name </label>
										<input type="text" class="form-control" id="prodcutname" name="prodcutname"
											  placeholder="Product Name">
									</div>
									<div class="form-group">
										<label for="name">Description </label>
										<textarea class="form-control" rows="4" id="description" placeholder="Description"
											name="description"></textarea>
									</div>
									 
									<div class="pull-right">
										<button name="savedata" type="submit" class="btn btn-success" value="Save"><i
												class="fa fa-save"></i> Submit</button>
									</div>
								</div>
							</div>

						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
