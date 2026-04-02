<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{ 
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>Supplier/deleteData/'+tablename+'/'+colid,
			   data: "deleteId="+pid,
			   success: function() {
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
</script>
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">
					<div class="x_title">
						<div class="col-md-2">
						<label for=""></label>
							<div style="font-size: 14px;font-weight: 600;">Total product</div>
							<div>(<?php echo count($this->Supplier_model->getProductListCount()); ?>)</div>
						</div>
						<div class="col-md-3">
						    <label for=""></label>
							<form action="<?php echo base_url('Supplier/productlist'); ?>" method="get" accept-charset="utf-8">
								<div class="col-md-8" style="padding:0">
									<input type="text" name="keywords" class="form-control"	placeholder=" Product Name" />
								</div>
								<div class="col-md-4" style="padding:0">
									<input type="submit" value="Search" class="btn btn-success" />
								</div>
							 </form>
						</div>
						<?php 
							 $category=$this->input->get('category');
							 $SubCatid=$this->input->get('SubCatid');
							?>
						<form action="<?php echo base_url('Supplier/productlist'); ?>" method="get" accept-charset="utf-8">
							<div class="col-md-5">
                                <div class="col-md-6" >
                                    <label for="subcatshow">Category</label>
                                    <select name="category" class="form-control" onchange="Getcatdata(this.value);">
                                        <option value="">All Category</option>
                                        <?php
                                        foreach($allcategory->getResult() as $row){
                                        $caegory_title=$row->caegory_title;
                                        $cat_name=$row->cat_name;
                                        if($category == $caegory_title){
                                        ?>
                                        <option selected value="<?php echo $caegory_title; ?>"><?php echo $cat_name; ?>
                                        </option>
                                        <?php }else?>
                                        <option value="<?php echo $caegory_title; ?>"><?php echo $cat_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="subcatshow">Sub Category</label>
                                    <select class="form-control" id="subcatshow" name="SubCatid" style="background: #e8f5e9; padding: 5px 0px;"> 
                                        <?php if($SubCatid){ ?>
                                        <option value="<?php echo $SubCatid; ?>"> <?php echo $SubCatid; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
							</div>
							<div class="col-md-2"> 
								<input type="submit" class="btn btn-success" value="Search" style="margin-top:23px;" />
							</div>
						</form>
					 
							<div> <a href="<?php echo base_url('/Supplier/products');?>"
									class="btn btn-success ">  <span class="glyphicon glyphicon-plus" style="color:white"></span> New Product</a> </div>
						<div class="clearfix"></div>

					</div>
					<div class="x_content">
						<div style="width:100%">
							<?php echo session()->getFlashdata('successMsg');?>
						</div>
						<div class="container">
							<table class="table table-striped" width="100%">
								<thead>
									<tr>
										<th>SI</th>
										<th>Images</th>
										<th>Product Name</th>
										<th>Category</th>
										<th>Sub Category</th>
										<th>Sub Child Category</th>
										<th>Quantity</th>
										<th>Price</th>
										<th  >Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
                                        $i=1;
										foreach($product_list as $key=> $productData):
										// echo "<pre>";
										// print_r($productData);
                                        $product_id=$productData->product_id;
                                        $productTitle=$productData->product_name;
                                        $supplier=$productData->supplier;
                                        $cat_id=$productData->cat_id;
                                        $scat_id=$productData->scat_id;
                                        $lcat_id=$productData->lcat_id;
										$pro_qty=$productData->qty;	
										$purchase_price=$productData->purchase_price;	

										$supplierq=$this->Index_model->getAllItemTable('supplier','id',$supplier,'','','id','desc');
										 
										   if( !empty($supplierq->getResult()))
										   {
											foreach($supplierq->getResult() as $s_row);
											$supName=$s_row->contact_Name;
											}
											else{
												$supName='';
											}
                                            
                                      	$catquery=$this->Index_model->getAllItemTable('category','caegory_title',$cat_id,'','','cid','desc');
                                        if($catquery->getNumRows() > 0){
                                            foreach($catquery->getResult() as $cat_row);
                                            $cateName=$cat_row->cat_name;
                                        }
                                        else{
                                            $cateName='NULL';
											}
											
										$subcatquery=$this->Index_model->getAllItemTable('sub_category','sub_cat_title',$scat_id,'','','scid','desc');
										if($subcatquery->getNumRows() > 0){
											foreach($subcatquery->getResult() as $cat_row);
											$subCateName=$cat_row->sub_cat_name;
										}
										else{
											$subCateName='NULL';
											}
										
										$lastcatquery=$this->Index_model->getAllItemTable('last_category','last_cat_title',$lcat_id,'','','id','desc');
										if($lastcatquery->getNumRows() > 0){
											foreach($lastcatquery->getResult() as $last_cat_row);
											$lastcat_name=$last_cat_row->lastcat_name;
										}
										else{
											$lastcat_name='NULL';
											}
                                        
                                        ?>
									<tr>
										<td>
											<?php 
											$url = $this->uri->segment(3);
											if($url){
												echo ($url+$i);
											}else{
												echo $i;
											}
											?>
										</td>
										<td>
                                            <img src="<?php echo base_url('uploads/images/product/main_img/'.$productData->main_image); ?>" style="height:30px">
										</td>
                                        <td>
											<?php echo substr(stripslashes($productTitle), 0, 30); ?>
										</td>
										<td>
											<?php echo $cateName; ?>
										</td>
										<td>
											<?php echo $subCateName; ?>
										</td>
										<td>
											<?php  if(!empty($lastcat_name)){echo $lastcat_name; } ?>
										</td>
										<td>
											<?php echo $pro_qty; ?>
										</td>
                                        <td>
											<?php echo $purchase_price; ?>
										</td>
										<td>
											<a href="<?php echo base_url('Supplier/productedit/'.$product_id);?>"
												style="background: #4caf50; color: white;"
												class="btn btn-default btn-sm">
												<span class="glyphicon glyphicon-edit"></span>
											</a>
											<a href="javascript:void();" style="background: #f93f3f; color: white;"
												onclick="openPage1('<?php echo $product_id;?>','product','product_id');"
												class="btn btn-default btn-sm">
												<span class="glyphicon glyphicon-remove-circle"></span>
											</a>
										</td>
									</tr>
									<?php
									$i++;
                                        endforeach;
                                        ?>
								</tbody>
							</table>
							<div class="row">
								<div class="controls">
									<div id="paginationData" class="tsc_pagination">
										<ul>
											<?php echo $links  ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
	<script type="text/javascript">
// ********************************************************
	// *                     Getcatdata                        *
	// ********************************************************
	function Getcatdata(cid) {
		 
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/GetSubCat'); ?>/"+cid,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
				// console.log(data);
			var html = '<option value="">All</option>'; 
			for(var i=0; i<data.length; i++){
				html +='<option value="'+data[i].sub_cat_title+'">'+data[i].sub_cat_name+'</option>';
			}
			$('#subcatshow').html(html);
			}
		});
	}
	 

</script>
