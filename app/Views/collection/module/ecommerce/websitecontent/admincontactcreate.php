<?php
if ($UpdateData->getNumRows() > 0) {
	foreach ($UpdateData->getResult() as $value);
	$id = $value->id;
	$title = $value->title;
	$details = $value->details;
    $image = $value->image;
    $maplink= $value->maplink;
     
} else {
	$id = '';
	$title ='';
	$image = '';
    $details='';
    $maplink='';
}
?>
<div class="right_col" role="main">
    <div class="x_content">
        <?php echo form_open_multipart('', 'class="form-horizontal form-label-left"'); ?>
        <div id="registration_form" class="col-md-8 col-md-offset-2">
            <a class="btn btn-success pull-right btn-sm" href="<?php echo base_url('WebsiteTheme/admincontactList'); ?>" >Contact List </a>            
            <div class="panel panel-default">
                <div class="panel-heading">
                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        <h4 class="panel-title"> Contact Information </h4>

                    </a>                                     
                </div>
                <div class="panel-body">
                        <div class="form-group">
                            <label class="control-label" for="first-name">Company </label> 
                            <input type="text" name="title"   class="form-control col-md-7 col-xs-12" placeholder='Title' value="<?php echo $title; ?>">
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="maplink">Map Link  </label> 
                            <input type="text" name="maplink"  class="form-control col-md-7 col-xs-12" placeholder='maplink' value="<?php echo $maplink; ?>">
                        </div>


                        <div class="form-group">
                            <label for="photo" class="control-label ">Comapny Photo</label>                            
                            <input class="form-control" type="file" name="photo">
                            <?php if ($image != "") { ?>
                                    <img src="<?php echo base_url('uploads/images/website/' . $image); ?>" style="width:50px; height:50px" />
                                <?php  } ?>
                            
                        </div>
                        <div class="form-group">
                            <label for="middle-name" class="control-label ">Address</label>                            
                                <textarea class="form-control" name="details" id="editor" cols="30" rows="5"><?php echo $details; ?></textarea>                            
                        </div> 
                    </div>
                
            </div>
        </div>
        <div class="ln_solid"></div>
        <div class="form-group">
            <div class="col-md-8 col-md-offset-2">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="hidden" name="stillimg" value="<?php echo $image; ?>">               
                <input type="submit" name="registration" class="btn btn-success pull-right" value="Submit">
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>  

<script>

    CKEDITOR.replace( 'editor' );
</script>
