<div>
<style>
.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 12px 20px;
    line-height: 0.9384616;
    vertical-align: top;
    border-top: 1px solid #ddd;
}
.table{ margin-bottom: 0px; }
address{
	color:#5a5b5f;
}
strong{color:#5a5b5f;}
P{color:#5a5b5f;}
tr>td{color:#5a5b5f;}
h2{color:#59607b;}
h1{color:#59607b;}
</style>
<br>
<form method="post" action="<?php echo base_url('posmanager/duepaymentInsert'); ?>">

	<div style="clear:both"></div>
	<div class="row">
	<div class="col-md-12 col-sm-12" >
		<div class="x_content">                  
			<div class="container">
				<div class="col-sm-12">			
					<div class="col-sm-12" style="padding:0; margin:0">
						<div class="printhide">
							<!-- <a class="pull-right" data-toggle="modal" data-target="#myModal"><i class="fa fa-print"></i> PDF Send Email</a> -->
							<!-- <a class="pull-right btn-sm btn-default" onclick="invoiceprint()"><i class="fa fa-print"></i> Print</a>  <a href="<?php echo base_url('posmanager/invoicereport'); ?>" class="pull-right btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>  -->
							<!-- Modal -->
						</div>
						<script>
						function invoiceprint(){
							window.print();
							
						}
						</script>
						<style>
						@media print
							{    
								.printleft
								{
									display: none !important;
								}
								.nav_menu
								{
									display: none !important;
								}
								.printhide
								{
									display: none !important;
								}
							}
						</style>
					<!-- <h1 class="text-center text-danger" style="color: #D84315; text-align:center;"><strong> TAX Quotation </strong></h1> -->
			<!--------------------------  Logo Company Name --------------->
			       
				   <div class="col-md-12">
					<h1 class="row" style="color: #5a5b5f; font-size:17px;"><img src="<?php echo base_url('uploads/images/company/').$companyinfo->logo; ?>" alt="" style="width:120px; height:auto;"> <br/><b>CMSN NETWORK SOLUTINS </b></p>
					</div>
					
					

			<!--------------------------  Quotation part --------------->
					<div class="col-md-12">
					<h1 class="row" style="color: #59607b; font-size:35px;"><b>Quotation </b></h1>
					</div>
					
					<div style="clear:both"></div>
							<address> 
								<?php 
								// print "<pre>";
								// print_r($companyinfo);
								echo $companyinfo->address;
								?>
								<br/>
								Email :	<?php echo $companyinfo->email; ?>
								                          
						   </address>
					</div>
					<div class="col-sm-12 row" style="width:100%;">
					<div class="col-sm-4 col-md-4" style="width:33%;">
						<h2 style="color: #59607b;"><strong>Quotation To </strong></h2>
						<table  cellspacing="1" cellpadding="1">
								<!-------------------- Shipping Information -------------->
								<tbody>
								<tr>
                                   <td>Customer ID: </td>
									<td>
										<input type="text" class="form-control" placeholder="CustomerID" name="customerid"/>
									</td>
								</tr>
								<tr>
                                   <td>Customer Name: </td>
									<td>
									<input type="text" class="form-control" placeholder="Customer Name" name="customerid"/>
									</td>
								</tr>
                                <tr>
                                   <td>Mobile Number: </td>
									<td>
									<input type="text" class="form-control" placeholder="Mobile Number" name="customerid"/>
									</td>
								</tr>
                                <tr>
                                   <td>Bill TO: </td>
									<td>
									<input type="text" class="form-control" placeholder="Bill TO" name="customerid"/>
									</td>
								</tr>									
							</tbody>
							</table>
					</div>
					<div class="col-sm-4 col-md-4" style="width:33%;">
						<h2 style="color: #59607b;"><strong>Enter Banking Information </strong></h2>
						<table  width="100%" border="0" cellspacing="1" cellpadding="1">
									<!-------------------- Shipping Information -------------->
									<tbody>
									<tr>
										<td>
											<select class="form-control">
                                                <option> Select Bank </option>
                                                <option> Brac Bank LTD </option>
                                                <option> Dutch Bank LTD </option>
                                                <option> Dhaka Bank LTD </option>
                                                <option> Standart chartrated Bank LTD </option>
                                            </select>
										</td>
									</tr>
                                    
                                    <tr>
										<td>
                                        <input type="text" class="form-control" placeholder="Acount Number" name="customerid"/>
										</td>
									</tr>
																	
								</tbody>
						</table>
					</div>
                  
                    <div class="col-sm-4 col-md-4" style="width:33%;">
						<table width="100%" cellspacing="1" cellpadding="1">
								<!-------------------- Shipping Information -------------->
                                <br/><br>
								<tbody>
								<tr>
                                    <td>Quotation Number: </td>
									<td>
										<input type="text" class="form-control" placeholder="Quotation Number" name="customerid"/>
									</td>
								</tr>
								<tr>
                                <td>Quotation Date: </td>
									<td>
									<input type="text" class="form-control" placeholder="Quotation Date" name="customerid"/>
									</td>
								</tr>
                                <tr>
                                <td>Payment Term: </td>
									<td>
									<input type="text" class="form-control" placeholder="Payment Term" name="customerid"/>
									</td>
								</tr>
                                <tr>
                                <td>Payment Date: </td>
									<td>
									<input type="text" class="form-control" placeholder="Payment Date" name="customerid"/>
									</td>
								</tr>									
							</tbody>
							</table>
					</div>
					
					</div>
				</div>					
			   <div style="clear:both"></div><br/>
			   <input type="hidden" name="paymentdue_id[]" id="invoiceidvalue" value="<?php echo ($invoicedata)? $invoicedata->id: ''; ?>"/>
			   <script>
		function loadinvoiceajax(id){
		var	val = [id];
		   /* only sales data */
			$.post("<?php echo base_url('posmanager/GetInvoiceDetailsDue'); ?>", {name:val}, function(res){
				//console.log(res);
				obj = JSON.parse(res);
				obj.forEach(function(value, index){
					$("#subtotal").html(value.subtotal);
					$("#gst").html(value.gst);
					$("#paidamount").html(value.paidvalue);
					$("#dueamount").html(value.due_amount);
					$("#totalduevalue").html(value.due_amount);
					$("#invoiceid").html(value.id);
					$("#invoiceidvalue").val(value.id);
					$("#paymentdatetop").html(value.date);
					$("#paymentdate").html(value.date);
					$("#duedata").html(value.date);
					//console.log(value);
				});
			
			});
		  /* sales product data */
		  $.post("<?php echo base_url('posmanager/getSellDataInvoiceProduct'); ?>", {name:val}, function(res){
				//console.log(res);
				obj = JSON.parse(res);
				var html = '';
				var i = 1;
			//	console.log(obj);
				obj.forEach(function(value, index){
					value.forEach(function(val, ind){
						//console.log(val);
						html += `<tr>							
							<td colspan="1">${val.id}</td>
							<td colspan="1">${val.productname} </td>
							<td colspan="1">${val.price}</td>
							<td colspan="1">${val.total}</td>
						</tr>`;
					});
					//console.log(value[0].id)
			
						i++;
			 });
			//console.log(html);
			 $("#viewproductdetails").html(html);

			//});
		});
			//console.log(id);
		}
		function customerdetails(id){
			var	val = [id];
			$.post("<?php echo base_url('posmanager/customerdetails'); ?>", {name:val}, function(res){
				//console.log(res);
				obj = JSON.parse(res);
				obj.forEach(function(value, index){
					$("#customername").val(value.customername);
					$("#customernamebill").html(value.customername);
					$("#customeraddress").html(value.customeraddress);
					// $("#gst").html(value.gst);
					// $("#paidamount").html(value.paidvalue);
					// $("#dueamount").html(value.due_amount);
					// $("#totalduevalue").html(value.due_amount);
					//console.log(value);
				});
			
			});
		}
		</script>
        <div style="clear:both"></div>
              <a class="btn-sm btn-primary pull-right" onclick="addrows()"><i class="fa fa-plus"></i> Add Rows</a>
              <div style="clear:both"></div><br/>
				<div class="responsive">
					<table class="table">
					   <tr>   
						 <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;"> <b>Product</b></th>                                
						 <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;"> <b> QTY </b></th>                                
						 <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">  <b>Price </b></th>                                
						 <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">  <b> Amount </b></th> 							
						</tr>
						<tbody id="viewproductdetails">
						 <tr>							
							<td colspan="1"><input type="text" class="form-control" name="product_name[]" placeholder="Product Name"/></td>
							<td colspan="1"><input type="text" class="form-control" name="qty[]" placeholder="QTY"/></td>
							<td colspan="1"><input type="text" class="form-control" name="price[]" placeholder="Price"/></td>
							<td colspan="1"><input type="text" class="form-control" name="Amount[]" placeholder="Amount"/></td>
						</tr>
						</tbody>
                        <script>
                        function addrows(){
                           $("#viewproductdetails").append(`<tr>							
							<td colspan="1"><input type="text" class="form-control" name="product_name[]" placeholder="Product Name"/></td>
							<td colspan="1"><input type="text" class="form-control" name="qty[]" placeholder="QTY"/></td>
							<td colspan="1"><input type="text" class="form-control" name="price[]" placeholder="Price"/></td>
							<td colspan="1"><input type="text" class="form-control" name="Amount[]" placeholder="Amount"/></td>
						</tr>`);
                          // console.log(21233);
                        }
                        
                        </script>
				    	<tr>
							<td colspan="2" style="border-top: 0px solid #ddd;"></td>
							<td colspan="1">Sub Total</td>
							<td colspan="1" id="subtotal"><input type="text" class="form-control" placeholder="Sub Total" /></td>
						</tr>
						<tr>
							<td colspan="2" style="border-top: 0px solid #ddd;"></td>
							<td colspan="1">GST (TAX)</td>
							<td colspan="1" id="gst"><input type="text" class="form-control" placeholder="GST" /></td>
						</tr>
						<tr>
							<td colspan="2" style="border-top: 0px solid #ddd;"></td>
							<td colspan="1">Paid Amount</td>
							<td colspan="1" id="paidamount"><input type="text" class="form-control" placeholder="Paid Total" /></td>
						</tr>
						<tr>
							<td colspan="2" style="border-top: 0px solid #ddd;"></td>
							<td colspan="1">Due Amount</td>
							<td colspan="1" id="dueamount"><input type="text" class="form-control" placeholder="Due Total" /></td>
						</tr>
					</table>
				
				
				</div>
				<hr>
				
				</div>				
			</div>
		</div>	
	 </div>

		
		<style>
		.input-lg{
			height: 60px;
    		font-size: 20px;
			}
		</style>
		
	</div>
	</form>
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
				//console.log(value[0].id)
				html += '<tr style="cursor:pointer">\
						<td>' + value[0].id + '</td>\
						<td>' + value[0].due_amount + '</td>\
						<td>\
							<input type="hidden" name="paymentdue_id[]" value="' + value[0].id + '"/>\
							<input type="number" name="paymentvalue_'+i+'" value="' + value[0].due_amount + '" class="form-control" />\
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
        <h4 class="modal-title" id="exampleModalLabel">Quotation Details (<span id="invoiceid"> </span>)</h4>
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
		// *                  Get customer Quotation detail         *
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
	  <form action="<?php echo base_url('posmanager/duepaymentInsert'); ?>" method="post">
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
										<th>Quotation</th>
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
				html += '<tr style="cursor:pointer">\
						<td>' + value[0].id + '</td>\
						<td>' + value[0].due_amount + '</td>\
						<td>\
							<input type="hidden" name="paymentdue_id[]" value="' + value[0].id + '"/>\
							<input type="number" name="paymentvalue_'+i+'" value="' + value[0].due_amount + '" class="form-control" />\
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
	// *                    Sales Quotation search              *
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
