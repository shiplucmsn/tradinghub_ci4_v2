<div id="testimonialSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeTestimonialtNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="testimonialUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="testimonial_h_id" id="testimonial_h_id">
                        <div id="previewimgdiv">
                            <img id="previewImgTestimonial"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" class="form-control" name="testimonialTitle" id="testimonialTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">designation</label>
                            <textarea class="form-control" name="testimonialDescrition" id="testimonialDescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
