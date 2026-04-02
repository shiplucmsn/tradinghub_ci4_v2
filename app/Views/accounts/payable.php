<link href="<?php echo base_url(); ?>assets/css/accounts.css" rel="stylesheet">

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>

<script type="text/JavaScript">
	function openPage1(pid,tablename,colid)
{
	var b = window.confirm('Are you sure, you want to Delete This ?');
	if(b==true){
		$.ajax({
			   type: "GET",
			   url: '<?php echo base_url()?>administration/deleteData/'+tablename+'/'+colid,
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
<br/>
<div class="right_col" role="main">
<div class="col-xs-12">
<div class="box"><br/>
<div class="box-body">

<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#11b8c1;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo $sumvalue->totalAmount; ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Total Invoice</h5>
            </div>
        </div>							
    </div>
</div>
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#09b549;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo $sumvalue->totalPaidAmount; ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Receivable Amount</h5>
            </div>
        </div>
        
    </div>
</div>
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#766aed;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo $sumvalue->totalPaidAmount; ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Cash On Hand</h5>
            </div>
        </div>
        
    </div>
</div>
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding-right: 3px; padding-left: 6px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <div class="row" style="color:#fb9d3b;">
                <div class="col-xs-3">
                <i class="fa fa-th-list fa-3x" aria-hidden="true"></i>
                </div>
                <div class="col-xs-9 text-right">
                    <div class="huge"><?php echo ($sumvalue->totalAmount - $sumvalue->totalPaidAmount); ?></div>								
                </div>
                <div style="clear:both"></div>
                <h5 class="hugefontsize text-center">Over Due</h5>
            </div>
        </div>        
    </div>
</div>

<div class="row">                     
 <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">
                  <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="tab" role="tabpanel">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">                           
                                    <li  class="active"><a href="<?php echo base_url('AccountController/payable');?>"><img src="<?php echo base_url('assets/icons/guest-male.png'); ?>" width="24"> Cash Payable <span class="label label-info pull-right" id="sent"></span></a></li> 
                                    <li><a href="<?php echo base_url('AccountController/payableBank');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank Payable <span class="label label-info pull-right" id="sent"></span></a></li> 
                                    <li><a href="<?php echo base_url('Payroll/makePayroll');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Payroll <span class="label label-info pull-right" id="sent"></span></a></li> 
                                </ul>
                            
                            </div>
                        </div>
                    </div>
                </div>

                  Payable List  <a href="<?php echo base_url("AccountController/addPayable"); ?>" class="btn btn-success pull-right"><i class="fa fa-plus"></i> Add Payable </a>         
					</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                 <!-------------- start searching --------------->
                 <?php 
                $catid = $this->input->get('catId');
                $search = $this->input->get('search');
                ?>
                <form method="get">
                <div class="col-md-12" style="padding: 0;">
                    <div class="col-md-3"></div>
                    <div class="col-md-5 row">
                        <input type="text" class="form-control" value="<?php echo $search; ?>" placeholder="SEARCH FORM HERE" value="" name="search">
                    </div> 
                    <div class="col-md-3">
                    <select class="form-control"  name="catId">
                            <option value="">-- Select Category --</option> 
                            <?php                              
                            foreach($categorydata as $value){
                                if($catid == $value->id){
                                ?>
                                <option selected value="<?php echo $value->id ?>"> <?php echo $value->cat_name ?> </option>
                                <?php }else{ ?>
                                <option value="<?php echo $value->id ?>"> <?php echo $value->cat_name ?> </option>
                            <?php }} ?>                            
                        </select>
                    </div>
                    
                    <div class="col-md-1 row">
                        <input type="submit" class="btn btn-info" value="Search">
                    </div>
                </div>
                </form>
            <!-------------- end searching --------------->
                <div style="width:70%"><?php echo session()->getFlashdata('successMsg');?></div>
				<div class="bs-example" data-example-id="condensed-table">
					<table class="table table-condensed">
					<thead>
						<tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Chart Of Account</th>
                            <th>Remarks</th>                            
                            <th>Amount</th>
                            <th>paid</th>
                            <th class="text-danger">Due</th>
                            <th>Supplier</th>
                            <th>Employee</th>
                            <th>Actions</th>
						</tr>
					</thead>
					<tbody>
                    <?php 
                    $uri = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                    $i = 1;
                    foreach($payabledata as $value){ 
                        $duevalue = ($value->amount - $value->paidAmount); 
                        ?>
						<tr>
						<th scope="row"><?php echo $i+$uri; ?></th>
						<td><?php echo $value->accountName; ?></td>
						<td><?php echo $value->acRemarks; ?></td>
						<td><?php echo $value->remarks; ?></td>
						<td><?php echo $value->amount; ?></td>
						<td><?php echo $value->paidAmount; ?></td>					
						<td class="text-danger"><?php echo $duevalue; ?></td>
                        <td><?php echo $value->compnayname; ?></td>
						<td><?php echo $value->username; ?></td>
						<td>
                            <?php
                            if($duevalue>0){ 
                            ?>
                            <a href="#" data-toggle="modal" onclick="popupvalue(<?php echo $value->id; ?>,<?php echo $duevalue; ?>)"  data-target=".myModal" class="btn btn-primary btn-sm popupvalue" data-placement="top" data-toggle="tooltip" data-original-title="Pay Now">Pay Now</a>
                            <?php }else{ ?>
                            <button class="btn btn-success btn-sm">Paid</button>
                            <?php } ?>
                            <a href="<?php echo base_url("AccountController/addPayable/").$value->id; ?>" class="btn btn-info btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Edit"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                            <a href="<?php echo base_url("AccountController/payableInvoice/").$value->id; ?>" class="btn btn-info btn-sm" data-placement="top" data-toggle="tooltip" data-original-title="Invoice">Invoice</a>
                            <a href="#" onclick="ajaxDelete(<?php echo $value->id; ?>,'account_payable','id',0);" class="btn btn-danger btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Delete"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
                        </td>
						</tr>
                    <?php 
                $i++;
                } ?>								
                </tbody>
                </table>
                <p><?php echo $links; ?></p>
				</div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
			<!---------------------- Start Modal ------------------>
				
    <!-- Modal -->
    
    <div class="modal fade-scale myModal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <form method="post"  action="<?php echo base_url("AccountController/payableDue"); ?>">
      <script>
        function popupvalue(id, amount){
            setTimeout(() => {
                $("#amountvalue").html(amount);
                $("#amount").val(amount);
                $("#payId").val(id);
            }, 1000);
           
            
        }
        function amountValueChange(){
           // alert(123);
            var order_qty = $("#amountvalue").text();
                var qtyy = $("#amount").val();
              //  console.log(qtyy);
                if(Number(order_qty)>= Number(qtyy)){
                    qty = qtyy;
                }else{
                    qty = order_qty;
                }
                $("#amount").val(qty);
        }
        </script>
        <div class="modal-dialog" role="document">
          
            <div class="modal-content">
            <div class="modal-header" style="padding: 20px 20px 0px; border-bottom: 1px solid #CDDC39;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <span style="font-size:18px; " class="modal-title" id="myModalLabel">Pay Now</span>
				<p class="text-danger">Due Amount: $<span id="amountvalue"></span></p>
            </div>
            <div class="modal-body">
                <div class="col-lg-12 col-md-12 col-sm-12">                    
					<div class="form-group">
                        <input type="hidden" value="" id="payId" name="payId"/>
                        <label for="name">Amount <span class="text-danger">*</span></label>
                        <input required type="text" onkeyup="amountValueChange()" class="form-control" id="amount" value="0" name="amount" placeholder="Receivable Amount">
                    </div>
                     <div class="form-group">
                        <label for="name">Date <span class="text-danger">*</span></label>
                        <input type="text" class="form-control meterialDate" name="paymentDate" value="<?php echo date("d-m-Y"); ?>" placeholder="Payment Date">
                    </div>
					 <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks"></textarea>
                    </div>
                </div>
				<div style="clear:both"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Pay Now</button>
            </div>
            </div>
            
        </div>
        </form>
    </div>
        
        <script>
        $("#customerform" ).submit(function( event ) {         
            axios({
            method: 'post',
            url: "<?php //echo base_url('posmanager/createCustomerInsert'); ?>",
            data: new FormData(this),
            })
            .then(function (response) {
                if(response.data == 'exists'){
                    toastr.warning('Customer Already Exists!')
                }
                if(response.data == 'picturepro'){
                    toastr.warning('Please upload (jpg, png, JPEG) file')
                }
                if(response.data == 'success'){
                    toastr.success(' Customer Added success fully', {timeOut: 5000});
                   // $("#example").ajax.reload();
                   setTimeout(() => {
                    location.reload(); 
                   }, 1000);
                    $("#customerform")[0].reset();
                    $('#myModal').modal('hide');
                }
                if(response.data == 'empty'){
                    toastr.error('Please fill up required field!')
                }
               
            });

            event.preventDefault();
        });

    
    </script>
<!---------------------- End Modal ------------------>

        </div>
    </div>
</div>

    </div>

</div>
