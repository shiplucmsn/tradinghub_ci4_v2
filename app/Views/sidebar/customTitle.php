<div id="customTitleSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeCustomTitleNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="customTitleUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="customTitle_h_id" id="customTitle_h_id">
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="updateCustomTitle" id="updateCustomTitle" placeholder="name">
                        </div>
                        <div class="form-group">
                            <label for="">Description</label>
                            <textarea class="form-control" name="updateTitleDescrition" id="updateTitleDescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
