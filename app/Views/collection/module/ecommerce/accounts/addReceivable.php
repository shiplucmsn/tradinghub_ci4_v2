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
    <div class="box-body"><br/>
        <div class="row">
                    
        <div class="col-md-9">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">
                  <a href="<?php echo base_url("AccountController/receivable"); ?>" class="btn btn-info btn-sm"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>   Reveivable Amount                       
					</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                <div class="col-md-9">
                    <?php 
                      $catid = ($receivedata)? $receivedata->cat_id: 0;
                      $type_id = ($receivedata)? $receivedata->type_id: 0;
                      $name_id = ($receivedata)? $receivedata->name_id: 0;
                      $chartId = ($receivedata)? $receivedata->chart_id: 0;
                    ?>
                        <form role="form" method="post" enctype="multipart/form-data">
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Category Name <span class="text-danger">*</span>
                        </label>    
                          <select required class="form-control"  name="cat_id" id="cat_id">
                          <option value="0">-- Select Category Name --</option>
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
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Account Type <span class="text-danger">*</span>
                        </label>    
                        <select required class="form-control"  name="type_id" id="type_id">
                            <option value="">-- Select Account type --</option>
                            <?php                              
                               foreach($typedata as $value){
                                   if($type_id == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->type_name ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->type_name ?> </option>
                               <?php }} ?>
                            </select>                                      
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Select Account Name <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control" required name="name_id" id="name_id">
                          <option value="">-- Select Account Name --</option>
                            <?php                              
                               foreach($namedata as $value){
                                   if($name_id == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->accountName ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->accountName ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>

                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Select Chart Of Account <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control" required name="chart_id" id="chart_id">
                          <option value="">-- Chart Of Account --</option>
                            <?php                              
                               foreach($chartdataCat as $value){
                                   if($chartId == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->remarks ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->remarks ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>
                        <div class="form-group">
                            <label class="radio-inline">
                            <input type="radio" name="optradio" checked onclick="optionvalueGet(0)" value="0">Supplier
                            </label>
                            <label class="radio-inline">
                            <input type="radio" name="optradio" onclick="optionvalueGet(1)" value="1">Employee
                            </label>
                        </div>
                        <script>
                        function optionvalueGet(id){
                           if(id === 1){
                            $("#chooseEmployee").show();
                            $("#chooseSupplier").hide();
                           }else{
                            //console.log(id);
                            $("#chooseSupplier").show();
                            $("#chooseEmployee").hide();
                            
                           }
                        }
                        </script>

                        <div class="form-group" id="chooseSupplier">                        
                        <label for="namea" class="control-label">
                                Select Supplier <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control" required name="supplier_id" id="supplier_id">
                          <option value="">-- Select Supplier --</option>
                            <?php                              
                               foreach($chartdataCat as $value){
                                   if($chartId == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->remarks ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->remarks ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>

                        <div class="form-group" id="chooseEmployee" style="display:none">                        
                        <label for="namea" class="control-label">
                                Select Employee <span class="text-danger">*</span>
                        </label>    
                        <select class="form-control" required name="employee_id" id="employee_id">
                          <option value="">-- Select Employee --</option>
                            <?php                              
                               foreach($chartdataCat as $value){
                                   if($chartId == $value->id){
                                   ?>
                                  <option selected value="<?php echo $value->id ?>"> <?php echo $value->remarks ?> </option>
                                   <?php }else{ ?>
                                  <option value="<?php echo $value->id ?>"> <?php echo $value->remarks ?> </option>
                               <?php }} ?>
                            </select>                                       
                        </div>

                        <div class="form-group">
                            <label for="name"> Date <span class="text-danger">*</span></label>
                            <input required type="hidden" class="form-control" id="receiveId" name="receiveId" value="<?php echo ($receivedata)? $receivedata->id: ''; ?>"> 
                            <input type="text" required name="appointDate" class="form-control floating-label meterialDate" placeholder="Date" value="<?php echo ($receivedata)? $receivedata->appointDate: ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="name">Amount <span class="text-danger">*</span></label>                            
                            <input type="number" required name="amount" class="form-control floating-label" placeholder="Amount" value="<?php echo ($receivedata)? $receivedata->amount: ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="name">Paid </label>                            
                            <input type="number" name="paidAmount" class="form-control floating-label" placeholder="Paid Amount" value="<?php echo ($receivedata)? $receivedata->paidAmount: ''; ?>">
                        </div>
                     
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Remarks 
                         </label>                      
                                <textarea class="form-control" name="remarks"><?php echo ($receivedata)? $receivedata->remarks: ''; ?></textarea>
                        </div>

                        <div class="form-group">
                                <input type="submit" class="btn btn-primary" value="Create Receivable">                      
                        </div>
                        </form>
                    </div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
        </div>
    </div>
</div>

<script type="text/javascript">
    $("#cat_id").change(function(){
        var catId = $(this).val();
        $("#loadingpage").show();
        axios.post("<?php echo base_url('AccountController/ajaxAccountType/'); ?>"+catId).then(function(res){      
             var obj = res.data;
             var data = `<option value="0">-- Select Account type --</option>`;
             obj.forEach(function(val,ind){
                data += `<option  value="${val.id}"> ${val.type_name} </option>`;
             })
            $("#type_id").html(data);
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
