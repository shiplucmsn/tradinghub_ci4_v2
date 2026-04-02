 

    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="page-title">
                        <h2>create account</h2>
                    </div>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">create account</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb End -->

   
    <!--section start-->
    <section class="register-page section-b-space"  >
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3>create account</h3>
                    <div class="theme-card">
                        <form class="theme-form" action="<?php echo base_url('registration/useraction'); ?>" method="post" accept-charset="utf-8" >
                     
                            <div class="form-row">
                                <div class="col-md-6">
                                    <label for="email">First Name <span style="color:red">*</span> </label>
                                    <input type="text" name="fname" class="form-control" id="fname" placeholder="First Name" required>
                                </div>
                              
                                <div class="col-md-6">
                                    <label for="review">Last Name <span style="color:red">*</span></label>
                                    <input type="text" name="lname" class="form-control" id="lname" placeholder="Last Name"  required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email">email <span style="color:red">*</span></label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="review">Password <span style="color:red">*</span></label>
                                    <input type="password" name="password" class="form-control" id="review" placeholder="Enter your password" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="review">Mobile <span style="color:red">*</span></label>
                                    <input type="number" name="mobile" class="form-control" id="Mobile" placeholder="Mobile"  required>
                                </div>
                                <div class="col-md-3">
                                    <label for="review">Country</label>
                                    <select class="form-control" name="country"  id="country_id"  onchange="getcity(this.value);">
                                        <?php foreach($allcountry as $value): ?>
                                        <option <?php if($value->location_id==22  ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                        <?php endforeach; ?>                                       
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="review">Town/City</label>
                                    <select class="form-control" name="city"  id="cityshow" >
                                        <?php foreach($allcity as $value): ?>
                                        <option <?php if($value->location_id==316  ) echo 'selected="selected"';?> value="<?php echo $value->location_id; ?>" > <?php echo $value->name; ?> </option> 
                                        <?php endforeach; ?>                                       
                                    </select>
                                </div> 
                                 
                                
                            </div>
                            <div class="form-row">
                            
                             
                                <div class="col-md-6">
                                    <label for="review">Address</label>
                                    <input type="text" name="address" class="form-control" id="Address" placeholder="Address">                                    
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="review">Postal Code</label>
                                    <input type="text" name="postcode" class="form-control" id="postcode" placeholder="Postal Code" >
                                </div> 
                            </div> 
                            <button class="btn btn-solid">create Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Section ends-->
 
 
    <script>
         
         // ********************************************************
         // *                     getcity                        *
         // ********************************************************
         function getcity(cid) {
             
             $.ajax({
                 type: "POST",
                 url: "<?php echo base_url('Registration/Getcity'); ?>/" + cid,
                 contentType: "application/json; charset=utf-8",
                 dataType: "json",
                 success : function(data){
                 var html = ''; 
                 for(var i=0; i<data.length; i++){
                     html += '<option value="'+ data[i].location_id+'">'+data[i].name+'</option>';
                 }
                 $('#cityshow').html(html);
                 }
             });
         }
     
    </script>
