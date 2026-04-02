 		<!-- add supplier products	 -->
 		<form action="<?php
$db = \Config\Database::connect(); echo base_url('Supplier/product_supplier_create')?>" method="post"
 			enctype="multipart/form-data">
 			<div class="col-md-12 col-sm-12 col-xs-12" style="background: #f8f8f8;border: 1px solid #9894942b; padding:5px">
 				<div class="supplier">
 					<div class="col-md-6">
 						<p style="font-size: 14px;font-weight: 600; color: #00bcd4;">Add Supplier Products</p>
 					</div>
                     <div class="col-md-6 ">
                         <a href="<?php echo base_url('Supplier/productlist');?>" class="btn btn-success pull-right">  <span  style="color:white"><i class="fa fa-list"></i></span> Product list</a> 
 					</div>
 				 
 				</div>
 				<div class="x_content">
 					<?php 
							$msg  =   session()->get('successMsg');
							if ($msg) { echo $msg;
								$this->session->unset_userdata('successMsg');
							}
						?>
 					<!------------------------ start tab ---------------->
 					<ul class="nav nav-tabs">
 						<li class="active"><a data-toggle="tab" href="#Information">Information</a></li>
 						<li><a data-toggle="tab" href="#Price_Quantity">Price & Quantity</a></li>
 						<li><a data-toggle="tab" href="#Color_Size">Color & Size</a></li>
 						<li><a data-toggle="tab" href="#Images">Images</a></li>
 					</ul>
 					<div class="tab-content">
                      <input class="form-control input-sm" name="supplierid" type="hidden"  value="<?php echo $supplierid; ?>" >
 						<!---------------- First row --------------->
 						<!--------------- General Information  ------------->
 						<div id="Information" class="tab-pane fade in active">
 							<h2>General Information </h2>
 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
 								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 									<div class="form-group">
 										<label for="pro_name">Product Name<span style="color:red;">*</span> </label>
 										<input class="form-control input-sm" name="pro_name" id="pro_name" type="text"
 											placeholder="Product Name" required>
                                             
 									</div>
 								</div>
 								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 									<div class="form-group">
 										<label for="pro_s_name">Product Short Name</label>
 										<input class="form-control input-sm" name="pro_s_name" id="pro_s_name" type="text"
 											placeholder="Product Short  Name">
 									</div>
 								</div>
 							</div>
 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
 								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
 									<div class="form-group">
 										<label for="ProductCode">Product Code</label>
 										<input class="form-control input-sm" name="pro_code" id="productcode"
 											onkeyup="checkProductCode();" type="text" placeholder="Product Code">
 										<div id="productcode_response" style="color:red;"></div>
 									</div>
 								</div>
								 <?php 
									function generateCode($limit){
									$code = '';
									for($i = 0; $i < $limit; $i++) { $code .= mt_rand(0, 9); }
									return $code;
									}
									
								?>
 								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
 									<div class="form-group">
 										<label for="ProductCode">Bar Code</label> 									 
										<input type="number" name="bar_code" id="barcode" class="form-control input-sm"
										value="<?php echo generateCode(12);  ?>">
 									</div>
 								</div>
 								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
 									<div class="form-group">
 										<label for="Status">Status<span style="color:red;">*</span></label>
 										<select class="form-control" name="prostatus" id="Status">
 											<option value="1">Enable</option>
 											<option value="0">Disable</option>
 										</select>
 									</div>
 								</div>
 							</div>

 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
 								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
 									<div class="form-group">
 										<label for="Category" class="control-lebel">Category<span style="color:red;">*</span>
 										</label>
 										<select class="form-control" name="cat_id" id="Category"
 											onchange="getSubCat(this.value);">
 											<option value="">All Category</option>
 											<?php
													foreach ($allcategory->getResult() as $row) {
													$caegory_title = $row->caegory_title;
													$cid = $row->cid;
													$cat_name = $row->cat_name;
												?>
 											<option value="<?php echo $caegory_title; ?>"> <?php echo $cat_name; ?> </option>

 											<?php } ?>
 										</select>
 									</div>
 								</div>

 								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
 									<div class="form-group">
 										<label for="SubCategory">Sub Category</label>
 										<select class="form-control" name="scat_id" onchange="getlastCat(this.value);"
 											id="subcatshow"></select>
 									</div>
 								</div>
 								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
 									<div class="form-group">
 										<label for="Last Category">Last Category</label>
 										<select class="form-control" name="lcat_id" id="lastcatshow"></select>
 									</div>
 								</div>
 							</div>
 						</div>
 						<!--------------- Price & Quantity ------------->
 						<div id="Price_Quantity" class="tab-pane fade">
 							<h2>Price & Quantity</h2>

 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
 										<label for="Initial_Quantity" class="control-lebel">Initial Quantity<span
 												style="color:red;">*</span> </label>
 										<input class="form-control input-sm" name="quantity" id="Initial_Quantity" value="1"
 											type="text">
 									</div>
 								</div>
 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
 										<label for="Purchase_Price" class="control-lebel">Purchase Price<span
 												style="color:red;">*</span> </label>
 										<input class="form-control input-sm" step="any" name="purchase_price" required
 											id="Purchase_Price" type="number">
 									</div>
 								</div>

 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
 										<label for="Sale_Price" class="control-lebel">Sale Price<span
 												style="color:red;">*</span> </label>
 										<input class="form-control input-sm" step="any" name="salesprice" required
 											id="Sale_Price" type="number">
 									</div>
 								</div>
 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
 										<label for="wholeprice" class="control-lebel">Whole Price</label>
 										<input class="form-control input-sm" step="any" name="wholeprice"
 											placeholder="Whole Price" id="wholeprice" type="number">
 									</div>
 								</div>
 							</div>
 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
                                       <div class="col-md-12" style="padding:0"><label class="control-label">Measurment Type</label></div>
                                       <div class="col-md-8" style="padding:0"><input type="number" name="measurement_amount" id="measurement_amount"
 											class="form-control"></div>
                                       <div class="col-md-4" style="padding:0">
                                        <select name="measurement_type" class="form-control">
                                                <?php if($measurementdata->getResultArray()) { ?>
                                                <?php foreach($measurementdata->getResultArray() as $value): ?>
                                                <option value="<?php  echo $value['id'];?>">
                                                    <?php echo $value['measurement_name'];?></option>
                                                <?php endforeach; ?>
                                                <?php }?>
                                            </select>
                                       </div>
 									</div>
 								</div>
 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
                                     <div class="col-md-12" style="padding:0" ><label class="control-label">Discount</label></div>
                                     <div class="col-md-8"  style="padding:0" >	<input type="number" name="discount" id="discount" class="form-control"
 											  value=""></div>
                                     <div class="col-md-4"  style="padding:0" ><select name="dis_type" class="form-control">Type
 											<?php if($discount_type) { ?>
 											<?php foreach($discount_type as $value): ?>
 											<option value="<?php  echo $value['id'];?>"><?php echo $value['name'];?></option>
 											<?php endforeach; ?>
 											<?php }?>
 										</select></div>
 										
 									
 										
 									</div>
 								</div>
 								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">
 										<label for="Expired" class="control-lebel">Expired</label>
 										<input class="form-control date-picker input-sm" name="expired" id="Expired"
 											type="text" placeholder="Expired">
 									</div>
 								</div>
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
								 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
 									<div class="form-group">								 
										<label class="control-label col-md-3 col-sm-3 col-xs-12"><?php echo $vatfieldname; ?> Purchase  </label>
											<div class="col-md-6 col-sm-6 col-xs-12">
												<label class="radio-inline"><input type="radio" name="purchasegst" checked value="0">With <?php echo $vatfieldname; ?></label>
												<label class="radio-inline"><input type="radio" name="purchasegst" value="1">Free <?php echo $vatfieldname; ?></label>
											</div>
 									</div>
 								</div>
 							</div>
						
 						</div>
 						<!------------------- Color & Size------------->
 						<div id="Color_Size" class="tab-pane fade">
 							<h2>Color & Size</h2>
 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
 								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 									<div class="form-group">
 										<label for="Status">Color</label>
 										<select class="form-control" name="pro_color[]" multiple="multiple" id="color">
 											<?php 
													foreach ($color as $val) {
												?>
 											<option value="<?php  echo $val->color_id; ?>" selected="selected">
 												<?php echo $val->color; ?></option>
 											<?php	} ?>
 										</select>
 									</div>
 								</div>
 								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
 									<div class="form-group">
 										<label for="Status">Size</label>
 										<select class="form-control" name="pro_size[]" multiple="multiple" id="color">
 											<?php 
													foreach ($size as $val) {
												?>
 											<option value="<?php  echo $val->size_id; ?>" selected="selected">
 												<?php echo $val->size; ?></option>
 											<?php	} ?>
 										</select>
 									</div>
 								</div>
 							</div>
 							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
 								<div class="form-group">
 									<label for="full_description" class="control-lebel">Details </label>
 									<textarea class="form-control " rows="3" name="full_description"></textarea>
 								</div>

 							</div>
 						</div>
 						<!------------------- Images------------->
 						<div id="Images" class="tab-pane fade">
 							<h2>Images</h2>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
 								<div class="form-group">
 									<label for="middle-name">Main Image<span style="color:red">*</span></label>
 									<input class="form-control" type="file" required name="main_images">
 								</div>
 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
 								<div class="form-group">
 									<label for="middle-name" class="control-label">Photo 1</label>
 									<input class="form-control" type="file" name="photo1">
 								</div>
 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
 								<div class="form-group">
 									<label for="photo2" class="control-label">Photo 2</label>
 									<input class="form-control" type="file" name="photo2">
 								</div>
 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
 								<div class="form-group">
 									<label for="photo3" class="control-label">Photo 3</label>
 									<input class="form-control" type="file" name="photo3">
 								</div>
 							</div>
 							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
 								<div class="form-group">
 									<label for="photo4" class="control-label">Photo 4</label>
 									<input class="form-control" type="file" name="photo4">
 								</div>
 							</div>
 						</div>
 					</div>
 					<div class="col-md-12">
 						<button type="submit" class="btn btn-info">Submit</button>
 					</div>
 					<!------------------------ End tab ---------------->
 				</div>
 			</div>
 		</form>

<script>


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
						html += '<option value="' + data[i].sub_cat_title + '">' + data[i].sub_cat_name + '</option>';
					}
					$('#subcatshow').html(html);
					$('#lastcatshow').val('');
					
				}
			});
		}
		// **************************************************************
		// *       checkProductCode    Developed By: Md.Haidar Ali      * 
		// **************************************************************
		function checkProductCode()
		{ 
			var productcode= $('#productcode').val();
			console.log(productcode);
			if(productcode != '')
			{
				$.ajax({
				url: "<?php echo base_url('CustomerController/checkProductCode_supplier');?>",
				type: 'post',
				data: {productcode:productcode},
				success: function(data){
					//  console.log(data);
						if(data >0){
							$("#productcode_response").html("<span class='not-exists'>* Product Code Already in use.</span>");
							$("#productcode_response").show();
						}else{
							$("#productcode_response").hide();
						}
					}
				});
			} 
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
					// var html ='<option value=" ">All Sub Child Category</option>';
					for (var i = 0; i < data.length; i++) {
						
						html += '<option value="' + data[i].last_cat_title + '">' + data[i].lastcat_name + '</option>';
					}
					$('#lastcatshow').html(html);
				}
			});
		}
</script>
