<?php
$db = \Config\Database::connect();
	if ($productUpdate->getNumRows() > 0) {

		foreach ($productUpdate->getResult() as $productData);
		// echo "<pre>";
		// print_r($productData);
		$product_id = $productData->product_id;
		$product_name = $productData->product_name;
		$product_short_name = $productData->product_short_name;
		$bar_code = $productData->bar_code;
		$cat_id = $productData->cat_id;
		$scat_id = $productData->scat_id;
		$lcat_id = $productData->lcat_id;
		$pro_code = $productData->pro_code;
		$pro_purchase_price = $productData->purchase_price;
		$wholeSellPrice = $productData->wholeSellPrice;
		$pro_price = $productData->price;
		$market_price = $productData->market_price;
		$details = $productData->details;
		$gift_wrap = $productData->gift_wrap;
		$home_delivery = $productData->home_delivery;
		$hot_deals = $productData->hot_deals;
		$main_image = $productData->main_image;
		$thumb = $productData->thumb;
		$photo1 = $productData->photo1;
		$photo2 = $productData->photo2;
		$photo3 = $productData->photo3;
		$photo4 = $productData->photo4;
		$color = $productData->color;
		$size = $productData->size;
		$expired = $productData->expired;
		$seo_title = $productData->seo_title;
		$seo_details = $productData->seo_details;
		$keyword = $productData->keyword;
		$supplier = $productData->supplier;
		$discount = $productData->discount;
		$dis_type = $productData->dis_type;
		$measurement_amount = $productData->measurement_amount;
		$measurement_type = $productData->measurement_type;
		$salegst=$productData->salegst;	
		

		$purchasegst =$productData->purchasegst;

	
		$qty = $productData->qty;
		if (!empty($productData->product_video)) {
			$link = $productData->product_video;
			$code = explode('?v=', $link);
			$product_video_code = substr($code[1], 0, 11);
		} else {
			$link = "https://www.youtube.com/watch?v=fAL9uycNSac";
			$code = explode('?v=', $link);
			$product_video_code = substr($code[1], 0, 11);
		}
		$product_quantity = $this->Index_model->getDataById('stock', 'pro_id', $product_id, 's_id', 'desc', '1')->row_array();
		$quantity = $product_quantity['pro_qty'];
		// print "<pre>";
		// print_r($product_quantity);
		// die;
	} else {
		$product_id = '';
		$product_name = '';
		$product_short_name = '';
		$bar_code = '';
		 
		$cat_id = '';
		$scat_id = '';
		$lcat_id = '';
		$pro_code = '';
		$pro_purchase_price = '';
		$wholeSellPrice = '';
		$pro_price = '';
		$market_price = '';
		$quantity = 1;
		$gift_wrap = 1;
		$home_delivery = 1;
		$hot_deals = 1;
		$details = '';
		$main_image = '';
		$thumb = '';
		$photo1 = '';
		$photo2 = '';
		$photo3 = '';
		$photo4 = '';
		$color = '';
		$size = '';
		$seo_title = '';
		$seo_details = '';
		$keyword = '';
		$supplier = '';
		$discount = '';
		$dis_type = '';
		$measurement_amount = '';
		$measurement_type = '';
		$expired = '';
		$qty = 0;
		$salegst=0;
		$purchasegst=0;
	}


	?>
<style>
	.required {
		color: #f00;
	}

	#exTab2 h3 {
		color: white;
		background-color: #428bca;
		padding: 5px 15px;
	}

	.tab-content {
		margin: 10px;
		background: #ffffff;
		padding: 10px;
		border-radius: 10px;

	}


	.hidden {
		display: none;
	}

	.button {
		border: 1px solid #f5f5f5;
		padding: 5px;
		background: #000066;
		color: #fff;
		width: 100%;
		font-size: 16px;
		text-align: center;
	}

	.button:hover {
		background: #333;
		cursor: pointer;
	}

	#measurement_type {
		color: white;

		padding: 5px 15px;
	}

	.measurement_overflow {
		min-height: 230px;
		overflow-x: hidden;
		overflow-y: scroll !important;
		max-height: 231px;
	}

	.nav-pills>li.active>a,
	.nav-pills>li.active>a:focus,
	.nav-pills>li.active>a:hover {
		color: #fff;
		background-color: #4ca94f;
	}

