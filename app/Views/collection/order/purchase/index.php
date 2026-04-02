<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
	<?php
$db = \Config\Database::connect(); echo session()->getFlashdata('successMsg');?>
	<script>
		var showSupplierList = '<?php echo base_url("CustomerController/showSupplierList");?>';
	</script>
	<div class="col-lg-5 col-md-5 col-sm-5 leftsidehide">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;margin: 5px 0px;background: white;">
			<div class="purchaseheader" style="height: 100px;">
				<div class="col-md-3 catborder">
					<div class="catname">Categories</div>
					<div class="catqunt"><?php echo $categorycount;?></div>
				</div>
				<div class="col-md-3 catborder">
					<div class="catname">Supplier</div>
					<div class="catqunt"><?php echo $suppliercount;?></div>
				</div>
				<div class="col-md-3 catborder">
					<div class="catname">Contract</div>
					<div class="catqunt"><?php echo $suppliercount;?></div>
				</div>

			</div>
		</div>
		<?php 
			$getCatid =$this->input->get('getCatid');
			$subCatid =$this->input->get('SubCatid');
			$db->from('category');
			$db->order_by("cat_name", "asc");
			$categoryData = $db->get(); 
		?>
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;">
			<div class="panel panel-default">
				<!-- /.panel-heading -->
				<br>
				<div class="col-md-6">Stock Zero <input type="checkbox" name="stockzero" id="stockzero" value="1"></div>

				<div class="col-md-6"><a href="<?php echo base_url('CustomerController/suppliers')?>"
						class="btn btn-success btn-sm pull-right">Product Entry</a></div>
				<form action="<?php echo base_url('OrderController/purchaseorder/');?>" method="get"
					accept-charset="utf-8">
					<div class="col-md-5">
						<div class="form-group">
							<label for="cat_title_id">Category</label>

							<select class="form-control" onchange="Getcatdata(this.value);" id="cat_title_id"
								name="getCatid" style="background: #e8f5e9; padding: 5px 0px;">
								<option value="">All</option>
								<?php 
										foreach($categoryData->getResult() as $value){
										$caegory_title_id= $value->caegory_title;
										$cat_name= $value->cat_name;
										if($getCatid == $caegory_title_id){
									?>
								<option selected value="<?php echo $caegory_title_id ?>">
									<?php echo  $cat_name;?></option>
								<?php }else{ ?>
								<option value="<?php echo $caegory_title_id ?>"><?php echo  $cat_name;?>
								</option>
								<?php } } ?>
							</select>
						</div>
					</div>
					<div class="col-md-5">
						<div class="form-group">
							<label for="sel1">Sub Category</label>
							<select class="form-control" id="subcatshow" name="SubCatid"
								style="background: #e8f5e9; padding: 5px 0px;">
								<?php if($subCatid){ ?>
								<option value="<?php echo $subCatid; ?>"> <?php echo $subCatid; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					<div class="col-md-2">
						<input type="submit" class="btn btn-success btn-sm" value="Search" style="margin-top:23px;" />
					</div>
				</form>

				<div class="panel-body">
					<table width="100%" class="table table-striped table-bordered table-hover" id="purchaseoroderlist">
						<thead>
							<tr style="background-color: #23ab2d;color:white">
								<th>
									<label class="checkbox"><input type="checkbox" class="selectall"></label>
								</th>
								<th>Code</th>
								<th>Item</th>
								<th>Supplier</th>
							</tr>
						</thead>
						<tbody>
							<?php  
								foreach($allsupplierproduct as $value){ 
									//  echo "<pre>";
									//  print_r($value);
									$productname =$value->product_name;
									$shortname =substr($productname, 0, 15); 
								
									$supplierquery= $db->query("SELECT id,contact_Name from  supplier where id='$value->supplier'");
									$results = $supplierquery->getFirstRow();
									if($results){
										$suppliername=$results->contact_Name;
									}else{
										$suppliername="Guest";
									}
									$supid=$value->supplier;
									$pid=$value->product_id;
									$pcode=$value->pro_code;
									$stock=$value->qty;
									$pprice=$value->purchase_price;
									$purchasegst=$value->purchasegst;
									
								?>
							<tr class="success" style="border-bottom:1px solid black "
								onclick="addpurchase('<?php echo $supid; ?>','<?php echo $pid; ?>','<?php echo $pcode; ?>','<?php echo $shortname;?>','<?php echo $suppliername; ?>','<?php echo $pprice; ?>','<?php echo $stock; ?>','<?php echo $purchasegst;?>')"
								style="cursor:pointer;">
								<td>
									<label class="checkbox-inline">
										<input type="checkbox" name="supplierid[]"
											value="<?php echo $value->supplier; ?>-<?php echo $value->product_id; ?>">
									</label>
								</td>
								<td style="width: 10%;"><?php echo substr($value->pro_code, 0, 15) ?></td>
								<td>
									<p><?php  echo $shortname;?></p>
									<p>QTY:<?php echo $value->qty; ?></p>
								</td>
								<td><?php  echo $suppliername; ?></td>

							</tr>
							<?php } ?>

						</tbody>
					</table>
				</div>
				<!-- /.panel-body -->
			</div>
		</div>
	</div>
	<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12" style="padding:0px">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 supplierhide"
			style="padding: 0px;border: 1px solid #544e4e14;margin-bottom: 5px;background: white;">

			<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
				<?php $supplierid=$this->input->get('supplier_id');?>
				<form action="<?php echo base_url("OrderController/purchaseorder")?>" id="supplierallid" method="get">
					<div class="form-group">
						<label for="allsupplier" style="font-size: 14px;font-weight: 600; color: #00bcd4;">Select
							Supplier</label>
						<select class="form-control" name="supplier_id" id="supplier">
							<option value="">All Supplier</option>
							<?php foreach ($allsupplier as $val) {?>
							<option <?php if($supplierid==$val->id) echo 'selected="selected"'; ?>
								value="<?php  echo $val->id; ?>"><?php echo $val->contact_Name; ?></option>
							<?php	} ?>
						</select>
					</div>
				</form>
			</div>
			<div class="col-lg-2 col-md-82 col-sm-2">
				<br>
				<a class="btn btn-success" data-toggle="modal" data-target="#supperlist" onclick=""
					value="Supplier LIst" data-placement="bottom" title="" href="#" data-original-title="Supplier list">
					Supplier List
				</a>
			</div>
		</div>
		<div class="clearfix"></div>
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding:0px">
			<form method="post" action="<?php echo base_url('OrderController/purchaseorderInsert'); ?>">
				<div class="panel panel-default">
					<div class="panel-heading purchasehide">
						<div class="col-md-4">

							<p style="font-size: 14px;font-weight: 600; color: #00bcd4;">Purchase Entry List</p>
						</div>
						<div class="col-md-4"></div>
						<div class="col-md-4">
							<div class="col-md-6">
								<button type="submit" class="btn btn-success btn-sm ">Submit</button>
							</div>
							<div class="col-md-6">
								<a class="btn btn-sm btn-info " style="cursor:pointer" onclick="zerostockprint()"><i
										class="fa fa-print"></i> Print</a>
							</div>
						</div>
						<div style="clear:both"></div>
					</div>
					<script>
						function zerostockprint() {
							window.print();

						}

					</script>
					<style>
						@media print {
							#side-menu {
								display: none;
							}

							.nav_menu {
								display: none;
							}

							.backhide {
								display: none;
							}

							.printhide {
								display: none;
							}

							.leftsidehide {
								display: none;
							}

							.supplierhide {
								display: none;
							}

							.purchasehide {
								display: none;
							}

							.purchasedisplay {
								text-align: center;
								width: 100% !important;
							}

						}

					</style>

					<div class="table-responsive shoppingcartscroll">
						<table width="100%" class="table table-striped table-hover">
							<thead>
								<tr>
									<th style="width:10%">Product ID</th>
									<th style="width:10%">Code</th>
									<th style="width:20%">Item</th>
									<th style="width:15%">Stock</th>
									<th style="width:15%">Order Qty</th>
									<th style="width:15%">Supplier</th>
									<th style="width:15%">Price <?php echo $this->currency; ?></th>
									<th>Total <?php echo $this->currency; ?></th>
									<th style="width:10%">Action</th>
								</tr>
							</thead>
							<tbody class="showpurchasedata ">

							</tbody>
						</table>

					</div>
					<div id="Supplierpagination"></div>
				</div>
		</div>

		<div class="col-lg-12 col-md-12 col-sm-12" style="background: #dbe4ecc2;">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">
					Summary </p>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-6 col-md-6 col-xs-6">
					<p class="carttext" style="font-weight:400;">Sub total</p>
				</div>
				<div style="font-weight:400;" class="col-lg-6 col-md-6 col-xs-6 cartvalue"> <span>BDT. </span><span
						class="subTotalVal">0.00</span>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-6 col-md-6 col-xs-6">
					<p class="carttext"><?php echo $gstorvatname;?> (<span
							id="gstorvatvalue"><?php echo $gstorvatvalue;?></span>%) </p>
				</div>
				<div class="col-lg-6 col-md-6 col-xs-6 cartvalue "><span>BDT. </span> <span class="gstvalues"
						id="gstvalue">0.00</span>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-6 col-md-6 col-xs-6">
					<p class="carttext">Grand Total</p>
				</div>
				<div class="col-lg-6 col-md-6 col-xs-6 cartvalue"><span>BDT. </span> <span
						id="grandtotalvalue">0.00</span>
				</div>
			</div>

			<input type="hidden" id="subTotalVal" name="subTotal" value="">
			<input type="hidden" id="gstvalues" name="purchasegstvalue" value="">
			<input type="hidden" id="grandTotals" name="grandtotal" value="">
		</div>
		</form>
		<!-- Modal -->
		<div id="supperlist" class="modal fade" role="dialog">
			<div class="modal-dialog">

				<!-- Modal content-->
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<p style="font-size: 14px;font-weight: 600; color: #00bcd4;">Supplier Information </p>
					</div>
					<div class="modal-body">
						<div class="panel panel-default">

							<div class="table-responsive">
								<table id="showsupplierlist" width="100%" class="table table-striped table-hover">
									<thead>
										<tr>
											<th>Contact/</th>
											<th>Name/</th>
											<th>compnay/</th>
											<th>Email</th>
										</tr>
									</thead>
									<tbody>

									</tbody>
								</table>
							</div>
							<div id="Supplierpagination"></div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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

