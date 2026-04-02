<?php
//   echo "<pre>";
//   print_r($color);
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
		$details = '';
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

	function getCategorydata(strURL) {
		// console.log(strURL);
		// return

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

	//  check product code 
	function checkProductCode() {
		var productcode = $('#productcode').val();
		//console.log(productcode);
		if (productcode != '') {
			$.ajax({
				url: '<?php echo base_url('
				adminproducts / checkProductCode ');?>',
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
</script>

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
					<div class="col-md-6">
						<a class="btn btn-success" data-toggle="modal" data-target="#cat">
							<i class="fa fa-plus" aria-hidden="true"></i> Category</a>
						<a class="btn btn-success" data-toggle="modal" data-target="#subcat">
							<i class="fa fa-plus" aria-hidden="true"></i> Sub Category </a>
						<a class="btn btn-success" data-toggle="modal" data-target="#subchildcat">
							<i class="fa fa-plus" aria-hidden="true"></i> Sub Child Category</a>
					</div>
					<div class="col-md-6">
						<a class="btn btn-info pull-right"
							href="<?php echo base_url('adminproducts/product_list'); ?>">Poduct List</a>
						<a class="btn btn-info pull-right" data-toggle="modal" data-target="#excelfile"> <i
								class="fa fa-plus" aria-hidden="true"></i>CSV File </a>
						<a class="btn btn-info pull-right" onclick="measurementlist();" data-toggle="modal"
							data-target="#measurmenttype"> <i class="fa fa-plus" aria-hidden="true"></i>Measurement</a>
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
										<div class="tab-pane active measurement_overflow" id="catlist"
											style="color:black;">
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
													<label for="pro_name">Category Name <span
															style="color:red;">*</span></label>
													<input class="form-control input-sm" name="category_name"
														id="category_name" type="text" placeholder="Category Name"
														required>
												</div>
												<div class="form-group">
													<label for="pro_name">Category Image</label>
													<input class="form-control input-sm" name="catImage" id="catImage"
														type="file" placeholder="Category Name">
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
													<div class="btn btn-success pull-right" data-dismiss="modal"
														onclick="savecat()">Submit</div>
												</div>
											</div>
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
										<div class="tab-pane active measurement_overflow" id="sublist"
											style="color:black;">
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
													<label for="pro_name">Sub Category Name<span
															style="color:red;">*</span></label>
													<input class="form-control input-sm" name="sub_category_name"
														id="sub_category_name" type="text"
														placeholder=" Sub Category Name" required>
												</div>
												<div class="form-group">
													<label for="pro_name">Category<span
															style="color:red;">*</span></label>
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
													<div class="btn btn-success pull-right" data-dismiss="modal"
														onclick="savecat()">Submit</div>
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
										<div class="tab-pane active measurement_overflow" id="subchildlist"
											style="color:black;">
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
													<input class="form-control input-sm" name="last_category_name"
														id="last_category_name" type="text"
														placeholder="Sub Child Category Name" required>
												</div>
												<div class="form-group">
													<label for="category">Category<span
															style="color:red;">*</span></label>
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
													<div class="btn btn-success pull-right" data-dismiss="modal"
														onclick="savecat()">Submit</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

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
								<div id=" ">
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
					<div class="panel-body">
						<div class="col-md-12 col-sm-12 col-xs-12"
							style="background: #f8f8f8;border: 1px solid #9894942b; padding:5px">
							<div class="supplier">
								<div class="col-md-5">
									<p style="font-size: 14px;font-weight: 600; color: #00bcd4;">
										Entry Product</p>
								</div>
							</div>
							<div class="x_content">

								<!------------------------ start tab ---------------->
								<ul class="nav nav-tabs">
									<li class="active"><a data-toggle="tab" href="#Information"
											aria-expanded="true">Information</a></li>
									<li class=""><a data-toggle="tab" href="#Price_Quantity" aria-expanded="false">Price
											&amp; Quantity</a></li>
									<li class=""><a data-toggle="tab" href="#Color_Size" aria-expanded="false">Color
											&amp; Size</a></li>
									<li class=""><a data-toggle="tab" href="#Images" aria-expanded="false">Images</a>
									</li>
								</ul>
								<div class="tab-content">

									<!---------------- First row --------------->
									<!--------------- General Information  ------------->
									<div id="Information" class="tab-pane fade active in">
										<h2>General Information </h2>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="form-group">
													<label for="pro_name">Product Name<span
															style="color:red;">*</span></label>
													<input class="form-control input-sm"
														value="<?php echo $product_name; ?>" name="pro_name"
														id="pro_name" type="text" placeholder="Product Name" required>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="form-group">
													<label for="product_short_name">Product Short Name<span
															style="color:red;">*(20 Characters)</span> </label>
													<input class="form-control input-sm"
														value="<?php echo $product_short_name; ?>"
														name="product_short_name" id="product_short_name" type="text"
														placeholder="Product Short  Name" required>
												</div>
											</div>
										</div>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<label for="ProductCode">Product Code</label>
													<input class="form-control input-sm" name="pro_code"
														id="productcode" value="<?php echo $pro_code;?>"
														onkeyup="checkProductCode();" type="text"
														placeholder="Product Code">
													<div id="productcode_response" style="color:red;">
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<label for="bar_code">Bar Code</label>
													<input class="form-control input-sm" name="bar_code" id="bar_code"
														<?php echo $bar_code; ?> type="text" placeholder="Bar Code">

												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<label for="Status">Status<span style="color:red;">*</span></label>
													<select class="form-control" name="prostatus" id="Status">
														<option value="1">Enable</option>
													</select>
												</div>
											</div>
										</div>
										<script>
											// **************************************************************
											// *       getCategory         Developed By: Md.Haidar Ali      * 
											// **************************************************************
											function getSubCat(cid) {
												$.ajax({
													type: "POST",
													url: "<?php echo base_url('customercontroller/GetSubCat'); ?>/" + cid,
													contentType: "application/json; charset=utf-8",
													dataType: "json",
													success: function (data) {
														var html = '';
														for (var i = 0; i < data.length; i++) {
															html += '<option value="' + data[i].sub_cat_title + '">' + data[i].sub_cat_name + '</option>';
														}
														$('#subcatshow').html(html);
													}
												});
											}
											// **************************************************************
											// *       getlastCat    Developed By: Md.Haidar Ali            * 
											// **************************************************************
											function getlastCat(sid){
												$.ajax({
													type: "POST",
													url: "<?php echo base_url('CustomerController/GetLastCat'); ?>/" + sid,
													contentType: "application/json; charset=utf-8",
													dataType: "json",
													success: function (data) {
														var html = '';
														for (var i = 0; i < data.length; i++) {
															html += '<option value="' + data[i].last_cat_title + '">' + data[i].lastcat_name + '</option>';
														}
														$('#lastcatshow').html(html);
													}
												});
											}

										</script>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<label for="Category" class="control-lebel">Category<span
															style="color:red;">*</span></label>
													<select name="cat_id" onchange="getSubCat(this.value);" id="cat_id" class="form-control col-md-7 col-xs-12" required>
														<option value="" class="text-center">Select Category </option>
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
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<label for="SubCategory">Sub Category</label>
													<div id="citydiv">
														<!-- <select name="subcat_id" id="subcat_id"
															class="form-control col-md-7 col-xs-12">
															
														</select> -->
														<select class="form-control" name="subcat_id"  onchange="getlastCat(this.value);" id="subcatshow">
														<option value="">Select Sub C</option>
														<option value="<?php echo $scat_id; ?>"><?php echo $scat_id; ?></option>
														</select>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<label for="Last Category">Last Category</label>
													<div id="lastcat">
														<!-- <select name="lastcat_id" id="lastcat_id"
															class="form-control col-md-7 col-xs-12">
															<option value="<?php //echo $lcat_id; ?>">
																<?php //echo $lcat_id; ?>
															</option>
														</select> -->
														<select class="form-control" name="lcat_id" id="lastcatshow"></select>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!--------------- Price & Quantity ------------->
									<div id="Price_Quantity" class="tab-pane fade">
										<h2>Price &amp; Quantity</h2>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
											<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
												<div class="form-group">
													<label for="quantity" class="control-lebel">Initial Quantity<span
															style="color:red;">*</span> </label>
													<input class="form-control input-sm" name="quantity" id="quantity"
														value="<?php echo $qty;?>" type="number" required>
												</div>
											</div>
											<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
												<div class="form-group">
													<label for="purchase_price" class="control-lebel">Purchase Price
														<span style="color:red;">*</span> </label>
													<input class="form-control input-sm" name="purchase_price" required
														value="<?php echo $pro_purchase_price; ?>" id="purchase_price"
														type="number">
												</div>
											</div>
											<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
												<div class="form-group">
													<label for="Sale_Price" class="control-lebel">Sale Price<span
															style="color:red;">*</span> </label>
													<input class="form-control input-sm" name="price" required
														value="<?php echo $pro_price; ?>" id="Sale_Price" type="number">
												</div>
											</div>
											<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
												<div class="form-group">
													<label for="wholeSellPrice" class="control-lebel">Whole Sale Price
													</label>
													<input class="form-control input-sm" name="wholeSellPrice"
														value="<?php echo $wholeSellPrice; ?>" id="wholeSellPrice"
														type="number">
												</div>
											</div>
										</div>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
												<div class="form-group">
													<div class="col-md-12">
														<label class="control-label">Measurment Type</label>
													</div>
													<div class="col-lg-7 col-md-7 col-sm-7 col-xs-6" style="padding:0">
														<input type="number" name="measurement_amount"
															value="<?php echo $measurement_amount; ?>"
															id="measurement_amount" class="form-control">
													</div>
													<div class="col-lg-5  col-md-5 col-sm-5 col-xs-6" style="padding:0">
														<select name="measurement_type" class="form-control">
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
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<div class="form-group">
													<div class="col-md-12">
														<label class="control-label">Discount</label>
													</div>
													<div class="col-lg-7 col-md-7 col-sm-7 col-xs-6" style="padding:0">
														<input type="number" value="<?php echo $discount; ?>"
															name="discount" id="discount" class="form-control">
													</div>
													<div class="col-lg-5  col-md-5 col-sm-5 col-xs-6" style="padding:0">
														<select name="dis_type" class="form-control">
															<?php
															if($discountype->getResultArray()) { ?>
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
											</div>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<div class="form-group">
													<label for="expired" class="control-lebel">Expired</label>
													<input class="form-control date-picker input-sm" name="expired"
														value="<?php echo $expired;?>" id="Expired"
														placeholder="Expired">
												</div>
											</div>
										</div>
									</div>
									<!------------------- Color & Size------------->
									<div id="Color_Size" class="tab-pane fade">
										<h2>Color &amp; Size</h2>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="form-group">
													<label for="Status">Color</label>
													<select class="form-control" name="pro_color[]" multiple="multiple"
														id="color">
														<?php 
															foreach ($colorall as $val) {
														?>
														<option value="<?php  echo $val->color_id; ?>"
															selected="selected"><?php echo $val->color; ?></option>
														<?php	} ?>
													</select>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="form-group">
													<label for="Status">Size </label>
													<select class="form-control" name="pro_size[]" multiple="multiple"
														id="color">
														<?php foreach ($sizeall as $val) { ?>
														<option value="<?php  echo $val->size_id; ?>"
															selected="selected"><?php echo $val->size; ?></option>
														<?php	} ?>
													</select>
												</div>
											</div>
										</div>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
											<div class="form-group">
												<label for="Category" class="control-lebel">Details</label>
												<textarea class="form-control" rows="2"
													name="full_description"><?php echo $details;?></textarea>
											</div>
										</div>
									</div>
									<!------------------- Images------------->
									<div id="Images" class="tab-pane fade">
										<h2>Images</h2>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
											<div class="col-md-8">
												<div class="form-group">
													<label for="middle-name">Main Image<span
															style="color:red">*</span></label>
													<input class="form-control" type="file" required
														value="CMSNPOS_1573446304.PNG" name="main_images">
												</div>
											</div>
											<?php
												if ($main_image != "") {
												?>
											<div class="col-md-4">
												<img src="<?php echo base_url() ?>uploads/images/product/main_img/<?php echo $main_image; ?>"
													style="height:auto; width:100%;" />
											</div>
											<?php } ?>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
											<div class="col-md-8">
												<div class="form-group">
													<label for="middle-name" class="control-label">Photo
														1</label>
													<input class="form-control" type="file" value="" name="photo1">
												</div>
											</div>
											<div class="col-md-4">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">

											<div class="col-md-8">
												<div class="form-group">
													<label for="photo2" class="control-label">Photo
														2</label>
													<input class="form-control" type="file" value="" name="photo2">
												</div>
											</div>
											<div class="col-md-4">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">

											<div class="col-md-8">
												<div class="form-group">
													<label for="photo3" class="control-label">Photo
														3</label>
													<input class="form-control" type="file" value="" name="photo3">
												</div>
											</div>
											<div class="col-md-4">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
											<div class="col-md-8">
												<div class="form-group">
													<label for="photo4" class="control-label">Photo
														4</label>
													<input class="form-control" type="file" value="" name="photo4">
												</div>
											</div>
											<div class="col-md-4">
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-12">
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
											<input type="submit" name="registration" class="btn btn-success"
												value="Submit">
										</div>
									</div>
								</div>
								<!------------------------ End tab ---------------->
							</div>
						</div>
					</div>
				</div>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>

</div>
