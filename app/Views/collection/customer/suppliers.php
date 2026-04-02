 <div class="right_col" role="main">
 	<div class="clearfix"></div>
 	<!--  header  -->
 	<script>
 		var states = '<?php echo base_url("CustomerController/getstates"); ?>/';
 		var cemailcheck = '<?php echo base_url("CustomerController/cemailcheck"); ?>/';
 		var contactemailcheck = '<?php echo base_url("CustomerController/contactemailcheck"); ?>/';
 		var saveSupplierRegistration = '<?php echo base_url("CustomerController/saveSupplierRegistration"); ?>/';
 		var showSupplierList = '<?php echo base_url("CustomerController/showSupplierList");?>';
 	</script>
 	<br>
 	<div class="SupplierRegistrationMessages">
 		<p>Supplier Registration Successfully !! </p>
 	</div>
 	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
 		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
 			<div class="panel panel-default">
 				<div class="panel-heading">
 					<div class="row" style="color:#766aed;">
 						<div class="col-xs-3">
 							<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
 						</div>
 						<div class="col-xs-9 text-right">
 							<div class="huge"><?php if($categorycount){ echo $categorycount;}?></div>
 						</div>
 						<div style="clear:both"></div>
 						<h5 class="hugefontsize text-center">Categories</h5>
 					</div>
 				</div>
 			</div>
 		</div>
 		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
 			<div class="panel panel-default">
 				<div class="panel-heading">
 					<div class="row" style="color:#09b549;">
 						<div class="col-xs-3">
 							<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
 						</div>
 						<div class="col-xs-9 text-right">
 							<div class="huge"><?php if($suppliercount){ echo $suppliercount;}?></div>
 						</div>
 						<div style="clear:both"></div>
 						<h5 class="hugefontsize text-center">Suppliers</h5>
 					</div>
 				</div>
 			</div>
 		</div>
 		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
 			<div class="panel panel-default">
 				<div class="panel-heading">
 					<div class="row" style="color:#fb9d3b;">
 						<div class="col-xs-3">
 							<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
 						</div>
 						<div class="col-xs-9 text-right">
 							<div class="huge"><?php if($suppliercount){ echo $suppliercount;}?></div>
 						</div>
 						<div style="clear:both"></div>
 						<h5 class="hugefontsize text-center">Contract</h5>
 					</div>
 				</div>
 			</div>
 		</div>
 		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
 			<div class="panel panel-default">
 				<div class="panel-heading">
 					<div class="row" style="color:#11b8c1;">
 						<div class="col-xs-3">
 							<i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
 						</div>
 						<div class="col-xs-9 text-right">
 							<div class="huge"><?php if($suppliercount){ echo $suppliercount;}?></div>
 						</div>
 						<div style="clear:both"></div>
 						<h5 class="hugefontsize text-center">Notify to All</h5>
 					</div>
 				</div>
 			</div>
 		</div>
 	</div>
 	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
 		 
 		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
 			<!-- Supplier Regitstion start	 -->
 			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"
 				style=" background: #f8f8f8;border: 1px solid #9894942b;padding: 5px;">
 				<div class="x_content">
 					<p style="font-size: 14px;font-weight: 600; color: #00bcd4;"> Supplier </p>
 					<!------------------------ start tab ---------------->
 					<ul class="nav nav-tabs">
 						<li class="active"><a data-toggle="tab" href="#first">Supplier Create </a></li>
 						<li><a data-toggle="tab" href="#second">Supplier List</a></li>
 					</ul>
 					<div class="tab-content">
 						<!---------------- First row --------------->
 						<!--------------- General Information  ------------->
 						<div id="first" class="tab-pane fade in active">
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 								<div class="form-group">
 									<label for="Date" class="control-lebel">Date</label>
 									<input class="form-control input-sm" id="Date" type="text"
 										value="<?php echo date('Y/m/d');?>" placeholder="Date">
 								</div>
 								<div class="form-group">
 									<label for="compnayname">Company Name</label>
 									<input class="form-control input-sm" id="compnayname" type="text" placeholder="CMSN GROUP">
 									 
 								</div>
								 
 								<div class="form-group">
 									<label for="country">Country</label>
 									<select class="form-control" id="country" onchange="getstate(this.value)">
 											<?php 
												foreach ($country as $key => $value) {
													$selected = "";
													$MyCountry = 21;
													if($key == $MyCountry)
													{
														$selected = ' selected="selected" ';
													}
													$countryname=$value->name;
													echo $id=$value->location_id;
												
											?>
 										<option value="<?php echo $id;?>"  <?php echo $selected; ?> ><?php echo $countryname;?></option>
 										<?php 	}	?>
 									</select>
 								</div>
 								<div class="form-group">
 									<label for="address_1" class="control-lebel">Address 1  </label>
 									<textarea class="form-control" rows="1" id="address_1"></textarea>
 								</div>
 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 								<div class="form-group">
 									<label for="time" class="control-lebel">Time</label>
 									<input class="form-control  input-sm" id="time" type="text"
 										value="<?php echo date("h:i:sa");?>">
 								</div>
 								<div class="form-group">
 									<label for="c_email" class="control-lebel">Company Email  </label>
 									<input class="form-control  input-sm" id="c_email" onkeyup="emailvalidation()"
 										type="email" placeholder="haidar@cmsngroup.com">
 									<div id="email_response" style="color:red;"></div>
 								</div>
 								<div class="form-group">
 									<label for="stateshow">State</label>
 									<select class="form-control" id="stateshow">
									 <?php
									  foreach($town as $key=>$value){
										$selected = "";
										$MyCountry = 2;
										if($key == $MyCountry)
										{
											$selected = ' selected="selected" ';
										}
										$countryname=$value->name;
										echo $id=$value->location_id;
									 ?>
									 <option value="<?php echo $id;?>" <?php echo $selected; ?> ><?php echo $countryname;?></option>
									  <?php } ?>
									</select>
 								</div>
 								<div class="form-group">
 									<label for="address_2" class="control-lebel">Address 2</label>
 									<textarea class="form-control" rows="1" id="address_2"></textarea>
 								</div>

 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 								<div class="form-group">
 									<label for="c_p_number">Phone Number</label>
 									<input class="form-control input-sm" id="c_p_number" type="number"
 										placeholder="(880) 1728055183">
 								</div>
 								<div class="form-group">
 									<label for="industry">Industry</label>
 									<input class="form-control input-sm" id="industry" type="text"
 										placeholder="IT Software">
 								</div>
 								<h4>Main Contact Information</h4>
 								<div class="form-group">
 									<label for="contact_Name">Contact Name <span style="color:red;">*</span></label>
 									<input class="form-control input-sm" id="contact_Name"
 										onkeyup="Contactnamevalidation()" type="text" placeholder="Md.Haidar Ali">
 									<div id="contact_Name_response" style="color:red;"></div>
 								</div>
 								<div class="form-group">
 									<label for="contact_email">Email </label>
 									<input class="form-control input-sm" id="contact_email" type="email" placeholder="haidar@gmail.com">
 									 
 								</div>
 								<div class="form-group">
 									<label for="contact_number" class="control-lebel">Password</label>
 									<input class="form-control input-sm" id="password" type="text" placeholder="password">
 								 
 								</div>
 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 								<div class="form-group">
 									<label for="zip_code" class="control-lebel">Zip code</label>
 									<input class="form-control  input-sm" id="zip_code" type="text" placeholder="1206">
 								</div>
 								<div class="form-group">
 									<label for="serviceDescription" class="control-lebel">Products/Service
 										Description
 									</label>

 									<textarea class="form-control" rows="2" id="serviceDescription"></textarea>
 								</div>
 								<div class="form-group">
 									<label for="c_position" class="control-lebel">Company Position </label>
 									<input class="form-control  input-sm " id="c_position" type="text"
 										placeholder="Sales Manager">

 								</div>
 								<div class="form-group">
 									<label for="contact_number" class="control-lebel">Phone Number </label>
 									<input class="form-control  input-sm " id="contact_number" type="number"
 										placeholder="(880) 1521495194">
 									 
 								</div>
 							</div>
							 <div class="col-md-12">
 							<button type="button" class="btn btn-info"
 								onclick="supplier_registration();">Submit</button>
 						</div>
 						</div>
 						
 						<!--------------- Supplier Second  ------------->
 						<div id="second" class="tab-pane fade">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0px">
								<div class="panel panel-default">
									<div class="panel-heading">
										<p style="font-size: 14px;font-weight: 600; color: #00bcd4;">Supplier List </p>
									</div>
									<!-- /.panel-heading -->
									<div class="table-responsive">
										<table id="showsupplierlist" width="100%"
											class="table table-striped table-bordered table-hover">
											<thead>
												<tr>
													<th>Name</th>
													<th>compnay</th>
													<th>Email</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody></tbody>
										</table>
										<!-- /.table-responsive -->
									</div>
									<div id='Supplierpagination'></div>
									<!-- /.panel-body -->
								</div>
								<!-- /.panel -->
							</div>
 						</div>
 					</div>
 					<!------------------------ End tab ---------------->
 				</div>
 				<!-- <div class="clearfix"></div> -->
 				<!-- Supplier Regitstion end	 -->
 			</div>
 		</div>
 	</div>
 </div>
 <script>
 	// ********************************************************
 	// *     Supplier list with pagination                    *
 	// ******************************************************** 
 	$(document).ready(function () {
 		crPagSupplier(0);
 		$('#Supplierpagination').on('click', 'a', function (e) {
 			e.preventDefault();
 			var pageNum = $(this).attr('data-ci-pagination-page');
 			crPagSupplier(pageNum);
 		});

 		function crPagSupplier(pageNum) {
 			$.ajax({
 				url: '<?=base_url()?>CustomerController/SupplierData/' + pageNum,
 				type: 'get',
 				dataType: 'json',
 				success: function (responseData) {
 					$('#Supplierpagination').html(responseData.pagination);
 					supllierData(responseData.supplierData);
 				}
 			});
 		}

 		function supllierData(data) {
 			$('#showsupplierlist tbody').empty();
 			for (supplier in data) {
 				 console.log(data);
 				var sRow = "<tr>";
 				 
 				sRow += "<td>" + data[supplier].contact_Name + "</td>";
 				sRow += "<td>" + data[supplier].compnayname + "</td>";
				sRow += "<td>" + data[supplier].contact_email + "</td>";
				sRow += `<td><div class="col-md-6">
							<a href="<?php echo base_url('CustomerController/suppliersedit/')?>${data[supplier].id}" class="btn btn-primary"
								style="padding:0 5px; font-size:12px; float:left;">
								<i class="fa fa-pencil-square-o" aria-hidden="true"></i>
							</a>
						</div>
						<div class="col-md-6">
							<a href="javascript:void();" onclick="supplierdelete('${data[supplier].id}');" class="btn btn-danger"
								style="padding:0 5px; font-size:12px; float:left;">
								<i class="fa fa-trash-o" aria-hidden="true"></i>
							</a>
						</div>
					</td>`;
 				sRow += "</tr>";
 				$('#showsupplierlist tbody').append(sRow);
 			}
 		}
	 });
	 

