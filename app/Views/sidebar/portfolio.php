    <div id="portfolioSidebars" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closePortfolioNav()">X</a>
        <div class="row">
            <div class="container">
                <div class="col-md-12">
                    <form method="post" id="portfolioUpdateForm" enctype="multipart/form-data">
                        <input type="hidden" name="portfolio_h_id" id="portfolio_h_id">
                        
						<div id="previewimgdiv">
                            <img id="previewPortfolioImg"
                                src="<?php echo base_url('uploads/images/website/banner3.jpg')?> " alt="Placeholder">
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" name="photo" onchange="previewFile(this);">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control" name="title" id="portfoliotitle" placeholder="Title">
                        </div>
						<div class="form-group">
                            <label for="">Link</label>
                            <input type="text" class="form-control" name="portfolio_link" id="portfolio_link">
                        </div>
                        <div class="form-group">
                            <label for="">Descrition</label>
                            <textarea class="form-control" name="descrition" id="portfoliodescrition"></textarea>
                        </div>
                        <button type="submit" class="btn custom_button btn-sm btn-block">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
