<div id="footerNavSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeFooterNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="footerNavUpdateForm" enctype="multipart/form-data">
                        
                    <?php foreach($web_menusr->getResult() as $key=>$menuValue)
                    {
                    ?>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->home; ?></label>
                        <input type="hidden" name="footerNav_h_id" id="footerNav_h_id">
                        <input type="text" class="form-control" name="update_home" id="update_home" placeholder="Title">
                    </div>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->about; ?></label>
                        <input type="text" class="form-control" name="update_about" id="update_about"
                            placeholder="Title">
                    </div>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->services; ?></label>
                        <input type="text" class="form-control" name="update_services" id="update_services"
                            placeholder="Title">
                    </div>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->clients; ?></label>
                        <input type="text" class="form-control" name="update_clients" id="update_clients"
                            placeholder="Title">
                    </div>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->gallery; ?></label>
                        <input type="text" class="form-control" name="update_gallery" id="update_gallery"
                            placeholder="Title">
                    </div>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->blog; ?></label>
                        <input type="text" class="form-control" name="update_blog" id="update_blog" placeholder="Title">
                    </div>
                    <div class="form-group">
                        <label for=""><?php echo $menuValue->contact; ?></label>
                        <input type="text" class="form-control" name="update_contact" id="update_contact"
                            placeholder="Title">
                    </div>
                    <?php
                    }?>
                        
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
