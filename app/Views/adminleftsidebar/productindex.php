<style>

</style>
<div class="row">
	<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6 settingcolpart" style="padding:5px;"></div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
		<a href="<?php echo base_url('adminproducts/product_list');?>"
			class="btn btn-default btn-block btn-lg text-center buttoniconone">
			<img src="<?php echo base_url('uploads/images/setting/productlist.png')?>" alt="product_list"
				style="height:70px;">
			<p>Product List </p>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
		<a href="<?php echo base_url('adminproducts/product_registration'); ?>"
			class="btn btn-default btn-block btn-lg text-center buttoniconone">
			<img src="<?php echo base_url('uploads/images/setting/productlist.png')?>" alt="product_registration"
				style="height:70px;">
			<p>Product Entry</p>
		</a>
	</div>
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
		<a data-toggle="modal" data-target="#excelfile"
			class="btn btn-default btn-block btn-lg text-center buttoniconone">
			<img src="<?php echo base_url('uploads/images/setting/productlist.png')?>" alt="product_registration"
				style="height:70px;">
			<p>Bulk Product</p>
		</a>
	</div>
</div>


<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 quicks" style="">
		<div class="text-center quicklink"> Quick Links</div>
	</div>
</div>
<?php echo view($quicklink);?>

<!------------------------- start  excelfile-------------------- -->
<div id="excelfile" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<form action="<?php echo base_url('adminproducts/ExcelDataAdd') ?>" method="post"
					enctype="multipart/form-data">

					<div class="col-md-12">
						<div class="form-group">
							<div class="col-md-12">
								<label class="control-label">Browse File</label>
								<input type="file" name="userfile" class="form-control" />
							</div>
						</div>
						<div class="form-group">
							<div class="col-md-6 " style="margin-top:10px;">
								<button type="submit" name="uploadfile" class="btn btn-success">Import</button>
							</div>
							<div class="col-md-6 pull-right" style="margin-top:10px;">
								<a href="<?php echo base_url('asset/excel/sample.csv');?>" class="btn btn-primary">
									<i class="glyphicon glyphicon-glyphicon-download-alt"></i>
									Sample Download
								</a>
							</div>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
