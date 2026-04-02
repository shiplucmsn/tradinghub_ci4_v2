
    <div class="container lookbook-section lookbook">
        <div class="mt-5 pt-5" style="margin-top: 150px; padding:20px;">
        <!----------------- Progress bar --------------->
       
        <div class="main-content-wrapper">
        <form method="post" id="bank-details">
         <section class="section_wrapper">
            <div class="banking_section_body">
                <div class="date_of_birth">
                <h1 class="banking_heading">Welcome back!</h1>
                <p class="details">It seems you've started a previous application. Enter your date of birth to pick up where you left off.</p>
                <div class="input_field_content">
                <label for="email">E-Mail <span>(required)</span></label>
                <input id="bank_email" class="input_field" name="bank_email" aria-label="Email Address" type="email" required value="">
                </div>
                </div>
            
             <div class="date_of_birth">
                        <label for="fname">Date of Birth<span>(required)</span></label>
                        <div class="dateOfBirth_wrapper">
                            <div class="year">
                                <input id="bank_date_of_birth_year" name="bank_date_of_birth_year" class="year_input_field" aria-label="Date of Birth year" type="number" placeholder="YYYY" value="">
                            </div>
                            <div class="month">
                                <input id="bank_date_of_birth_month" name="bank_date_of_birth_month" class="month_input_field" aria-label="Date of Birth month" type="number" placeholder="MM" value="">
                            </div>
                            <div class="date">
                                <input id="bank_date_of_birth_day" name="bank_date_of_birth_day" class="date_input_field" aria-label="Date of Birth day" type="number" placeholder="DD" value="">
                            </div>
                        </div>
                    </div>
              <input  class="btn submit_button" type="submit" value="constitute">
            <!-- <div class="submit_button">
                 <a href="<?php //echo base_url('Application/welcome'); ?>" class="btn">Test Three</a>               
            </div> -->
            </div>
           
        </section>
        </form>
        </div>
    </div>
</div>
</div>


 <script>
        $().ready(function () { 
            $("#bank-details").validate({
                rules: {
                    
                    bank_email: {
                        required: true,
                        email: true
                    },                    
                    bank_date_of_birth_year: "required",
                    bank_date_of_birth_month: "required",
                    bank_date_of_birth_day: "required"
                },
                // in 'messages' user have to specify message as per rules
                messages: {
                    bank_email: "Email Address nedded",
                    bank_date_of_birth_year: "Enter Year",
                    bank_date_of_birth_month: "Enter Month",
                    bank_date_of_birth_day: "Enter Day",
                }
            });
        });
 
    </script>  

 <script src="<?php echo base_url('assets/application/script.js');?>"></script>
