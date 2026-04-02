<script src="<?php echo base_url('asset/css/typeahead.min.js'); ?>"></script>
<script type="text/JavaScript">
	function orderDelete(pid)
	{
		var b = window.confirm('Are you sure, you want to Delete This ?');
		if(b==true){
			$.ajax({
				type: "GET",
				url: '<?php echo base_url()?>OrderController/deleteOrder/',
				data: "deleteId="+pid,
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


    $(document).ready(function(){
		$('input.typeahead').typeahead({
			name: 'typeahead',
			remote:"<?php echo base_url('OrderController/searchproduct?key=%QUERY'); ?>",
			limit : 10
		});
	});
    </script>

<style type="text/css">
.bs-example{
	font-family: sans-serif;
	position: relative;
	margin: 50px;
}
.typeahead, .tt-query, .tt-hint {
	border: 2px solid #CCCCCC;
	border-radius: 8px;
	font-size: 24px;
	height: 46px;
	line-height: 30px;
	outline: medium none;
	padding: 8px 12px;
	
}
.typeahead {
	background-color: #FFFFFF;
}
.typeahead:focus {
	border: 2px solid #0097CF;
}
.tt-query {
	box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;
}
.tt-hint {
	color: #999999;
}
.tt-dropdown-menu {
	background-color: #FFFFFF;
	border: 1px solid rgba(0, 0, 0, 0.2);
	border-radius: 8px;
	box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
	margin-top: 12px;
	padding: 8px 0;
	width: 422px;
}
.tt-suggestion {
	font-size: 24px;
	line-height: 24px;
	padding: 3px 20px;
}
.tt-suggestion.tt-is-under-cursor {
	background-color: #0097CF;
	color: #FFFFFF;
}
.tt-suggestion p {
	margin: 0;
}
</style>
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
            <br/>
				<div class="x_panel">
					<a href="<?php echo base_url('OrderController/purchaseorder'); ?>" class="btn btn-info pull-left btn-xs"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>
					<div style="clear:both"></div>
                    <!------------------ Serach box ------------------->
                    <div class="input-group add-on col-md-8 col-md-offset-2">
                   	 	<input class="input-lg typeahead tt-query form-control" id="typeaheaddata" style="width: 422px;" autocomplete="off" spellcheck="false" placeholder="Search product for order" name="typeahead" id="srch-term" type="text"> 
				
						<button style="background:green; color:white; padding:10px;" onclick="addproduct()"  type="button"><i class="glyphicon glyphicon-plus"></i> Add Product</button>
                     
                    </div>
					<script>
					// ********************************************************
					// *                         add product                   * 
					// ******************************************************** 
					function addproduct(){
						let typeaheaddata = $("#typeaheaddata").val();
						if(!typeaheaddata){
							alert("Please Add Product!");
						}else{
							let arr = typeaheaddata.split('>');
							let idcheck = parseInt(arr['1']);
							if(!idcheck){
								id = 0;
							}else{
								id = idcheck;
							}
							$.post("<?php echo base_url("OrderController/searchproductadd/");?>"+id, function(res){
								
								obj = JSON.parse(res);
								html = ``;
								obj.forEach(function(value) {
									d = 1;
									$('#tableId tbody tr').each(function(){
										var texto = $(this).find("td:eq(0)").html();;
										//console.log(texto);
										if(value.pro_code == texto){
											d *= 0;
										}else{
											d *= 1;
										}
									});
									if(d === 0){
										alert("Already this product is added")
									}else{
										//onsole.log(value.purchase_price);
										html += `<tr class="item">
										<th scope="row" >${value.product_name}</th>
										<td>${value.pro_code}</td>
										<td id="proid_${value.product_id}">${value.purchase_price}</td>
										<td>
											<input type="number" class="form-control" name="quantity[]"  onkeyup="onchangevalue(${value.product_id})" id="changevalue_${value.product_id}" value="1"/>
										</td>
										<td><input type="hidden"  value="${value.product_id}"/></td>
										<td><input type="hidden"  id="pro_cat_price_${value.product_id}" value="${value.purchase_price}"/></td>
										<td><input type="hidden"  id="pro_total_price_${value.product_id}" value="${value.purchase_price}"/></td>
										
									</tr>`;
									}
								});
								html += ``;
								
							$("#productlistshow").append(html)
							});
							$("#typeaheaddata").val("");
						}
						
					}
					// ********************************************************
					// *                     Quantity will change             * 
					// ******************************************************** 
					function onchangevalue(id){
						ctgvalue = parseInt($("#pro_cat_price_"+id).val());
						productprice = parseInt($("#changevalue_"+id).val());
						let totalvalue = parseInt((ctgvalue * productprice));
						if(!totalvalue)
						totalvalue = 0;
						$("#proid_"+id).text(totalvalue);
				
					}
					// **************************************************************
					// *  save purchase order   Developed By: Md.Haidar Ali         * 
					// **************************************************************
					function savePurchaseOrder()
					{ 
						var x = document.getElementsByClassName("item");
						if(x.length !=0 ){
							var e = document.getElementById("supplier_id");
							var supplier_id = e.options[e.selectedIndex].value;
							if(supplier_id !=0){
							 
								var dataString = '&supplier_id=' + supplier_id;
								var TableData;
								TableData = JSON.stringify(storeTblValues());
								// console.log(TableData);
								function storeTblValues() {
									var TableData = new Array();
									$('#productlistshow tr').each(function (row, tr) {
										var itemname = $(tr).find('th:eq(0)').text();
										console.log(itemname);
										var itemcode = $(tr).find('td:eq(0)').text();
										var itemprice = $(tr).find('td:eq(1)').text();
										var itemquantity = $(this).closest('tr').find("td:eq(2) input").val();
										var product_id = $(this).closest('tr').find("td:eq(3) input").val();
										var rowid = (row + 1);
										TableData[row] = {
											"product_id": product_id,
											"itemname": itemname,
											"itemcode": itemcode,
											"itemprice": itemprice,
											"itemquantity": itemquantity
										}
										//console.log(TableData[row]);
									});
									return TableData;
								}
								$.ajax({
									type: "POST",
									url: "<?php echo base_url('OrderController/savePurchaseorder');?>",
									data: 'pTableData=' + TableData + '&dataString=' + dataString,
									cache: false,
									success: function (res) {
										window.location.href = "<?php echo base_url("OrderController/purchaseorder ");?>";
									}
								});
							}else{
								alert("Please Select Supplier");
							}
							
						}else{
							alert("Please Add Product");
						}
					}
					</script>
                <!------------------ End Search box ----------------> 
				<!--------------------- Start Table ------------------>
				<!-- <form action="" method="post"> -->
				<div class="col-md-3">
					<label>Supplier</label>
					<select id="supplier_id" class="form-control">
						<option value="0">Choose Supplier</option>
						<?php foreach($supplierinfo->getResult() as $key=>$value){ ?>
						<option value="<?php echo $value->user_id; ?>"><?php echo $value->username; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-3 col-md-offset-6">
					<label>Invoice Number</label>
					<?php  if($purchasedata){?>
						<input type="text" readonly class="form-control" name="invoiceid" value="<?php echo $purchasedata->id; ?>"/>
					 <?php }else{ ?>
						<input type="text" readonly class="form-control" name="invoiceid" value="1"/>
					 <?php }?>
				</div>
				<table class="table table-hover" id="tableId">
					<thead>
						<tr>
							<th scope="col">Product</th>
							<th scope="col">Code</th>
							<th scope="col">Price</th>
							<th scope="col">Quantity</th>
						</tr>
					</thead>
					<tbody id="productlistshow">
						
					</tbody>
				</table>
				<button class="btn btn-success pull-right" onclick="savePurchaseOrder();"> <span class="glyphicon glyphicon-saved" aria-hidden="true"></span> Create Order</button>
				<!--------------------- End Table ------------------>
				 <!-- </form> -->
            </div>
        </div>
    </div>



	</div>
	<script type="text/javascript">
		$(document).ready(function () {
			$('.date-picker').daterangepicker({
				singleDatePicker: true,
				calender_style: "picker_4"
			}, function (start, end, label) {
				console.log(start.toISOString(), end.toISOString(), label);
			});
		});

	</script>
