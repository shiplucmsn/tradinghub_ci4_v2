<div>
<br>
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<a href="<?php echo base_url('Posmanager/invoicereport');?>" class="btn btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
				<div style="clear:both"></div>
				<div class="alert alert-warning col-md-10" role="alert">
				   This list without <b>Installment</b>
				</div>
			</div>
			<div style="clear:both"></div>
		<?php echo session()->getFlashdata('successMsg');?>
		<div style="clear:both"></div>
			<div class="col-md-12" style="padding:0px;">
				<div class="col-md-8">
					<?php 
						$from_date=$this->input->post('from_date');
						$to_date=$this->input->post('to_date');
					?>
					<!-- <a  href="<?php echo base_url('sell/salesreturnprint?from_date='.$from_date.'&&to_date='.$to_date); ?>"
						class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a> -->
					<button type="button" id="save_value" class="btn btn-success" data-toggle="modal" data-target=".duepayment">  Payment</button>
				</div>
				<div class="col-md-4">
                     <form action="<?php echo base_url('Posmanager/customerwisereport');?>" method="post" accept-charset="utf-8">
                        <!-- <input type="text" name="keywords" class="form-control" style="float:left" placeholder="Search By: Product Name, Details,Code..">
                        <input type="submit" value="Search" class="btn btn-success"> -->
                        <div class="input-group add-on">
                            <input class="form-control" placeholder="Search Invoice ID" name="invoice_id" value="<?php echo $this->input->post('invoice_id'); ?>"  type="text"> 
            
                            <div class="input-group-btn">
                                <button class="btn btn-primary" type="submit"><i class="glyphicon glyphicon-search"></i></button>
                            </div>
                        </div>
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
						<th>Choose Payment</th>
						<th>Invoice#</th>
						<th>Customr</th>
						<th>Payable total</th>
						<th>Paid amount</th>
						<th>Due Amount</th>
						<th>Invoice Date</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
						<?php 
						  $totalamount = 0;
						foreach($customerwisereport as $value) { 
							$totalamount +=  $value->due_amount;  
							?>
					 <tr>
						<td>
						<!-- Default unchecked -->
						<div class="custom-control custom-checkbox">
							<input type="checkbox" class="custom-control-input" value="<?php echo $value->id; ?>">						
						</div>
						</td>
						<td><?php echo $value->id; ?></td>
						<td><?php echo ($value->customername)?$value->customername: 'Guest';?></td>
						<td> <?php echo round($value->paytotal, 2); ?></td>
						<td> <?php echo round($value->paidvalue, 2); ?></td>
						<td> <?php echo round($value->due_amount, 2); ?></td>
						<td> <?php echo $value->date;?></td>
						<td>
							<!-- <button type="button" class="btn btn-success btn-sm" data-target="#exampleModal">Details</button> -->
							<button type="button" class="btn btn-primary" onclick="GetCustomerInvoiceDetails(<?php echo $value->id; ?>); customerInvoiceSummery(<?php echo $value->id; ?>); getreturnpaymentAjax(<?php echo $value->id; ?>);" data-toggle="modal" data-target=".detailsmodal" >Details</button>
						</td>
					</tr>
					<?php } ?>
					<tr>						
						<td colspan="5" class="text-center text-danger">Total Due Amount</td>
						<td colspan="3" class="text-danger"> <?php echo $totalamount; ?></td>
					
					</tr>

				</tbody>				
			</table>
			<p><?php echo $links; ?></p>
		</div>
	</div>
</div>
<script>
 $(document).ready(function(){
      $('#save_value').click(function(){
		 // alert(123);
        var val = [];
         $(':checkbox:checked').each(function(i){
           val[i] = $(this).val();
        });
	
	//	alert(val);
		
		  $.post("<?php echo base_url('Posmanager/GetInvoiceDetailsDue'); ?>", {name:val}, function(data){
			 obj = JSON.parse(data);
			 var html = '';
			 var i = 1;
			 obj.forEach(function(value, index){
				 console.log(value);
				// return false;
				//console.log(value[0].id)
				html += '<tr style="cursor:pointer">\
						<td>' + value.id + '</td>\
						<td>' + value.due_amount + '</td>\
						<td>\
							<input type="hidden" name="paymentdue_id[]" value="' + value.id + '"/>\
							<input type="number" name="paymentvalue_'+i+'" value="' + value.due_amount + '" class="form-control" />\
						</td>\
						</tr>\
						';
						i++;
			 });
			
			 $("#duepaymentdetaillist").html(html);
		
		});
	//	html = '';	
	});
     
});
</script>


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
										<th width="15%">Total</th>
									</tr>
								</thead>
								<tbody id="invoiceDetailslist" class="mytable"><tr style="cursor:pointer" data-dismiss="modal">													
								</tbody>
							</table>
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<div class="col-lg-4 col-md-4 col-sm-12"></div>
								<div class="col-lg-8 col-md-8 col-sm-12" style="background: #dbe4ecc2;">
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">Summary</p>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Sub total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span><span id="subtotal_customer">950.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">GST (10%)</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue "> <span><?php echo $currency;?></span>   <span id="gstvalue_customer">95.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Grand Total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span>   <span id="grandtotalvalue_customer">1045.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Discount (<span id="discountpercent_customter">90</span>%)
											</p>
											 
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
										<span><?php echo $currency;?> </span>  <span id="discount_customer">0.00</span>
										</div>
									 
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Payable Total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
											<span><?php echo $currency;?></span> <span id="PayableTotal_customer" class="paytotal">1045.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Change Given</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency; ?></span> <span id="changevalue_customer">0.00</span>
										</div>
									 
									</div>

									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<h4 class="carttext text-danger" style="margin-top: -5px;">Due Amount</h4>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 text-danger">
											<h4 style="margin-top: -5px;"><span><?php echo  $currency; ?></span> <span id="dueamount" >500</span></h4>
										</div>
									 
									</div>

									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-3 col-md-3 col-sm-3">
											<h5 class="carttext text-success">Paid </h5>
										</div>
										<div class="col-lg-9 col-md-9 col-sm-9 cartvalue">
										<table class="table table-bordered">
												<thead>
													<tr class="danger">
														<td scope="col"  style="padding: 2px 20px;">Date</td>
														<td scope="col"  style="padding: 2px 20px;">Amount</td>
													</tr>
													<tr class="success">
														<td style="padding: 2px 20px;" id="pay_date">00-00-00</td>
														<td style="padding: 2px 20px;" id="paidvalue_customer">0.00</td>
													</tr>
												</thead>
												<tbody id="duepaydate">	
													<tr class="success">
														<td style="padding: 2px 20px;">12-06-2018</td>
														<td style="padding: 2px 20px;">5000</td>
													</tr>
													
													
												</tbody>
											 </table>
										</div>
									 
									</div>

		
								</div>
							</div>
						</div>
					</div>
				</div>
				<div style="clear:both"></div>
			</div>
			
      <div class="modal-footer">
	  <input type="hidden" value="" id="invoiceidadded"/>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary " onclick="GetInvoiceDetailsDue()" data-toggle="modal" data-target=".duepayment">Due Payment</button>
		<button class="btn btn-primary" onclick="myFunction()"> <i class="fa fa-print"></i> Print</button>
      </div>
    </div>
  </div>
