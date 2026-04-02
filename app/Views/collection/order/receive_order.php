<script type="text/JavaScript">
	function orderDelete(pid)
	{
		var b = window.confirm('Are you sure, you want to Delete This ?');
		if(b==true){
			$.ajax({
				type: "GET",
				url: '<?php
$db = \Config\Database::connect(); echo base_url()?>OrderController/deleteOrder/',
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

</script>
<div class="right_col" role="main">
	<div class="">
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<br />
				<div class="x_panel">
					<a href="<?php echo base_url('OrderController/purchaseorder'); ?>"
						class="btn btn-info pull-left btn-xs"><span class="glyphicon glyphicon-chevron-left"
							aria-hidden="true"></span> Back</a>
					<div style="clear:both"></div>

					<!--------------------- Start Table ------------------>
					<div class="col-md-4 pull-right">
					<?php 
					if($getpurchasependingdata){
					 foreach($getpurchasependingdata as  $value){
						$db->select('username');
						$db->where('user_id',$value->supplier_id);
						$db->from('supplier');
						$query = $db->get()->getResult(); 
						if($query){
							foreach($query as $val){ }
						}
					 }
					}
					?>
						<h6>Supplier:<b><?php if($val->username){echo $val->username;}?></b><br />Invoice ID:<b id="p_invoice_id"><?php echo $value->p_in_id; ?></b></h6>
					
					</div>
					<table class="table table-hover">
						<thead>
							<tr>
								<th scope="col">Product</th>
								<th scope="col">Code</th>
								<th scope="col">Price</th>
								<th scope="col">Order Qty</th>
								<th scope="col">Receive Qty</th>
								<th scope="col">Expiry date</th>
							</tr>
						</thead>
						<tbody id="receiveproduct">
							<?php foreach($getpurchasependingdata as $value){?>
								<tr>
									<th scope="row"><?php echo $value->itemname;?></th>
									<td><?php echo $value->pro_code;?></td>
									<td id="proid_<?php echo $value->id; ?>"><?php echo $value->pro_amount;?></td>
									<td><?php echo $value->order_qty;?>	</td>
									<td>
										<input type="number" class="form-control" name="quantity[]" id="changevalue_<?php echo $value->id; ?>"  onkeyup="onchangevalue('<?php echo $value->id; ?>')" value="<?php echo $value->order_qty;?>" />
									</td>
									<td>
										<input type="text" class="form-control date-picker" name="expiry_date" value="<?php echo $value->expired; ?>" Placeholder="Expiry Date" />
									</td>
									<td><input type="hidden" class="form-control"   value="<?php echo $value->id;?>"/></td> 
									<td><input type="hidden" class="form-control"   id="pro_cat_price_<?php echo $value->id; ?>" value="<?php echo $value->pro_unit_price;?>"/></td> 
									<td><input type="hidden" class="form-control"   value="<?php echo $value->product_id;?>"/></td> 
								</tr>
							<?php } ?>
						</tbody>
						<p><?php echo $links; ?></p>
					</table>
					<button class="btn btn-success pull-right" onclick="receivepurchaseorder();"> <span class="glyphicon glyphicon-saved" aria-hidden="true"></span> Receive Order</button>
					 
					<!--------------------- End Table ------------------>
				</div>
			</div>
		</div>



	</div>
	<script type="text/javascript">
		$(document).ready(function () {
			$('.date-picker').daterangepicker({
				singleDatePicker: true,
				calender_style: "picker_4",
				format: 'YYYY-MM-DD'
			}, function (start, end, label) {
				console.log(start.toISOString(), end.toISOString(), label);
			});
		});
		// **************************************************************
		// *  onchangevalue      Developed By: Md.Haidar Ali            * 
		// **************************************************************
		function onchangevalue(id){
			ctgvalue = parseInt($("#pro_cat_price_"+id).val());
			productprice = parseInt($("#changevalue_"+id).val());
			let totalvalue = parseInt((ctgvalue * productprice));
			if(!totalvalue)
			totalvalue = 0;
			$("#proid_"+id).text(totalvalue);
		}
		// **************************************************************
		// *  receivepurchaseorder  Developed By: Md.Haidar Ali         * 
		// **************************************************************
		function receivepurchaseorder()
		{
			var p_invoice_id =$('#p_invoice_id').text();
			// console.log(p_invoice_id);
			var dataString = '&p_invoice_id=' + p_invoice_id;
			var TableData;
			TableData = JSON.stringify(storeTblValues());
			// console.log(TableData);
			function storeTblValues() {
				var TableData = new Array();
				$('#receiveproduct tr').each(function (row, tr) {
					var itemcode = $(tr).find('td:eq(0)').text();
					var itemprice = $(tr).find('td:eq(1)').text();
					var receivequantity = $(this).closest('tr').find("td:eq(3) input").val();
					var expireddate = $(this).closest('tr').find("td:eq(4) input").val();
					var purchase_d_id = $(this).closest('tr').find("td:eq(5) input").val();
					var product_id = $(this).closest('tr').find("td:eq(7) input").val();
					var rowid = (row + 1);
					TableData[row] = {
						"purchase_d_id": purchase_d_id,
						"product_id": product_id,
						"itemcode": itemcode,
						"itemprice": itemprice,
						"receivequantity": receivequantity,
						"expireddate": expireddate
					}
					//console.log(TableData[row]);
				});
				return TableData;
			}
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('OrderController/receivepurchaseorder');?>",
				data: 'pTableData=' + TableData + '&dataString=' + dataString,
				cache: false,
				success: function (res) {
					window.location.href = "<?php echo base_url("OrderController/purchaseorder ");?>";
				}
			});
		}

	</script>
