    <div id="gallerySidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeGalleryNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="galleryUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="gallery_h_id" id="gallery_h_id">
                        <div id="previewimgdiv">
                            <img id="previewGalleryImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Album</label>
                            <select class="form-control" id="gallerycategory" name="album_name" required>
                                
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="title" id="gallerytitle" placeholder="Title">
                        </div>
                        <div class="form-group">
                            <label for="">Descrition</label>
                            <textarea class="form-control" name="descrition" id="gallerydescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
