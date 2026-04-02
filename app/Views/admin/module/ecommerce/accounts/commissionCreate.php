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
    <div class="box-body"><br/>
        <div class="row">                     
        <div class="col-md-11">
              <div class="box box-primary">            
                <div class="box-header with-border">
                  <h3 class="box-title control-label">
                  <a class="btn btn-info btn-sm" href="<?php echo base_url('AccountController/commission'); ?>"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</a>                        
                  Create Commission Structure<small><i> Create an Commission Structure form here.</i></small>         
				  </h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                    <div class="col-md-8">                    
                        <form role="form" method="post" enctype="multipart/form-data">
                        <div class="form-group">                        
                        <label for="namea" class="control-label">Commission Type <span class="text-danger">*</span></label>   
                            <input required type="hidden" class="form-control" id="com_id" name="com_id" value="<?php echo ($commisiondata)? $commisiondata->id: ''; ?>">
                            <input required type="text" placeholder="Commission Type " class="form-control input-lg" id="com_type" name="com_type" value="<?php echo ($commisiondata)? $commisiondata->com_type: ''; ?>">                        
                        </div>
                        <div class="form-group">                        
                        <label for="namea" class="control-label">Commission Percentice</label>
                             <input type="number" placeholder="Commission Percentice" class="form-control input-lg" id="com_percentice" name="com_percentice" value="<?php echo ($commisiondata)? $commisiondata->com_percentice: ''; ?>">                        
                        </div> 
                         <div class="form-group">                        
                        <label for="namea" class="control-label">Work Done From</label>
                             <input type="number" placeholder="%" class="form-control input-lg" id="com_percentice" name="work_done_from" value="<?php echo ($commisiondata)? $commisiondata->work_done_from: ''; ?>">                        
                        </div> 
                         <div class="form-group">                        
                        <label for="namea" class="control-label">Work Done To</label>
                             <input type="number" placeholder="%" class="form-control input-lg" id="com_percentice" name="work_done_to" value="<?php echo ($commisiondata)? $commisiondata->work_done_to: ''; ?>">                        
                        </div>                                          
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary btn-lg" value="Create Commission Structure">                      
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

