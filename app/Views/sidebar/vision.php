<div id="visionSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeVisionNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="visionUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="vision_h_id" id="vision_h_id">
                        <div id="previewimgdiv">
                            <img id="previewImgVision"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="updateVisionTitle" id="updateVisionTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">Details</label>
                            <textarea class="form-control" name="updateVisionDescrition" id="updateVisionDescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