</style>

<script>
	// ********************************************************
	// *                 date time picker                     *
	// ********************************************************
	$(document).ready(function () {
		$('.date-picker').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		}, function (start, end, label) {
			console.log(start.toISOString(), end.toISOString(), label);
		});
	});

	function getXMLHTTP() { //fuction to return the xml http object
		var xmlhttp = false;
		try {
			xmlhttp = new XMLHttpRequest();
		} catch (e) {
			try {
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			} catch (e) {
				try {
					xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				} catch (e1) {
					xmlhttp = false;
				}
			}
		}
		return xmlhttp;
	}

	function getCategory(strURL) {
		var req = getXMLHTTP();
		if (req) {
			req.onreadystatechange = function () {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {
						document.getElementById('citydiv').innerHTML = req.responseText;
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}
			}
			req.open("GET", strURL, true);
			req.send(null);
		}
	}

	function getCity_size(strURL) {
		//alert(strURL);	
		var req = getXMLHTTP();
		if (req) {
			req.onreadystatechange = function () {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {
						document.getElementById('citydiv_size').innerHTML = req.responseText;
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}
			}
			req.open("GET", strURL, true);
			req.send(null);
		}
	}

	function getProColor(strURL) {
		var req = getXMLHTTP();
		if (req) {
			req.onreadystatechange = function () {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {
						document.getElementById('citydiv_color').innerHTML = req.responseText;
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}
			}
			req.open("GET", strURL, true);
			req.send(null);
		}
	}

	function getSubCategory(strURL) {
		var req = getXMLHTTP();
		if (req) {
			req.onreadystatechange = function () {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {
						document.getElementById('lastcat').innerHTML = req.responseText;
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}
			}
			req.open("GET", strURL, true);
			req.send(null);
		}
	}
	function checkProductCode() {
		var productcode = $('#productcode').val();
		//console.log(productcode);
		if (productcode != '') {
			$.ajax({
				url: '<?php echo base_url('adminproducts/checkProductCode ');?>',
				type: 'post',
				data: {
					productcode: productcode
				},
				success: function (data) {
					//  console.log(data);
					if (data > 0) {
						$("#productcode_response").html(
							"<span class='not-exists'>* Product Code Already in use.</span>");
						$("#productcode_response").show();
					} else {
						$("#productcode_response").hide();
					}
				}
			});
		}

	}
	
	function checkBarCode() {
		var barcode = $('#barcode').val();
		// console.log(barcode);
		if (barcode != '') {
			$.ajax({
				url: '<?php echo base_url('adminproducts/check_BarCode ');?>',
				type: 'post',
				data: {
					barcode: barcode
				},
				success: function (data) {
					//  console.log(data);
					if (data > 0) {
						$("#barcode_response").html(
							"<span class='not-exists'>* Bar Code Already Exits</span>");
						$("#barcode_response").show();
					} else {
						$("#barcode_response").hide();
					}
				}
			});
		}

	}

</script>

<?php 
	$query = $db->query('SELECT * FROM company_info');
	$row = $query->getFirstRow();
	$vatfieldname =$row->gstorvatname;
	if($vatfieldname){
		$vatfieldname =$row->gstorvatname;
	} else{
		$vatfieldname ="VAT";
	}

?>

