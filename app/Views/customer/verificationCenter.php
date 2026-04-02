 <div class="x_content">
    <a href="<?php echo base_url('Customer/dashboard'); ?>" type="button" class="btn btn-info btn-xs float-left"> <i class="fa fa-chevron-left" aria-hidden="true"></i> Back </a>
 <section class="porpuse">
        <div class="container">
             <div class="row py-5">
                 <div class="col-md-12">
                     <div class="heading_titles">
                         <h1>
                            <i class="fa-sharp fa-solid fa-gear"></i> Vetting Center
                         </h1>
                     </div>
                 </div>
                 <div class="col-md-12">
                     <div class="content_wrapper">

                        <table class="table table-hover">                           
                            <tbody>
                                <?php
                                foreach($applicationVetting as $key=>$value){ 
                                    $filesName = '';
                                    $fileStatus = '';
                                    $cancelReason = '';
                                    foreach($vettingData as $k=>$val){
                                       if ($value->column_name == $val->column_name){
                                           $filesName = $val->filesname;
                                           $fileStatus = $val->file_status;
                                           $cancelReason = $val->cancel_reason;
                                       }
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $value->field_name; ?></td>
                                        <td>
                                            <?php 
                                            if($filesName){
                                                 if($fileStatus == 'Cancel'){ 
                                                ?>
                                               <p style="font-size:16px;" class="bg-warning"><strong class="text-danger">Cancel Reason : </strong> <?php echo $cancelReason; ?> </p>
                                                <?php 
                                                 }else{ ?>
                                                 <img width="100" src="<?php echo base_url('uploads/vetting/').$filesName; ?>" />
                                              <?php    } 

                                            } ?>
                                        </td>
                                        <td>
                                            <div style="width:200px;">
                                            <?php //$statusGet =  ($vettNidFront)?$vettNidFront->file_status: '';
                                            $classStatus = 'secondary'; 
                                            if($fileStatus == 'Processing'){
                                                    $classStatus =  'info';
                                                }else if ($fileStatus == 'Approved'){
                                                    $classStatus =  'success';
                                                }else if ($fileStatus == 'Cancel'){
                                                    $classStatus =  'danger';
                                                }
                                            ?>
                                                <div class="alert alert-<?php echo $classStatus; ?>">

                                                    <strong><?php echo $fileStatus; ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="width:250px;">
                                            <!-- Button trigger modal -->
                                            <?php if($classStatus != 'success'){ ?>
                                            <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#<?php echo $value->column_name; ?>">
                                            <?php echo $value->field_name; ?>
                                            </button>
                                            <?php } ?>
                                            <!-- Modal -->
                                            <div class="modal fade" id="<?php echo $value->column_name; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"><?php echo $value->field_name; ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                <input type="hidden" name="column_name" value="<?php echo $value->column_name; ?>"/>
                                                <input type="file" class="form-control"  name="userfile"
                                                    accept="image/png, image/jpeg">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </div>
                                                </form>
                                                </div>
                                            </div>
                                            </div>
                                        </td>

                                    </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                     </div>

                 </div>
                
             </div>
        </div>
     </section>
</div>


