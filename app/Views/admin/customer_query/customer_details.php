<br>
<div class="row">
    <div class="col-md-12">
      <a href="<?php echo base_url('CustomerController/customerList'); ?>" class="btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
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
         <div class="col-md-6 row">
            <div class="panel panel-default col-md-4" style="margin-bottom:0px;">
                <div class="panel-body">
                    <span style="font-size:18px;">Invoice  </span><br/>
                    <span style="font-size:18px;"> $<?php echo round($invoiceinfo->totalamount,2); ?></span>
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
            <div class="col-md-6 row">
                <div class="col-md-4 downbottonvalue">
                    <a class="btn btn-info btn-xs downbottontext" href="<?php echo base_url('posmanager/createinvoice'); ?>">Create Invoice</a>
                </div>
                <div class="col-md-3 downbottonvalue">
                <button type="button" class="btn btn-info btn-xs downbottontext"  data-toggle="modal" data-target="#myModal">
						 <i class="fa fa-plus"></i> New Customer &nbsp;&nbsp;</button>
                </div>
            </div>
        
            <div style="clear:both;"></div>
			<div class="well">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                    <tr>
                        <th>SL</th>
                        <th>In.No</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $uri= $this->uri->segment(3);
                    foreach($customerinvoice as $key=>$value){ ?>
                    <tr>
                        <td><?php echo $key+1; ?></td>
                        <td><?php echo $value->id; ?></td>
                        <td><?php echo $value->datetime; ?></td>
                        <td><?php echo $value->paytotal; ?></td>
                        <td><?php echo $value->paidvalue; ?></td>
                        <td><?php echo $value->due_amount; ?></td>
                        <td>
                            <?php if($value->due_amount>0){  ?>
                            <a class="btn btn-danger btn-xs"> Panding</a> 
                            <a class="btn btn-info btn-xs" href="<?php echo base_url('posmanager/customerwisereport/0/0/').$uri.'/'.$value->id; ?>">Pay Now</a>
                            <?php }else{ ?>
                                <a class="btn btn-primary btn-xs"> Paid</a> 
                            <?php } ?>
                            <a class="btn btn-info btn-xs" href="<?php echo base_url('posmanager/invoicedetails/').$value->id.'/'.$uri; ?>">Invoice</a>                                                                      
                        </td>
                    </tr> 
                    <?php } ?>       
                    </tbody>
                </table>
                
    <!----------------------- Customer & Service Provider Communication History ---------------------->
    
                <div class="col-md-12 servicebackground">
                    <span>Customer & Service Provider Communication History</span>
                </div>
                <div style="clear:both;"></div>
               
                <div class="col-md-12">
                    <div class="col-md-6 ">
                    <div class="text-element content-element circles-list">
                        <ol id="attarHtml">
                        <?php                       
                        foreach($customerproviderSender as $value){ 
                            $receivearray = $value->servicedata;
                            ?>
                            <li>
                                <a href="#"><?php echo $value->datevalue; ?></a>
                                    <ul>
                                      <?php foreach($receivearray as $val){ ?>
                                        <li><strong><?php echo $val->username; ?></strong> - <?php echo $val->message; ?></li>
                                      <?php } ?>
                                    </ul>
                            </li>
                        <?php } ?>
                        </ol>
                        <a href="#" style="color:#00bcd4;">Show more</a>
                        <a class="btn-danger btn-xs pull-right" data-toggle="modal" data-target="#customerService">Add Notes</a>
                       
                        <!-- Modal Customer -->
                        <div class="modal fade-scale" id="customerService" tabindex="-1" role="dialog" aria-labelledby="customerService">
                            <div class="modal-dialog" role="document">
                                <form method="post" id="customerServicePro">
                                <div class="modal-content">
                                <div class="modal-header" style="padding: 11px 0px 0px 0px;">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>                                  
                                </div>
                                <div class="modal-body">
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                    
                                    <div class="form-group">
                                        <label for="address">Message</label>
                                        <input type="hidden" name="receiver_id" value="<?php echo $this->uri->segment(3); ?>"/>
                                        <input type="hidden" name="sender_id" value="<?php echo $customerinfo->employee_id; ?>"/>
                                        <textarea class="form-control" rows="4" id="message" name="message"></textarea>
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
                            $("#customerServicePro" ).submit(function( event ) {         
                                axios({
                                method: 'post',
                                url: "<?php echo base_url('posmanager/createCustomerServicePro'); ?>",
                                data: new FormData(this),
                                })
                                .then(function (response) {  
                                    let datavalue = response.data;
                                    if(datavalue.status == 'success'){
                                        toastr.success('Service Provided success', {timeOut: 5000});
                                        HTML = ``;
                                        datavalue[0].forEach(function(value,index){
                                          HTML +=`<li>
                                                    <a href="#">${value.datevalue}</a>
                                                        <ul>`;
                                                       var subquery = value.servicedata;
                                                      subquery.forEach(val => {
                                                        HTML +=`<li><strong>${val.username}</strong> - ${val.message}</li>`;
                                                      });
                                                 HTML +=`</ul>
                                            </li>`;  
                                        });
                                        // console.log(HTML);
                                        // return false;
                                        $("#attarHtml").html(HTML);
                                        $("#customerServicePro")[0].reset();
                                        $('#customerService').modal('hide');
                                    }
                                    if(datavalue.status == 'empty'){
                                        toastr.error('Please fill up required field!')
                                    }
                                
                                });

                                event.preventDefault();
                            });

                        
                        </script>
                        <!------------------------------- Customer --------->
                    </div>
                    </div>
                    <div class="col-md-6">
                    <div class="text-element content-element circles-list">
                        <ol>
                         <?php foreach($customerproviderReceiver as $view){ ?>
                                <li>
                                    <a href="#"><?php echo $view->datevalue; ?></a>
                                        <ul>
                                        <?php foreach($view->servicedata as $val){ ?>
                                            <li><strong><?php echo $val->customername; ?></strong> - <?php echo $val->message; ?></li>
                                        <?php } ?>
                                        </ul>
                                </li>
                            <?php } ?>
                        </ol>
                       
                        </div>
                    </div>
                </div>
                <div style="clear:both;"></div><br/><br/>
    <!----------------------- DOWNLOAD/ ATTACH FILE ---------------------->
               <div class="col-md-12 servicebackground">
                    <span>DOWNLOAD/ ATTACH FILE</span>
                </div>

                <div style="clear:both;"></div>
                <div class="col-md-12">
                    <div class="col-md-6 ">
                    <div class="text-element content-element circles-list">
                        <ol id="attarFileHtml">
                        <?php                       
                        foreach($customerproviderSenderAttach as $value){ 
                            $receivearray = $value->servicedata;
                            ?>
                            <li>
                                <a href="#"><?php echo $value->datevalue; ?></a>
                                    <ul>
                                      <?php foreach($receivearray as $val){ ?>
                                        <li class="lilinehide"><span><?php echo $val->files; ?></span> <span class="pull-right"><a download class="btn btn-danger btn-xs" href="<?php echo base_url('uploads/customers/').$val->files; ?>">Download</a></span> </li>
                                      <?php } ?>
                                    </ul>
                            </li>
                        <?php } ?>

                         
                        </ol>
                        <div style="clear:both"></div><br/>
                        <a href="#" style="color:#00bcd4;">Show more</a>
                        <!-- <a class="btn-info btn-xs pull-right" href="#">Attatch</a> -->
                        <a class="btn-info btn-xs pull-right" data-toggle="modal" data-target="#customerAttatch">Attatch</a>
                         <!-- Modal Customer -->
                         <div class="modal fade-scale" id="customerAttatch" tabindex="-1" role="dialog" aria-labelledby="customerAttatch">
                            <div class="modal-dialog" role="document">
                                <form method="post" id="customerServiceFile" enctype="multipart/form-data">
                                <div class="modal-content">
                                <div class="modal-header" style="padding: 11px 0px 0px 0px;">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>                                  
                                </div>
                                <div class="modal-body">
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                    
                                    <div class="form-group">
                                        <label for="address">Choose File</label>
                                        <input type="hidden" name="receiver_id" value="<?php echo $this->uri->segment(3); ?>"/>
                                        <input type="hidden" name="sender_id" value="<?php echo $customerinfo->employee_id; ?>"/>
                                        <input type="file" class="form-control" id="file" name="file" placeholder="Profile Picture">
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
                            $("#customerServiceFile" ).submit(function( event ) {         
                                axios({
                                method: 'post',
                                url: "<?php echo base_url('posmanager/createCustomerServiceAttatch'); ?>",
                                data: new FormData(this),
                                })
                                .then(function (response) {  
                                   // console.log(response);
                                   let datavalue = response.data;
                                    if(datavalue.status == 'success'){
                                        toastr.success('Service Provided success', {timeOut: 5000});
                                        HTML = ``;
                                        datavalue[0].forEach(function(value,index){
                                          HTML +=`<li>
                                                    <a href="#">${value.datevalue}</a>
                                                        <ul>`;
                                                       var subquery = value.servicedata;
                                                      subquery.forEach(val => {
                                                        HTML +=`<li class="lilinehide"><span>${val.files}</span> <span class="pull-right"><a  class="btn btn-danger btn-xs" download href="<?php echo base_url('uploads/customers/'); ?>${val.files}">Download</a></span> </li>`;
                                                      
                                                      });
                                                 HTML +=`</ul>
                                            </li>`;  
                                        });
                                        // console.log(HTML);
                                        // return false;
                                        $("#attarFileHtml").html(HTML);
                                        $("#customerServiceFile")[0].reset();
                                        $('#customerAttatch').modal('hide');
                                    }
                                    if(datavalue.status == 'empty'){
                                        toastr.error('Please fill up required field!')
                                    }
                                
                                });

                                event.preventDefault();
                            });

                        
                        </script>
                        <!------------------------------- Customer --------->
                        </div>
                    </div>
                    <div class="col-md-6">
                    <div class="text-element content-element circles-list">
                        <ol>
                        <?php                       
                        foreach($customerproviderReceiverAttach as $value){ 
                            $receivearrayd = $value->servicedata;
                           
                            ?>
                            <li>
                                <a href="#"><?php echo $value->datevalue; ?></a>
                                    <ul>
                                      <?php foreach($receivearrayd as $val){ ?>
                                        <li class="lilinehide"><span><?php echo $val->files; ?></span> <span class="pull-right"><a download class="btn btn-danger btn-xs" href="<?php echo base_url('uploads/customers/').$val->files; ?>">Download</a></span> </li>
                                      <?php } ?>
                                    </ul>
                            </li>
                        <?php } ?>
                        </ol>
                        </div>
                    </div>
                </div>



