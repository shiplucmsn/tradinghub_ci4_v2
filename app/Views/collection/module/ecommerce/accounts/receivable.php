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
                  Receivable List  <a href="<?php echo base_url("AccountController/addReceiveable"); ?>" class="btn btn-success pull-right"><i class="fa fa-plus"></i> Add Receivable</a>         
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
                            <th>Account Type</th>
                            <th>Account Name</th>
                            <th>Chart Of Account</th>
                            <th>Remarks</th>
                            <th>Amount</th>
                            <th>paid</th>
                            <th class="text-danger">Due</th>
                            <th>Actions</th>
						</tr>
					</thead>
					<tbody>
                    <?php 
                    $uri = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                    $i = 1;
                    foreach($receivedata as $value){ 
                   
                        ?>
						<tr>
						<th scope="row"><?php echo $i+$uri; ?></th>
						<td><?php echo $value->cat_name; ?></td>
						<td><?php echo $value->type_name; ?></td>
						<td><?php echo $value->accountName; ?></td>
						<td><?php echo $value->acRemarks; ?></td>
						<td><?php echo $value->remarks; ?></td>
						<td><?php echo $value->amount; ?></td>
						<td><?php echo $value->paidAmount; ?></td>
						<td class="text-danger"><?php echo ($value->amount - $value->paidAmount); ?></td>
						<td>
                        <a href="#" data-toggle="modal" data-target=".myModal" class="btn btn-primary btn-sm " data-placement="top" data-toggle="tooltip" data-original-title="Pay Now">Pay Now</a>
                            <a href="<?php echo base_url("AccountController/addReceiveable/").$value->id; ?>" class="btn btn-info btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Edit"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                            <a href="#" onclick="ajaxDelete(<?php echo $value->id; ?>,'account_receivable','id',0);" class="btn btn-danger btn-sm  btn-circle mrg" data-placement="top" data-toggle="tooltip" data-original-title="Delete"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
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
        <div class="modal-dialog" role="document">
            <form method="post" id="customerform">
            <div class="modal-content">
            <div class="modal-header" style="padding: 20px 20px 0px; border-bottom: 1px solid #CDDC39;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <span style="font-size:18px; " class="modal-title" id="myModalLabel">Pay Now</span>
				<p class="text-danger">Due Amount: $200</p>
            </div>
            <div class="modal-body">
                <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="form-group">
                        <label for="name">Receiver Name <span class="text-danger">*</span></label>
                        <input required type="text" class="form-control" id="customername" name="customername" placeholder="Receiver Name">
                    </div>
					<div class="form-group">
                        <label for="name">Amount <span class="text-danger">*</span></label>
                        <input required type="number" class="form-control" id="amount" value="200" name="amount" placeholder="Receivable Amount">
                    </div>
                     <div class="form-group">
                        <label for="name">Payment Date <span class="text-danger">*</span></label>
                        <input type="text" class="form-control meterialDate" name="paymentDate" placeholder="Payment Date">
                    </div>
					 <div class="form-group">
                        <label for="remarks">Remarks One</label>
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
            </form>
        </div>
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
