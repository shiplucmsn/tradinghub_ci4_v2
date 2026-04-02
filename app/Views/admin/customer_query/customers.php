
<br>
<div class="row">

	<div class="col-md-12">        
		<div class="col-md-2 row">       
            <div class="well">         
             <p> <img width="100%" src="<?php echo base_url('uploads/images/company/').$companyinfo->logo; ?>"/></p>
            
                  <p><b>Company name</b> <br/>
                    <?php echo $companyinfo->company_name; ?><br/>
                    <b> Registration NO </b> <br/>
                    <?php echo $companyinfo->reg_no; ?><br/>   
                    <b>Phone </b> <br/>
                    <?php echo $companyinfo->phone; ?><br/>
                    <b> Mobile </b> <br/>
                    <?php echo $companyinfo->contact; ?><br/>
                    <b>Tax Number </b> <br/>
                    <?php echo $companyinfo->tax_no; ?><br/>   
                  </p>
            </div>
            <div class="well">
             <h4>Addresses </h4>   
                    <address>
                        <strong>Address One </strong><br>
                        <?php echo $companyinfo->address; ?>
                    </address>
                    
              </div>

            
        </div>
		<div class="col-md-10">
         <div class="col-md-6 row">
           <div class="panel panel-default col-md-4" style="margin-bottom:0px;">
                <div class="panel-body">
                    <span style="font-size:18px;">Invoice  </span><br/>
                    <span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalamount, 2); ?></span>
                </div>
            </div>

            <div class="panel panel-default col-md-4" style="margin-bottom:0px;">
                <div class="panel-body">
                    <span style="font-size:18px;">Total Paid</span><br/>
                    <span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalpaidAmount,2); ?></span>
                </div>
            </div>

            <div class="panel panel-default col-md-4" style="margin-bottom:0px;">
                <div class="panel-body">
                    <span style="font-size:18px;">Total Due </span><br/>
                    <span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalDueamount,2); ?></span>
                </div>
            </div>
            </div>
            <div class="col-md-6">
                <div class="col-md-4 downbottonvalue">
                    <button type="button" class="btn btn-info btn-xs downbottontext" data-toggle="modal" data-target="#appintment"><i class="fa fa-plus"></i> Appointment</button> &nbsp;
                </div>
                <div class="col-md-4 downbottonvalue">
                <button type="button" class="btn btn-info btn-xs downbottontext"  data-toggle="modal" data-target="#myModal">
						 <i class="fa fa-plus"></i> New Customer </button>
                </div>
                <div class="col-md-4 downbottonvalue">
                    <a class="btn btn-info btn-xs downbottontext"  href="<?php echo base_url('CustomerController/customerList'); ?>">Customers</a>
                </div>
            </div>
            
	<!---------------------- Start Modal For Appointment------------------>
				
    <!-- Modal -->
    <div class="modal fade-scale" id="appintment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <form method="post" id="appointmentform">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <span style="font-size:18px; " class="modal-title" id="myModalLabel">Create Appointment</span>
            </div>
            <div class="modal-body">
                <div class="col-lg-6 col-md-6 col-sm-6">                    
                    <div class="form-group">
                        <label for="name">Appointed Date <span class="text-danger">*</span></label>
                        <input type="text" id="date" required name="appointDate" class="form-control floating-label" placeholder="Date">
                    </div>
                    <div class="form-group">
                        <label for="name">Start Time <span class="text-danger">*</span></label>
                        <input type="text" id="startTime" required name="startTime" class="form-control floating-label" placeholder="Start Time">
                    </div>
                    <div class="form-group">
                        <label for="name">End Time <span class="text-danger">*</span></label>
                        <input type="text" id="endTime" required name="endTime" class="form-control floating-label" placeholder="End Time">
                    </div>
                </div>

                  <div class="col-lg-6 col-md-6 col-sm-6">
                                      
                    <div class="form-group">
                        <label for="name">Customer Choose</label>
                        <select  type="number" class="form-control" id="customerId" name="customerId" >
                            <?php foreach($customers as $value){  ?>
                            <option value="<?php echo $value->id; ?>"><?php echo $value->customername; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Assain Person</label>
                        <select  type="number" class="form-control" id="employeeId" name="employeeId">
                            <?php foreach($employees as $value){  ?>
                            <option value="<?php echo $value->id; ?>"><?php echo $value->username; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Customer Type</label>
                        <select  type="number" class="form-control" id="cust_type" name="cust_type">
                            <?php foreach($customerType as $value){  ?>
                            <option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="address">Comments <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="2" required id="comments" name="comments"></textarea>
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
        $("#appointmentform" ).submit(function( event ) {         
            axios({
            method: 'post',
            url: "<?php echo base_url('CustomerController/createAppointment'); ?>",
            data: new FormData(this),
            })
            .then(function (response) {
               
                if(response.data == 'success'){
                    toastr.success(' Customer Added success fully');
                   // $("#example").ajax.reload();
                   setTimeout(() => {
                    location.reload(); 
                   }, 1000);
                    $("#appointmentform")[0].reset();
                    $('#customerId').modal('hide');
                }
                if(response.data == 'empty'){
                    toastr.error('Please fill up required field!')
                }
               
            });

            event.preventDefault();
        });

    
    </script>
<!---------------------- End Modal ------------------>
            
            <div style="clear:both;"></div>
			<div class="well">
            <!------------------------------------------- Appointment ------------------->
            <?php
              $search = $this->input->get('search');
              $statusSearch = $this->input->get('value'); 
              $timeValue = $this->input->get('timeValue'); 
            ?>
            <div style="clear:both;"></div>
               <br> <br>
                <div class="col-md-12" style="padding: 0;">
                <form action="" method="get">
                    <div class="col-md-12" style="padding: 0;">
                        <div class="col-md-2">
                           <select class="form-control" style="height: 60px;font-size: 20px;" name="timeValue">
                                <option <?php echo ($timeValue === '')?'selected': ''; ?> value="">-- Select All --</option>                                
                                <option <?php echo ($timeValue === '0')?'selected': 'Today'; ?> value="0"> Today</option>
                                <option <?php echo ($timeValue === '1')?'selected': 'Weekly'; ?> value="1"> Weekly</option>
                                <option <?php echo ($timeValue === '2')?'selected': 'Monthly'; ?> value="2"> Monthly</option>                                
                            </select>
                        </div>
                        <div class="col-md-5 row">
                            <input type="text" class="form-control input-lg" placeholder="THIS WEEK'S SCHEDULE BY COMMENTS" value="<?php echo $search; ?>" name="search">
                        </div> 
                        <div class="col-md-3">
                        <select class="form-control" style="height: 60px;font-size: 20px;" name="value">
                                <option <?php echo ($statusSearch === '')?'selected': ''; ?> value="">-- Select Status --</option>                                
                                <option <?php echo ($statusSearch === '0')?'selected': 'New'; ?> value="0"> New</option>
                                <option <?php echo ($statusSearch === '1')?'selected': 'Done'; ?> value="1"> Done</option>
                                <option <?php echo ($statusSearch === '2')?'selected': 'Cancel'; ?> value="2"> Cancel</option>
                                <option <?php echo ($statusSearch === '3')?'selected': 'Requested'; ?> value="3"> Requested</option>                                
                            </select>
                        </div>
                        
                        <div class="col-md-2 row">
                            <input type="submit" class="btn btn-primary input-lg" value="Search">
                        </div>
                    </div>
                    <div style="clear:both"></div>
                    <div class="col-md-12" style="padding: 0;">
                       
                        <table class="table">
                            <tbody>
                            <?php foreach($appointments as $key=>$view){
                                if($view->status == 1){
                                    $statusclass="bg-success";
                                }else if($view->status == 2){
                                    $statusclass="bg-danger";
                                }else{
                                    $statusclass="bg-default";
                                }
                                ?>
                                <tr  style="border: 1px solid #6d6b6b36;" class="<?php echo $statusclass; ?>">
                                    <td style="padding: 10px ">
                                        <div class="col-md-12">
                                            <div style="font-size: 22px; text-align: center;"><?php 
                                            $explode = explode('-',$view->appointDate); 
                                            echo $explode[2];
                                           // echo $view->appointDate;
                                            ?></div>
                                            <div style="font-size: 22px; text-align: center;">
                                            <?php 
                                             echo    date('D', strtotime($view->appointDate));
                                            ?></div>
                                            
                                        </div>
                                    </td>
                                    <td style="width:14%">
                                        <div class="col-md-12" style="border-right: 1px solid #6763633b;">
                                            <div class="text-element  circles-list2">
                                                <ol>
                                                    <li>
                                                        <a href="#"><?php echo $view->startTime; ?> 
                                                        <?php 
                                                        $time1 = $view->startTime;
                                                        $time2 = $view->endTime;
                                                        
                                                        // Absolute value of time difference in seconds
                                                        $diff = abs(strtotime($time1) - strtotime($time2));                                                        
                                                        // Convert $diff to minutes
                                                        $tmins = $diff/60;
                                                        
                                                        // Get hours
                                                         $hours = floor($tmins/60);
                                                        
                                                        // Get minutes
                                                         $mins = $tmins%60;
                                                        echo $hours.':'.$mins.'&nbsp;MIN'; ?></a>                                                            
                                                    </li>
                                                    <li>
                                                        <a href="#"><?php echo $view->endTime; ?>
                                                        <?php  echo $hours.':'.$mins.'&nbsp;MIN'; ?>
                                                        </a>
                                                    </li>
                                                </ol>
                                                
                                            </div>                                            
                                        <small style="color:green; "><?php echo $view->appointDate; ?> </small>
                                        </div>
                                    </td>
                                    <td style="padding:12px 0px !important;"> 
                                        <div class="col-md-4">
                                            <img src="<?php echo base_url("asset/images/user.png")?>" style="height: 40px;" alt="person.png">
                                        </div>
                                        <div class="col-md-8">
                                        <?php echo $view->customername; ?>
                                       <small> <?php echo $view->customermobile; ?> </small>
                                       <small> <?php echo $view->customeraddress; ?> </small>
                                       
                                        </div> 
                                    </td>
                                    <td>
                                    <?php echo $view->comments; ?>
                                    </td>
                                    <td style="width:16%;">
                                      <select class="form-control">
                                        <?php foreach($employees as $value){ 
                                            if($value->id == $view->employeeId){
                                            ?>
                                            <option selected value="<?php echo $value->id; ?>"> <?php echo $value->username; ?></option>
                                            <?php }else{ ?>
                                            <option value="<?php echo $value->id; ?>"> <?php echo $value->username; ?></option>
                                        <?php }} ?>                                       
                                        </select>
                                    </td>
                                    <td>
                                    <?php if($view->status == 1) { ?>
                                     <div class="text-element  circles-list2">
                                       <ol>
                                          <li class="text-success">
                                               Done                                                        
                                            </li>
                                       </ol> 
                                       </div>
                                    <?php }else if($view->status == 2) { ?>
                                       <div class="text-element  circles-list2status">
                                       <ol>
                                          <li class="text-danger">
                                               Cancel                                                        
                                            </li>
                                       </ol> 
                                       </div>
                                    <?php }else { ?>
                                    <img src="<?php echo base_url('asset/images/new.gif'); ?>" width="45">
                                    <?php } ?>

                                    </td>
                                    <td>
                                        <!-- <button type="submit" class="btn btn-info btn-block" value="Done"> Reschedule  </button> -->
                                        <?php if($view->req_status == 0) { ?>
                                        <a href="javascript:void();" class="btn btn-primary btn-block" onclick="acceptRequest(<?php echo $view->id; ?>,'appointment','id',0);"> Accept Request</a>                                       
                                        <?php }else{  ?>
                                        <a href="javascript:void();" class="btn btn-success btn-block" onclick="actionUpdate(<?php echo $view->id; ?>,'appointment','id',1);"> Done</a>                                       
                                        <a href="javascript:void();" class="btn btn-info btn-block" onclick="actionUpdate(<?php echo $view->id; ?>,'appointment','id',2);"> Cancel</a>                                       
                                        <?php } ?>
                                        <a href="javascript:void();" class="btn btn-danger btn-block" onclick="actionUpdate(<?php echo $view->id; ?>,'appointment','id',0);"> Remove</a>                                       
                                        <!-- <button type="submit" class="btn btn-info btn-block" value="Cancel"> Cancel  </button>                               
                                        <button type="submit" class="btn btn-danger btn-block" value="Remove"> Remove  </button>                                -->
                                      
                                    </td>
                                </tr> 
                            <?php } ?> 
                            </tbody>
                        </table>
                        <?php echo $links; ?>
                    </div>
                    </form>
                </div> 
               <div style="clear:both;"></div>
               <script type="text/JavaScript">
	          function actionUpdate(pid,tablename,colid,status){
                  if(status == 1){
                    var b = window.confirm('Are you sure, you want to Done This ?');
                  }else if(status == 2){
                    var b = window.confirm('Are you sure, you want to Cancel This ?');  
                  }else{
                    var b = window.confirm('Are you sure, you want to Delete This ?');
                  }
               
                if(b==true){
                    $.ajax({
                        type: "GET",
                        url: "<?php echo base_url('CustomerController/deleteData/'); ?>"+tablename+'/'+colid+'/'+status,
                        data: "deleteId="+pid,
                        success: function() {
                            alert("Successfully");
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

            function acceptRequest(pid,tablename,colid,status){                 
                 var b = window.confirm('Are you sure, you want to Accept This ?');
                if(b==true){
                    $.ajax({
                        type: "GET",
                        url: "<?php echo base_url('CustomerController/acceptRequest/'); ?>"+tablename+'/'+colid+'/'+status,
                        data: "deleteId="+pid,
                        success: function() {
                            alert("Successfully");
                            window.location.reload(true);
                            },
                            error: function() {
                            alert("There was an error. Try again please!");
                        }
                    });
                }else{
                return;
                }
                
            }
</script>
             
                <script>
                    function customerValue(id){
                        $('#customer_id').val(id);
                    }
                </script>
                 <!-- Modal Customer -->
                 <div class="modal fade-scale" id="employeeAssaign" tabindex="-1" role="dialog" aria-labelledby="employeeAssaign">
                            <div class="modal-dialog" role="document">
                                <form method="post" action="<?php echo base_url('CustomerController/assaignEmployee'); ?>">
                                <div class="modal-content">
                                <div class="modal-header" style="padding: 11px 0px 0px 0px;">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>                                  
                                </div>
                                <div class="modal-body">
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                    
                                    <div class="form-group">
                                        <label for="address">Choose Employee</label>
                                        <input type="hidden" name="customer_id" id="customer_id" value=""/>                                      
                                       <select class="form-control" name="employee_id">
                                       <?php foreach($employees as $value){ ?>
                                        <option value="<?php echo $value->id; ?>"> <?php echo $value->username; ?></option>
                                       <?php } ?>
                                       </select>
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
                        </div>
                <script>
                $(document).ready(function() {
                    $('#example').DataTable({
                        "pageLength": 25
                    });
                } );
                </script>
               
                 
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
                        <label for="name">Date of birth</label>
                        <input type="date" class="form-control" id="dateOfbirth" name="dateOfbirth" placeholder="Date of birth">
                    </div>
                   
                    <div class="form-group">
                        <label for="name">Website</label>
                        <input type="text" class="form-control" id="website" name="website" placeholder="Website">
                    </div>
                    <div class="form-group">
                        <label for="sel1">Country</label>
                        <select class="form-control" id="countryall" name="country">
                                <?php 
                                foreach($allcountry as $value){
                                ?>
                                <option value="<?php echo $value->location_id;?>" <?php if($value->location_id == '22'){echo("selected");}?>> <?php echo $value->name; ?></option>	
                            <?php } ?>									 
                        </select>
                    </div>
                    
                        <div class="form-group">
                        <label for="name">City </label>
                            <select class="form-control" id="cityshow" name="city"> 
                                <?php 
                                foreach($allcity as $value){
                                ?>
                                <option value="<?php echo $value->location_id;?>" <?php if($value->location_id == '316'){echo("selected");}?>> <?php echo $value->name; ?></option>	
                            <?php } ?>
                            
                        </select>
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
                        <label for="email">Email </label>
                        <input type="email" class="form-control" id="customeremail" name="customeremail" placeholder="Email">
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
                            <?php foreach($customerType as $value){  ?>
                            <option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
                            <?php } ?>
                        </select>
                    </div>    
                    <div class="form-group">
                        <label for="name">Assain Person</label>
                        <select  type="number" class="form-control" id="employee_id" name="employee_id">
                            <?php foreach($employees as $value){  ?>
                            <option value="<?php echo $value->id; ?>"><?php echo $value->username; ?></option>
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
.input-lg{
    height: 60px;
    font-size: 20px;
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
  left: -2.75em;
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

  .circles-list2status ol {
  list-style-type: none;
  /* margin-left: 1.25em;
  padding-left: 2.5em; */
  margin-top:10px;
  counter-reset: li-counter;
  /* border-left: 1px solid #00c4cc; */
  position: relative; }
  .circles-list2status ol > li {
  position: relative;
  margin-bottom: 1.325em;
  clear: both; 
  }
  .circles-list2status ol > li:before {
  position: absolute;
  top: -0.5em;
  font-family: "Open Sans", sans-serif;
  font-weight: 600;
  font-size: 1em;
  left: -2.75em;
  width: 2.25em;
  height: 2.25em;
  line-height: 2.25em;
  text-align: center;
  z-index: 9;
  color: red;
  border: 2px solid red;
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


<script type="text/javascript">
$(document).ready(function()
{
    $('#date').bootstrapMaterialDatePicker
    ({
        time: false,
        clearButton: true
    });
    $('#startTime').bootstrapMaterialDatePicker
    ({
        date: false,
        shortTime: false,
        format: 'HH:mm'
    });
    $('#endTime').bootstrapMaterialDatePicker
    ({
        date: false,
        shortTime: false,
        format: 'HH:mm'
    });
    $('#date-format').bootstrapMaterialDatePicker
    ({
        format: 'dddd DD MMMM YYYY - HH:mm'
    });
    $('#date-fr').bootstrapMaterialDatePicker
    ({
        format: 'DD/MM/YYYY HH:mm',
        lang: 'fr',
        weekStart: 1, 
        cancelText : 'ANNULER',
        nowButton : true,
        switchOnClick : true
    });
    $('#date-end').bootstrapMaterialDatePicker
    ({
        weekStart: 0, format: 'DD/MM/YYYY HH:mm'
    });
    $('#date-start').bootstrapMaterialDatePicker
    ({
        weekStart: 0, format: 'DD/MM/YYYY HH:mm', shortTime : true
    }).on('change', function(e, date)
    {
        $('#date-end').bootstrapMaterialDatePicker('setMinDate', date);
    });
    $('#min-date').bootstrapMaterialDatePicker({ format : 'DD/MM/YYYY HH:mm', minDate : new Date() });
    $.material.init()
});
</script>


<script>
	$(document).ready(function () {
		$("#countryall").change(function () { 
			var selectedVal = $("#countryall option:selected").val();                     
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('Registration/Getcity/'); ?>"+ selectedVal,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success : function(data){ 
				var html = '<option value="">All</option>'; 
				for(var i=0; i<data.length; i++){
					html +='<option value="'+data[i].location_id+'">'+data[i].name+'</option>';
				}
				$('#cityshow').html(html);
				}
			});

		});
	});
</script>
