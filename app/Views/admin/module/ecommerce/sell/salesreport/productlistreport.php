<div>
	<div class="row">
		<div class="col-md-12" style="padding:0px;">
			<div class="col-md-1">
				<?php
$db = \Config\Database::connect(); 
				 
					$getCatid =$this->input->get('getCatid');
					$subCatid =$this->input->get('SubCatid');
					$keywords =$this->input->get('keywords');
					$db->from('category');
					$db->order_by("cat_name", "asc");
					$categoryData = $db->get(); 
				?>
				<a style="margin-top: 23px;"
					href="<?php echo base_url('posmanager/productlistreportprint?getCatid='.$getCatid.'&SubCatid='.$subCatid.'&keywords='.$keywords);?>"
					class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a>
			</div>
			<div class="col-md-4">
				<form action="<?php echo base_url('posmanager/productlistreport');?>" method="get"
					accept-charset="utf-8">
					<div class="col-md-10" style="padding:0px;margin-top: 26px;">
						<input type="text" name="keywords" class="form-control" placeholder="Search By: Product Name">
					</div>
					<div class="col-md-2" style="padding:0px;margin-top: 26px;">
						<input type="submit" value="Search" class="btn btn-success">
					</div>
				</form>
			</div>
			<div class="col-md-7">
				<form action="<?php echo base_url('posmanager/productlistreport');?>" method="get"
					accept-charset="utf-8">
					<div class="col-md-5">
						<div class="form-group">
							<label for="sel1">Category</label>
							<select class="form-control" onchange="Getcatdata(this.value);" id="cat_title_id"
								name="getCatid" style="background: #e8f5e9; padding: 5px 0px;">
								<option value="">All</option>
								<?php foreach($categoryData->getResult() as $value){
									$caegory_title_id= $value->caegory_title;
									$cat_name= $value->cat_name;
									if($getCatid == $caegory_title_id){
								?>
								<option selected value="<?php echo $caegory_title_id ?>"><?php echo  $cat_name;?>
								</option>
								<?php }else{ ?>
								<option value="<?php echo $caegory_title_id ?>"><?php echo  $cat_name;?></option>
								<?php } } ?>
							</select>
						</div>
					</div>
					<div class="col-md-5">
						<div class="form-group">
							<label for="subcatshow">Sub Category</label>
							<select class="form-control" id="subcatshow" name="SubCatid"
								style="background: #e8f5e9; padding: 5px 0px;">
								<?php if($subCatid){ ?>
								<option value="<?php echo $subCatid; ?>"> <?php echo $subCatid; ?></option>
								<?php } ?>
							</select>

						</div>
					</div>
					<div class="col-md-2">
						<input type="submit" class="btn btn-success" value="Search" style="margin-top:23px;" />
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<p style="font-size: 16px;font-weight: 600; color:#FF5722;"> Total
			Price:<?php echo number_format($sumTotalPrice->sum,2) ;?> </p>
	</div>
	<div class="row">
		<div class="col-md-12">
			<table class="table  table-striped">
				<thead>
					<tr>
						<th>Product</th>
						<th>category</th>
						<th>Sub Category</th>
						<th>Quantity</th>
						<th>Price</th>
						<th>Summation</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
					<?php  
						$purchase_pricesum=0;
						foreach($productlist as $value) {
							$product_name = $value->product_name;
							$manufacturer=$value->manufacturer;
							$category=$value->cat_id;
							$cat_name=$value->cat_name;
							$subcategory= $value->scat_id;
							$sub_cat_name= $value->sub_cat_name;
							$qty=$value->qty;
							$dd=floatval($value->purchase_price);
							$muliti_qty_price=$qty*$dd;
							$purchase_price =number_format($dd, 2, '.', '');
							$entry_date=$value->entry_date;
							$expired=$value->expired;
							$purchase_pricesum+=$muliti_qty_price;
					?>
					<tr class="getSalesData" data-toggle="modal" data-target="#purchaselist" onclick="purchaserecievelist('<?php echo $value->product_id ?>')">
						<td><?php echo $product_name; ?></td>
						<td><?php echo $cat_name; ?></td>
						<td><?php echo $sub_cat_name; ?></td>
						<td><?php echo $qty; ?></td>
						<td><?php echo $this->currency;?> <?php echo $purchase_price; ?></td>
						<td><?php echo $this->currency;?> <?php echo $muliti_qty_price; ?></td>

					</tr>

					<?php } ?>
					<tr>
						<td colspan="5" class="text-center " style="font-weight:700"> Total Amount:</td>
						<td colspan="2" style="font-weight:700"><?php echo $this->currency;?>
							<?php echo $purchase_pricesum; ?></td>
					</tr>
				</tbody>
			</table>
			<div id="purchaselist" class="modal fade" role="dialog">
				<div class="modal-dialog">
					<!-- Modal content-->
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title">Purchase List</h4>
						</div>
						<div class="modal-body">
							<table class="table table-striped">
								<thead>
									<tr>
										<th>ID</th>
										<th>Qty</th>
										<th>Date</th>
									</tr>
								</thead>
								<tbody id="showrecieve">


								</tbody>
							</table>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>
			<!-- Modal -->

			<p><?php echo $links; ?></p>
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
			url: "<?php echo base_url('sell/GetSubCat'); ?>/" + cid,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				var html = '<option value="">All</option>';
				for (var i = 0; i < data.length; i++) {
					html += '<option value="' + data[i].sub_cat_title + '">' + data[i].sub_cat_name +
						'</option>';
				}
				$('#subcatshow').html(html);
			}
		});
	}

	function purchaserecievelist(id) {

		$.ajax({
				type: "POST",
				url: "<?php echo base_url('ordercontroller/recivepurchaseordershow/'); ?>" + id,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) 
				{ 
						html = '';
						for (var i = 0; i < data.length; i++) {
							//console.log(data[i].recieved_qty);
							html += '<tr>' +
								'<td>' + data[i].recieve_pur_id + '</td>' +
								'<td>' + data[i].recieved_qty + '</td>' +
								'<td>' + data[i].date + '</td>' +
								'</tr>';
						}
						$('#showrecieve').html(html);	
				 
				}
			});
		}

</script>