<div class="clearfix"></div>
<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_title">
				<?php 
						$msg  =   session()->get('msg');
						if ($msg) {
							echo $msg;
							$this->session->unset_userdata('msg');
						}
						?>
				<div class="col-md-12">
					<!-- <a class="btn btn-success pull-right" href="<?php echo base_url('adminproducts/bonusRange'); ?>"><i
 							class="fa fa-plus" aria-hidden="true"></i> Bonus Range</a> -->
					<a class="btn btn-primary pull-right"
						href="<?php echo base_url('adminproducts/product_list'); ?>">Poduct List</a>
					<a class="btn btn-info pull-right" data-toggle="modal" data-target="#excelfile"> <i
							class="fa fa-plus" aria-hidden="true"></i>CSV File </a>
					<a class="btn btn-info pull-right" onclick="measurementlist();" data-toggle="modal"
						data-target="#measurmenttype"> <i class="fa fa-plus" aria-hidden="true"></i>Measurement</a>


					<!------------------------- start  excelfile-------------------- -->
					<div id="excelfile" class="modal fade" role="dialog">
						<div class="modal-dialog">
							<!-- Modal content-->
							<div class="modal-content">
								<div class="modal-body">
									<form action="<?php echo base_url('/adminproducts/ExcelDataAdd') ?>" method="post"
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
													<button type="submit" name="uploadfile"
														class="btn btn-success">Import</button>
												</div>
												<div class="col-md-6 pull-right" style="margin-top:10px;">
													<a href="<?php echo base_url('asset/excel/sample.csv'); ?>"
														class="btn btn-primary">
														<i class="glyphicon glyphicon-glyphicon-download-alt"></i>
														Sample Download</a>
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

					<!------------------------- start  measurement-------------------- -->
					<div id="measurmenttype" class="modal fade" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header" style="border-bottom: 1px solid #4ca94f;">
									<button type="button" class="close" data-dismiss="modal">&times;</button>
									<ul class="nav nav-pills">
										<li class="active" style="width:20%;">
											<a href="#list" data-toggle="tab">List</a>
										</li>
										<li style="width:20%;"><a href="#create" data-toggle="tab">Create</a>
										</li>
									</ul>
								</div>
								<div id="measurement_type">
									<div class="tab-content clearfix ">
										<div class="tab-pane active measurement_overflow" id="list"
											style="color:black;">
											<table class="table">
												<thead>
													<tr>
														<th>id</th>
														<th>Measurement Name</th>
														<th>Date</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody id="measurementlistrecord">
												</tbody>
											</table>
										</div>
										<div class="tab-pane" id="create" style="color:black;">
											<div class="form-group">
												<div class="col-lg-4">
													<label for="name">Measurement Name</label>
												</div>
												<div class="col-lg-8">
													<input type="text" class="form-control" id="measurement_name"
														placeholder="Measurement Name">
												</div>
											</div>
											<div class="form-group">
												<div class="col-lg-12">
													<br>
													<div class="btn btn-success pull-right" data-dismiss="modal"
														onclick="saveMeasurement()">Submit</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>
				<?php include("measurementjs.php"); ?>
				<div class="clearfix"></div>
			</div>
			<div class="x_content">
				<?php echo form_open_multipart('', 'class="form-horizontal form-label-left"'); ?>
				<div id="registration_form">
					<div class="panel-group" id="accordion">
						<div class="panel panel-default">
							<div class="panel-heading">
								<a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
									<h4 class="panel-title">
										Product Information </h4>
								</a>
							</div>
							<div id="collapseOne" class="panel-collapse collapse in">
								<div class="panel-body">
									<div id="exTab2">
										<ul class="nav nav-tabs">
											<li class="active"><a href="#general" id="invitation"
													data-toggle="tab"><strong>General Information</strong></a>
											</li>
											<li><a href="#image" data-toggle="tab"><strong>Images</strong></a></li>
											<li><a href="#price" data-toggle="tab"><strong>Price &Quantity</strong></a>
											</li>

										</ul>
										<div class="tab-content">
											<div class="tab-pane active" id="general">
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">
														Category<span class="required">*</span>
													</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<select name="cat_id" id="cat_id"
															class="form-control col-md-7 col-xs-12" onChange="getCategory('<?php echo base_url();?>administration/ajaxCategory?cat_id='+this.value);" required>
															<option value="" class="text-center">Select Category
															</option>
															<?php
															
																foreach ($allcategory->getResult() as $row) {
																$caegory_title = $row->caegory_title;
																$cat_name = $row->cat_name;
																?>
															<option value="<?php echo $caegory_title; ?>"
																<?php if($cat_id==$caegory_title  ) echo 'selected="selected"';?>>
																<?php echo $cat_name; ?></option>
															<?php } ?>
														</select>
														<?php echo form_error('cat_id', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
													</div>
													<div class="col-md-3">
														<a class="btn btn-success   btn-block"
 															href="<?php echo base_url('category/category_registration');?>"><i
 																class="fa fa-plus" aria-hidden="true"></i> Category</a>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Sub
														Category</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<div id="citydiv">
															<select name="subcat_id" id="subcat_id"
																class="form-control col-md-7 col-xs-12">
																<option value="<?php echo $scat_id; ?>">
																	<?php echo $scat_id; ?>
																</option>
															</select>
														</div>
													</div>
													<div class="col-md-3">
														<a class="btn btn-success  btn-block"
 															href="<?php echo base_url('category/sub_category_registration');?>"><i
 																class="fa fa-plus" aria-hidden="true"></i> Sub
 															Category</a>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Sub Child
														Category</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<div id="lastcat">
															<select name="lastcat_id" id="lastcat_id"
																class="form-control col-md-7 col-xs-12">
																<option value="<?php echo $lcat_id; ?>">
																	<?php echo $lcat_id; ?>
																</option>
															</select>
														</div>
													</div>
													<div class="col-md-3">
													<a class="btn btn-success btn-block"
 															href="<?php echo base_url('category/last_category_registration');?>"><i
 																class="fa fa-plus" aria-hidden="true"></i> Sub Child
 															Category</a>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12"
														for="first-name">Product Name<span class="required">*</span>
													</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" name="pro_name" required
															class="form-control col-md-7 col-xs-12"
															placeholder='Product Name'
															value="<?php echo $product_name; ?>"
															onFocus="this.placeholder=''"
															onBlur="this.placeholder='Product Name'">
														<?php echo form_error('pro_name', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
													</div>
												</div>
												<!-- <div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12"
														for="first-name">Product Short Name 
													</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" name="product_short_name"  
															class="form-control col-md-7 col-xs-12"
															placeholder='Product Short Name'
															value="<?php //echo $product_short_name; ?>">

													</div>
												</div> -->
												<?php 
													function generateCode($limit){
													$code = '';
													for($i = 0; $i < $limit; $i++) { $code .= mt_rand(0, 9); }
													return $code;
													}
													
												?>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12"
														for="bar_code">Bar code</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" name="bar_code" id="barcode"	onkeyup="checkBarCode();"	class="form-control col-md-7 col-xs-12"
															placeholder="Bar Code" value="<?php if($bar_code){ echo $bar_code;}else{echo generateCode(12);}  ?>">
															<div id="barcode_response" style="color:red;"></div>
													</div>
												</div> 
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Product
														Code </label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" name="pro_code" id="productcode"	onkeyup="checkProductCode();"
															class="form-control col-md-7 col-xs-12"
															placeholder='Product Code' value="<?php echo $pro_code; ?>">
														<div id="productcode_response" style="color:red;"></div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12"
														for="full_description">Product Details</label>
													<div class="col-md-8 col-sm-8 col-xs-12">
														<textarea type="text" name="full_description"
															class="form-control col-md-7 col-xs-12 ckeditor"><?php echo $details; ?></textarea>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Status
													</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<select name="status" class="form-control">
															<option value="1">Enable</option>
															<option value="0">Disable</option>
														</select>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="image">
												<div class="col-md-6">
													<div class="form-group">
														<label for="middle-name"
															class="control-label col-md-3 col-sm-3 col-xs-12">Product
															Main Image<span class="required">*</span>
														</label>
														<div class="col-md-6 col-sm-6 col-xs-12">
															<input class="form-control" type="file" name="main_images">
															<?php echo form_error('main_images', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
														</div>
														<?php
															if ($main_image != "") {
															?>
														<div class="col-md-1 col-sm-1">
															<img src="<?php echo base_url() ?>uploads/images/product/main_img/<?php echo $main_image; ?>"
																style="height:auto; width:100%;" />
														</div>
														<?php } ?>
													</div>
													<div class="form-group">
														<label for="middle-name"
															class="control-label col-md-3 col-sm-3 col-xs-12">Photo
															1</label>
														<div class="col-md-6 col-sm-6 col-xs-12">
															<input class="form-control" type="file" name="photo1">
														</div>
														<?php
															if ($photo1 != "") {
																?>
														<div class="col-md-1 col-sm-1">
															<img src="<?php echo base_url() ?>uploads/images/product/photo1/<?php echo $photo1; ?>"
																style="height:auto; width:100%;" />
														</div>
														<div class="col-md-1 col-sm-1">
															<a href="javascript:void()"
																onclick="proImageDelete('<?php echo $product_id; ?>','product','photo1')"
																style="color:#ff0000">Delete</a>
														</div>
														<?php
															}
															?>
													</div>
													<div class="form-group">
														<label for="middle-name"
															class="control-label col-md-3 col-sm-3 col-xs-12">Photo
															2</label>
														<div class="col-md-6 col-sm-6 col-xs-12">
															<input class="form-control" type="file" name="photo2">
														</div>
														<?php if ($photo2 != "") {?>
														<div class="col-md-1 col-sm-1">
															<img src="<?php echo base_url() ?>uploads/images/product/photo2/<?php echo $photo2; ?>"
																style="height:auto; width:100%;" />
														</div>
														<div class="col-md-1 col-sm-1">
															<a href="javascript:void()"
																onclick="proImageDelete('<?php echo $product_id; ?>','product','photo2')"
																style="color:#ff0000">Delete</a>
														</div>
														<?php
															}
														?>
													</div>
													<div class="form-group">
														<label for="middle-name"
															class="control-label col-md-3 col-sm-3 col-xs-12">Photo
															3</label>
														<div class="col-md-6 col-sm-6 col-xs-12">
															<input class="form-control" type="file" name="photo3">
														</div>
														<?php
														if ($photo3 != "") {
															?>
														<div class="col-md-1 col-sm-1">
															<img src="<?php echo base_url() ?>uploads/images/product/photo3/<?php echo $photo3; ?>"
																style="height:auto; width:100%;" />
														</div>
														<div class="col-md-1 col-sm-1">
															<a href="javascript:void()"
																onclick="proImageDelete('<?php echo $product_id; ?>','product','photo3')"
																style="color:#ff0000">Delete</a>
														</div>
														<?php
															}
														?>
													</div>
													<div class="form-group">
														<label for="middle-name"
															class="control-label col-md-3 col-sm-3 col-xs-12">Photo
															4</label>
														<div class="col-md-6 col-sm-6 col-xs-12">
															<input class="form-control" type="file" name="photo4">
														</div>
														<?php
														if ($photo4 != "") {
															?>
														<div class="col-md-1 col-sm-1">
															<img src="<?php echo base_url() ?>uploads/images/product/photo4/<?php echo $photo4; ?>"
																style="height:auto; width:100%;" />
														</div>
														<div class="col-md-1 col-sm-1">
															<a href="javascript:void()"
																onclick="proImageDelete('<?php echo $product_id; ?>','product','photo4')"
																style="color:#ff0000">Delete</a>
														</div>
														<?php

															}
															?>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label for="middle-name"
															class="control-label col-md-4 col-sm-4 col-xs-12">Product
															Video
														</label>
														<div class="col-md-8 col-sm-8 col-xs-12">
															<input class="form-control" type="text" name="product_video"
																placeholder="e.g https://www.youtube.com/watch?v=fAL9uycNSac">
															<?php echo form_error('product_video', '<p style="color:#ff0000;margin:0;">', '</p>'); ?>
														</div>

													</div>
													<?php 
													
													// echo 	$size;
													// echo 	$expval = explode(',', $size);
													?>
													<div class="form-group">
														<label class="control-label col-md-4 col-sm-4 col-xs-12">Product
															Size</label>
														<div class="col-md-8 col-sm-8 col-xs-12">
															<div id="citydiv_size">
																<select name="pro_size[]" 
																	class="form-control" multiple="multiple">
																	<?php 
																	// $expval = explode(',', $size);
																	foreach ($sizeall as $val) {
																	?>
																	<option value="<?php echo $val->size_id; ?>" selected="selected"> <?php echo $val->size; ?>
																	</option>
																	<?php } ?>
																</select>
															</div>
														</div>
													</div>
													<div class="form-group">
														<label class="control-label col-md-4 col-sm-4 col-xs-12">Product
															Color</label>
														<div class="col-md-8 col-sm-8 col-xs-12">
															<div id="citydiv_color">
																<select name="pro_color[]"  
																	class="form-control" multiple="multiple">
																	<?php 
																		//$expvalc = explode(',', $color);
																		foreach ($colorall as $valc) {
																	?>
																	<option value="<?php echo $valc->color_id; ?>" selected="selected"> <?php echo $valc->color; ?></option>
																	<?php }?>
																</select>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="tab-pane" id="price">
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Initial
														Quantity<span class="required">*</span></label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="number" name="quantity" class="form-control"
															style="width:50%" placeholder='Initial Quantity'
															value="<?php echo $qty;?>">

													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Purchase
														Price <span class="required">*</span></label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="number" step="any" name="purchase_price" required class="form-control"
															style="width:50%" placeholder='Purchase Price'
															value="<?php echo $pro_purchase_price; ?>">

													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Sale Price<span class="required">*</span>
													</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="number" step="any" name="price" required class="form-control"
															style="width:50%" placeholder='Sale Price'
															value="<?php echo $pro_price; ?>">

													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Whole Sale
														Price
													</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="number" step="any" name="wholeSellPrice" class="form-control"
															style="width:50%" placeholder='Whole Sale Price'
															value="<?php echo $wholeSellPrice; ?>">

													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">Measurment
														Type</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" value="<?php echo $measurement_amount; ?>"
															name="measurement_amount" id="measurement_amount"
															class="form-control" style="width:28%; float:left">
														<select name="measurement_type" class="form-control"
															style="width:22%; float:left">
															<?php if($measurementdata->getResultArray()) { ?>
															<?php foreach($measurementdata->getResultArray() as $value): ?>
															<option value="<?php  echo $value['id'];?>"
																<?php if($value['id']==$measurement_type){ echo ' selected="selected"'; } ?>>
																<?php echo $value['measurement_name'];?>
															</option>
															<?php endforeach; ?>
															<?php }?>
														</select>
													</div>
													<div class="col-md-3 ">
														<a class="btn btn-info" onclick="measurementlist();"
															data-toggle="modal" data-target="#measurmenttype"> <i
																class="fa fa-plus"
																aria-hidden="true"></i>Measurement</a>
													</div>
												</div>
												<div class="form-group">
													<label
														class="control-label col-md-3 col-sm-3 col-xs-12">Discount</label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" name="discount" id="discount"
															class="form-control" style="width:28%; float:left"
															value="<?php echo $discount; ?>">
														<select name="dis_type" class="form-control"
															style="width:22%; float:left">
															<?php if($discountype->getResultArray()) { ?>
															<?php foreach($discountype->getResultArray() as $value): ?>
															<option value="<?php  echo $value['id'];?>"
																<?php if($value['id']==$dis_type){ echo ' selected="selected"'; } ?>>
																<?php echo $value['name'];?>
															</option>
															<?php endforeach; ?>
															<?php }?>
														</select>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">
														Expired </label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<input type="text" name="expired"
															class="form-control date-picker"
															value="<?php echo $expired;?>" style="width:50%"
															placeholder='2019-01-12'>

													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">
													<?php echo $vatfieldname; ?> Sale  </label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<label class="radio-inline"><input type="radio" name="salegst" value="0" <?php if($salegst==0) {echo "checked";} ?> >With <?php echo $vatfieldname; ?></label>
														<label class="radio-inline"><input type="radio" name="salegst" value="1" <?php if($salegst==1) {echo "checked";} ?> >Free <?php echo $vatfieldname; ?></label>

													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 col-sm-3 col-xs-12">
													<?php echo $vatfieldname; ?> 	 Purchase  </label>
													<div class="col-md-6 col-sm-6 col-xs-12">
														<label class="radio-inline"><input type="radio" name="purchasegst" value="0" <?php if($purchasegst==0) {echo "checked";} ?> >With <?php echo $vatfieldname; ?></label>
														<label class="radio-inline"><input type="radio" name="purchasegst" value="1" <?php if($purchasegst==1) {echo "checked";} ?> >Free <?php echo $vatfieldname; ?></label>

													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="ln_solid"></div>
				<div class="form-group">
					<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
						<input type="hidden" name="product_id" value="<?php echo $product_id; ?>" />
						<input type="hidden" name="mainImg" value="<?php echo $main_image; ?>" />
						<input type="hidden" name="thumbImg" value="<?php echo $thumb; ?>" />
						<input type="hidden" name="photo1" value="<?php echo $photo1; ?>" />
						<input type="hidden" name="photo2" value="<?php echo $photo2; ?>" />
						<input type="hidden" name="photo3" value="<?php echo $photo3; ?>" />
						 
						<input type="reset" class="btn btn-primary" value="Reset">
						<input type="submit" name="registration" class="btn btn-success" value="Submit">
					</div>
				</div>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>

</div>

<?php include("catjs.php"); ?>
<!------------------------- start  category -------------------- -->
<div id="cat" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header" style="border-bottom: 1px solid #4ca94f;">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<ul class="nav nav-pills">
					<li class="active" style="width:20%;">
						<a href="#catlist" data-toggle="tab">List</a>
					</li>
					<li style="width:20%;"><a href="#catcreate" data-toggle="tab">Create</a>
					</li>
				</ul>
			</div>
			<div>
				<div class="tab-content clearfix ">
					<div class="tab-pane active measurement_overflow" id="catlist" style="color:black;">
						<table class="table">
							<thead>
								<tr>
									<th>S/R</th>
									<th>Category Name</th>
									<th>Image</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody id="">
							</tbody>
						</table>
					</div>
					<div class="tab-pane" id="catcreate" style="color:black;">
							
						<div class="col-md-10 col-md-offset-1">
							<div class="form-group">
								<label for="pro_name">Category Name <span style="color:red;">*</span></label>
								<input class="form-control input-sm" name="category_name" id="title" type="text"
									placeholder="Category Name" required>
							</div>
							<div class="form-group">
								<label for="pro_name">Category Image</label>
								<input class="form-control input-sm" name="catImage" id="userfile" type="file"
									placeholder="Category Name">
							</div>
							<div class="form-group">
								<label for="pro_name">Status</label>
								<select name="status" class="form-control col-md-7 col-xs-12">
									<option value="1">Enable</option>
									<option value="0">Disable</option>
								</select>
							</div>

						</div>
						<div class="form-group">
							<div class="col-lg-12">
								<br>
								<div class="btn btn-success pull-right" data-dismiss="modal" onclick="savecat()">Submit
								</div>
							</div>
						</div>
						<h2>Files</h2>
						<div id="files"></div>
						</form> 
					</div>
				</div>
				
			</div>
		</div>
	</div>
</div>
<!------------------------- start Sub  category -------------------- -->
<div id="subcat" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header" style="border-bottom: 1px solid #4ca94f;">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<ul class="nav nav-pills">
					<li class="active" style="width:20%;">
						<a href="#sublist" data-toggle="tab">List</a>
					</li>
					<li style="width:20%;"><a href="#subcreate" data-toggle="tab">Create</a>
					</li>
				</ul>
			</div>
			<div id="">
				<div class="tab-content clearfix ">
					<div class="tab-pane active measurement_overflow" id="sublist" style="color:black;">
						<table class="table">
							<thead>
								<tr>
									<th>S/R</th>
									<th>Category </th>
									<th>Sub Category</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody id="">
							</tbody>
						</table>
					</div>
					<div class="tab-pane" id="subcreate" style="color:black;">
						<div class="col-md-10 col-md-offset-1">
							<div class="form-group">
								<label for="pro_name">Sub Category Name<span style="color:red;">*</span></label>
								<input class="form-control input-sm" name="sub_category_name" id="sub_category_name"
									type="text" placeholder=" Sub Category Name" required>
							</div>
							<div class="form-group">
								<label for="pro_name">Category<span style="color:red;">*</span></label>
								<select name="category" class="form-control" required>

									<option value="">Select Category</option>
									<option value="Fan-Cooling-Products">Fan &amp; Cooling Products
									</option>
									<option value="UPS-Board-Power-Protection">
										UPS &amp; Board Power Protection</option>
									<option value="Power-Supplies">
										Power Supplies</option>
									<option value="Motherboards">
										Motherboards</option>
								</select>
							</div>

							<div class="form-group">
								<label for="pro_name">Status</label>
								<select name="status" class="form-control  col-md-7 col-xs-12">
									<option value="1">Enable</option>
									<option value="0">Disable</option>
								</select>
							</div>

						</div>
						<div class="form-group">
							<div class="col-lg-12">
								<br>
								<div class="btn btn-success pull-right" data-dismiss="modal" onclick="savecat()">Submit
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!------------------------- start Sub Child category -------------------- -->
<div id="subchildcat" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header" style="border-bottom: 1px solid #4ca94f;">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<ul class="nav nav-pills">
					<li class="active" style="width:20%;">
						<a href="#subchildlist" data-toggle="tab">List</a>
					</li>
					<li style="width:20%;"><a href="#subchildcreate" data-toggle="tab">Create</a>
					</li>
				</ul>
			</div>
			<div id="">
				<div class="tab-content clearfix ">
					<div class="tab-pane active measurement_overflow" id="subchildlist" style="color:black;">
						<table class="table">
							<thead>
								<tr>
									<th>S/R</th>
									<th>Category </th>
									<th>Sub Category</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody id="">
							</tbody>
						</table>
					</div>
					<div class="tab-pane" id="subchildcreate" style="color:black;">
						<div class="col-md-10 col-md-offset-1">
							<div class="form-group">
								<label for="last_category_name">Sub Child Category Name<span
										style="color:red;">*</span></label>
								<input class="form-control input-sm" name="last_category_name" id="last_category_name"
									type="text" placeholder="Sub Child Category Name" required>
							</div>
							<div class="form-group">
								<label for="category">Category<span style="color:red;">*</span></label>
								<select name="category " class="form-control" required>
									<option value="">Seleact Category</option>
									<option value="Fan-Cooling-Products">Fan &amp; Cooling Products
									</option>
									<option value="UPS-Board-Power-Protection">
										UPS &amp; Board Power Protection</option>
									<option value="Power-Supplies">
										Power Supplies</option>
									<option value="Motherboards">
										Motherboards</option>
								</select>
							</div>
							<div class="form-group">
								<label for="subCategory">Sub Category Name</label>
								<select name="subCategory" id="subCategory" class="form-control">
									<option value="">Seleact Sub Category</option>
									<option value="Fan-Cooling-Products">test</option>
								</select>
							</div>
							<div class="form-group">
								<label for="pro_name">Status</label>
								<select name="status" class="form-control  col-md-7 col-xs-12">
									<option value="1">Enable</option>
									<option value="0">Disable</option>
								</select>
							</div>

						</div>
						<div class="form-group">
							<div class="col-lg-12">
								<br>
								<div class="btn btn-success pull-right" data-dismiss="modal" onclick="savecat()">Submit
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