// ********************************************************
// *        supplier delete             Developer haidar  *
// ********************************************************
function supplierdelete(id)
	{ 
		var b = window.confirm('Are you sure, you want to Delete This ?');
		if(b==true){
			$.ajax({
				type: "GET",
				url: '<?php echo base_url()?>CustomerController/deleteSupplier/',
				data: "deleteId="+id,
				success: function() 
				{
					alert("Successfully Delete");
					window.location.reload(true);
					},
					error: function() {
					alert("There was an error. Try again please!");
				}
			});
		}
		else{
		return;
		}
	}

 	// ********************************************************
 	// *    supplier  Product list with pagination            *
 	// ******************************************************** 
 	$(document).ready(function () {
 		createSupplierProductPagination(0);
 		$('#SupplierProductpagination').on('click', 'a', function (e) {
 			e.preventDefault();
 			var pageNum = $(this).attr('data-ci-pagination-page');
 			createSupplierProductPagination(pageNum);
 		});

 		function createSupplierProductPagination(pageNum) {
 			$.ajax({
 				url: '<?=base_url()?>CustomerController/supplierproductshow/' + pageNum,
 				type: 'get',
 				dataType: 'json',
 				success: function (responseData) {
 					$('#SupplierProductpagination').html(responseData.pagination);
 					supllierProductData(responseData.supProductData);
 				}
 			});
 		}

 		function supllierProductData(data) {
 			$('#SupplierProductlist tbody').empty();
 			for (supplierProduct in data) {
 				//console.log(data);
 				var sRow = "<tr>";
 				sRow += "<td>" + data[supplierProduct].contact_Name + "</td>";
 				sRow += `"<td>
						<img src="<?php echo base_url("uploads/images/supplier_products/main_img/");?>${data[supplierProduct].main_image}"style="height:30px" />
					</td>"`;
 				sRow += "<td>" + data[supplierProduct].product_name + "</td>";
 				sRow += "<td>" + data[supplierProduct].pro_code + "</td>";
 				sRow += "<td>" + data[supplierProduct].purchase_price + "</td>";
 				sRow += "<td>" + data[supplierProduct].qty + "</td>";
 				if (data[supplierProduct].status == 1) {
 					sRow += `<td>
						<div style="float:left;width: 50%">
							<a class="btn btn-success" onclick="unpublished('${data[supplierProduct].product_id}')"} style="padding:0 5px; font-size:12px; ">
								<i class="fa fa-thumbs-up" aria-hidden="true"></i>
							</a>
						</div>`;
 				} else {
 					sRow += `<td>
						<div style="float:left;width: 50%">
							<a class="btn btn-danger" onclick="published('${data[supplierProduct].product_id}')"} style="padding:0 5px; font-size:12px; ">
								<i class="fa fa-thumbs-down" aria-hidden="true"></i>
							</a>
						</div>`;
 				}
 				sRow += `<div style="float: left;width: 50%;padding: 0px 5px;">
						<a href="<?php echo base_url('CustomerController/supplierproductedit/')?>${data[supplierProduct].product_id}" class="btn btn-primary"
							style="padding:0 5px; font-size:12px; float:left;">
							<i class="fa fa-pencil-square-o" aria-hidden="true"></i>
						</a>
					</div>
					
					</td>`;
 				sRow += "</tr>";
 				$('#SupplierProductlist tbody').append(sRow);
 			}
 		}
 	});

 	function published(id) {
 		// alert(id);
 		//alert("publish");
 		$.ajax({
 			url: "<?php echo base_url('CustomerController/productpublish/')?>" + id,
 			success: function (msg) {
 				window.location.reload(true);
 			}
 		})
 	}

 	function unpublished(id) {
 		// alert("unpublish");
 		$.ajax({
 			url: "<?php echo base_url('CustomerController/productunpublish/')?>" + id,
 			success: function (msg) {
 				window.location.reload(true);
 			}
 		})
 	}
 	// **************************************************************
 	// *       getCategory         Developed By: Md.Haidar Ali      * 
 	// **************************************************************
 	function getSubCat(cid) {
 		$.ajax({
 			type: "POST",
 			url: "<?php echo base_url('CustomerController/GetSubCat'); ?>/" + cid,
 			contentType: "application/json; charset=utf-8",
 			dataType: "json",
 			success: function (data) {

 				var html = '';
 				// var html ='<option value=" ">All Sub Category</option>';
 				for (var i = 0; i < data.length; i++) {
 					html += '<option value="' + data[i].sub_cat_title + '">' + data[i].sub_cat_name +
 						'</option>';
 				}
 				$('#subcatshow').html(html);
 				$('#lastcatshow').val('');

 			}
 		});
 	}
 	// **************************************************************
 	// *       checkProductCode    Developed By: Md.Haidar Ali      * 
 	// **************************************************************
 	function checkProductCode() {
 		var productcode = $('#productcode').val();
 		console.log(productcode);
 		if (productcode != '') {
 			$.ajax({
 				url: "<?php echo base_url('CustomerController/checkProductCode_supplier');?>",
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
 	// **************************************************************
 	// *       getlastCat    Developed By: Md.Haidar Ali            * 
 	// **************************************************************
 	function getlastCat(sid) {
 		$.ajax({
 			type: "POST",
 			url: "<?php echo base_url('CustomerController/GetLastCat'); ?>/" + sid,
 			contentType: "application/json; charset=utf-8",
 			dataType: "json",
 			success: function (data) {
 				var html = '';
 				// var html ='<option value=" ">All Sub Child Category</option>';
 				for (var i = 0; i < data.length; i++) {

 					html += '<option value="' + data[i].last_cat_title + '">' + data[i].lastcat_name +
 						'</option>';
 				}
 				$('#lastcatshow').html(html);
 			}
 		});
 	}

 </script>
 <style>
 	.addvalue {
 		position: absolute;
 		background: green;
 		height: 20px;
 		width: 20px;
 		padding: 5px;
 		border-radius: 20px;
 		color: white;
 		left: -12px;
 		line-height: 12px;
 		font-size: 11px;
 		cursor: pointer;
 	}

 	table>tbody>tr>td,
 	.table>tbody>tr>th,
 	.table>tfoot>tr>td,
 	.table>tfoot>tr>th,
 	.table>thead>tr>td,
 	.table>thead>tr>th {
 		padding: 10px 10px !important;

 	}

 	.dataTables_filter {
 		width: none !important;
 	}

 	table.dataTable.dtr-inline.collapsed>tbody>tr>td:first-child:before,
 	table.dataTable.dtr-inline.collapsed>tbody>tr>th:first-child:before {
 		left: -12px !important;

 	}

 </style>
