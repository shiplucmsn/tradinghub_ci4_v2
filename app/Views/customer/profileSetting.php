
 <section class="porpuse">
    <br/>
     <a href="<?php echo base_url('Customer/dashboard'); ?>" type="button" class="btn btn-info btn-xs float-left"> <i class="fa fa-chevron-left" aria-hidden="true"></i> Back </a>
        <div class="container py-5">
            
           
             <div class="py-5 col-md-8 col-lg-8 col-lg-offset-2 col-md-offset-2">
                 <div class="col-md-12">
                     <div class="heading_titles">
                         <h1>
                            <i class="fa-sharp fa-solid fa-gear"></i> Profile Setting
                         </h1>
                     </div>
                 </div>
                 <div class="col-md-12">
                     <div class="content_wrapper">

                        <table class="table table-hover">
                           
                            <tbody>
                                <tr>
                                <td>Name And Email</td>                               
                               
                                <td style="width:250px;">
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#nidFront">
                                    Edit
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="nidFront" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                       <form method="post">
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Full Name</label>
                                                <input type="text" class="form-control"  id="avatar" name="customername" value="<?php echo $userinfo->customername; ?>" placeholder="Full Name">
                                            </div>
                                            <div class="form-group">
                                                <label>Email Address</label>
                                                <input type="text" class="form-control"  value="<?php echo $userinfo->customeremail; ?>" name="customeremail" placeholder="Email address">
                                            </div>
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

                            <tr>
                                <td>Address</td>
                            
                                <td style="width:250px;">
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#nidBackend">
                                    Edit
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="nidBackend" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <!-- <h5 class="modal-title" id="exampleModalLabel">Change Address</h5> -->
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                          <form method="post">
                                            <div class="modal-body">
                                            
                                                <div class="form-group">
                                                    <label>Address</label>
                                                    <input type="text" name="customeraddress"  class="form-control" value="<?php echo $userinfo->customeraddress; ?>"placeholder="Address ">
                                                </div>
                                                <div class="form-group">
                                                    <label>City/Town</label>
                                                    <input type="text" name="city" class="form-control" value="<?php echo $userinfo->city; ?>" placeholder="City/Town">
                                                </div>
                                                <div class="form-group">
                                                    <label>State</label>
                                                    <input type="text" name="state" class="form-control" value="<?php echo $userinfo->state; ?>" placeholder="State">
                                                </div>
                                                <div class="form-group">
                                                    <label>Postal/Zip Code</label>
                                                    <input type="text" name="zip" class="form-control" value="<?php echo $userinfo->zip; ?>" placeholder="Postal/Zip Code">
                                                </div>
                                            
                                            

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

                             <tr>
                                <td>Phone Numbers </td>
                               
                                <td style="width:250px;">
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#payslipModal">
                                    Edit
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="payslipModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                        <form method="post">
                                            <div class="modal-header">
                                                <!-- <h5 class="modal-title" id="exampleModalLabel">Change Phone Number</h5> -->
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form method="post">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Phone Number</label>
                                                    <input type="number" name="phone" class="form-control" value="<?php echo $userinfo->phone; ?>" placeholder="Phone Number"><br>
                                                </div>
                                                                                    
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



                            </tbody>
                        </table>
                     </div>

                 </div>
                
             </div>
        </div>
     </section>


