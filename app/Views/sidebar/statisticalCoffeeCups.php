<div id="statisCoffeeCupsSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeStatisCoffeeCupstNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="statisCoffeeCupsUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="statiscoffeecups_h_id" id="statiscoffeecups_h_id">
                        <div id="previewimgdiv">
                            <img id="previewCoffeCupsImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="StatisCoffeeCupsTitle" id="StatisCoffeeCupsTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">Count</label>
                            <textarea class="form-control" name="statisCoffeeCupsCount" id="statisCoffeeCupsCount"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
