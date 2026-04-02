
    <div class="container lookbook-section lookbook">
        <div class="mt-5 pt-5" style="margin-top: 150px; padding:20px;">
        <!----------------- Progress bar --------------->
    
        <!----------------- User Details ----------------->
        <div class="main_wrapper_detail">
            <form method="post" id="your-details">
        <section class="input_details_section">
          <div class="section_wrapper">
            <h1>Let’s get a few details</h1>
            <div class="section_content_wrapper">
                <div class="email_selection">
                    <div class="input_field_content">
                    <label for="email">E-Mail <span>(required)</span></label>
                    <input id="customeremail" class="input_field" name="customeremail" aria-label="Email Address" type="email" required placeholder="Email Address">
                    </div>
                    <div class="employment_status_wrapper">
                          <div class="employ_status_select">
                            <label class="employee_status">Your Title<span>(required)</span></label>
                            <!-- <div role="list" aria-label="Title drop down" class="selection_field">- select -</div> -->
                            <i class="fa fa-sort-desc" aria-hidden="true"></i>
                            <select name="name_title" id="name_title" class="selection_field" >
                                <option value="">-select-</option>
                                <option value="Mr">Mr</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Miss">Miss</option>
                                <option value="Ms">Ms</option>
                            </select>
                        </div>
                    </div>
                </div>


                <div class="first_last_name">
                    <div class="first_name_with_button">
                        <div class="input_field_content">
                            <label for="fname">First Name <span>(required)</span></label>
                            <input id="fname" name="fname" class="input_field" aria-label="First Name" type="text" placeholder="First Name">
                        </div>
                    </div>

                     <div class="input_field_content">
                        <label for="fname">Last Name <span>(required)</span></label>
                        <input id="lname" name="lname" class="input_field" aria-label="Last Name" type="text" placeholder="Last name">
                     </div>
                </div>


                <div class="date_of_birth_with_mobile">
                    <div class="date_of_birth">
                        <label for="fname">Date of Birth<span>(required)</span></label>
                        <div class="dateOfBirth_wrapper">
                            <div class="year">
                                <input id="date_of_birth_year" name="date_of_birth_year" class="year_input_field" aria-label="Date of Birth year" type="number" placeholder="YYYY">
                            </div>
                            <div class="month">
                                <input id="date_of_birth_month" name="date_of_birth_month" class="month_input_field" aria-label="Date of Birth month" type="number" placeholder="MM">
                            </div>
                            <div class="date">
                                <input id="date_of_birth_day" name="date_of_birth_day" class="date_input_field" aria-label="Date of Birth day" type="number" placeholder="DD">
                            </div>
                        </div>
                    </div>
                  
                    <div class="input_field_content">
                        <label for="fname">Mobile Number<span>(required)</span></label>
                        <input id="customermobile" name="customermobile" class="input_field" placeholder="Mobile Number" type="tel" />
                    </div>
                   
                </div>

                <div class="address_area_wrapper">
                    <label for="fname">Your Address<span>(required)</span></label>
                    <input id="address" name="address" class="address_input_field" placeholder="Address Lookup" autocomplete="off" type="text" role="combobox" aria-autocomplete="list" aria-expanded="false" value="">
                   
                </div>

                <div class="employment_status_wrapper">
                    <div class="employ_status_select">
                         <label class="employee_status">Employment Status<span>(required)</span></label>
                         <i class="fa fa-sort-desc" aria-hidden="true"></i>
                        <select name="employee_status" id="employee_status" class="selection_field" onchange="employeeStatus(this.value)">
                            <option value="">-select-</option>
                            <option value="Full Time">Full Time</option>
                            <option value="Part Time">Part Time</option>
                            <option value="Casual">Casual</option>
                            <option value="Self Employed">Self Employed</option>
                        </select>
                    </div>
                    <div class="Yes_No_button_wrapper">
                        <label class="Yes_no_label">I've had 2 or more short-term loans in the past 90 days </label>
                        <div class="button_wrapper_select">
                            <input aria-label="had2OrMoreLoans Yes" name="loan_term" id="loan_term" data-content="Yes" type="radio" class="input_yes" value="true">
                            <input aria-label="had2OrMoreLoans No" name="loan_term" id="loan_term" data-content="No" type="radio" class="input_no" value="false">
                        </div>
                    </div>
                </div>

    <!---------------------- Start depend on option value -------------------> 
            <div id="optionShowHide" style="display:none;">
                 <div class="date_of_birth_with_mobile">
                     <div class="input_field_content">
                        <label for="fname">Company name<span>(required)</span></label>
                        <input id="company_name" name="company_name" class="input_field" placeholder="Company name" type="text" />
                    </div>
                                    
                    <div class="input_field_content">
                        <label for="fname">Position<span>(required)</span></label>
                        <input id="position" name="position" class="input_field" placeholder="Position" type="text">
                    </div>                   
                 </div>


                 <div class="date_of_birth_with_mobile">
                     <div class="input_field_content">
                        <label for="fname">Joining date<span>(required)</span></label>
                        <input id="joining_date" name="joining_date" class="input_field" placeholder="Joining date" type="date">
                    </div>
                                    
                    <div class="input_field_content">
                        <label for="fname">Salary<span>(required)</span></label>
                        <input id="salary" name="salary" class="input_field" placeholder="Salary" type="text" >
                    </div>                   
                 </div>

                  <div class="date_of_birth_with_mobile">
                     <div class="input_field_content">
                        <label for="fname">Manager name<span>(required)</span></label>
                        <input id="manager_name" name="manager_name" class="input_field" type="text" placeholder="Manager name">
                    </div>
                                    
                    <div class="input_field_content">
                        <label for="fname">Company phone number<span>(required)</span></label>
                        <input id="company_phone_number" name="company_phone_number" class="input_field" type="text" placeholder="Company phone number">
                    </div>                   
                 </div>

                  <div class="date_of_birth_with_mobile">
                    <div class="input_field_content">
                        <label for="fname">Company Address<span>(required)</span></label>
                        <input id="company_address" name="company_address" class="input_field" type="text" placeholder="Company address">
                    </div>

                    <div class="date_of_birth">
                        <label for="fname">Expenses<span>(required)</span></label>
                        <div class="dateOfBirth_wrapper">
                            <div class="year">
                                <input id="house_rent" name="house_rent" class="year_input_field"  type="text" placeholder="House rent">
                            </div>
                            <div class="month">
                                <input id="electricity_bill" name="electricity_bill" class="month_input_field" type="text" placeholder="Electricity bill">
                            </div>
                            <div class="date">
                                <input id="travels_expense" name="travels_expense" class="date_input_field" type="text" placeholder="Travels expense">
                            </div>
                        </div>
                    </div>  
                   
                </div>
                
                 <div class="date_of_birth_with_mobile">
                     <div class="input_field_content">
                        <label for="fname">Education expense<span>(required)</span></label>
                        <input id="education_expense" name="education_expense" class="input_field" type="text" placeholder="Education expense">
                    </div>
                                    
                    <div class="input_field_content">
                        <label for="fname">Total child</label>
                        <input id="total_child" name="total_child" class="input_field" type="text" placeholder="Total child">
                    </div>                   
                 </div>


             </div>
   <!---------------------- End on option value -------------------> 
                <div class="date_of_birth_with_mobile">
                     <div class="input_field_content">
                        <label for="fname">Username<span>(required)</span></label>
                        <input id="username" name="username" class="input_field" type="text" placeholder="Username">
                    </div>
                                    
                    <div class="input_field_content">
                        <label for="fname">Password<span>(required)</span></label>
                        <input id="password" name="password" class="input_field" type="password" placeholder="Password">
                    </div>                   
                 </div>


            </div>
            
            <div class="details_wrapper">
                <p class="details_heading">By clicking `Accept &amp; continue` you confirm that you:</p>
                <p class="description">have read, understood and agree to the terms of the&nbsp;<a aria-label="Privacy Consent and Electronic Authorisation" target="_blank">Privacy Consent and Electronic Authorisation</a>&nbsp; and consent to the collection, use, holding and disclosure of your personal and credit related information as well as electronic communication. In particular, you agree that Nimble may exchange your personal and credit information with credit reporting bodies in order to assess this application and verify your identity; and have read and accessed the <a href="/cxdocuments/creditguide.pdf" aria-label="Credit Guide" target="_blank">Credit Guide</a>.
                </p>
            </div>
          </div>
           <input  class="btn submit_button" type="submit" value="constitute">
            <!-- <div class="submit_button">
                 <a href="<?php //echo base_url('Application/banking'); ?>" class="btn">Test Two</a>
               
            </div> -->
        </section>