</script>

<script>
	// ********************************************************
	// *                      addpurchase                     *
	// ********************************************************
	function addpurchase(sid, pid, pcode, shortname, suppliername, pprice, stock, purchasegst) {

		trHTML = '';
		var qty = 1;
		trHTML += `<tr class="item" style="cursor:pointer;" role="row">
				<td>${pid} </td>
				<td style="width: 10%;">${pcode}</td>
				<td>${shortname}</td>
				<td>${stock}</td>				
				<td>
					<div class="cart_quantitys">			
						<div class="qty_areas">		
							<a class="qty_minuss" id="subtract${pid}" onclick="subtract(${pid}); onChangeItemQuantity(${qty},${pprice},${pid},${stock});subTotalSum();">
								<i class="fa fa-minus"></i>		
							</a>				
							<input class="input_qty quantity${pid}"  name="quantity${parseFloat(pid)}" type="text" value="1" onkeyup="onChangeItemQuantity(${qty},${pprice},${pid},${stock});subTotalSum(); stockValid(${pid},${stock});">				
							<a class="qty_pluss" id="add${pid}" onclick="add(${pid}); onChangeItemQuantity(${qty},${pprice},${pid},${stock});subTotalSum();stockValidPlus(${pid},${stock});">
								<i class="fa fa-plus"></i>
							</a>			
						</div>		
					</div>
				</td>
				<td class="text-center">${suppliername}</td>
				<td id="retailprice${pid}">${pprice}</td>
				<td id="cartTotal${pid}" class="total">${pprice}</td>			
			
				<td>
					<button title="Remove" class="addpurchaseremove" type="button" onclick="RecalculateSubTortal(${pid});remove(this)">
						<i class="fa fa-trash-o" aria-hidden="true"></i>		
					</button>
				</td>
				
				<td style="display:none">${purchasegst}</td>
				<input type="hidden" name="supplierid[]" value="${sid}-${pid}">
				<input type="hidden"  name="uniteprice${parseFloat(pid)}" value="${pprice}">
				<input type="hidden" name="purchasegst${pid}" value="${purchasegst}">	

				
			

			</tr>`;

		var x = document.getElementsByClassName("item");
		//console.log(x);
		if (x.length != 0) {
			var countter = 0;
			for (var i = 0; i < x.length; i++) {
				countter++;
				var ProductCode = x[i].cells[0].innerHTML;
				console.log(ProductCode);
				ProductCode = parseInt(ProductCode);
				pid = parseInt(pid);
				if (ProductCode == pid) {
					break;
				} else {
					if (ProductCode != pid) {
						if (countter == x.length)
							$('.showpurchasedata').append(trHTML);
					} else {

					}
				}
			}

		} else {
			$('.showpurchasedata').append(trHTML);
		}
		subTotalSum();

	}

	// ********************************************************
	// *                 stockValidPlus                 *
	// ********************************************************
	function stockValidPlus(productId, stock) {
		let value = $('.quantity' + productId).val();
		numberValue = Number(value);
		numberStock = Number(stock);
		if (numberStock > numberValue) {
			$('.quantity' + productId).val(numberValue);
		} else {
			$('.quantity' + productId).val(numberStock);
		}

	}

	// ********************************************************
	// *   Recalculate subTotal upon removing item from Cart  *
	// ********************************************************
	function RecalculateSubTortal(ItemCode) {
		var gstorvatvalue = $("#gstorvatvalue").text();
		var x = document.getElementsByClassName("item");
		if (x.length == 1) {
			$('#salebutton').prop('disabled', false);
			$('#salebutton').attr('class', 'sale');
			$('.incompletesales').prop('disabled', false);
			$('.incompletesales').attr('class', 'incompletesales');
			$('.returnconfirm').prop('disabled', true);
			$('.returnconfirm').attr('class', 'returnconfirm disabled');
			$('#payablebutton').attr('style', 'display:block;');
		}
		var subTotal = 0;
		var Subtreacted = 0;
		var subTotalGst = 0;
		for (var i = 0; i < x.length; i++) {
			var sTotal = x[i].cells[6].innerHTML;
			const ssTotal = parseFloat(sTotal, 2);
			subTotal = subTotal + ssTotal;
			var pCode = x[i].cells[0].innerHTML;
			if (pCode == ItemCode) {
				Subtreacted = x[i].cells[6].innerHTML;
				var salesGst = x[i].cells[9].innerHTML;
				//console.log(salesGst);
				let gstTotalsales = parseFloat(salesGst, 2);

				if (gstTotalsales != 1) {
					subTotalGst += ssTotal;
				}
			}
		}
		//console.log(subTotalGst)
		var s = parseFloat(subTotal).toFixed(2);
		var TotalAfterSubtraction = Number(s) - Number(Subtreacted);
		var Perse_TotalAfterSubtraction = parseFloat(TotalAfterSubtraction).toFixed(2);
		$('.subTotalVal').text(Perse_TotalAfterSubtraction);

		var v = document.getElementsByClassName("subTotalVal");
		var subTotal = v[0];
		var ss = parseFloat(subTotal.innerHTML).toFixed(2)
		var sStotal = parseFloat(subTotalGst).toFixed(2)

		var gstvalu = $("#gstvalue").text();
		var gstvalue = Number(gstvalu);
		if (subTotalGst > 0) {
			var GSTT = (gstvalue - (subTotalGst * gstorvatvalue) / 100);
		} else {
			if (ss > 0) {
				GSTT = gstvalue;
			} else {
				GSTT = 0;
			}
		}
		var GST = parseFloat(GSTT).toFixed(2)
		$('.gstvalues').text(GST);

		var ggrandTotal = Number(ss) + Number(GST);
		var grandTotal = parseFloat(ggrandTotal).toFixed(2);
		$('#grandtotalvalue').text(grandTotal);

		var discountpercents = $('#discountpercent').text();
		var ddiscountpercent = discountpercents.replace("%", "");
		var discountpercent = parseFloat(ddiscountpercent);
		var gg = (grandTotal * discountpercent) / 100;
		var discountpercent = parseFloat(gg).toFixed(2);

		var grandTotalpercent = Number(grandTotal) - Number(discountpercent);
		var grandTotalpercent = parseFloat(grandTotalpercent).toFixed(2);
		$('#discount').text(discountpercent);
		$('#PayableTotal').text(grandTotalpercent);

	}


	// ********************************************************
	// *                 onChangeItemQuantity                 *
	// ********************************************************
	function onChangeItemQuantity(qty, retailPrice, PCode, Stock) {

		var qtyy = $(".quantity" + PCode).val();
		if (Number(Stock) >= Number(qtyy)) {
			qty = qtyy;
		} else {
			qty = Stock;
		}
		// alert(qty);
		var tTotal = retailPrice * qty;
		var Total = parseFloat(tTotal).toFixed(2);
		var x = document.getElementsByClassName("item");
		for (var i = 0; i < x.length; i++) {
			//console.log(x.length);
			var Itemcode = x[i].cells[0].innerHTML;
			var OldQty = x[i].cells[3].value;
			var NewQty = OldQty + qty;
			if (PCode == Itemcode) {
				x[i].cells[7].innerHTML = Total;
				x[i].cells[4].value = NewQty;
			}
		}
	}
	// ********************************************************
	// *                    calculate SubTotal                *
	// ********************************************************
	function subTotalSum() {
		var x = document.getElementsByClassName("item");
		var subTotal = 0;
		var gstTotal = 0;
		var subTotalGst = 0;
		for (var i = 0; i < x.length; i++) {
			var sTotal = x[i].cells[7].innerHTML;
			const ssTotal = parseFloat(sTotal, 2);
			subTotal = subTotal + ssTotal;
			var salesGst = x[i].cells[9].innerHTML;
			//console.log(salesGst);
			let gstTotalsales = parseFloat(salesGst, 2);
			if (gstTotalsales != 1) {
				subTotalGst += ssTotal;
			}
		}
		// console.log(subTotalGst);
		var s = parseFloat(subTotal).toFixed(2)
		var sGST = parseFloat(subTotalGst).toFixed(2)

		$('.subTotalVal').text(s);
		$('#subTotalVal').val(s);
		var v = document.getElementsByClassName("subTotalVal");
		var subTotal = v[0];

		var ss = parseFloat(subTotal.innerHTML).toFixed(2)
		var gstorvatvalue = $("#gstorvatvalue").text();
		var GST = (sGST * gstorvatvalue) / 100;
		var GST = parseFloat(GST).toFixed(2)
		$('.gstvalues').text(GST);
		$('#gstvalues').val(GST);

		var ggrandTotal = Number(ss) + Number(GST);
		var grandTotal = parseFloat(ggrandTotal).toFixed(2);

		$('#grandTotals').val(grandTotal);

		var discountpercents = $('#discountpercent').text();
		if (discountpercents.includes("%") !== false) {
			var ddiscountpercent = discountpercents.replace("%", "");
			var discountpercent = parseFloat(ddiscountpercent);
			var gg = (grandTotal * discountpercent) / 100;
			var discountpercent = parseFloat(gg).toFixed(2);
		} else {
			var ddiscountpercent = discountpercents.replace("TK", "");
			var discountpercent = parseFloat(ddiscountpercent);
			var gg = discountpercent;
			var discountpercent = parseFloat(gg).toFixed(2);
		}
		var grandTotalpercent = Number(grandTotal) - Number(discountpercent);
		var grandTotalpercent = parseFloat(grandTotalpercent).toFixed(2);
		$('#grandtotalvalue').text(grandTotal);

		$('#discount').text(discountpercent);
		$('#PayableTotal').text(grandTotalpercent);

	}

	// ********************************************************
	// *                        stockzero                     *
	// ********************************************************
	$("#stockzero").click(function () {
		var checkedValue = $('#stockzero:checked').val();
		if (checkedValue) {
			$("#loadingpage").show();
			var trhtml = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('OrderController/stockZero');?>",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					for (var i = 0; i < data.length; i++) {

						if (data[i].contact_Name) {
							var suppliername = data[i].contact_Name;
						} else {
							var suppliername = "Guest";
						}
						trhtml += `<tr class="item" style="cursor:pointer;" role="row">
								<td> ${data[i].product_id} </td>
								<td>${data[i].pro_code} </td>
								<td>${data[i].product_name} </td>
								<td>${data[i].qty} </td>
								<td>
									<input step="any" class="form-control" type="number" name="quantity${data[i].product_id}">
								</td>
								<td class="sorting_1">${suppliername}</td>
								<td class="center">	<input type="number" class="form-control" name="uniteprice${data[i].product_id}" value="${data[i].purchase_price}">
								</td>
								<td>
									<button title="Remove" class="addpurchaseremove" type="button" onclick="remove(this)">
										<i class="fa fa-trash-o" aria-hidden="true"></i>		
									</button>
								</td>
								<input type="hidden" name="supplierid[]" value="${data[i].supplier}-${data[i].product_id}">
							</tr>`;
					}
					$(".showpurchasedata").html(trhtml);
					$("#loadingpage").hide();
				},

			});
		} else {
			$(".showpurchasedata").html('');
			$("#loadingpage").hide();
		}
	})
	// ********************************************************
	// *                remove item purchase                *
	// ********************************************************
	function remove(row) {
		$(row).closest('tr').remove();
		return false;
	}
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
				url: '<?=base_url()?>CustomerController/SupplierData/'+pageNum,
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
				sRow += "<td>" + data[supplier].c_p_number + "</td>";
				sRow += "<td>" + data[supplier].contact_Name + "</td>";
				sRow += "<td>" + data[supplier].compnayname + "</td>"
				sRow += "<td>" + data[supplier].contact_email + "</td>"
				sRow += "</tr>";
				$('#showsupplierlist tbody').append(sRow);
			}
		}
	});
	// ********************************************************
	// *     Supplier select with pagination                    *
	// ******************************************************** 
	$("#supplier").change(function () {
		$("#supplierallid").submit();
	});
	// ********************************************************
	// *     Supplier select with pagination                    *
	// ******************************************************** 
	$('.selectall').click(function () {
		if ($(this).is(':checked')) {
			$('input:checkbox').attr('checked', true);
		} else {
			$('input:checkbox').attr('checked', false);
		}
	});


	$(document).ready(function () {
		$('#purchaseoroderlist').DataTable({
			responsive: true,
			"lengthMenu": [
				[20, 25, 50, -1],
				[20, 25, 50, "All"]
			],
			"order": [
				[3, "asc"]
			]
		});
	});

	// ********************************************************
	// *                        add qty                       *
	// ********************************************************
	function add(id) {
		var counter = $(".quantity" + id).val();
		// alert(counter);
		counter = Number(counter) + 1;
		$(".quantity" + id).val(counter);
	}
	// ********************************************************
	// *                        subtract qty                  *
	// ********************************************************
	function subtract(id) {
		var counter = $(".quantity" + id).val();
		if (Number(counter != 1)) {
			counter = Number(counter) - 1;
			$(".quantity" + id).val(counter);
		}

	}

