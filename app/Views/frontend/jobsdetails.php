
<div class="frontend_content">
<!--slider-area-end-->
<div class="slider-page"></div>
<div class="container-fluid">
<div class="row">
<div class="col-md-12 col-sm-12 col-xs-12">
<div class="jobsrightbar">
<div class="task-header col-md-12">
<div class="details-panel col-md-9 col-sm-12 col-xs-12">
<div class="step-bar-holder">
<div class="task-details-step-bar left">
    <div class="step completed" data-ui-test="completed-task-state">Open</div>
    <span class="step" data-ui-test="pending-task-state">Assigned</span>
    <span class="step" data-ui-test="pending-task-state">Completed</span>
</div>
<div class="pull-right">
    <button type="button" class="btn btn-success">Follow</button>
</div>
<h1 class="task-title text-h2" data-ui-test="task-details-title" id="design-build-test-electronic-circuit-13621750">
    <?php echo $jobdata->job_title; ?>
</h1>
<div class=" col-md-12 ">
    <div class="col-md-12 posted">
        <div class="col-md-5 col-xs-12">
            <a class="avatar-img interactive" href="/users/sandra-a-12934817/" style="float: left;">
                <img src="https://eu7cmie.cloudimg.io/s/crop/64x64/https://airtasker-page-assets.s3.amazonaws.com/runner/images/person-1.png"
                    alt=""></a>
            <div class="posted-details">
                <div>
                    <span class="bold small-title">Posted by</span> <span class="user-name-holder">
                        <a href="" class="user-name" data-ui-test="user-name">Jon 
                            Doho
                        </a>
                    </span>
                    <span><a href="{{URL::to('/portfolio')}}">Profile</a></span>
                </div>
            </div>
        </div>
        <div class="col-md-5  col-xs-8 ">
            <div class="planned-for small-title"> <i class="fa fa-calendar" aria-hidden="true"></i>
                Due date</div>
            <div class="time-date">Tuesday, 19th Feb 2019</div>

            <div><time itemprop="" datetime="7 mins ago">7 mins ago</time></div>
        </div>
        <div class="col-md-2  col-xs-4">
            <div class="location">
                <h2 class="title small-title"> <i class="fa fa-map-marker" aria-hidden="true"></i>
                    Location</h2>
                <p class="text">Remote <br />
                    <a class="view-map" href="https://www.google.com/maps/search/?api=1&amp;query=Penrith+NSW,+Australia"
                        target="_blank">View map</a>
                </p>

            </div>
        </div>
    </div>

</div>
<div class="details col-md-12">
    <style>
        .popupimg {
        margin-top: 10px;
    }
    .popupimg a img {
        height: 200px;
        width: 350px;
    }                               
    .popupimg .col-md-4 {
        margin-top: 10px;
        margin-bottom: 10px;
    }
    .popupimg a img:hover {
        transform: scale(1.1);
        transition: 1s;
    }
</style>
    <?php 
        if($jobdata->screenshort){
            $explodedata = explode(',', $jobdata->screenshort);
        }else{
            $explodedata = array();
        }                                       
    ?>
    <div class="col-md-6">
        <div class="col-md-12 col-xs-12">
            <div class="row popupimg">
                <?php foreach($explodedata as $key=>$value):
                    
                        if($key == 0){
                            $display =  "display:block";
                        }else{
                            $display =  "display:none";
                        }
                    ?>
                <div class="col-md-4" style="<?php echo $display; ?>">
                    <a class="example-image-link  " href="<?php echo base_url('uploads/images/business/'.$value); ?>"
                        data-lightbox="example-set" data-title="image-1">
                        <img class="example-image" src="<?php echo base_url('uploads/images/business/'.$value); ?>"
                            alt="<?php echo $value; ?>" />
                    </a>
                </div>
                    <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xs-12">
        <div class="detailsname">
            <h3>Details</h3>
        </div>
        <div class="detailscontent">
            <p style="text-align: justify;">
                <?php echo $jobdata->job_details; ?>
            </p>

        </div>
    </div>
</div>
</div>
</div>
<div class="sidebar center col-md-3 col-sm-12 col-xs-12">
<div class="jobbudget">
<div class="jobsbudgettext">
    <h3 class="text-center">Task Budget</h3>
</div>
<div class="jobsbudgetprice">
    <p class="text-center"> <span>$</span> <?php echo $jobdata->budget; ?></p>
