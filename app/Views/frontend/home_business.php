
<div class="frontend_content">
    <div class="slider-page"></div>
    <!-- ======================== business search and backround  Developer : Md.Haidar Ali -------------------------------->
    <div class="col-md-12 col-xs-12" style="margin:0;padding:0;">
        <div class="businesshomebackground">
            <h1>Business Search 2</h1>
            <div class="search-form">
                <form action="" method="get">
                    <div class="col-md-2"></div>
                    <div class="col-md-8 searchall">
                        <div class="col-md-4 col-xs-12 searchpadding">
                            <div class="inner-addon left-addon">
                                <i class="glyphicon glyphicon-search"></i>
                                <input class="form-control" name="search" type="text"
                                    placeholder="What Are You Looking for ?" aria-label="Search">
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-12 searchlocation">
                            <div class="inner-addon left-addon">
                                <select class="form-control" name="category_name">
                                    <option value=""> Select Category </option>
                                    <?php   
                                    foreach($jobcategory as $view){
                                    ?>
                                    <option value="<?php echo $view->category_name; ?>">
                                        <?php echo $view->category_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-12 searchlocation">
                            <div class="inner-addon left-addon">
                                <i class="glyphicon glyphicon-map-marker"></i>
                                <input class="form-control" name="locationsearch" type="text"
                                    placeholder="Suburb,State,Postcode" aria-label="Search">
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-12 searchbutton">
                            <input class="form-control" type="submit" value="search">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- ================= business list  Developer : Md.Haidar Ali------------------------------------------------------------- -->
    <div class="col-md-12 col-xs-12 " style="padding-top:10px">
        <div class="col-md-1"></div>
        <div class="col-md-10 col-xs-12">
            <?php
            $db = \Config\Database::connect();
            foreach($businessdata as $view):
                $b_s_cat_id = $view->b_s_cat_id;
                $subcatData = null;
                $SubThumbnail = '';
                if (!empty($b_s_cat_id)) {
                    $subcatData = $db->query("SELECT * FROM cld_business_sub_category where id =$b_s_cat_id")->getRow();
                    if (!empty($subcatData)) {
                        $SubThumbnail = $subcatData->thumbnail;
                    }
                }

            ?>
            <div class="col-md-12 well well-lg">
                <div class="col-md-7">
                    <div class="businesslistcat">
                        <a href="<?php echo base_url('business/businessdetails/') . $view->id; ?>"><?php echo $subcatData ? $subcatData->sub_category_name : 'No Category'; ?></a>
                    </div>
                    <div class="businesslistname">
                        <a class="text-justify"
                            href="<?php echo base_url('business/businessdetails/').$view->id; ?>"><?php echo $view->cname; ?></a>
                    </div>
                    <div class="businesslistlocation text-justify">
                        <p> <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $view->state ?></p>
                    </div>

                    <div class="col-md-4 businesslistimage">
                        <?php if(!empty($view->cthumbnail)){?>
                        <div class="businessthumbnail">
                            <img src="<?php echo base_url('uploads/images/business/'.$view->cthumbnail) ?>"
                                style="height:100px">
                        </div>
                        <?php }else{?>
                        <div class="businessthumbnail">
                            <img src="<?php echo base_url('uploads/images/business/thumbnail/'.$SubThumbnail)?>"
                                style="height:100px">
                        </div>
                        <?php }?>
                    </div>

                    <div class="col-md-8 text-justify businesslistdetails">

                        <p class="text-justify" style="min-height: 70px;">                         
                             <?php echo  word_limiter(strip_tags($view->cshortdetails), 25) ?>
                        </p>
                        <div class="col-md-6 col-xs-6">
                            <a class="btn btn-block  customMobile" href="tel:<?php echo $view->cmobile?>" > <i class="fa fa-phone" aria-hidden="true"></i> <?php echo $view->cmobile?> </a>
                        </div>
                        <div class="col-md-6 col-xs-6">
                            <a class="btn  btn-block customMobile" target="_blank" href="<?php echo base_url('/WebsiteTheme/index/'.$view->id)?>" > <i class="fa fa-paper-plane" aria-hidden="true"></i> Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-justify">
                    <?php if(!empty($view->cmap)){ ?>
                    <?php echo $view->cmap;?>
                    <?php }else{?>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3310.70947879778!2d150.9977169147803!3d-33.92287602929795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12be7dfcbeb2f1%3A0xa9d7d9c48f5388dd!2sCMSN%20Network!5e0!3m2!1sen!2sbd!4v1606018085578!5m2!1sen!2sbd"
                        style="height:200px;border: none;width:100%" frameborder="0" style="border:0;"
                        allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>

                    <?php }?>
                </div>
                <div class="col-md-1" style="padding:0;">
                    <div class="view">
                        <div class="viewdetails">
                            <br> <br> <br>
                            <a href="<?php echo base_url('business/businessdetails/').$view->id; ?>">View</a>
                        </div>
                    </div>
                    <div class="mobileview">
                        <a class="btn btn-primary btn-block btnview"
                            href="<?php echo base_url('business/businessdetails/').$view->id; ?>">View</a>
                    </div>
                </div>
                
            </div>
            <?php endforeach ?>

            <div style="clear:both"></div>
            <div class="row">
                <div class="pull-right">
                 <?php echo $links  ?>
                </div>
            </div>
        </div>

    </div>
</div>
<div style="clear:both"></div>


<style>
	.viewdetails {
		/* margin-top: 100px; */
		text-align: center;

	}

	.view {
		background: #3d9ea0;
		min-height: 200px;
		cursor: pointer;

	}

	.view a {
		color: #fff;
	}

	.businesslistcat>a {
		font-family: NationalBold, 'Helvetica Neue', Helvetica, Arial, sans-serif;
		font-size: 14px;
		line-height: 24px;
		color: #807e80;
		text-transform: uppercase;
		margin-bottom: 12px;
	}

	form.example input[type=text] {
		padding: 22px;
		font-size: 17px;
		border-top: none;
		border-left: none;
		border-bottom: 1px solid #3d9ea0;
		float: left;
		width: 80%;
		background: #f1f1f1;
	}


	input[type=text] {
		background-color: #f0f5f9;
	}


	form.example button {
		float: left;
		width: 20%;
		padding: 22px;
		background: #3D9EA0;
		color: white;
		font-size: 17px;
		border: 1px solid grey;
		border-left: none;
		cursor: pointer;
	}

	form.example button:hover {
		background: #e72732;
	}

	form.example::after {
		content: "";
		clear: both;
		display: table;
	}

	::placeholder {
		color: #3D9EA0;
		opacity: 1;
		/* Firefox */
	}

	.btnview {
		background-color: #3d9ea0;
		border-color: #2e6da4;
		color: #fff !important;
		border: 1px solid;
	}

	@media screen and (max-width: 768px) {
		.view {
			display: none;
		}

		.btnview {
			display: block;
		}

	}

	@media screen and (min-width: 768px) {

		.btnview {
			display: none;
		}

	}

	iframe {
		height: 200px !important;
		border: none !important;
		width: 100% !important;
	}

	.businesslistname>a {
		font-family: NationalBold, 'Helvetica Neue', Helvetica, Arial, sans-serif;
		font-weight: 700;
		color: #3d9ea0;
		overflow: visible;
		font-size: 28px;
		line-height: 21px;
	}
</style>

<style>
    .form-control {
        border: 1px solid #246aa8;
    }

    .searchbutton input[type=submit] {
        cursor: pointer;
        background: #3d9ea0;
        color: #e7e7e7;
        border: 1px solid #3d9ea0;
    }
 
    .customMobile{
		color: #3d9ea0 !important;
		background-color: #ffffff;
		border-color: #3d9ea0;	 
		text-align: center;
		font-size: 15px;
		font-weight: 600;
	}
    .customMobile:hover {
		color: #ffffff!important;
		background-color: #3d9ea0;
		border-color: #3d9ea0;
		text-align: center;
		font-size: 13px;
		font-weight: 600;
	}
</style>
