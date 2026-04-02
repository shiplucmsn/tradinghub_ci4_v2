 <div class="x_content">
 <section class="porpuse">
    
        <div class="container">
            <div style="width:100%"><?php echo session()->getFlashdata('invalidmsg');?></div>
             <div class="row py-5">
                 <div class="col-md-12">
                     <div class="heading_titles">
                         <h1>
                            <i class="fa-sharp fa-solid fa-gear"></i> Dashboard
                         </h1>
                        
                     </div>
                      <?php 
                    //    print "<pre>";
                    //    print_r($userinfo);
                    //    print_r($applicationData);
                        // $appStatus = session()->get('appStatus');
                      ?>
                      <?php if($userinfo->employee_status == 'Canceled'){ ?>
                        <div class="col-md-12">
                        <div class="e-alert-box -type-alert">
                            <div class="e-alert-box__icon">
                                &nbsp; <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>  &nbsp; 
                            </div>
                            <div class="e-alert-box__message">
                            <p class="t-body -size-m h-m0">Your account is no longer available</p>
                            </div>
                        </div>
                        </div>
                    <?php } ?>

                    <?php if($userinfo->employee_status == 'Pending'){ ?>
                        <div class="col-md-12">
                        <div class="e-alert-box -type-alert">
                            <div class="e-alert-box__icon">
                                &nbsp; <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>  &nbsp; 
                            </div>
                            <div class="e-alert-box__message">
                            <p class="t-body -size-m h-m0">Please provide real evidence for verification</p>
                            </div>
                        </div>
                        </div>
                    <?php } ?>
                    
                 </div>
                 <div class="col-md-12">
                     <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                     
                     <div class="content_wrapper">

                         <button class="button_items" aria-label="Medical, Family &amp; Education" onclick="location.href='<?php echo base_url('customer/profileSetting'); ?>'">
                            <a href="<?php echo base_url('customer/profileSetting'); ?>">
                                <div class="icon">
                                    <i class="fa-solid fa-user-gear"></i>
                                </div>
                                <p class="sc-ksYbfQ brRcqB">Profile Settings</p>
								
                            </a>
                         </button>

                         <button class="button_items" aria-label="Medical, Family &amp; Education" onclick="location.href='<?php echo base_url('customer/notificationSetting'); ?>'">
                             <a href="<?php echo base_url('customer/notificationSetting'); ?>">
                                <div class="icon">
                                    <i class="fa-solid fa-bell"></i>
                                 </div>
                                 <p class="sc-ksYbfQ brRcqB">Notification  Settings</p>
                             </a>
                         </button>

                         <button class="button_items" aria-label="Medical, Family &amp; Education" onclick="location.href='<?php echo base_url('customer/securitySetting'); ?>'">
                                <a href="<?php echo base_url('customer/securitySetting'); ?>">
                                    <div class="icon">
                                        <i class="fa-solid fa-house-lock"></i>
                                     </div>
                                     <p class="sc-ksYbfQ brRcqB">Security Settings</p>
                                </a>
                         </button>

                         <button class="button_items" aria-label="Medical, Family &amp; Education" onclick="location.href='<?php echo base_url('customer/verificationCenter'); ?>'">
                                <a href="<?php echo base_url('customer/verificationCenter'); ?>">
                                    <div class="icon">
                                        <i class="fas fa-vote-yea"></i>
                                     </div>
                                     <p class="sc-ksYbfQ brRcqB">Veryfication  Center</p>
                                </a>
                                
                         </button>

                         <button class="button_items" aria-label="Medical, Family  Education" >
                                <a data-toggle="modal" data-target="#languageModel">
                                    <div class="icon">
                                        <i class="fa-solid fa-globe"></i>
                                     </div>
                                     <p class="sc-ksYbfQ brRcqB">Language</p>
                                </a>
                                <!-- Button trigger modal -->
                                
                         </button>

                         <button class="button_items" aria-label="Card Activation" data-toggle="modal" data-target="#medicalModel">
                            <a>
                                <div class="icon">
                                     <i class="fas fa-money-check"></i> 
                                </div>
                                <p class="sc-ksYbfQ brRcqB">Card Activation</p>
                            </a>
                         </button>
                     </div>

                 </div>
                
             </div>
        </div>
     </section>
