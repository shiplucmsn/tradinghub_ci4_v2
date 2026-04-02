
<br>
<div class="col-sm-4 backhide" style="width:30%;">
	<a href="<?php
$db = \Config\Database::connect(); echo base_url();?>OrderController/purchaseorderlist" class="btn-sm btn-info"><span
			class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
</div>

<br><br>
<div class="col-md-12">


	<form action="<?php echo base_url('OrderController/resendorder')?>" method="post">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header" style="padding: 5px 10px;">
				<h3 class="modal-title text-center"> Re Send order</h3>
			</div>
			<div class="modal-body" style="padding: 0px 10px;">
				<table width="100%" class="table table-striped table-bordered table-hover">
					<thead>
						<tr style="background-color: #23ab2d;color:white">
							<th>Code</th>
							<th>Item</th>
							<th class="text-center">Order Qty</th>
							<th class="text-center">Send Qty</th>
							<th class="text-center">Resend Qty</th>
							<th>Price</th>
						</tr>
					</thead>
					<tbody id="purchaseproductshow">
						<?php 
							if($result){foreach($result as $value){
						
							$query=$db->query("SELECT pro_code,product_name FROM product WHERE product_id=$value->product_id");
							$productresult=$query->getResult();
							$Tsendqty=$value->send_qty + $value->resendqty;
							foreach($productresult as $pvalue){
								
						?>
						<tr>
							<td><?php echo $pvalue->pro_code; ?></td>
							<td><?php echo substr($pvalue->product_name, 0, 20); ?></td>
							<td style="width:20%"><input type="text" class="form-control" name="order_qty" value="<?php echo $value->order_qty; ?>" readonly></td>
							<td style="width:20%"><input type="text" class="form-control" name="send_qty"
									value="<?php echo $Tsendqty;?>" readonly></td>
							<?php if($value->order_qty ==$value->send_qty){?>
								<td style="width:20%"><input type="number" step="any" readonly	 class="form-control quantity_<?php echo $value->id ?>" onkeyup="onChangeItemQuantity(<?php echo $value->order_qty?>,<?php echo $value->id?>,<?php echo $value->order_qty; ?>);" name="resendqty[]">
							</td>
							<?php }else{?>
								<td style="width:20%"><input type="number" step="any" class="form-control quantity_<?php echo $value->id ?>" onkeyup="onChangeItemQuantity(<?php echo $value->order_qty?>,<?php echo $value->id?>,<?php echo $value->order_qty; ?>);" name="resendqty[]">
							</td>
							<?php }?>
							<td><input type="text" class="form-control" style="width:100px" name="unitprice[]" value="<?php echo $value->pro_unit_price; ?>"></td>
							<input type="hidden" class="form-control" style="width:100px" name="pidID[]" value="<?php echo $value->id; ?>">
							<input type="hidden" class="form-control" style="width:100px" name="purchaseInvoiceID" value="<?php echo $value->inv_id; ?>">

						</tr>
						<?php }}} ?>
					</tbody>
				</table>
				<input type="submit" class="btn btn-success btn-sm pull-right" value="submit">
			</div>
			<div class="modal-footer" style="padding: 0;"></div>
		</div>
	</form>

</div>

<script>

 function onChangeItemQuantity(qty,pidid,order_qty) {
        var qtyy = $(".quantity_" + pidid).val();
	//   alert(qtyy);
	//   alert(order_qty);
        if(Number(order_qty)>= Number(qtyy)){
            qty = qtyy;
        }else{
            qty = order_qty;
        }
//         //alert(qty);
//         var tTotal = retailPrice * qty;
//         var Total = parseFloat(tTotal).toFixed(2);
//         var x = document.getElementsByClassName("item");
//         for (var i = 0; i < x.length; i++) {
//             var Itemcode = x[i].cells[0].innerHTML;
//             var OldQty = x[i].cells[3].value;
//             var NewQty = OldQty + qty;
//             if (PCode == Itemcode) {
//                 x[i].cells[5].innerHTML = Total;
//                 x[i].cells[3].value = NewQty;
//             }
// 			}
	}

</script>
