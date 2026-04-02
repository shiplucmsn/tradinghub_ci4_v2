<div>
<?php 
			$from_date=$this->input->get('from_date');
			$to_date=$this->input->get('to_date');
			?>
<br>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
		<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-12" style="padding:0px;">
				<div class="col-md-4"> </div>
				<div class="col-md-8">
                     <form action="<?php echo base_url('posmanager/purchasereport/');?>" method="get" accept-charset="utf-8">
						<table width="100%" style="margin-top:-4px">
							<tr> 
								<td style="width:45%">
									<input name="from_date" autocomplete="off" value="<?php echo $from_date; ?>" class="form-control date-picker"  type="text" 
										placeholder="Search From Date" />
								</td>
								<td style="width:45%">
									<input name="to_date" autocomplete="off" value="<?php echo $to_date; ?>"	class="form-control date-picker"  type="text" id="to_date"
										placeholder="Search To Date">
								</td>
								<td style="width:10%">
									<input type="submit" class="btn btn-success" value="Search" />
								</td>							 
							</tr>
						</table>
                     </form>
				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col-md-12">
			<table class="table table-striped">
				<thead>
					<tr>						 
					 
						<th>#</th>
						<th>User Name</th>
						<th>GST Value</th>
						<th>Sub Total</th>
						<th>Grand Total</th>
						<th>Date</th>
						 
						<th>Actions</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
                        <?php   
						$i=1;
                        foreach($purchasereport as $value) {  ?>
					 <tr>
						 
						<td><?php echo $i; ?></td>
					 
						<td><?php echo ($value->customername)?$value->customername: 'Guest';?></td>
						<td> <?php echo $currency.' '. $value->gstorvatvalue;?></td>
						<td> <?php echo $currency.' '. $value->subTotal;?></td>
						<td> <?php echo $currency.' '. $value->grandtotal;?></td>
						<td> <?php echo $value->date;?></td>
						<td>
							
							<button type="button" class="btn btn-primary" onclick="getpurchaseDetails(<?php echo $value->id; ?>); customerInvoiceSummery(<?php echo $value->id; ?>); getreturnpaymentAjax(<?php echo $value->id; ?>);" data-toggle="modal" data-target=".detailsmodal" >Details</button>
						</td>
					</tr>
					<?php $i++; } ?>

                   
				</tbody>				
			</table>
			<p><?php echo $links; ?></p>
		</div>
	</div>
</div> 

<div class="modal fade detailsmodal" id="exampleModal"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="exampleModalLabel">Invoice Details (<span id="invoiceid"> </span>)</h4>
      </div>
      <div class="modal-body">
				<div id="cuttingPoint">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="col-md-5">
							<img id="logo" src="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>" style="width:77%; height: 57px;">
						</div>
						<div class="col-md-7">
							<p id="companyName" style="font-size:24px;font-weight: bold;"><?php echo $cname; ?></p><p style="margin: 0 0 0px;" id="address"><?php echo $cadd; ?></p>
								<p style="margin: 0 0 0px;" id="phoneNumber">Mobile: <?php echo $cmob; ?></p>
								<p style="margin: 0 0 0px;" id="email">Email: <?php echo $cem; ?></p>
						</div>
					</div>
					
				
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="tab-content">
						<div role="tabpanel" class="tab-pane active customeroverflow" id="ItemTable">
							<table class="table table-striped">
								<thead>
									<tr>
										<th width="60%">Item Name</th>
										<th width="10%">Qty</th>
										<th width="15%">Unit Price</th>
									 
									</tr>
								</thead>
								<tbody id="invoiceDetailslist" class="mytable"><tr style="cursor:pointer" data-dismiss="modal">													
								</tbody>
							</table>
						 
						</div>
					</div>
				</div>
				<div style="clear:both"></div>
			</div>
			
      <div class="modal-footer">
	  <input type="hidden" value="" id="invoiceidadded"/>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>

<script>
		// ********************************************************
		// *                  Get customer invoice detail         *
		// ********************************************************
		function getpurchaseDetails(InvoiceId) {
			var html = '';
			
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('Posmanager/getpurchaseDetails');?>/" + InvoiceId,
				// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					for (var i = 0; i < data.length; i++) {
						html += '<tr style="cursor:pointer">\
							<td>' + data[i].product_name + '</td>\
							<td>' + data[i].order_qty + '</td>\
							<td>' + data[i].pro_unit_price + '</td>\
							</tr>\
							'
					}
					$("#invoiceDetailslist").html(html);
					html = '';
				},
				failure: function (data) {
					alert(data.d);
				}
			});

		}


	 

</script>
  
<style>
.modal-header {
	padding: 15px;
    border-bottom: 1px solid #e5e5e5;
}
</style>


<script>

	// ********************************************************
	// *                 date time picker                     *
	// ********************************************************
	$(document).ready(function () {
		$('.date-picker').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		}, function (start, end, label) {
			console.log(start.toISOString(), end.toISOString(), label);
		});
	});
	// ********************************************************
	// *                    Sales Invoice search              *
	// ********************************************************

	$(document).ready(function () {
		$("#salesRetrunInvoiceSearch").on("keyup", function () {
			var value = $(this).val().toLowerCase();
			$(".salesInvoice tr").filter(function () {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			});
		});

	});

</script>
