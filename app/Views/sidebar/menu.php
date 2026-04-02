    <div id="menuSidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNavForMenu()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form form method="post" id="menuUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="menu_h_id" id="menu_h_id">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="ehome">Home</label>
                                        <input type="text" name="home" id="ehome" class="form-control ehome"
                                            placeholder="Home" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="eabout">About</label>
                                        <input type="text" name="about" id="eabout" class="form-control"
                                            placeholder="About" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="eservices">Services</label>
                                        <div class="cal-icon">
                                            <input class="form-control" name="services" id="eservices"
                                                placeholder="Services" type="text" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="egallery">Gallery</label>
                                        <input type="text" name="gallery" id="egallery" class="form-control"
                                            placeholder="Gallery" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="eblog">Blog</label>
                                        <input type="text" name="blog" id="eblog" class="form-control"
                                            placeholder="Blog" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="econtact">Contact</label>
                                        <input type="text" name="contact" id="econtact" class="form-control"
                                            placeholder="Contact" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="eclients">Clients</label>
                                        <input type="text" name="clients" id="eclients" class="form-control"
                                            placeholder="Clients" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="menuSize">Menu Size</label>
                                        <input type="text" name="menuSize" id="menuSize" class="form-control"
                                            placeholder="Menu Size" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="header_bg_Color">Header BG Color</label>
                                        <input type="color" class="form-control" name="header_bg_Color"
                                            id="header_bg_Color">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menuColor">Menu Color</label>
                                        <input type="color" class="form-control" name="menuColor" id="menuColor">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menuHoverColor">Menu Hover Color</label>
                                        <input type="color" class="form-control" name="menuHoverColor"
                                            id="menuHoverColor">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menuHover_bg_Color">Menu Hover BG Color</label>
                                        <input type="color" class="form-control" name="menuHover_bg_Color"
                                            id="menuHover_bg_Color">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="menu_bg_Color">Menu BG Color</label>
                                        <input type="color" class="form-control" name="menu_bg_Color"
                                            id="menu_bg_Color">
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
