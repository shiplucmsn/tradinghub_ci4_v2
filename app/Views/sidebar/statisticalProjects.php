<div id="statisticalProjectSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeStatisticalProjecttNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="statisticalProjectUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="statisticalproject_h_id" id="statisticalproject_h_id">
                        <div id="previewimgdiv">
                            <img id="previewStaProjectImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="StaProjectTitle" id="StaProjectTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">Count</label>
                            <textarea class="form-control" name="staProCount" id="staProCount"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
