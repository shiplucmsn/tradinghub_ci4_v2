    <div id="footerConfigurationSidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNavFooterConfiguration()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                  
                    <form method="post" id="footerConfigurationUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="f_c_id" id="f_c_id" value="10">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="ehome">Address Font Size</label>
                                        <input type="text" name="addressFontSize" id="addressFontSize" class="form-control ehome"
                                            placeholder="Address Font Size" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="econtact">Footer Logo Height</label>
                                        <input type="text" name="footerLogoHeight" id="footerLogoHeight" class="form-control"
                                            placeholder="Footer Logo Height" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="eclients">Footer Logo Width</label>
                                        <input type="text" name="footerLogoWidth" id="footerLogoWidth" class="form-control"
                                            placeholder="Footer Logo Width" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="menuSize">Navigation Size</label>
                                        <input type="text" name="navigationSize" id="navigationSize" class="form-control"
                                            placeholder="Navigation Size" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="menuSize">Bottom Footer Title</label>
                                        <input type="text" name="bottomFooterTitle" id="bottomFooterTitle" class="form-control"
                                            placeholder="Bottom Footer Title" autocomplete="off">
                                    </div>
                                </div>    
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="menuSize">Bottom Footer Link</label>
                                        <input type="text" name="bottomFooterLink" id="bottomFooterLink" class="form-control"
                                            placeholder="Bottom Footer Link" autocomplete="off">
                                    </div>
                                </div>                                
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="header_bg_Color">Footer BG Color</label>
                                        <input type="color" class="form-control" name="footerBGColor"
                                            id="footerBGColor">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menu_bg_Color">Address Color</label>
                                        <input type="color" class="form-control" name="addressColor"
                                            id="addressColor">
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menuColor">Bottom Footer BG Color</label>
                                        <input type="color" class="form-control" name="bottomFooterBGColor" id="bottomFooterBGColor">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menuHoverColor">Bottom Footer Color</label>
                                        <input type="color" class="form-control" name="bottomFooterColor"
                                            id="bottomFooterColor">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menuHover_bg_Color">Navigation Color</label>
                                        <input type="color" class="form-control" name="navigationColor"
                                            id="navigationColor">
                                    </div>
                                </div>

                            </div>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        label {
            display: contents;
            margin-bottom: 0;
            font-size: 12px;
        }

        .form-control {
            font-size: 12px;
        }
    </style>