</script>

<style>
	.cart_quantitys {
		width: 100%;
		height: auto;
		float: left;
	}

	.qty_areas {
		height: auto;
	}

	.qty_minuss {
		width: 25%;
		padding: 4px;
		cursor: pointer;
		font-size: 13px;
		float: left;
		background: #ff000091;
		color: white;
		text-align: center;
		border-radius: 10px 0px 0px 10px;
	}

	.input_qty {
		width: 50% !important;
		height: auto;
		padding: 2px;
		cursor: inherit;
		font-size: 13px;
		float: left;
		background: #fff;
		text-align: center;
	}

	.qty_pluss {
		width: 25%;
		padding: 4px;
		cursor: pointer;
		font-size: 13px;
		float: left;
		text-align: center;
		background: #008000a6;
		color: white;
		border-radius: 0px 10px 10px 0px;
	}

	.shoppingcartscroll {
		min-height: 330px;
		border-bottom: 2px solid #497f50;
		overflow-x: hidden;
		overflow-y: scroll !important;
		max-height: 330px;
		background: #e3eaf021;
	}

	.qty_price {
		width: 85% !important;
		height: auto;
		padding: 0px;
		font-size: 15px;
		text-align: center;
		border-radius: 5px;
	}

	.addpurchaseremove {
		color: #de5347;
		background: none;
		border: none;
		font-size: 18px;
		border-radius: 6px;
		border: 1px solid red
	}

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
		padding: 10px 5px !important;

	}

	.dataTables_filter {
		width: none !important;
	}

	table.dataTable.dtr-inline.collapsed>tbody>tr>td:first-child:before,
	table.dataTable.dtr-inline.collapsed>tbody>tr>th:first-child:before {
		left: -12px !important;

	}

	.catborder {
		border-right: 1px solid #1b191926;
		border-bottom: 1px solid #1b191926;
	}

	.catname {
		font-size: 16px;
		padding: 5px;
		text-align: center;
	}

	.catqunt {
		text-align: center;
		padding: 15px;
		font-size: 20px;
		font-weight: 600;
		color: #00bcd4;
	}

</style>
