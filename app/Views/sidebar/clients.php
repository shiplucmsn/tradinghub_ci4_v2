<div id="clientsSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeClientsNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="clientsUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="clients_h_id" id="clients_h_id">
                        <div id="previewimgdiv">
                            <img id="previewImgClients"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Company Name</label>
                            <input type="text" class="form-control" name="updateClientsTitle" id="updateClientsTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">Link</label>
                            <textarea class="form-control" name="updateLink" id="updateLink"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