<!------------------------------------------- Appointment ------------------->
                <div style="clear:both;"></div>
               <br> <br>
                <!-- <div class="col-md-12" style="padding: 0;">
                <form action="">
                    <div class="col-md-12" style="padding: 0;">
                        <div class="col-md-6 row">
                            <input type="text" class="form-control input-lg" placeholder="THIS WEEK'S SCHEDULE">
                        </div> 
                        <div class="col-md-3">
                            <select name="" id="" class="form-control input-lg">
                            <option value="">Book Appoinment </option>
                            </select>
                        </div>
                        <div class="col-md-3 row">
                            <input type="submit" class="btn btn-primary input-lg" value="Search Completed Appoinment">
                        </div>
                    </div>
                    <div style="clear:both"></div>
                    <div class="col-md-12" style="padding: 0;">
                       
                        <table class="table">
                            <tbody>
                                <tr  style="border: 1px solid #6d6b6b36;">
                                    <td style="padding: 10px ">
                                        <div class="col-md-12">
                                            <div style="font-size: 22px; text-align: center;">09</div>
                                            <div style="font-size: 22px; text-align: center;">MON</div>
                                        </div>
                                    </td>
                                    <td style="width:14%">
                                        <div class="col-md-12" style="border-right: 1px solid #6763633b;">
                                            <div class="text-element  circles-list2">
                                                <ol>
                                                    <li>
                                                        <a href="#">9.00AM 90min</a>
                                                            
                                                    </li>
                                                    <li>
                                                        <a href="#">10:30AM 90min</a>

                                                    </li>
                                                </ol>
                                                <style>
                                                
                                                </style>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:25%;"> 
                                        <div class="col-md-4">
                                            <img src="<?php echo base_url("asset/images/user.png")?>" style="height: 50px;" alt="person.png">
                                        </div>
                                        <div class="col-md-8">
                                            Howard Hayes
                                            Assistant Product Manager
                                        </div> 
                                    </td>
                                    <td>
                                            General Discussion  
                                            Client want to descuss 
                                    </td>
                                    <td style="width:16%;">
                                    <select class="form-control">
                                        <option value="volvo">Volvo</option>
                                        <option value="saab">Saab</option>
                                        <option value="mercedes">Mercedes</option>
                                        <option value="audi">Audi</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="submit" class="btn btn-info btn-block" value="Done"> Reschedule  </button>                                
                                        <button type="submit" class="btn btn-primary btn-block" value="Done"> Done  </button>                                
                                        <button type="submit" class="btn btn-danger btn-block" value="Done"> Cancel  </button>                                
                                      
                                    </td>
                                </tr>  

                                <tr  style="border: 1px solid #6d6b6b36;">
                                    <td style="padding: 10px ">
                                        <div class="col-md-12">
                                            <div style="font-size: 22px; text-align: center;">09</div>
                                            <div style="font-size: 22px; text-align: center;">MON</div>
                                        </div>
                                    </td>
                                    <td style="width:14%">
                                        <div class="col-md-12" style="border-right: 1px solid #6763633b;">
                                            <div class="text-element  circles-list2">
                                                <ol>
                                                    <li>
                                                        <a href="#">9.00AM 90min</a>
                                                            
                                                    </li>
                                                    <li>
                                                        <a href="#">10:30AM 90min</a>

                                                    </li>
                                                </ol>
                                                <style>
                                                
                                                </style>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:25%;"> 
                                        <div class="col-md-4">
                                            <img src="<?php echo base_url("asset/images/user.png")?>" style="height: 50px;" alt="person.png">
                                        </div>
                                        <div class="col-md-8">
                                            Howard Hayes
                                            Assistant Product Manager
                                        </div> 
                                    </td>
                                    <td>
                                            General Discussion  
                                            Client want to descuss 
                                    </td>
                                    <td style="width:16%;">
                                    <select class="form-control">
                                        <option value="volvo">Volvo</option>
                                        <option value="saab">Saab</option>
                                        <option value="mercedes">Mercedes</option>
                                        <option value="audi">Audi</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="submit" class="btn btn-info btn-block" value="Done"> Reschedule  </button>                                
                                        <button type="submit" class="btn btn-primary btn-block" value="Done"> Done  </button>                                
                                        <button type="submit" class="btn btn-danger btn-block" value="Done"> Cancel  </button>                                
                                      
                                    </td>
                                </tr>

                                <tr  style="border: 1px solid #6d6b6b36;">
                                    <td style="padding: 10px ">
                                        <div class="col-md-12">
                                            <div style="font-size: 22px; text-align: center;">09</div>
                                            <div style="font-size: 22px; text-align: center;">MON</div>
                                        </div>
                                    </td>
                                    <td style="width:14%">
                                        <div class="col-md-12" style="border-right: 1px solid #6763633b;">
                                            <div class="text-element  circles-list2">
                                                <ol>
                                                    <li>
                                                        <a href="#">9.00AM 90min</a>
                                                            
                                                    </li>
                                                    <li>
                                                        <a href="#">10:30AM 90min</a>

                                                    </li>
                                                </ol>
                                                <style>
                                                
                                                </style>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width:25%;"> 
                                        <div class="col-md-4">
                                            <img src="<?php echo base_url("asset/images/user.png")?>" style="height: 50px;" alt="person.png">
                                        </div>
                                        <div class="col-md-8">
                                            Howard Hayes
                                            Assistant Product Manager
                                        </div> 
                                    </td>
                                    <td>
                                            General Discussion  
                                            Client want to descuss 
                                    </td>
                                    <td style="width:16%;">
                                    <select class="form-control">
                                        <option value="volvo">Volvo</option>
                                        <option value="saab">Saab</option>
                                        <option value="mercedes">Mercedes</option>
                                        <option value="audi">Audi</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="submit" class="btn btn-info btn-block" value="Done"> Reschedule  </button>                                
                                        <button type="submit" class="btn btn-primary btn-block" value="Done"> Done  </button>                                
                                        <button type="submit" class="btn btn-danger btn-block" value="Done"> Cancel  </button>                                
                                      
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    </form>
                </div> -->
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
