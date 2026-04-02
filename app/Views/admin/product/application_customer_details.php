<br>
<div class="row">
    <div class="col-md-12">
      <a href="<?php echo base_url('adminproducts/applicatinList'); ?>" class="btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
	</div>
    <div style="clear:both"></div><br/>
         
    <div class="col-md-12">
     
		<div class="col-md-2 row">       
            <div class="well"> 
                        
             <p> 
             <?php if($customerinfo->picture){  ?>
             <img width="100%" src="<?php echo base_url('uploads/customers/').$customerinfo->picture; ?>"/>
             <?php }else{  ?>
                <img width="100%" src="<?php echo base_url('asset/images/default.jpg'); ?>"/>
             <?php } ?>
             </p>
             <br>
              <div class="">
                  <div class="profile-header">Company name </div>
                  <div class="profile-text"><?php echo $customerinfo->customername; ?> </div>

                  <div class="profile-header">Registration NO </div>
                  <div class="profile-text"><?php echo $customerinfo->registrationNumber; ?></div>

                  <div class="profile-header">Website  </div>
                  <div class="text-danger"><?php echo $customerinfo->website; ?></div>

                  <div class="profile-header">Phone  </div>
                  <div class="profile-text"><?php echo $customerinfo->phone; ?></div>

                  <div class="profile-header">Mobile  </div>
                  <div class="profile-text"><?php echo $customerinfo->customermobile; ?></div>

                  <div class="profile-header">Tax Number  </div>
                  <div class="profile-text"><?php echo $customerinfo->taxNumber; ?></div>

                  <div class="profile-header">Customer Type  </div>
                  <div class="profile-text"><?php echo $customerinfo->customerType; ?> </div>

                  <div class="profile-header-info">Company contact person   </div>
                  <div style="color: #615656;font-weight: 600;"><?php echo $customerinfo->contactPerson; ?> </div>

                  <div class="profile-header-info">Comapny Email  </div>
                  <div class="profile-text-info"><?php echo $customerinfo->customeremail; ?></div>
              </div>
            </div>
            <div class="well">
                
             <h4>Addresses </h4>   
                    <address>
                        <strong>Address One </strong><br>
                      <span><?php echo $customerinfo->customeraddress; ?> </span> 
                    </address>
                    <address>
                        <strong>Address Two </strong><br>
                      <span><?php echo $customerinfo->customeraddressTwo; ?></span> 
                    </address>
              </div>

            
        </div>
		<div class="col-md-10">
         
        
            <div style="clear:both;"></div>
			  <div class="well">
                <div class="col-md-12">
                    <div class="col-md-6 pull-right">
                    <div class="col-md-4">
                        <p style="font-size:18px; font-weight:500;">Employee Status</p>
                    </div>
                  <div class="col-md-8">
                        <div class="form-group">                          
                            <form method="post">
                                <input type="hidden" name="customer_id" value="<?php echo $userinfo->id; ?>" />
                                <select class="form-control" name="employee_status" onchange="this.form.submit()">
                                    <option <?php echo ($userinfo->employee_status == 'Pending')?'selected': ''; ?> value="">Pending</option>
                                    <option <?php echo ($userinfo->employee_status == 'Approved')?'selected': ''; ?>>Approved</option>
                                    <option <?php echo ($userinfo->employee_status == 'Cancel')?'selected': ''; ?>>Cancel</option>
                                </select>
                            </form>                            
                        </div>
                  </div>
                </div>
                </div>
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                    <tr>
                        
                        <th>Card Number</th>
                        <th>Loan Amount</th>
                        <th>Due amount</th>
                        <th>Last Purchase</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><?php echo ($applicationData->card_number)?$applicationData->card_number: '1557554477545444'; ?></td>
                        <td><?php echo $applicationData->loan_amount; ?></td>
                        <td>---</td>
                        <td><?php echo $applicationData->created_at; ?></td>
                    
                    </tr>      
                    </tbody>
                </table>
     
               
                <div class="col-md-12 servicebackground">
                    <span>Application Information</span>
                </div>
                <div style="clear:both;"></div>
               
                <div class="col-md-12">
                    <div class="col-md-4 ">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><p>Name:  <?php echo $applicationData->fname; ?> <?php echo $applicationData->lname; ?></p></td>
                                </tr> 
                                 <tr>
                                    <td><p>Email:  <?php echo $applicationData->customeremail; ?></p></td>
                                </tr> 
                                 <tr>
                                    <td><p>Date of birth: <?php echo $applicationData->date_of_birth_year; ?>-<?php echo $applicationData->date_of_birth_month; ?>-<?php echo $applicationData->date_of_birth_day; ?></p></td>
                                </tr> 
                                <tr>
                                    <td><p>House Rent: <?php echo $applicationData->house_rent; ?></p></td>
                                </tr> 
                                <tr>
                                    <td><p>Electricity Bill: <?php echo $applicationData->electricity_bill; ?></p></td>
                                </tr>                                
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><p>Mobile: <?php echo $applicationData->mobile_phone; ?></p></td>
                                </tr> 
                                 <tr>
                                    <td><p>Address:  <?php echo $applicationData->address; ?></p></td>
                                </tr> 
                                 <tr>
                                    <td><p>Position:  <?php echo $applicationData->position; ?></p></td>
                                </tr> 
                                 <tr>
                                    <td><p>Travel Expense:  <?php echo $applicationData->travels_expense; ?></p></td>
                                </tr>  
                                 <tr>
                                    <td><p>Total Child:  <?php echo $applicationData->total_child; ?></p></td>
                                </tr>                                
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><p>Joining Date: <?php echo $applicationData->joining_date; ?></p></td>
                                </tr> 
                                 <tr>
                                    <td><p>Username: <?php echo $applicationData->username; ?></p></td>
                                </tr> 
                                 <tr>
                                     <td><p>Username: <?php echo $applicationData->passwordhint; ?></p></td>
                                </tr> 
                                <tr>
                                     <td><p>Education Expense: <?php echo $applicationData->education_expense; ?></p></td>
                                </tr>                                
                            </tbody>
                        </table>
                    </div>
                    
                </div>
                <div style="clear:both;"></div><br/><br/>
    
    
                <!----------------------- DOWNLOAD/ ATTACH FILE ---------------------->
               <div class="col-md-12 servicebackground">
                    <span> Vetting Files</span>
                </div>

                <div style="clear:both;"></div>
                <div class="col-md-12">
                        <!------------------- Start Vetting Files ------------------->
                        <div class="content_wrapper">

                          <table class="table table-hover">                           
                            <tbody>
                                <?php
                                foreach($applicationVetting as $key=>$value){ 
                                    $filesName = '';
                                    $fileStatus = '';
                                    $vettingId = '';
                                    foreach($vettingData as $k=>$val){
                                       if ($value->column_name == $val->column_name){
                                           $filesName = $val->filesname;
                                           $fileStatus = $val->file_status;
                                           $vettingId = $val->id;
                                       }
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $value->field_name; ?></td>
                                        <td>
                                            <?php 
                                            if($filesName){
                                                ?>
                                                <img width="100" src="<?php echo base_url('uploads/vetting/').$filesName; ?>" />
                                                <div style="clear:both"></div>
                                                <a href="<?php echo base_url('uploads/vetting/').$filesName; ?>" download class="pull-right" title="Download Doc">
                                                <i class="fa-solid fa-download" style="font-size:1.5em;"></i>
                                               </a>
                                                <?php 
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
                                           
                                            <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#<?php echo $value->column_name; ?>">
                                            <?php echo $value->field_name; ?>
                                            </button>
                                           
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
                                        <td>
                                             <?php 
                                            if($fileStatus){ ?>
                                            <div class="form-group">
                                                <form method="post">
                                                    <input type="hidden" name="vettingId" value="<?php echo $vettingId; ?>" />
                                                    <select class="form-control" name="file_status" onchange="this.form.submit()">
                                                        <option <?php echo ($fileStatus == 'Processing')?'selected': ''; ?> value="">Processing</option>
                                                        <option <?php echo ($fileStatus == 'Approved')?'selected': ''; ?>>Approved</option>
                                                        <option <?php echo ($fileStatus == 'Cancel')?'selected': ''; ?>>Cancel</option>
                                                    </select>
                                                </form>
                                                
                                            </div>
                                            <?php } ?>
                                        </td>

                                    </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                     </div>
                        <!------------------- End Vetting Files ------------------->
                    
                    
                </div>

 <div style="clear:both;"></div>


			</div>
		</div>
		
	</div>
</div>

<!---------------------- Start Modal ------------------>
				
    <!-- Modal -->
    <div class="modal fade-scale" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <form method="post" id="customerform">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <span style="font-size:18px; " class="modal-title" id="myModalLabel">Customer registration</span>
            </div>
            <div class="modal-body">
                <div class="col-lg-6 col-md-6 col-sm-6">
                     <div class="form-group">
                        <label for="name">Name <span class="text-danger">*</span></label>
                        <input required type="text" class="form-control" id="customername" name="customername" placeholder="Name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input required type="email" class="form-control" id="customeremail" name="customeremail" placeholder="Email">
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Company Name</label>
                        <input type="text" class="form-control" id="companyname" name="companyname" placeholder="Company Name">
                    </div>
                  
                    <div class="form-group">
                        <label for="name">Contact Person</label>
                        <input type="text" class="form-control" id="contactPerson" name="contactPerson" placeholder="Contact Person">
                    </div>
                    <div class="form-group">
                        <label for="name">Date of birth</label>
                        <input type="date" class="form-control" id="dateOfbirth" name="dateOfbirth" placeholder="Date of birth">
                    </div>
                   
                    <div class="form-group">
                        <label for="name">Website</label>
                        <input type="text" class="form-control" id="website" name="website" placeholder="Website">
                    </div>
                    <div class="form-group">
                        <label for="name">City</label>
                        <input type="text" class="form-control" id="city" name="city" placeholder="City">
                    </div>
                    
                    <div class="form-group">
                        <label for="name">State</label>
                        <input type="text" class="form-control" id="state" name="state" placeholder="State">
                    </div>
                    <div class="form-group">
                        <label for="name">Zip</label>
                        <input type="text" class="form-control" id="zip" name="zip" placeholder="Zip">
                    </div>
                    <div class="form-group">
                        <label for="name">Profile Picture <span class="text-danger">( jpg, jpeg, png, gif )</span></label>
                        <input type="file" class="form-control" id="file" name="file" placeholder="Profile Picture">
                    </div>
                </div>

                  <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="form-group">
                        <label for="name">Login Username <span class="text-danger">*</span></label>
                        <input required type="text" class="form-control" id="username" name="username" placeholder="Username">
                    </div>
                    <div class="form-group">
                        <label for="name">Login Password <span class="text-danger">*</span></label>
                        <input required type="password" class="form-control" id="password" name="password" placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label for="mobile">Mobile <span class="text-danger">*</span></label>
                        <input required type="number" step="any" class="form-control" id="customermobile" name="customermobile" placeholder="Mobile">
                    </div>
                    <div class="form-group">
                        <label for="mobile">Phone </label>
                        <input type="number" step="any" class="form-control" id="phone" name="phone" placeholder="Phone">
                    </div>
                    <div class="form-group">
                        <label for="name">TAX Number</label>
                        <input type="text" class="form-control" id="taxNumber" name="taxNumber" placeholder="TAX Number">
                    </div>

                    <div class="form-group">
                        <label for="name">REGISTRATION NO</label>
                        <input type="text" class="form-control" id="registrationNumber" name="registrationNumber" placeholder="REGISTRATION NO">
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Customer Type</label>
                        <select  type="number" class="form-control" id="customerType" name="customerType">
                            <?php foreach($customertypedata as $value){  ?>
                            <option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="address">Address One</label>
                        <textarea class="form-control" rows="2" id="customeraddress" name="customeraddress"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="address">Address Two</label>
                        <textarea class="form-control" rows="2" id="customeraddressTwo" name="customeraddressTwo"></textarea>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Informations</button>
            </div>
            </div>
            </form>
        </div>
    </div>
        <script>
        $("#customerform" ).submit(function( event ) {         
            axios({
            method: 'post',
            url: "<?php echo base_url('posmanager/createCustomerInsert'); ?>",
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



<style>
.fade-scale {
    transform: scale(0);
    opacity: 0;
    -webkit-transition: all .55s linear;
    -o-transition: all .55s linear;
    transition: all .55s linear;
    }

.fade-scale.in {
    opacity: 1;
    transform: scale(1);
}
.lilinehide{
    line-height: 33px;
}
.btn-group-sm>.btn, .btn-group-xs>.btn, .btn-sm, .btn-xs{
    line-height:1;
}
.downbottonvalue{ margin-top:50px;}
.downbottontext{ font-size:15px; }    
.servicebackground{background: #57abda; color:#ffffff; font-size:18px;}  
.content-element{
  margin:50px 0 0 50px;
}
.circles-list2 ol {
  list-style-type: none;
  /* margin-left: 1.25em;
  padding-left: 2.5em; */
  margin-top:10px;
  counter-reset: li-counter;
  /* border-left: 1px solid #00c4cc; */
  position: relative; }
  .circles-list2 ol > li {
  position: relative;
  margin-bottom: 1.325em;
  clear: both; 
  }

.circles-list2 ol > li:before {
  position: absolute;
  top: -0.5em;
  font-family: "Open Sans", sans-serif;
  font-weight: 600;
  font-size: 1em;
  left: -3.75em;
  width: 2.25em;
  height: 2.25em;
  line-height: 2.25em;
  text-align: center;
  z-index: 9;
  color: #00c4cc;
  border: 2px solid #00c4cc;
  border-radius: 50%;
  content: '✓';
  background-color: #ebeced;
  counter-increment: 7; } 
  .week-schedule{
    padding-top: 10px;
    background: white;
    border-bottom: 1px solid #4a45451f;
    border-right: 1px solid #4a45451f;
  }

.circles-list ol {
  list-style-type: none;
  margin-left: 1.25em;
  padding-left: 2.5em;
  counter-reset: li-counter;
  border-left: 1px solid #00c4cc;
  position: relative; }

.circles-list ol > li {
  position: relative;
  margin-bottom: 1.325em;
  clear: both; 
  }

.circles-list ol > li:before {
  position: absolute;
  top: -0.5em;
  font-family: "Open Sans", sans-serif;
  font-weight: 600;
  font-size: 1em;
  left: -3.75em;
  width: 2.25em;
  height: 2.25em;
  line-height: 2.25em;
  text-align: center;
  z-index: 9;
  color: #00c4cc;
  border: 2px solid #00c4cc;
  border-radius: 50%;
  content: counter(li-counter);
  background-color: #ebeced;
  counter-increment: li-counter; } 
  .week-schedule{
    padding-top: 10px;
    background: white;
    border-bottom: 1px solid #4a45451f;
    border-right: 1px solid #4a45451f;
  }
.shadow{
    box-shadow: 1px 2px 3px 1px rgb(158, 157, 158)
}
.profile-header{
    font-size: 14px;
    color: #615656;
    font-weight: 600;
    text-transform: uppercase;
}
.profile-header-info{
    font-size: 14px;
    color: #9c6e28;
    font-weight: 600;
}
.profile-text{
    color: #a01a16;
    font-weight: 600;
    margin-bottom: 6px;
    text-transform: uppercase;
}

.profile-text-info{
    color: #a01a16;
    font-weight: 600;
    margin-bottom: 6px;
   
}

  
</style>
