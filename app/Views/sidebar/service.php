    <div id="serviceSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeServiceNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="serviceUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="service_h_id" id="service_h_id">
                        <div id="previewimgdiv">
                            <img id="previewServiceImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Service Category</label>
                            <select class="form-control" id="servicecategory" name="category" required>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="title" id="servicetitle" placeholder="Title">
                        </div>
						<div class="form-group">
                            <label for="">Fontawesome Icon</label>
                            <input type="text" class="form-control" name="icon" id="icon" placeholder="fa fa-database">
                        </div>
                        <div class="form-group">
                            <label for="">Descrition</label>
                            <textarea class="form-control" name="descrition" id="servicedescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
