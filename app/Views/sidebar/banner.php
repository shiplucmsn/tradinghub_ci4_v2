    <div id="bannerSidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="bannerUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="banner_h_id" id="banner_h_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="previewimgdiv">
                                    <img id="previewImg" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Title</label>
                                    <input type="text" class="form-control" name="title" id="etitle"
                                        placeholder="Title">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title_color">Title Color</label>
                                    <input type="color" class="form-control" name="title_color" id="title_color"
                                        placeholder="Title Color">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title_color">Details Color</label>
                                    <input type="color" class="form-control" name="descriptionColor"
                                        id="descriptionColor" placeholder="Details Color">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title_color">Title Font Size</label>
                                    <input type="text" class="form-control" name="titleFontSize" id="titleFontSize"
                                        placeholder="Title Font Size">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title_color">Details Font Size</label>
                                    <input type="text" class="form-control" name="descriptionFontSize"
                                        id="descriptionFontSize" placeholder="Details Font Size">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Details</label>
                                    <textarea class="form-control text-area-height" name="details"
                                        id="edetails"></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