</form>
    </div>



    </div>
    </div>
    
    <script>
          // email: {
                    //     required: true,
                    //     email: true
                    // },
        $().ready(function () { 
            let customeremail =  $("#customeremail").val();
            let username =  $("#username").val();
            let customermobile =  $("#customermobile").val();
            $("#your-details").validate({
                rules: {
                    fname: "required",
                    lname: "required",                  
                     customeremail: {
                            required: true,
                            email: true,
                            remote: {
                                url: "<?php echo base_url('Application/emailExistsCheck'); ?>",
                                type: "post",
                                data: {
                                    customeremail:$(customeremail).val(),
                                    },
                                dataFilter: function (data) {
                                    let json = JSON.parse(data);
                                    if (json.msg == "true") {
                                        return "\"" + "Email address already in use" + "\"";
                                    } else {
                                        return 'true';
                                    }
                                }
                            }
                        },
                    name_title: "required",
                    date_of_birth_year: "required",
                    date_of_birth_month: "required",
                    date_of_birth_day: "required",
                    address: "required",
                    // customermobile: "required",
                    customermobile: {
                            required: true,
                            minlength: 11,
                            maxlength: 11,
                            remote: {
                                url: "<?php echo base_url('Application/emailExistsCheck'); ?>",
                                type: "post",
                                data: {
                                    customermobile:$(customermobile).val(),
                                    },
                                dataFilter: function (data) {
                                    let json = JSON.parse(data);
                                    if (json.msg == "true") {
                                        return "\"" + "Mobile Number already in use" + "\"";
                                    } else {
                                        return 'true';
                                    }
                                }
                            }
                        },
                    employee_status: "required",
                    company_name: "required",
                    position: "required",
                    joining_date: "required",
                    salary: "required",
                    manager_name: "required",
                    company_phone_number: "required",
                    company_address: "required",
                    house_rent: "required",
                    electricity_bill: "required",
                    travels_expense: "required",
                    education_expense: "required",
                    // total_child: "required",
                    // username: "required",
                     username: {
                            required: true,
                            remote: {
                                url: "<?php echo base_url('Application/emailExistsCheck'); ?>",
                                type: "post",
                                data: {
                                    username:$(username).val(),
                                    },
                                dataFilter: function (data) {
                                    let json = JSON.parse(data);
                                    if (json.msg == "true") {
                                        return "\"" + "Username address already in use" + "\"";
                                    } else {
                                        return 'true';
                                    }
                                }
                            }
                        },
                    password: "required",
                    
                },
                // in 'messages' user have to specify message as per rules
                messages: {
                    fname: " Please enter your first name",
                    lname: " Please enter your last name",
                    name_title: "Please choose title",
                   customeremail: {
                        required: "Email is required!",
                        email: "Enter A Valid E-Mail !..",
                        remote: "Email address already in use!"
                    },
                    date_of_birth_year: "Enter Year",
                    date_of_birth_month: "Enter Month",
                    date_of_birth_day: "Enter Day",
                    address: "Please enter your address",
                    // customermobile: "Please enter your mobile or phone",
                    customermobile: {
                        required: "Please enter your mobile",
                        remote: "Mobile number already in use!"
                    },
                    employee_status: "Choose employee status",
                    company_name: "Please enter company name",
                    position: "Please enter position",
                    joining_date: "Please enter joining date",
                    salary: "Please enter salary",
                    manager_name: "Please enter manager name",
                    company_phone_number: "Please enter company phone number",
                    company_address: "Please enter company address",
                    house_rent: "Please enter house rent",
                    electricity_bill: "Please enter electricity bill",
                    travels_expense: "Please enter travels expense",
                     education_expense: "Please enter education expense",
                    // total_child: "Please enter total child",
                    // username: "Please enter username",
                    username: {
                        required: "Email is required!",
                        remote: "Username address already in use!"
                    },
                    password: "Please enter password",
                }
            });
        });

        function employeeStatus(valueData){
            if(valueData === 'Full Time'){
                document.getElementById('optionShowHide').style.display = 'block';
                // $("#optionShowHide").show();
            }else{
                //  $("#optionShowHide").hide();
                document.getElementById('optionShowHide').style.display = 'none';
            }
        }
 
    </script>  

 <script src="<?php echo base_url('assets/application/script.js');?>"></script>
