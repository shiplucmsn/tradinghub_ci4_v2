<div id="ourExpertSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeOurExpertNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="ourExpertUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="ourExpert_h_id" id="ourExpert_h_id">
                        <div id="previewimgdiv">
                            <img id="previewServiceImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" class="form-control" name="ourExpertTitle" id="ourExpertTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">designation</label>
                            <textarea class="form-control" name="ourExpertDescrition" id="ourExpertDescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
