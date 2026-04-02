<div id="sliderSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeSliderNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="sliderUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="slider_h_id" id="slider_h_id">
                        <div id="previewimgdiv">
                            <img id="previewSliderImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="title" id="slidertitle" placeholder="Title">
                        </div>
						
                        <div class="form-group">
                            <label for="">Description</label>
                            <textarea class="form-control" name="description" id="sliderdescription"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