</div>
<div class="jobsbudgetoffer">
    <button type="button" class="btn btn-success btn-block" data-toggle="modal"
        data-target="#makeoffer">Make An offer</button>
</div>

</div>

<div class="moreoption">
<div class="form-group">
    <div class="dropdown">
        <a class="btn btn-primary btn-block dropdown-toggle" type="button" data-toggle="dropdown">More
            Option..
            <span class="caret pull-right"></span></a>
        <ul class="dropdown-menu similarjobstask">
            <li><a href="#" data-toggle="modal" data-target="#similartask">Post A
                    Similar Job</a></li>
            <li class="divider"></li>
            <li><a href="#" data-toggle="modal" data-target="#setupalert">Set Up Alerts</a></li>

        </ul>
    </div>
</div>
</div>

<div class="sharecontainer">
<div class="share">
    <p class="text-center">Share</p>
</div>
<div class="icon">
    <a href="" class="facebook "><i class="fa fa-facebook"></i> </a>
    <a href="" class="twitter"><i class="fa fa-twitter"></i> </a>
    <a href=" " class="google-plus"><i class="fa fa-google-plus"></i> </a>
    <a href="" class="linkedin-square"><i class="fa fa-linkedin-square"></i> </a>

</div>
</div>
</div>
<div style="clear:both"></div>
</div>
</div>
<!-- Similar job Here -->
<div class="col-md-12">
<hr />
<h2 class="text-center">Similar Jobs</h2>
<?php foreach($similarjobs as $value): ?>
<div class="col-md-3 col-sm-6 col-xs-12">
<div class="service-item">
<div class="titleclass">
<p style="border-bottom:1px solid #4239392e; margin:5px 5px 0px 5px;"><a href="<?php echo base_url('categoryjobslist/'.$value->b_cat_id); ?>"><b><?php echo $value->category_name; ?></b></a></p>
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
    <?php endforeach; ?>
</div>

<!-- =================== start similartask modal content  developer:haidar ================  -->
<style>
.panel-heading .accordion-toggle:after {
/* symbol for "opening" panels */
font-family: 'Glyphicons Halflings';
/* essential for enabling glyphicon */
content: "\e114";
/* adjust as needed, taken from bootstrap.css */
float: right;
/* adjust as needed */
color: grey;
/* adjust as needed */
}
.panel-heading .accordion-toggle.collapsed:after {
/* symbol for "collapsed" panels */
content: "\e080";
/* adjust as needed, taken from bootstrap.css */
}
.panel-default>.panel-heading {
color: #333;
background-color: #023971;
border-color: #011b27;
color: #fff;
}
.panel-heading h4 a {
color: white;
}
.panel-heading h4 a:hover {
color: white ;
}

</style>
<!-- ----------------------------- Modal Post A Similar Task ----------------------- -->
<div id="makeoffer" class="modal fade" role="dialog" style="margin-top:60px">
<div class="modal-dialog">
<!-- Modal content-->
<div class="modal-content">
<div class="modal-body">
<h2 class="text-center">To confirm your offer</h2>
<div class="panel-group" id="accordion">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                    href="#collapseOne">
                    Upload Your Profile
                </a>
            </h4>
        </div>
        <div id="collapseOne" class="panel-collapse collapse in">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life
                accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                cupidatat skateboard dolor brunch. Food truck quinoa nesciunt
                laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird
                on it squid single-origin coffee nulla assumenda shoreditch et.
                Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred
                nesciunt sapiente ea proident. Ad vegan excepteur butcher vice
                lomo. Leggings occaecat craft beer farm-to-table, raw denim
                aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                    href="#collapseTwo">
                    Provide your bank account details
                </a>
            </h4>
        </div>
        <div id="collapseTwo" class="panel-collapse collapse">
            <div class="panel-body">
                Provide your bank account details
            </div>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                    href="#collapseThree">
                    Provide a Billing Address
                </a>
            </h4>
        </div>
        <div id="collapseThree" class="panel-collapse collapse">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life
                accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                cupidatat skateboard dolor brunch. Food truck quinoa nesciunt
                laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird
                on it squid single-origin coffee nulla assumenda shoreditch et.
                Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred
                nesciunt sapiente ea proident. Ad vegan excepteur butcher vice
                lomo. Leggings occaecat craft beer farm-to-table, raw denim
                aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                    href="#collapseFour">
                    Provide a Date of Birth
                </a>
            </h4>
        </div>
        <div id="collapseFour" class="panel-collapse collapse">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life
                accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                cupidatat skateboard dolor brunch. Food truck quinoa nesciunt
                laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird
                on it squid single-origin coffee nulla assumenda shoreditch et.
                Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred
                nesciunt sapiente ea proident. Ad vegan excepteur butcher vice
                lomo. Leggings occaecat craft beer farm-to-table, raw denim
                aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4 class="panel-title">
                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                    href="#collapseFive">
                    Provide a Mobile Number
                </a>
            </h4>
        </div>
        <div id="collapseFive" class="panel-collapse collapse">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life
                accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                cupidatat skateboard dolor brunch. Food truck quinoa nesciunt
                laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird
                on it squid single-origin coffee nulla assumenda shoreditch et.
                Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred
                nesciunt sapiente ea proident. Ad vegan excepteur butcher vice
                lomo. Leggings occaecat craft beer farm-to-table, raw denim
                aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>
