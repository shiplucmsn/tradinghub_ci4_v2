 <div class="x_content">
    <br/>
             <a href="<?php echo base_url('Customer/dashboard'); ?>" type="button" class="btn btn-info btn-xs float-left"> <i class="fa fa-chevron-left" aria-hidden="true"></i> Back </a>
 <section class="porpuse">
        <div class="container py-5">
            
             <div class=" py-5 col-md-8 col-lg-8 col-lg-offset-2 col-md-offset-2">
                 <div class="col-md-12">
                     <div class="heading_titles">
                         <h1>
                            <i class="fa-sharp fa-solid fa-gear"></i> Security Setting
                         </h1>
                     </div>
                 </div>
                 <div class="col-md-12">
                     <div class="content_wrapper">

                        <table class="table table-hover">
                           
                            <tbody>
                                <tr>
                                <td>Username</td>                               
                               
                                <td style="width:250px;">
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#nidFront">
                                    Edit
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="nidFront" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                       
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Username</label>
                                                <input type="text" class="form-control"  id="avatar" name="avatar" placeholder="Username">
                                            </div>
                                            
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>Password</td>
                            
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
                                        <div class="modal-body">
                                           
                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="text" name="" class="form-control" id="" placeholder="Password">
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div>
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
</div>


