<div id="statisClientsSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeStatisClientsNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="statisClientsUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="statisclients_h_id" id="statisclients_h_id">
                        <div id="previewimgdiv">
                            <img id="previewStatisClientsImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="StatisClientTitle" id="StatisClientTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">Count</label>
                            <textarea class="form-control" name="statisClientsCount" id="statisClientsCount"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
