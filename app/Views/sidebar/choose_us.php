    <div id="chooseSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNavChoose()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="chooseUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="choose_h_id" id="choose_h_id">
                        <div class="row">                           
                            <div class="col-md-6">
                                <div id="previewimgdiv">
                                    <img id="previewImgChoose" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="image" onchange="previewFile(this);">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Title</label>
                                    <input type="text" class="form-control" name="choose_title" id="choose_title" value=""
                                        placeholder="Title">
                                </div>
                            </div>
                        </div>
						<div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Sub Title</label>
                                    <input type="text" class="form-control" name="sub_title" id="sub_title" value=""
                                        placeholder="Sub Title">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Description</label>
                                    <textarea class="form-control text-area-height" name="choose_description"
                                        id="choose_description"></textarea>
                                </div>
                            </div>
                        </div> 
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