</div>

<script>
// ********************************************************
		// *                  Get customer invoice detail         *
		// ********************************************************
		function GetCustomerInvoiceDetails(InvoiceId) {
			var html = '';
			
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/GetCustomerInvoiceDetails');?>/" + InvoiceId,
				// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					for (var i = 0; i < data.length; i++) {
						html += '<tr style="cursor:pointer">\
							<td>' + data[i].productname + '</td>\
							<td>' + data[i].qty + '</td>\
							<td>' + data[i].price + '</td>\
							<td>' + data[i].total + '</td>\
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


		function getreturnpaymentAjax(InvoiceId) {
			var html = '';
			
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('Posmanager/GetCustomerInvoiceDetails');?>/" + InvoiceId,
				// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					for (var i = 0; i < data.length; i++) {
						html += '<tr class="success">\
							<td>' + data[i].date + '</td>\
							<td>' + data[i].due_amount + '</td>\
							</tr>\
							'
					}
					$("#duepaydate").html(html);
					html = '';
				},
				failure: function (data) {
					alert(data.d);
				}
			});

		}
		// ********************************************************
		// *                  customerInvoiceSummery              *
		// ********************************************************
		function customerInvoiceSummery(InvoiceId) {
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/customerInvoiceSummery');?>/" + InvoiceId,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					//console.log(data);
					$("#invoiceidadded").attr('value',data.id);
					$("#invoiceid").text(data.id);
					$("#subtotal_customer").text(data.subtotal);
					$("#gstvalue_customer").text(data.gst);
					$("#grandtotalvalue_customer").text(data.GrandTotal);
					$("#discountpercent_customter").text(data.discount_percentage);
					$("#discount_customer").text(data.discount_amount);
					$("#PayableTotal_customer").text(data.paytotal);
					$("#paidvalue_customer").text(data.paidvalue);
					$("#pay_date").text(data.date);
					$("#changevalue_customer").text(data.given_change);
					$("#dueamount").text(data.due_amount);


				},
				failure: function (data) {
					alert(data.d);
				}
			});

		}

</script>


<!-------------------------------------- Due product ------------------>

<div class="modal fade duepayment" id="exampleModal"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="exampleModalLabel">Due Payment</h4>
      </div>
	  <form action="<?php echo base_url('Posmanager/duepaymentInsertGroup/'.$this->uri->segment(3)); ?>" method="post">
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
										<th>Invoice</th>
										<th>Due Price</th>
										<th>Payment</th>
									</tr>
								</thead>								
								<tbody id="duepaymentdetaillist" class="mytable">									
								</tbody>							    
							</table>
						</div>
					</div>
				</div>
				<div style="clear:both"></div>
			</div>
			
      <div class="modal-footer">
	    <button type="submit" class="btn btn-primary"> Submit Payment</button>
        <button type="button" class="btn btn-danger"  data-dismiss="modal">Close</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function GetInvoiceDetailsDue() {	    
	      var idd = $('#invoiceidadded').val();
		  var val = [idd];
		  var html = '';
		  $.post("<?php echo base_url('Posmanager/GetInvoiceDetailsDue'); ?>", {name:val}, function(data){
			 obj = JSON.parse(data);
			 var i = 1;
			 obj.forEach(function(value, index){
				 console.log(value.id);
				 console.log(234);
				return false;
				html += '<tr style="cursor:pointer">\
						<td>' + value.id + '</td>\
						<td>' + value.due_amount + '</td>\
						<td>\
							<input type="hidden" name="paymentdue_id[]" value="' + value.id + '"/>\
							<input type="number" name="paymentvalue_'+i+'" value="' + value.due_amount + '" class="form-control" />\
						</td>\
						</tr>\
						';
					i++;
			 });
			 $("#duepaymentdetaillist").html(html);
				html = '';	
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
