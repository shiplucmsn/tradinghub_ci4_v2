<br>
<div class="row">
    <div class="col-md-12">
      <a href="<?php echo base_url('CustomerController/customers'); ?>" class="btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
	</div>
    <div style="clear:both"></div><br/>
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
            <div style="width:100%"><?php echo session()->getFlashdata('successMsg');?></div>
                <table id="example" class="table" style="width:100%">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-primary">Customer</th>
                        <th class="text-primary">Username/Pass</th>
                        <th>Phone </th>
                        <th>Employee </th>
                        <th>Actions</th>
                         
                    </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // print "<pre>";
                        // print_r($allcustomer);
                        
                        foreach($allcustomer as $key=>$value){  ?>
                        <tr>
                            <td><?php echo $key+1; ?></td>
                            <td class="text-primary" ><?php echo $value->customername; ?></td>    
                            <td><?php echo $value->username; ?>/<?php echo $value->passwordhint; ?></td>
                            <td><?php echo $value->phone; ?></td>
                            <td><?php echo $value->clUsername; ?></td>
                            <td>
                            <?php if($value->username){ ?>
                                <a type="text" href="<?php echo base_url('CustomerController/customerDetails/').$value->id; ?>" class="btn btn-primary  btn-sm">Details</a>
                            <?php } ?>
                                <a type="text" href="#" data-toggle="modal" onclick="customerValue(<?php echo $value->id; ?>)" data-target="#employeeAssaign" class="btn btn-success  btn-sm">Assaign</a>
                                <a type="text" href="#" data-toggle="modal" onclick="updateCustomer(<?php echo $value->id; ?>)" data-target="#myModalEdit" class="btn btn-info  btn-sm">Update</a>                            
                                <a href="#" onclick="ajaxDelete(<?php echo $value->id; ?>,'poscustomer','id',0);" class="btn btn-danger btn-sm  mrg" data-placement="top" data-toggle="tooltip" data-original-title="Delete">Remove</a>
                            </td>
                        </tr> 
                        <?php } ?>

                    </tbody>
                </table>
                <script>
                    function customerValue(id){
                        $('#customer_id').val(id);
                    }

                    function updateCustomer(id){
                        axios({
                        method: 'post',
                        url: "<?php echo base_url('Customer/updateCustomer/'); ?>"+id,
                        })
                        .then(function (response) {
                          var obj =   response.data;
                         //console.log(obj);
                            Html = `                            
                            <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input required type="text" class="form-control" id="customername" value="${obj.customername}" name="customername" placeholder="Name">
                                <input type="hidden" class="form-control" id="customerId" value="${obj.id}" name="customerId" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <label for="name">Login Username <span class="text-danger">*</span></label>
                                <input required type="text" class="form-control" id="username" value="${obj.username}" name="username" placeholder="Username">
                            </div>
                            <div class="form-group">
                                <label for="name">Login Password <span class="text-danger">*</span></label>
                                <input required type="password" class="form-control" id="password" value="${obj.passwordhint}" name="password" placeholder="Password">
                            </div>
                            <div class="form-group">
                                <label for="mobile">Mobile <span class="text-danger">*</span></label>
                                <input required type="number" step="any" class="form-control" id="customermobile" value="${obj.customermobile}" name="customermobile" placeholder="Mobile">
                            </div>
                            
                            <div class="form-group">
                                <label for="name">Date of birth</label>
                                <input type="date" class="form-control" id="dateOfbirth" value="${obj.dateOfbirth}" name="dateOfbirth" placeholder="Date of birth">
                            </div>
                        
                            <div class="form-group">
                                <label for="name">Website</label>
                                <input type="text" class="form-control" id="website" name="website" value="${obj.website}" placeholder="Website">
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
                                <input type="text" class="form-control" id="state" name="state" value="${obj.state}" placeholder="State">
                            </div>
                            <div class="form-group">
                                <label for="name">Zip</label>
                                <input type="text" class="form-control" id="zip" name="zip" value="${obj.zip}" placeholder="Zip">
                            </div>
                            <div class="form-group">
                                <label for="name">Profile Picture <span class="text-danger">( jpg, jpeg, png, gif )</span></label>
                                <input type="file" class="form-control" id="file" name="file" placeholder="Profile Picture">
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6">
                        
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input  type="email" class="form-control" id="customeremail" value="${obj.customeremail}" name="customeremail" placeholder="Email">
                            </div>
                            
                            <div class="form-group">
                                <label for="name">Company Name</label>
                                <input type="text" class="form-control" id="companyname" value="${obj.companyname}" name="companyname" placeholder="Company Name">
                            </div>
                        
                            <div class="form-group">
                                <label for="name">Contact Person</label>
                                <input type="text" class="form-control" id="contactPerson" value="${obj.contactPerson}" name="contactPerson" placeholder="Contact Person">
                            </div>
                          
                            <div class="form-group">
                                <label for="mobile">Phone </label>
                                <input type="number" step="any" class="form-control" id="phone" name="phone" value="${obj.phone}" placeholder="Phone">
                            </div>
                            <div class="form-group">
                                <label for="name">TAX Number</label>
                                <input type="text" class="form-control" id="taxNumber" name="taxNumber" value="${obj.taxNumber}" placeholder="TAX Number">
                            </div>
                            <div class="form-group">
                                <label for="name">REGISTRATION NO</label>
                                <input type="text" class="form-control" id="registrationNumber" value="${obj.registrationNumber}" name="registrationNumber" placeholder="REGISTRATION NO">
                            </div>                    
                            <div class="form-group">
                                <label for="name">Customer Type</label>
                                <select  type="number" class="form-control" id="customerType" name="customerType">
                                <option value="${obj.customerType}">${obj.typeName}</option>
                                    <?php foreach($customertypedata as $value){  ?>
                                    <option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
                                    <?php } ?>
                                </select>

                              </div>
                             <div class="form-group">
                                <label for="name">Assain Person</label>
                                <select  type="number" class="form-control" id="employee_id" name="employee_id">
                                <option value="${obj.employee_id}">${obj.clUsername}</option>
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
                            
                        </div>`;
                            $("#updatehtmlform").html(Html);
                        });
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
                        <input type="hidden" class="form-control" id="customerId" value="0" name="customerId" placeholder="Name">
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
                        <input  type="email" class="form-control" id="customeremail" name="customeremail" placeholder="Email">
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
                            <?php foreach($customertypedata as $value){  ?>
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
            url: "<?php echo base_url('Posmanager/createCustomerInsert'); ?>",
            data: new FormData(this),
            })
            .then(function (response) {
               // console.log(response.data);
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

	<!---------------------- Start Modal ------------------>
				
    <!-- Update Customer -->
    <div class="modal fade-scale" id="myModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <form method="post" id="customerformUpdate">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <span style="font-size:18px; " class="modal-title" id="myModalLabel">Update Customer</span>
            </div>
            <div class="modal-body" id="updatehtmlform">
               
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
        $("#customerformUpdate" ).submit(function( event ) {         
            axios({
            method: 'post',
            url: "<?php echo base_url('posmanager/createCustomerUpdate'); ?>",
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
