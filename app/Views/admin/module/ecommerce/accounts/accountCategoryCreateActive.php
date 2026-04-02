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

<?php 
if($categorydata){
    $debit = $categorydata->debit;
    $credit = $categorydata->credit;
    $reportType = $categorydata->reportType;
}else{
    $debit = '';
    $credit = '';
    $reportType = '';
}
?>

<div class="box">
    <div class="box-body"><br/>
        <div class="row">                     
        <div class="col-md-11">
              <div class="box box-primary">            
                <div class="box-header with-border">
                  <h3 class="box-title control-label">
                  <a class="btn btn-info btn-sm" href="<?php echo base_url('AccountController/accountCategoryActive'); ?>"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>                        
                  Create Category<small><i> Create an Account Category form here.</i></small>         
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-8">                    
                        <form role="form" method="post" enctype="multipart/form-data">                       

                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Category Name <span class="text-danger">*</span>
                         </label>                      
                                <input required type="hidden" class="form-control" id="cat_id" name="cat_id" value="<?php echo ($categorydata)? $categorydata->id: ''; ?>">                        
                                <input required type="text" class="form-control input-lg" id="categoryName" name="categoryName" value="<?php echo ($categorydata)? $categorydata->cat_name: ''; ?>">                        
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">
                                Code Number 
                         </label>
                                <input type="text" placeholder="Code Number" class="form-control input-lg" id="code_number" name="code_number" value="<?php echo ($categorydata)? $categorydata->code_number: ''; ?>">                        
                        </div>
                        <div class="form-group">  
                           <?php 
                            $debit = '';
                            $credit = '';
                           if($categorydata){
                               if($categorydata->debitCredit == "Debit"){
                                   $debit = "selected";
                               }
                               if($categorydata->debitCredit == "Credit"){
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
                        <div class="form-group">                        
                            <label for="namea" class="control-label">
                            Debit <span class="text-danger">*</span>
                            </label>    
                            <select class="form-control input-lg" name="debit" id="debit">
                              <option <?php echo ($debit == 'Increase')? 'selected': ''; ?> value="Increase">Increase</option>                            
                              <option <?php echo ($debit == 'Decrease')? 'selected': ''; ?> value="Decrease">Decrease</option>                            
                            </select>                                       
                        </div> 
                        <div class="form-group">                        
                            <label for="namea" class="control-label">
                            Credit <span class="text-danger">*</span>
                            </label>    
                            <select class="form-control input-lg" name="credit" id="credit">
                              <option <?php echo ($credit == 'Decrease')? 'selected': ''; ?> value="Decrease">Decrease</option>                                                      
                              <option <?php echo ($credit == 'Increase')? 'selected': ''; ?> value="Increase">Increase</option>                            
                            </select>                                       
                        </div>
                        <?php                           
                            $explodeType =  explode(",",$reportType);
                        ?>
                        <div class="form-group">                        
                            <label for="namea" class="control-label"> Approve for Reports View  <span class="text-danger">*</span>
                            </label><br/> 
                            
                            <?php
                           
                            foreach($accessdata as $key=>$view){
                            $checked = '';
                            foreach($explodeType as $k=>$v){
                                if($v == $view->id){
                                    $checked = 'checked';
                                }                               
                            }
                            ?>
                            <input type="checkbox" <?php echo $checked; ?> class="form-check-input" name="reportType[]" value="<?php echo $view->id; ?>"> <?php echo $view->report_name; ?> <br>
                         
                            <?php } ?>
                                                     
                        </div>

                        <div class="form-group">
                            <input type="submit" class="btn btn-primary btn-lg" value="Create Category">                      
                        </div>
                        </form>
                    </div>
                </div><!-- /.box-body -->
              </div><!-- /. box -->
            </div><!-- /.col -->
        </div>
    </div>
</div>

</div>

</div>

