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
</script><br/>
<div class="right_col" role="main">
<div class="col-xs-12">
<div class="box">
    <div class="box-body">
        <div class="container">           
                <div class="col-md-8">
                    <div class="tab" role="tabpanel">
                        <!-- Nav tabs -->
                        <!-- <ul class="nav nav-tabs" role="tablist">                           
                            <li><a href="<?php echo base_url('AccountController/addPayable');?>"><img src="<?php echo base_url('assets/icons/guest-male.png'); ?>" width="24"> Cash Payable <span class="label label-info pull-right" id="sent"></span></a></li> 
                            <li class="active"><a href="<?php echo base_url('AccountController/addPayableBank');?>"><img src="<?php echo base_url('assets/icons/bank.png'); ?>" width="24"> Bank Payable <span class="label label-info pull-right" id="sent"></span></a></li> 
                        </ul> -->
                </div>
        </div>       
        </div>  <br/>       
        <div class="col-md-11">
              <div class="box box-primary">
                <div class="box-header with-border col-md-12">
                  <h3 class="box-title col-md-12 input-lg">
                   <a href="<?php echo base_url("AccountController/payableBank"); ?>" class="btn btn-info btn-sm"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>   Bank Deposit And  Withdraw                        
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="clear:both"></div>
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                <div style="clear:both"></div>
                <div class="col-md-12">
                    <?php 
                      $bankId = ($payabledata)? $payabledata->bank_id: 0;
                      $chequeId = ($payabledata)? $payabledata->cheque_id: 0;
                      $depo_with_cat = ($payabledata)? $payabledata->depo_with_cat: 0;
                    ?>
                        <form role="form" method="post" enctype="multipart/form-data">
                        <div class="col-md-6">
                        


                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Bank Name, Account Number, Type of Bank, Branch Name<span class="text-danger">*</span>
                        </label>    
                          <select required class="form-control  input-lg"  name="bank_id" id="bank_id">
                          <option value="">-- Choose Bank  --</option>
                            <?php                              
                               foreach($bankdata as $value){
                                   if($bankId == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->bank_name; ?>, <?php echo $value->account_number; ?>, <?php echo $value->type_of_bank; ?>, <?php echo $value->branch_name; ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->bank_name; ?>, <?php echo $value->account_number; ?>, <?php echo $value->type_of_bank; ?>, <?php echo $value->branch_name; ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>

                        <div class="form-group">
                            <label class="radio-inline">
                            <input type="radio" name="depo_with_cat" <?php echo ($depo_with_cat == 0)? 'checked': ''; ?>  onclick="optionvalueGet(0)" value="0">Deposit
                            </label>
                            <label class="radio-inline">
                            <input type="radio" name="depo_with_cat" <?php echo ($depo_with_cat == 1)? 'checked': ''; ?> onclick="optionvalueGet(1)" value="1">Withdraw
                            </label>
                        </div>
                        <script>
                        function optionvalueGet(id){
                           if(id === 1){
                            $("#chooseChequeNumber").show(1000);                            
                           }else{                           
                            $("#chooseChequeNumber").hide(1000);
                            
                           }
                           var order_qty = $("#amountvalue").text();
                           var qtyy = $("#amount").text();
                            if(Number(order_qty)>= Number(qtyy)){
                                qty = qtyy;
                            }else{
                                qty = order_qty;
                            }
                        }
                        </script>

                        
                        <div class="form-group" id="chooseChequeNumber" style="display:<?php echo ($depo_with_cat == 1)? 'block': 'none'; ?>">                        
                        <label for="namea" class="control-label">
                            Cheque Number<span class="text-danger">*</span>
                        </label>    
                          <select class="form-control  input-lg"  name="cheque_id" id="chequeId">
                         <option value="0">-- Select Cheque Number  --</option>
                             <!--   <?php                              
                                // foreach($chequedata as $value){
                                //  if($chequeId == $value->id){
                                   ?>
                                  <option selected value="<?php //echo $value->id ?>"> <?php //echo $value->cheque_number; ?> </option>
                                   <?php //}else{ ?>
                                  <option value="<?php //echo $value->id ?>"> <?php //echo $value->cheque_number; ?> </option>
                               <?php //}} ?> -->
                            </select>                                       
                        </div>
                        
                        <div class="form-group">
                            <label for="name" class="control-label"> Date <span class="text-danger">*</span></label>
                            <input required type="hidden" class="form-control" id="payableid" name="payableid" value="<?php echo ($payabledata)? $payabledata->id: ''; ?>"> 
                            <input type="text" required name="appointDate" class="form-control  input-lg floating-label meterialDate" placeholder="Date" value="<?php echo ($payabledata)? $payabledata->appointDate: ''; ?>">
                        </div>
                        <div class="form-group">  
                           <?php 
                            $debit = '';
                            $credit = '';
                           if($payabledata){
                               if($payabledata->debitCredit == "Debit"){
                                   $debit = "selected";
                               }
                               if($payabledata->debitCredit == "Credit"){
                                   $credit = "selected";
                               }
                           }
                             
                            ?>                      
                            <label for="namea" class="control-label">
                            Choose Options <span class="text-danger">*</span>
                            </label>    
                            <select class="form-control input-lg" name="debitCredit" id="debit">
                              <option <?php echo $debit; ?> value="Debit">Debit</option>                            
                              <option <?php echo $credit; ?> value="Credit">Credit</option>                            
                            </select>                                       
                        </div>

                        </div>


                        <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Amount <span class="text-danger">*</span></label>                            
                            <input type="number" required name="amount" class="form-control floating-label input-lg" placeholder="Amount" value="<?php echo ($payabledata)? $payabledata->amount: ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="name" class="control-label">Paid </label>                            
                            <input type="number" name="paidAmount" class="form-control floating- input-lg" placeholder="Paid Amount" value="<?php echo ($payabledata)? $payabledata->paidAmount: ''; ?>">
                        </div>
                     
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Remarks 
                         </label>                      
                                <textarea class="form-control" rows="5" name="remarks"><?php echo ($payabledata)? $payabledata->remarks: ''; ?></textarea>
                        </div>

                        <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-lg pull-right"><span class="glyphicon glyphicon-saved" aria-hidden="true"></span> Create Payable</button>
                                <!-- <input type="submit" class="btn btn-primary btn-lg pull-right" value="Create Payable">                       -->
                        </div>
                        </div>
                        </form>
                    </div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
        </div>
    </div>
</div>
<style>
select.input-lg {
    height: 48px !important;
    color:#607D8B;
    line-height: 40px;
}
.input-lg {
    height: 48px !important;
    color:#607D8B;
    font-size: 20px;
}
.control-label{
    color:#3f6171;
}
.radio-inline{
    font-size:14px;
    color: #607D8B;
    font-weight: 600;
}
</style>

<script type="text/javascript">
    $("#bank_id").change(function(){
        var bankId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxChequeNumber/'); ?>"+bankId).then(function(res){      
             var obj = res.data;
             var data = `<option value="">-- Select Cheque Number --</option>`;
             obj.forEach(function(val,ind){
                data += `<option  class="${val.color}"  value="${val.id}"> ${val.cheque_number} </option>`;
             })
            $("#chequeId").html(data);
            $("#loadingpage").hide();
        });
    });

    $("#type_id").change(function(){
        var typeId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxAccountName/'); ?>"+typeId).then(function(res){
            var obj = res.data;
             var dat = `<option value="0">-- Select Account Name --</option>`;
             obj.forEach(function(val,ind){
                dat += `<option value="${val.id}"> ${val.accountName} </option>`;
             })
            $("#name_id").html(dat);
            $("#loadingpage").hide();
        });
    });

    $("#name_id").change(function(){
        var typeId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxAccountChart/'); ?>"+typeId).then(function(res){
            var obj = res.data;
             var dat = `<option value="0">-- Select Account Name --</option>`;
             obj.forEach(function(val,ind){
                dat += `<option value="${val.id}"> ${val.remarks} </option>`;
             })
            $("#chart_id").html(dat);
            $("#loadingpage").hide();
        });
    });
    
    $('#all').click(function() {
        if(!$('.checkbox').is(':checked'))
            $('.checkbox').prop('checked', true)
        else
            $('.checkbox').prop('checked', false);
    });
    $('.fav').click(function () {
        var id = $(this).attr('value');
        $.ajax({
            type: 'POST',
            url: "http://localhost/limpid/conversation/fav_status",
            data: "id=" + id,
            dataType: "html",
            success: function(data) {
                window.location.href = data;
            }
        });
    });
    

    $('#refresh').click(function(){
        location.reload();
    });

</script>

    <script>
        $('#delete_submit').click(function() {
            var conversations = "";
            var result = [];
            $('input:checkbox.checkbox').each(function (index) {
                 conversations = (this.checked ? $(this).attr('id') : "");
                 result.push(conversations);

            });
            if (result.lenth!=0) {
                    $.ajax({
                    type: 'POST',
                    url: "http://localhost/limpid/conversation/delete_conversation",
                    data: "id=" + result,
                    dataType: "html",
                    success: function(data) {
                        location.reload();
                    }
                });
            }
        });
    </script>
    </div>

</div>
