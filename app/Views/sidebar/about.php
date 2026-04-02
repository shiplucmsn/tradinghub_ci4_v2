    <div id="aboutSidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNavAbout()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="aboutUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="about_h_id" id="about_h_id">
                        <div class="row">
                            <div class="col-md-6">
                                <div id="previewimgdivAbout_1">
                                    <img id="previewImgAboutbackground" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="backgroundimage" onchange="previewFile(this);" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div id="previewimgdivAbout_2">
                                    <img id="previewImgAbout1" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="image" onchange="previewImageFront(this);">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div id="previewimgdivAbout_3" style="height:100px;width:110px">
                                    <img id="previewImgAbout2" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="image2" onchange="previewImageFront2(this);">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div id="previewimgdivAbout_4" style="height:100px;width:110px">
                                    <img id="previewImgAbout3" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="image3" onchange="previewImageFront3(this);">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div id="previewimgdivAbout_5" style="height:100px;width:110px">
                                    <img id="previewImgAbout4" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="image4" onchange="previewImageFront4(this);">
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div id="previewimgdivAbout_2">
                                    <img id="previewImgAbout" src="" alt="Placeholder">
                                    <div class="fileupload btn">
                                        <span class="btn-text">edit</span>
                                        <input class="upload" type="file" name="image" onchange="previewImageFront(this);">
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <div class="row">
                            <div class="col-md-12">

                                <div class="form-group">
                                    <label for="" style="margin-top: 50px;">Title</label>
                                    <input type="text" class="form-control" name="about_title" id="about_title" value=""
                                        placeholder="Title">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Descrition</label>
                                    <textarea class="form-control text-area-height" name="about_descrition"
                                        id="about_descrition"></textarea>
                                </div>
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Descrition Two</label>
                                    <textarea class="form-control text-area-height" name="about_descrition2"
                                        id="about_descrition2"></textarea>
                                </div>
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Descrition Three</label>
                                    <textarea class="form-control text-area-height" name="about_descrition3"
                                        id="about_descrition3"></textarea>
                                </div>
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Descrition Four</label>
                                    <textarea class="form-control text-area-height" name="about_descrition4"
                                        id="about_descrition4"></textarea>
                                </div>
                            </div>
                        </div> 
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