</div>


  <!-- languageModel Modal -->
        <div class="modal fade" id="medicalModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                
                <form method="post" action="" enctype="multipart/form-data">
                    <h3 style="margin-left:20px;">Card Activation</h3>
                    <?php if($userinfo->employee_status == 'Canceled'){ ?>
                        <div class="col-md-12">
                        <div class="e-alert-box -type-alert" style="font-size:18px;">
                            <div class="e-alert-box__icon">
                                &nbsp; <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>  &nbsp; 
                            </div>
                            <div class="e-alert-box__message">
                            <p class="t-body -size-m h-m0">Your account is canceled.</p>
                            </div>
                        </div>
                        </div>
                          <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                    <?php } ?>
                     <?php if($userinfo->employee_status == 'Approved'){ ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="alert alert-success" role="alert">
                            <h4> 
                            CARD : <?php echo $applicationData->card_number; ?><br/>
                            CVC : <?php echo $applicationData->cvc_number; ?><br/>
                            Validity: <?php echo $applicationData->card_validity_end; ?><br/>
                            Status: <button class="btn btn-success btn-xs"><?php echo $userinfo->employee_status; ?></button><br/>
                        </h4>
                        </div>
                    </div>
                    <?php } ?>
                    <?php if($userinfo->employee_status == 'Pending'){ ?>
                        <div class="col-md-12">
                            <div class="e-alert-box -type-alert" style="font-size:18px;">
                                <div class="e-alert-box__icon">
                                    &nbsp; <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>  &nbsp; 
                                </div>
                                <div class="e-alert-box__message">
                                <p class="t-body -size-m h-m0">Provide card number and CVC </p>
                                </div>
                            </div>
                        </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Card number</label>
                            <input type="text" class="form-control"  id="card_number" name="card_number" placeholder="Card number" required />
                        </div>
                        <div class="form-group">
                            <label>CVC number</label>
                            <input type="text" class="form-control"  id="cvc_number" name="cvc_number" placeholder="CVC number" required />
                        </div> 
                    </div>
                  
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                    <?php } ?>
                </form>
           
            </div>
        </div>
        </div>

        <!-- languageModel Modal -->
        <div class="modal fade" id="languageModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            
            <div class="modal-body">
                <div class="form-group">
                    <label>Choose Language</label>
                    <input type="text" class="form-control"  id="avatar" name="avatar" placeholder="Choose Language">
                </div>
            </div>
           
            </div>
        </div>
        </div>
          <script>
                document.getElementById('card_number').addEventListener('input', function (e) {
                    let target = e.target, position = target.selectionEnd, length = target.value.length;                            
                    target.value = target.value.replace(/[^\dA-Z]/g, '').replace(/(.{4})/g, '$1 ').trim();
                    target.selectionEnd = position += ((target.value.charAt(position - 1) === ' ' && target.value.charAt(length - 1) === ' ' && length !== target.value.length) ? 1 : 0);
                });

                document.getElementById('cvc_number').addEventListener('input', function (e) {
                    let target = e.target, position = target.selectionEnd, length = target.value.length;                            
                    target.value = target.value.replace(/[^\dA-Z]/g, '').replace(/(.{*})/g, '$1 ').trim();
                    target.selectionEnd = position += ((target.value.charAt(position - 1) === ' ' && target.value.charAt(length - 1) === ' ' && length !== target.value.length) ? 1 : 0);
                });
            </script>
<style>
    .e-alert-box.-type-alert {
    border-color: #df2c2c;
    font-size:24px;
    color:#ff8989;
}
.e-alert-box {
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    -webkit-flex-flow: row nowrap;
    -ms-flex-flow: row nowrap;
    flex-flow: row nowrap;
    -webkit-align-items: baseline;
    -ms-flex-align: baseline;
    align-items: baseline;
    margin-bottom: 16px;
    padding: 16px;
    background-color: whitesmoke;
    border-left: 6px solid #efa506;
    border-radius: 4px;
    color: #454545;
    text-align: left;
}

</style>

