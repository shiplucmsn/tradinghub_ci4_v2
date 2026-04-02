<br>

<div class="col-md-12" style="padding: 0;">
<a href="<?php echo base_url(); ?>/OrderController/recievedpurchaseorder" class="btn-sm btn-info">
	<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
<br>
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 10px; background: white; height:100px">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			<div class="col-md-6">
			<div class="col-md-6">
				<div class="col-md-12" style="padding: 10px;">
					<div class="col-md-6 texthead">Received By</div>
					<div class="col-md-6">: <?php echo session()->get('AdminAccessName');?></div>
				</div>
				<div class="col-md-12"  style="padding: 10px;">
					<div class="col-md-6 texthead">Date</div>
					<div class="col-md-6">: <?php echo date('Y-m-d'); ?></div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="col-md-12"  style="padding: 10px;">
					<div class="col-md-6 texthead">PO</div>
					<div class="col-md-6">: #<?php if($poid){echo $poid;}?> </div>
				</div>
				<div class="col-md-12"  style="padding: 10px;">
					<div class="col-md-6 texthead">Supplier</div>
					<div class="col-md-6">: <?php if($suppliername) {echo $suppliername->contact_Name;}else{ echo "Guest";} ?></div>
				</div>
			</div>
			 </div>
			<div class="col-md-6"> </div>
		</div>
		<form method="post" action="<?php echo base_url('OrderController/savereceivepurchase'); ?>">
			<table class="table table-striped" id="receivepurchase">
				<thead>
					<tr style="background-color: #23ab2d;color: white;">
						<th>Item Code</th>
						<th>Item</th>
						<th>Order Qty</th>
						<th>Order Date</th>
						<th>Send Qty</th>
						<th>Resend Qty</th>
						<th>Total Qty</th>
						<th>Received Qty</th>
						<th>Claim</th>
						<th><label class="checkbox-inline"><input type="checkbox" class="selectall">Action</label> </th>
					</tr>
				</thead>
				<tbody>
				<?php 
				if($getdeliverdata){
					foreach($getdeliverdata as $value){ 
						$totalqty=$value->resendqty + $value->send_qty;
						$datatime=$value->datetime;
						$dt = new DateTime($datatime);
						$date = $dt->format("Y-m-d");

				?>
					<tr>
						<td><?php echo $value->pro_code;?></td>
						<td><?php echo substr($value->product_name, 0, 20);?></td>
						<td><?php echo $value->order_qty;?></td>
						<td><?php echo $date;?></td>
						<td><?php echo $value->send_qty;?></td>
						<td><?php echo $value->resendqty;?></td>
						<td><?php echo $totalqty;?></td>
						<td ><input type="number" style="width:100px" name="reciveqty[]" class="form-control" ></td>
						<td><button type="button" name="Claim" onclick="claim(<?php echo $value->id;?>,<?php echo $value->inv_id;?>,'<?php echo $value->product_name;?>',<?php echo $value->product_id;?>)" data-toggle="modal" data-target="#claim" class="btn btn-warning btn-sm"> Claim</button></td>
						<td>
							<label class="checkbox-inline">
								<input type="checkbox" name="pdid[]" value="<?php echo $value->id; ?>">Confirm
							</label>
						</td>
						<input type="hidden" name="purchaseid" value="<?php echo $value->inv_id; ?>">
						<input type="hidden" name="product_id[]" value="<?php echo $value->product_id; ?>">
						<input type="hidden" name="purchaseprice[]" value="<?php echo $value->pro_unit_price; ?>">
						<input type="hidden" name="pro_code[]" value="<?php echo $value->pro_code; ?>">
					</tr>
					<?php 
					}
					}
					?> 
				</tbody>
				<button type="submit" class="btn btn-success pull-right">Submit</button>
			</table>
			
		</form>
	</div>
</div>
 
<!-- Modal -->
<div id="claim" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<form  id="insertclaim" method="post" enctype="multipart/form-data">
				   <div class="col-md-4">
						<div class="form-group">
							<label for="name">Purchas Order ID</label>
							<input type="text" name="purchaseorderid" class="form-control" id="purchaseorder" readonly>
						</div>
				   </div>
				   <div class="col-md-4">
						<div class="form-group">
							<label for="name">Purchase Detials ID</label>
							<input type="text" name="purchasedetailsid" class="form-control" id="purchasedetails" readonly>
						</div>
				   </div> 
				   <div class="col-md-4">
						<div class="form-group">
							<label for="name">Product ID</label>
							<input type="text" name="productid" class="form-control" id="productid" readonly>
						</div>
				   </div> 
				   <div class="col-md-12">
					<div class="form-group">
							<label for="name">Item Name</label>
							<input type="text" name="itemname" class="form-control" id="itemname" readonly>
						</div>
				   </div>
				   <div class="col-md-12">
						<div class="form-group">
							<label for="description">Description <span style="color:red">*</span></label>
							<textarea name="description" id="description" required class="form-control" rows="4"></textarea>

						</div>
				   </div>
					
					<button type="submit"   class="btn btn-success">Submit</button>
				</form>
			</div>

		</div>

	</div>
</div>
<script>
 function claim(pdid,poid,itemname,product_id){
//   console.log(pdid);
  $('#itemname').val(itemname);
  $('#purchasedetails').val(pdid);
  $('#purchaseorder').val(poid);
  $('#productid').val(product_id);
 }
</script>

<script>
	$("#insertclaim" ).submit(function( event ) { 	 
		axios({
			method: 'post',
			url: "<?php echo base_url('OrderController/insertclaim'); ?>",
			data: new FormData(this), 
		})
		.then(function (response) {
			$('#claim').modal('hide');
			$('#description').val("");
			toastr.success('Claim Successfully!')
		});
		event.preventDefault();
 
	});

	$(document).ready(function () {
		$('#receivepurchase').DataTable({
			responsive: true
		}); 
	});
	$('.selectall').click(function() {
    if ($(this).is(':checked')) {
        $('input:checkbox').attr('checked', true);
		} else {
			$('input:checkbox').attr('checked', false);
		}
	});


</script>


<style>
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
	.texthead{
		font-size: 14px;
        font-weight: 600;
	}


	table>tbody>tr>td,
	.table>tbody>tr>th,
	.table>tfoot>tr>td,
	.table>tfoot>tr>th,
	.table>thead>tr>td,
	.table>thead>tr>th {
		padding: 10px 5px !important;

	}

</style>
</div>
