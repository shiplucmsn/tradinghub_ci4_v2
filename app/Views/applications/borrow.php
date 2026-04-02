
    <div class="container lookbook-section lookbook">
        <div class="mt-5 pt-5" style="margin-top: 150px; padding:20px;">
        <!----------------- Progress bar --------------->
       
        <!----------------- User Details ----------------->
        <div class="main_wrapper_detail">
        <form method="post" id="your-details">
            <div class="main-content-wrapper">
                    <h1>Okay, let’s get started.</h1>
                    <h2>Firstly, how much would you like to borrow?</h2>
                    <div class="increment-form-wrapper">
                        <div class="form-content-wrapper">
                            <div class="box_content">
                                <button  class="decriment_button" type="button" onclick="increaseDecrese(0)">-</button>
                                <div class="incr_decr_content">
                                    <label class="incr_decr_content-label" for="loan amount number input" >
                                        <span>$</span>
                                        <input type="number"  id="loan_amount" name="loan_amount" aria-label="loan input value" class="input" value="0" required>
                                    </label>
                                </div>
                                <button class="incriment_button" aria-label="increment" type="button" onclick="increaseDecrese(1)">+</button>
                            </div>
                            <!-- <div class="range-bar-wrapper">
                                <input autocomplete="off" min="9" max="39" aria-label="Loan term" name="loanTerm" type="range" step="1" class="range-input heDlss" value="21">
                                <progress min="0" max="100" value="40" class="progressbar-custom"></progress>
                            </div> -->
                            <div class="slider_container">
                                <div class="value_container">
                                    <div class="value_wrapper">
                                        <span id="demo">0</span>
                                        <span id="dolar">$</span>
                                    </div>
                                </div>
                                <input type="range" min="0" max="10000" value="0" class="slider" id="myRange" onchange="progressBar(this.value);">
                            </div>

                            <div class="price-range-wrapper">
                                <span class="first-price" id="priceIncrement">0</span>
                                <span class="second-price">10000</span>
                            </div>

                        </div>
                    </div>


                    <span class="span">This is an estimate only. It does not constitute an offer of credit.</span>
                     <input  class="btn submit_button" type="submit" value="constitute">
                    <!-- <div class="submit_button">
                        <a href="<?php //echo base_url('Application/yourdetails'); ?>" class="btn">test One</a>
                    </div>  -->

                </div>
            </div>
        </form>
    </div>



    </div>
    </div>
    <script>
        function increaseDecrese(id){
            let loan_amount = parseInt(document.getElementById("loan_amount").value); 
            if(id == 1){
                document.getElementById("loan_amount").value = loan_amount + 1;
                document.getElementById("myRange").value = loan_amount + 1;
            }else{
                document.getElementById("loan_amount").value = loan_amount - 1;
                document.getElementById("myRange").value = loan_amount - 1;
            }
        }

         function progressBar(valData) {        
                setTimeout(() => {                    
                    document.getElementById("loan_amount").value = valData;
                }, 100);
           }

    </script>

 <script src="<?php echo base_url('assets/application/script.js');?>"></script>
