<?php
if ($UpdateData->getNumRows() > 0) {
	foreach ($UpdateData->getResult() as $value);
	$id = $value->id;
	$title = $value->title;
    $details = $value->details;
    $backgroundimage = $value->backgroundimage;
    $missionimage = $value->missionimage;
    $visionimage = $value->visionimage;    
	
     
} else {
	$id = '';
	$title ='';	
    $details='';
    $backgroundimage='';
    $missionimage='';
    $visionimage = '';
}
?>
<div class="right_col" role="main">
    <div class="x_content">
        <?php echo form_open_multipart('', 'class="form-horizontal form-label-left"'); ?>
        <div id="registration_form" class="col-md-8 col-md-offset-2">
            <a class="btn btn-success pull-right btn-sm" href="<?php echo base_url('WebsiteTheme/adminAbout'); ?>" >Mission & Vision List </a>            
            <div class="panel panel-default">
                <div class="panel-heading">
                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        <h4 class="panel-title"> Mission & Vision </h4>

                    </a>                                     
                </div>
                     <div class="panel-body">
                        <div class="form-group">
                            <label class="control-label" for="first-name">Title   </label> 
                            <input type="text" name="title"   class="form-control col-md-7 col-xs-12" placeholder='Title' value="<?php echo $title; ?>">
                        </div>

                        <div class="form-group">
                            <label for="photo" class="control-label ">Mission Image</label>                            
                            <input class="form-control" type="file" name="missionimage">
                             <?php if ($missionimage != "") { ?>
                                    <img src="<?php echo base_url('uploads/images/website/' . $missionimage); ?>" style="width:100px; height:50px" />
                            <?php  } ?>
                            
                        </div>
                        <div class="form-group">
                            <label for="image" class="control-label ">Vision Image </label>                            
                            <input class="form-control" type="file" name="visionimage">
                            <?php if ($visionimage != "") { ?>
                                <img src="<?php echo base_url('uploads/images/website/' . $visionimage); ?>" style="width:100px; height:50px" />
                            <?php  } ?>
                            
                        </div>
                        <div class="form-group">
                            <label for="backgroundimage" class="control-label ">Background Image </label>                            
                            <input class="form-control" type="file" name="backgroundimage">
                            <?php if ($backgroundimage != "") { ?>
                                    <img src="<?php echo base_url('uploads/images/website/' . $backgroundimage); ?>" style="width:100px; height:50px" />
                                <?php  } ?>
                            
                        </div>
                       
                        <div class="form-group">
                             <label for="middle-name" class="control-label ">About</label>                            
                            <textarea class="form-control" name="details" id="editor" cols="30" rows="5"><?php echo $details; ?></textarea>                            
                        </div> 
                    </div>
                
            </div>
        </div>
        <div class="ln_solid"></div>
        <div class="form-group">
            <div class="col-md-8 col-md-offset-2">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="hidden" name="stillmisionimg" value="<?php echo $missionimage; ?>"> 
                <input type="hidden" name="stillbackgroundimg" value="<?php echo $backgroundimage; ?>">  
                <input type="hidden" name="stillvisionimg" value="<?php echo $visionimage; ?>">      
                               
                <input type="submit" name="registration" class="btn btn-success pull-right" value="Submit">
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>  

<script>

    CKEDITOR.replace( 'editor' );
</script>
