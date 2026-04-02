<div class="frontend_content">

    <!--slider-area-end-->

    <div class="slider-page"></div>
    <div class="col-md-10 col-md-offset-1">
        <h2 class="text-center" style="color:#1d63ac; font-size:38px;">MARKET PLACE</h2>
    </div>
    <div class="col-md-8 col-md-offset-2">
        <!-- Start Service -->
        <form action="" method="get">
            <div class="input-group">
                <input type="text" name="search" class="form-control" style="height:51px" placeholder="Search for...">
                <span class="input-group-btn">
                    <button class="btn btn-success" style="height:50px" type="submit"><i class="fa fa-search fa-fw"></i>
                        Search</button>
                </span>

            </div>
        </form>
        <div style="clear:both"></div><br />
        <!-- End Service -->
    </div>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-9">
                <?php foreach($jobdata as $value): ?>
                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="service-item">
                        <div class="titleclass">
                            <p style="border-bottom:1px solid #4239392e; margin:5px 5px 0px 5px;"><a href="<?php echo base_url('jobs/index/'.$value->b_cat_id); ?>"><b><?php echo $value->category_name; ?></b></a></p>
                        </div>
                        <a title="View Details" href="#">
                            <div class="service-box">
                                <img src="<?php echo base_url('uploads/images/business/'.$value->thumbnail); ?>" alt="Steam Cleaning" style="width: 90%; height: 160px; margin-left:5%;  padding: 9px; border-radius:1px;">
                            </div>
                        </a>
                        <div class="sideberprice">
                            <a style="color:#FFF;" href="#"> $<?php echo $value->budget; ?> </a>
                        </div>
                        <div class="service-box-inner">
                            <a title="View Details" href="<?php echo base_url('jobs/details/'.$value->id); ?>">View details</a>
                        </div>
                        <div class="titleclass">
                            <a title="View Details" href="<?php echo base_url('jobs/details/'.$value->id); ?>">
                                <h4 style="margin-left:5px;"><?php echo $value->job_title; ?></h4>
                            </a>
                            <div class="col-md-12" style="margin-top: -10px;">
                                <div class="col-md-7 row">
                                    <p style="font-size:13px;"><?php echo $value->address; ?></p>
                                </div>
                                <div class="col-md-5 pull-right row">
                                    <p class="pull-right"><span class="fa fa-star checked"></span> 5 Stars </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach ?>

                <div style="clea:both"></div>
                <div class="col-md-11">
                    <a href="<?php echo base_url('/alljobs'); ?>" style="color:#1c63ac" class="pull-right">See more..</a>
                </div>
                <br /><br />
            </div>
            <div class="col-md-3" style="background:#6587c19c !important">
                <h4 style="color:#ffffff;">Jobs Advertisement</h4>
                <?php foreach($addjobdata as $value): ?>
                <div class="row col-md-12 col-sm-12 col-xs-12">
                    <div class="service-item">
                        <div class="titleclass">
                            <p style="border-bottom:1px solid #4239392e; margin:5px 5px 0px 5px;"><a href="<?php echo base_url('jobs/index/'.$value->b_cat_id); ?>"><b><?php echo $value->category_name; ?></b></a></p>
                        </div>
                        <a title="View Details" href="#">
                            <div class="service-box">
                                <img src="<?php echo base_url('uploads/images/business/'.$value->thumbnail); ?>" alt="Steam Cleaning" style="width: 90%; height: 160px; margin-left:5%;  padding: 9px; border-radius:1px;">
                            </div>
                        </a>
                        <div class="sideberprice">
                            <a style="color:#FFF;" href="#"> $<?php echo $value->budget; ?> </a>
                        </div>
                        <div class="service-box-inner">
                            <a title="View Details" href="<?php echo base_url('jobs/details/'.$value->id); ?>">View details</a>
                        </div>
                        <div class="titleclass">
                            <a title="View Details" href="<?php echo base_url('jobs/details/'.$value->id); ?>">
                                <h4 style="margin-left:5px;"><?php echo $value->job_title; ?></h4>
                            </a>
                            <div class="col-md-12" style="margin-top: -10px;">
                                <div class="col-md-7 row">
                                    <p style="font-size:13px;"><?php echo $value->address; ?></p>
                                </div>
                                <div class="col-md-5 pull-right row">
                                    <p class="pull-right"><span class="fa fa-star checked"></span> 5 Stars </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
             <?php endforeach ?>
            </div>
        </div>


        <div style="clea:both"></div>
    </div>
    



    <style>
        .sideberprice {
            position: absolute;
            top: 16%;
            border-radius: 0px 5px 5px 0px;
            padding: 5px;
            background-color: #333333e0;
        }

        .btn-search {
            background: #424242;
            border-radius: 0;
            color: #fff;
            border-width: 1px;
            border-style: solid;
            border-color: #1c1c1c;
        }

        .btn-search:link,
        .btn-search:visited {
            color: #fff;
        }

        .btn-search:active,
        .btn-search:hover {
            background: #1c1c1c;
            color: #fff;
        }

        .sidemenu ul li {
            display: block;
            text-align: center;
            background: #1378bd;
            border: 1px solid #fefefe;
            margin-top: 1px;
            padding: 3px 0px 3px 0px;
            color: white;
        }

        .sidemenu ul li a {

            color: white;
        }

        .sidemenu ul .actived {
            display: block;
            text-align: center;
            background: #1378bd;
            border: 1px solid #fefefe;
            margin-top: 1px;
            padding: 3px 0px 3px 0px;
            color: white;
        }

        .titleclass a h4 {
            padding: 1px 1px 1px 5px;
            color: #6d6969;
        }

        .titleclass h5 {
            color: #949494;
        }

        .checked {
            color: orange;
        }
    </style>
    <!--our-services-area-end-->
</div>
<div style="clear:both"></div>

<script>
    $('.gender').click(function () {
        $(this).find('.btn').toggleClass('active');
        if ($(this).find('.btn-primary').length > 0) {
            $(this).find('.btn').toggleClass('btn-primary');
        }
        $(this).find('.btn').toggleClass('btn-default');
    });
</script>
