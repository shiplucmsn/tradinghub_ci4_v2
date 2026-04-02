<br>
<div class="row">
	<div class="container">
		<div class="col-md-12">
			<a href="<?php
$db = \Config\Database::connect(); echo base_url('Supplier/productlist')?>" class="btn btn-success"> <span
					class="glyphicon glyphicon-step-backward"></span> Back</a>
		</div>
	</div>
</div>
<div class="row">
	<div class="container">
		<div class="col-md-12">
			<?php 
		// 	echo "<pre>";
        //   print_r($supplierSelectdata);
        ?>
			<form action="<?php echo base_url('Supplier/updatesupplierproduct/'.$supplierSelectdata->product_id);?>" method="post"
				enctype="multipart/form-data">
				<div class="col-md-12 col-sm-12 col-xs-12"
					style="background: #f8f8f8;border: 1px solid #9894942b; padding:5px">
					<div class="supplier">
						<div class="col-md-5">
							<p style="font-size: 14px;font-weight: 600; color: #00bcd4;">Edit Supplier Products</p>
						</div>
					 
					</div>
					<div class="x_content">
						<!------------------------ start tab ---------------->
						<ul class="nav nav-tabs">
							<li class="active"><a data-toggle="tab" href="#Information">Information</a></li>
							<li><a data-toggle="tab" href="#Price_Quantity">Price &amp; Quantity</a></li>
							<li><a data-toggle="tab" href="#Color_Size">Color &amp; Size</a></li>
							<li><a data-toggle="tab" href="#Images">Images</a></li>
						</ul>
						<div class="tab-content">
							<!---------------- First row --------------->
							<!--------------- General Information  ------------->
							<div id="Information" class="tab-pane fade in active">
								<h2>General Information </h2>
								<input class="form-control input-sm" name="supplier_id"  value="<?php echo $supplierSelectdata->supplier;?>" type="hidden">
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
									<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="pro_name">Product Name<span style="color:red;">*</span> </label>
											<input class="form-control input-sm" name="pro_name" id="pro_name"
												value="<?php echo $supplierSelectdata->product_name;?>" type="text"
												placeholder="Product Name" required>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="pro_s_name">Product Short Name</label>
											<input class="form-control input-sm" name="pro_s_name" id="pro_s_name"
												value="<?php echo $supplierSelectdata->product_short_name;?>" type="text"
												placeholder="Product Short  Name">
										</div>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="form-group">
											<label for="ProductCode">Product Code  </label>
											<input class="form-control input-sm" name="pro_code" 
												value="<?php echo $supplierSelectdata->pro_code;?>" id="productcode"
												onkeyup="checkProductCode();" type="text" placeholder="Product Code">
											<div id="productcode_response" style="color:red;"></div>
										</div>
									</div>
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="form-group">
											<label for="ProductCode">Bar Code </label>
											<input class="form-control input-sm" name="bar_code" value="<?php echo $supplierSelectdata->bar_code;?>" id="bar_code" type="text" placeholder="Bar Code">
										 
										</div>
									</div>
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="form-group">
											<label for="prostatus">Status<span style="color:red;">*</span></label>
											<select name="prostatus" class="form-control col-md-7 col-xs-12">
											<option value="1"  <?php if ($supplierSelectdata->status == 1) { echo "selected='selected'";} else { echo '';}?>  >Enable</option>
											<option  value="0"  <?php if ($supplierSelectdata->status == 0) { echo "selected='selected'";} else { echo '';}?>>Disable</option>
										</select>
										</div>
									</div>
								</div>
								<?php
								 foreach ($allcategory->getResult() as $row) {
													 
									$caegory_title = $row->caegory_title;
									$cid = $row->cid;
									$cat_name = $row->cat_name;
								 }
								?>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0;">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="form-group">
											<label for="Category" class="control-lebel">Category<span
													style="color:red;">*</span> </label>
											<select class="form-control" name="cat_id" id="Category"
												onchange="getSubCat(this.value);">
												<?php
                                                    foreach ($allcategory->getResult() as $row) {
													 
													$caegory_title = $row->caegory_title;
                                                    $cid = $row->cid;
                                                    $cat_name = $row->cat_name;
												?>
												<option value="<?php echo $caegory_title; ?>"
													<?php if($caegory_title ==$supplierSelectdata->cat_id ) echo 'selected="selected"' ?>>
													<?php echo $cat_name; ?> </option>
												<?php } ?>
											</select>
										</div>
									</div> 
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="form-group">
											<label for="SubCategory">Sub Category</label>
											<?php
												$scat=$supplierSelectdata->scat_id;
												if($scat){
													$query= $db->query("SELECT * from  sub_category where sub_cat_title='$scat'");
													$result = $query->getFirstRow();												 
													$sub_cat_name=$result->sub_cat_name;
													$sub_cat_title=$result->sub_cat_title;
												}else{
													$result = array();
												}
											?>
											<select class="form-control" name="scat_id" onchange="getlastCat(this.value);" id="subcatshow">
											<?php if($result){?>
												<option value="<?php if ($sub_cat_title){echo $sub_cat_title;}?>" > <?php if($sub_cat_name){ echo $sub_cat_name;} ?> </option>
											<?php } ?>
											</select>
										</div>
									</div>
									<?php
										$lcat_id=$supplierSelectdata->lcat_id;
										if($lcat_id){
											$query= $db->query("SELECT * from  last_category where last_cat_title='$lcat_id' ");
											$result = $query->getFirstRow();
											$lastcat_name=$result->lastcat_name;
											$last_cat_title=$result->last_cat_title;
										}else{
											$result = array();
										}
										
									?>
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="form-group">
											<label for="Last Category">Last Category</label>
											
											<select class="form-control" name="lcat_id" id="lastcatshow">
											<?php if($result){ ?>
												<option value="<?php  if($lastcat_name) {echo $last_cat_title;} ?>" > <?php  if($lastcat_name) { echo $lastcat_name; }?> </option>
											<?php } ?>
											</select>
										</div>
									</div>
								</div>
							</div>
							<!--------------- Price & Quantity ------------->
							<div id="Price_Quantity" class="tab-pane fade">
								<h2>Price &amp; Quantity</h2>

								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<label for="Initial_Quantity" class="control-lebel">Initial Quantity<span
													style="color:red;">*</span> </label>
											<input class="form-control input-sm" name="quantity" id="Initial_Quantity"
												value="<?php echo $supplierSelectdata->qty;?>" type="text">
										</div>
									</div>
									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<label for="Purchase_Price" class="control-lebel">Purchase Price<span
													style="color:red;">*</span> </label>
											<input class="form-control input-sm" step="any" name="purchase_price" required
												value="<?php echo $supplierSelectdata->purchase_price;?>"
												id="Purchase_Price" type="number">
										</div>
									</div>
									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<label for="Sale_Price" class="control-lebel">Sale Price<span
													style="color:red;">*</span> </label>
											<input class="form-control input-sm" name="salesprice" step="any" required
												value="<?php echo $supplierSelectdata->price;?>" id="Sale_Price"
												type="number">
										</div>
									</div>
									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<label for="wholeprice" class="control-lebel">Whole Price </label>
											<input class="form-control input-sm" name="wholeprice" 
												value="<?php echo $supplierSelectdata->wholeSellPrice;?>" step="any" id="wholeprice"
												type="number">
										</div>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">

									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<div class="col-md-12">
												<label class="control-label">Measurment Type</label>
											</div>
											<div class="col-md-7" style="padding:0"><input type="number"
													name="measurement_amount"
													value="<?php echo $supplierSelectdata->measurement_amount;?>"
													id="measurement_amount" class="form-control"></div>
											<div class="col-md-5" style="padding:0">
												<select name="measurement_type" class="form-control">
													<?php if($measurementdata->getResultArray()) { ?>
													<?php foreach($measurementdata->getResultArray() as $value): ?>
													<option value="<?php  echo $value['id'];?>"
														<?php if($value['id'] == $supplierSelectdata->measurement_type) echo 'selected ="selected"';?>>
														<?php echo $value['measurement_name'];?></option>
													<?php endforeach; ?>
													<?php }?>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<div class="col-md-12">
												<label class="control-label">Discount</label>
											</div>
											<div class="col-md-9" style="padding:0"><input type="number"
													value="<?php echo $supplierSelectdata->discount;?>" name="discount"
													id="discount" class="form-control" value=""></div>
											<div class="col-md-3" style="padding:0">
												<select name="dis_type" class="form-control">Type
													<?php if($discount_type) { ?>
													<?php foreach($discount_type as $value): ?>
													<option value="<?php  echo $value['id'];?>"
														<?php if($value['id'] == $supplierSelectdata->dis_type)echo 'selected="selectd"'; ?>>
														<?php echo $value['name'];?></option>
													<?php endforeach; ?>
													<?php }?>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
										<div class="form-group">
											<label for="Expired" class="control-lebel">Expired</label>
											<input class="form-control date-picker input-sm" name="expired"
												value="<?php echo $supplierSelectdata->expired;?>" id="Expired"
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
													<label class="radio-inline"><input type="radio" name="purchasegst" checked value="0" <?php if($supplierSelectdata->purchasegst==0) {echo "checked";} ?> >With <?php echo $vatfieldname; ?></label>
													<label class="radio-inline"><input type="radio" name="purchasegst" value="1" <?php if($supplierSelectdata->purchasegst==1) {echo "checked";} ?> >Free <?php echo $vatfieldname; ?></label>
												</div>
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
											<select class="form-control" name="pro_color[]" multiple="multiple" id="color">
												<?php 
													$colorid = $supplierSelectdata->color;  // here get color id 
													$explodevalue = explode(',',$colorid);   // , alada kora hoiche 

                                                	foreach ($color as $k=>$val) {  // $color database theke ane index neya hoiche 
													$selected = '';
													foreach($explodevalue as $key=>$view){
														if($view == $val->color_id){
															$selected .= "selected";
														}
													}
													?>
												  <option  <?php echo ($selected)? 'selected': '' ?> value="<?php  echo $val->color_id; ?>"> <?php echo $val->color; ?></option>
												<?php	} ?>
											</select>
										</div>
									</div>
								 
									<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label for="Status">Size<span style="color:red;">*</span></label>
											<select class="form-control" name="pro_size[]" multiple="multiple" id="color">
												<?php
													$pro_sizeid = $supplierSelectdata->size;  // here get color id 
													$explodevalue = explode(',',$pro_sizeid);   // , alada kora hoiche 
													foreach ($size as $k=>$val) {  // $color database theke ane index neya hoiche 
													$selected = '';
													foreach($explodevalue as $key=>$view){
														if($view == $val->size_id){
															$selected .= "selected";
														}
													}
	
													?>
												<option <?php echo ($selected)? 'selected': '' ?> value="<?php  echo $val->size_id; ?>">
													<?php echo $val->size; ?></option>
												<?php	} ?>
											</select>
										</div>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
									<div class="form-group">
										<label for="Category" class="control-lebel">Details </label>
										<textarea class="form-control " rows="3"
											name="full_description"><?php echo $supplierSelectdata->details;?></textarea>
									</div>

								</div>
							</div>
							<!------------------- Images------------->
							<div id="Images" class="tab-pane fade">
								<h2>Images</h2>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
									<div class="col-md-8">
										<div class="form-group">
											<label for="middle-name">Main Image<span style="color:red">*</span></label>
											<input class="form-control" type="file"  name="main_images">
										</div>
									</div>
									<?php if(!empty($supplierSelectdata->main_image)){?>
									<div class="col-md-4">
										<img src="<?php echo base_url('uploads/images/product/main_img/'.$supplierSelectdata->main_image);?>"
											alt="main_image" style="height:60px">
									</div>
									<?php }?>

								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
									<div class="col-md-8">
										<div class="form-group">
											<label for="middle-name" class="control-label">Photo 1</label>
											<input class="form-control" type="file" name="photo1">
										</div>
									</div>
									<div class="col-md-4">
										<?php if(!empty($supplierSelectdata->photo1)){?>
										<img src="<?php echo base_url('uploads/images/supplier_products/'.$supplierSelectdata->photo1);?>"
											alt="" style="height:60px">
										<?php }?>
									</div>

								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">

									<div class="col-md-8">
										<div class="form-group">
											<label for="photo2" class="control-label">Photo 2</label>
											<input class="form-control" type="file"   name="photo2">
										</div>
									</div>
									<div class="col-md-4">
										<?php if(!empty($supplierSelectdata->photo2)){?>
										<img src="<?php echo base_url('uploads/images/supplier_products/'.$supplierSelectdata->photo2);?>"
											alt="" style="height:60px">
										<?php }?>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">

									<div class="col-md-8">
										<div class="form-group">
											<label for="photo3" class="control-label">Photo 3</label>
											<input class="form-control" type="file"   name="photo3">
										</div>
									</div>
									<div class="col-md-4">
										<?php if(!empty($supplierSelectdata->photo3)){?>
										<img src="<?php echo base_url('uploads/images/supplier_products/'.$supplierSelectdata->photo3);?>"
											alt="" style="height:60px">
										<?php }?>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-4">
									<div class="col-md-8">
										<div class="form-group">
											<label for="photo4" class="control-label">Photo 4</label>
											<input class="form-control" type="file" name="photo4">
										</div>
									</div>
									<div class="col-md-4">
										<?php if(!empty($supplierSelectdata->photo4)){?>
										<img src="<?php echo base_url('uploads/images/supplier_products/'.$supplierSelectdata->photo4);?>"
											alt="" style="height:60px">
										<?php }?>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-12">
							<input type="hidden" name="mainImg" value="<?php echo $supplierSelectdata->main_image; ?>" />
							<input type="hidden" name="thumbImg" value="<?php echo $supplierSelectdata->thumb; ?>" />
							<input type="hidden" name="photo1" value="<?php echo $supplierSelectdata->photo1; ?>" />
							<input type="hidden" name="photo2" value="<?php echo $supplierSelectdata->photo2; ?>" />
							<input type="hidden" name="photo3" value="<?php echo $supplierSelectdata->photo3; ?>" />
							<input type="hidden" name="photo4" value="<?php echo $supplierSelectdata->photo4; ?>" />
							<button type="submit" class="btn btn-info">Submit</button>
						</div>
						<!------------------------ End tab ---------------->
					</div>
				</div>
			</form>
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
			url: "<?php echo base_url('CustomerController/GetSubCat'); ?>/" + cid,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				var html = '';
				 
				for (var i = 0; i < data.length; i++) {
					
					html += '<option value="' + data[i].sub_cat_title + '" >' + data[i].sub_cat_name +
						'</option>';
				}
				$('#subcatshow').html(html);
				$('#lastcatshow').val('');
			}
		});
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
				 
				for (var i = 0; i < data.length; i++) {
					
					html += '<option value="' + data[i].last_cat_title + '" >' + data[i].lastcat_name +
						'</option>';
				}
				$('#lastcatshow').html(html);
			}
		});
	}

</script>