<!-- ----------------------------- Modal Set Up Alerts ----------------------- -->

<!-- ----------------------------- Modal Post A Similar Task ----------------------- -->
<div id="similartask" class="modal fade" role="dialog" style="margin-top:60px">
<div class="modal-dialog">
<!-- Modal content-->
<div class="modal-content">
<div class="modal-body">
<div class="row">
    <div class="col-md-12 col-lg-12">
        <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/validationEngine.jquery.min.css" />
        <link type="text/css" rel="stylesheet" href="{{URL::to('/')}}/assets/getitready_front_end/wizard/css/style.css" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.1/jquery.min.js"></script>
        <script src="https://cdn.rawgit.com/artoodetoo/formToWizard/v0.0.2/jquery.formtowizard.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/jquery.validationEngine.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/languages/jquery.validationEngine-en.min.js"></script>
        <script src="{{URL::to('/')}}/assets/getitready_front_end/wizard/js/custom.js"></script>

        <p class="text-center">Clean my 1 room dusty office</p>
        <form id="SignupForm" method="POST" action="" accept-charset="UTF-8" method="post"
            enctype="multipart/form-data">
           
            <fieldset>
                <legend style="display:none;">Details</legend>
                <div class="row">
                    <div class="form-group col-md-12">
                        <label class="control-label" for="job_title">Jobs Title
                            <span class="text-danger">*</span> </label>
                        <input type="text" class="form-control validate[required]" name="job_title"
                            placeholder="Enter Jobs Title">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-12">
                        <label class="control-label" for="job_details">Describe
                            your Jobs in more detail</label>
                        <P class="control-label" for="job_details">For your safety,
                            please do not share personal information, e.g., email,
                            phone or address.</P>
                        <textarea class="form-control " id="job_details" name="job_details"
                            placeholder="Jobs Details" autocomplete="off" rows="6"></textarea>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend style="display:none;">Location</legend>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="control-label" for="cmobile">Mobile</label>
                        <input type="number" class="form-control" id="cmobile" name="cmobile"
                            placeholder="Enter Company Mobile" autocomplete="off">
                    </div>

                </div>

            </fieldset>
            <fieldset>
                <legend style="display:none;">Budget</legend>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="control-label" for="clongdetails">Long
                            Details</label>
                        <textarea class="form-control" id="clongdetails" name="clongdetails"
                            placeholder="Long Details" autocomplete="off"></textarea>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="control-label" for="cshortdetails"> Short
                            Details</label>
                        <textarea class="form-control" id="cshortdetails" name="cshortdetails"
                            placeholder=" Enter Company Short Details " autocomplete="off"></textarea>
                    </div>
                </div>

            </fieldset>
            <div class="form-group col-md-6" style="margin-top:4px;">
                <button type="submit" id="SaveAccount" class="btn btn-primary ladda-button pull-right"
                    data-plugin="ladda" data-style="expand-left">
                    <i class="fa fa-save"></i> Submit Form
                    <span class="ladda-spinner"></span>
                    <div class="ladda-progress" style="width: 0px;"></div>
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
</div>
</div>
<!-- ----------------------------- Modal Set Up Alerts ----------------------- -->

<div id="setupalert" class="modal fade" role="dialog" style="margin-top:60px">
<div class="modal-dialog">

<!-- Modal content-->
<div class="modal-content">

<div class="modal-body">
<p>Some text in the modal.</p>
</div>

</div>
</div>
</div>
<!-- =================== end similartask modal content  developer:haidar ================  -->
</div>
</div>
</div>
</div>
