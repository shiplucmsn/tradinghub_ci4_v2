<?php
if ($UpdateData->getNumRows() > 0) {
	foreach ($UpdateData->getResult() as $value);
	$id = $value->id;
	$name = $value->name;
 
     
} else {
	$id = '';
	$name ='';	 
}
?>
<div class="right_col" role="main">
    <div class="x_content">
        <?php echo form_open_multipart('', 'class="form-horizontal form-label-left"'); ?>
        <div id="registration_form" class="col-md-8 col-md-offset-2">
            <a class="btn btn-success pull-right btn-sm" href="<?php echo base_url('WebsiteTheme/adminServiceTypeList'); ?>" >Service Type List </a>
           
            <div class="panel panel-default">
                <div class="panel-heading">
                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        <h4 class="panel-title"> Service Type Information </h4>

                    </a>                                     
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label class="control-label" for="name">Name  </label> 
                        <input type="text" name="name"   class="form-control col-md-7 col-xs-12" placeholder='Name' value="<?php echo $name; ?>">
                    </div>

                     
                </div>
                
            </div>
        </div>
        <div class="ln_solid"></div>
        <div class="form-group">
            <div class="col-md-8 col-md-offset-2">
                <input type="hidden" name="id" value="<?php echo $id; ?>">                       
                <input type="submit" name="registration" class="btn btn-success pull-right" value="Submit">
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>  

 
