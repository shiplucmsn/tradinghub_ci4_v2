<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <title>Business profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="<?php
$db = \Config\Database::connect(); echo base_url() ?>assets/fbAssets/css/bootstrap.css" rel="stylesheet">
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <!--[if lt IE 9]>
    <script src="//html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="<?php echo base_url() ?>assets/fbAssets/css/facebook.css" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <style>
        .message-box {
            display: none;
            max-height: 79%;
            width: 360px;
            background: #ffffff;
            position: fixed;
            padding-top: 10px;
            bottom: 10%;
            outline-style: outset;
            outline-color: #3D9EA0;
        }

        @media screen and (max-width: 768px)
        {
            .displaynone { display: none;}
        }
        @media (min-width: 992px) and (max-width: 3199px)
        {
            #listDisplayNone {
                display: none;
            }
        }

        #lg-menu li a b{color: #3D9EA0;}

        .swal-button {
            background-color: #3D9EA0;
        }

        .profile-font{
            font-family: "Segoe UI Historic", "Segoe UI", Helvetica, Arial, sans-serif";
            font-style: normal;
            font-weight: 400;
            font-size:15px;
            line-height:20px;
            color: #050505;
        }

        #finalResult{
            background: #3D9EA0 ;
            color: yellowgreen;
            border: solid 2px darkgray;
            font-size: 14px;
            padding: 0px 5px 0 5px;
        }
    </style>
</head>
<div class="wrapper">
    <div class="box">
        <div class="row row-offcanvas row-offcanvas-left">
            <!-- main right col -->
            <div class="column col-sm-12 col-xs-12" id="main">
                <!-- top nav -->
                <div class="navbar navbar-blue navbar-static-top">
                    <div class="navbar-header">
                        <button class="navbar-toggle" type="button" data-toggle="collapse" data-target=".navbar-collapse">
                            <i class="fa fa-bars" aria-hidden="true"></i>
                        </button>
                        <a href="#" class="navbar-brand logo">E</a>
                    </div>
                    <nav class="collapse navbar-collapse" role="navigation">
                        <form class="navbar-form navbar-left">
                            <div class="input-group input-group-sm" style="width:400px">
                                <input class="form-control" placeholder="Search" name="srch-term" id="srch-term" type="text" autocomplete="off">
                                <div class="input-group-btn">
                                </div>
                            </div>
                            <ul style="padding: 0; margin-top: 10px;position: fixed;color:#0b2e13;list-style-type: none;font-variant: unicase;padding: 0% 2% 0% 0%" id="finalResult">

                            </ul>
                        </form>
                        <ul class="nav navbar-nav" id="hideList">
                            <li>
                                <a href="<?=base_url()?>Customerlogin/dashboard"><i class="glyphicon glyphicon-home"></i>Home</a>
                            </li>
                            <li id="listDisplayNone">
                                <a href="#postModal" role="button" data-toggle="modal"><i class="glyphicon glyphicon-plus"></i><?php echo (!empty($postData[0]->cname)) ? $postData[0]->cname : "" ;  ?></a>
                            </li>
                            <?php

                            if(($url == session()->get('CustomerAccessId')) == false){?>

                                <li id="listDisplayNone"><a style="font-size: 16px" href="#" id="<?php echo (!empty($url)) ? ($url) : "";?>" onclick="friendAdd('<?php echo $url ?>')"><span class="glyphicon glyphicon-user"></span><b>Send Request</b></a></li>
                            <?php }else{ ?>

                                <li id="listDisplayNone"><a href="#" id="<?php echo (!empty($url)) ? ($url) : "";?>" onclick="receiveFriendRequest('<?php echo $url ?>')"><span class="glyphicon glyphicon-user"></span><b>Business Request</b></a>
                                    <ul>
                                        <?php



                                        $friendRequestt = json_decode($friendRequest);
                                        if(is_array($friendRequestt) || is_object($friendRequestt))
                                        {
                                            foreach ($friendRequestt as $data)
                                            {
                                                $db->select('cname,cthumbnail');
                                                $db->where('id',$data);
                                                $query = $db->get('cld_businesses');
                                                $customer = $query->getRow();
                                                ?>
                                                <li id="listDisplayNone"><a style="color:#050505;font-size: 16px" href="#" id="<?php echo (!empty($data)) ? ($data) : "";?>" onclick="receiveFriendRequest('<?php echo $data ?>')"><span class="glyphicon glyphicon-user"></span><b><?=$customer->cname;?></b></a></li>
                                            <?php  }} ?>
                                    </ul>
                                </li>
                            <?php  } ?>
                            <li id="listDisplayNone">
                                <a onclick="mobileMessage()" id="mobileMessage"  data-toggle="modal" data-target="#myModal" href="#"><i class="glyphicon glyphicon-plus"></i>Contact</a>
                            </li>
                            <li id="listDisplayNone">
                                <a  data-toggle="modal" data-target="#myModall" href="#"><i class="glyphicon glyphicon-plus"></i>Inbox</a>
                            </li>
                            <li id="listDisplayNone">
                                <a href="#"><i class="glyphicon glyphicon-plus"></i>Merketplace</a>
                            </li>
                        </ul>

                        <ul id="logout" class="nav navbar-nav navbar-right">
                            <li class="dropdown">
                                <a href="<?php echo base_url('customerlogin/customerLogout'); ?>" class="dropdown-toggle" data-toggle="dropdown">
                                    Logout
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="<?php echo base_url('customerlogin/customerLogout'); ?>">Logout</a></li>
                                </ul>
                            </li>
                        </ul>

                    </nav>
                </div>
                <!-- /top nav-->

                <div class="padding">
                    <div class="full col-sm-12">
                        <div class="row">

                            <div style="color:#b2b3b3;" class="column col-sm-3 col-xs-1 sidebar-offcanvas displaynone" id="sidebar">

                                <ul class="nav">
                                    <li>
                                        <a href="#" data-toggle="offcanvas" class="visible-xs text-center">
                                            <i class="glyphicon glyphicon-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="nav hidden-xs" id="lg-menu" style="position: fixed;">
                                    <li class="active"><a style="color:black;font-size: 16px" href="#"><i class="glyphicon glyphicon-list-alt"></i> <b><?php echo (!empty($postData[0]->cname)) ? $postData[0]->cname : "" ;  ?></b></a></li>
                                    <!--                                    <li><a style="color:#050505;font-size: 16px" href="#"><span class="glyphicon glyphicon-user"></span><b>Find Business</b></a></li>-->
                                    <?php

                                    if(($url == session()->get('CustomerAccessId')) == false){?>

                                        <li><a style="color:#050505;font-size: 16px" href="#" id="<?php echo (!empty($url)) ? ($url) : "";?>" onclick="friendAdd('<?php echo $url ?>')"><span class="glyphicon glyphicon-user"></span><b>Send Request</b></a></li>
                                    <?php }else{ ?>

                                        <li><a style="color:#050505;" href="#" id="<?php echo (!empty($url)) ? ($url) : "";?>" onclick="receiveFriendRequest('<?php echo $url ?>')"><span class="glyphicon glyphicon-user"></span><b>Business Request</b></a>
                                            <ul>
                                                <?php

                                                $friendRequest = json_decode($friendRequest);

                                                if(is_array($friendRequest) || is_object($friendRequest))
                                                {
                                                    foreach ($friendRequest as $data)
                                                    {
                                                        $db->select('cname,cthumbnail');
                                                        $db->where('id',$data);
                                                        $query = $db->get('cld_businesses');
                                                        $customer = $query->getRow();
                                                        ?>
                                                        <li><a style="color:#050505;font-size: 16px" href="#" id="<?php echo (!empty($data)) ? ($data) : "";?>" onclick="receiveFriendRequest('<?php echo $data ?>')"><span class="glyphicon glyphicon-user"></span><b><?=$customer->cname;?></b></a></li>
                                                    <?php  }} ?>
                                            </ul>
                                        </li>
                                    <?php  } ?>


                                    <li><a style="color:#050505;font-size: 16px" href="#"><span class="glyphicon glyphicon-shopping-cart"></span></i><b>Merketplace</b></a></li>
                                    <li>

                                        <a onclick="inboxPanel()" style="color:#050505;font-size: 16px" href="#"><span class="glyphicon glyphicon-shopping-cart"></span></i><b>Inbox</b></a>
                                        <ul>
                                            <div id="inboxPanel" style="max-height:300px;max-width:80%;background:#FFFFFF;display: none;border: 2px solid green;overflow:scroll;">
                                                <div class="row">
                                                    <?php foreach ($customerInboxMessage as $key): ?>
                                                        <div class="col-md-3">
                                                            <p style="color: #3D9EA0"><?php echo (isset($key->senderName)) ? $key->senderName : ''; ?></p>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <p style="color: black"><?=$key->message;?></p>
                                                        </div>

                                                        <div class="clearfix"></div>

                                                    <?php endforeach;?>

                                                </div>
                                            </div>
                                        </ul>
                                    </li>
                                </ul>
                                <ul class="list-unstyled hidden-xs" id="sidebar-footer">
                                    <li>

                                    </li>
                                </ul>

                                <!-- tiny only nav-->
                                <ul class="nav visible-xs" id="xs-menu">
                                    <li><a href="#" class="text-center"><i class="glyphicon glyphicon-list-alt"></i></a></li>
                                </ul>

                            </div>

                            <div class="col-sm-12 col-md-6">
                                <div class="well">
                                    <form action="<?php echo base_url('Customerlogin/dashboard') ?>" method="post" class="form-horizontal"
                                          enctype="multipart/form-data">
                                        <h4>What's New</h4>
                                        <div class="form-group" style="padding:14px;">
                                            <textarea name="postTextContent" class="form-control" placeholder="Update your status"></textarea>
                                        </div>
                                        <ul class="list-inline" style="padding-bottom: 10px">
                                            <div>
                                                <li class="col-xs-10" >
                                                    <input type="file" name="gallery[]" multiple></li>
                                            </div>
                                            <div  class="col-xs-2">
                                                <button style="background:#3D9EA0" class="btn btn-primary pull-right" type="submit">Post</button>
                                            </div>
                                        </ul>
                                        <?php echo form_close(); ?>
                                </div>

                                <?php  foreach($postData as $data):

                                    ?>
                                    <div class="panel panel-default">
                                        <div class="col-md-12" style="width: 100%;padding: 2% 0% 5% 5%;">
                                            <?php if(isset($data->cus_id)): ?>
                                            <div class="col-md-1" style="overflow: hidden">
                                                <img  style="height: 30px;border: 1px solid #3d9ea0;border-radius: 20px;" src="<?php echo base_url('') ?>asset/images/default.jpg">
                                            </div>
                                            <div class="col-md-11" style="padding-left:10px">
                                                <a style="color:#3D9EA0" href="<?php echo base_url('') ?>customerlogin/customerProfile/<?=$data->cus_id; ?>">
                                                    <?=$data->cname; ?>
                                                    <?php if(!empty($data->shared_cumtomer_name))
                                                    {
                                                        echo "Shared" ." ". $data->shared_cumtomer_name ." ". "Post";
                                                    }
                                                    ?>
                                                </a>
                                                <?php endif; ?>
                                            </div>

                                        </div>

                                        <div style="width: 100%;padding: 0% 5% 0% 5%;padding-top: 1%" class="post-content" style=";text-align:justify ">
                                            <?=$data->cus_post_content;?>
                                        </div>
                                        <div class="panel-thumbnail" style="overflow: hidden;">

                                            <?php if (!empty($data->cus_image)) { ?>
                                                <img style="width: 100%;padding: 5% 5%;" class="profile"  src="<?php echo base_url('') ?>/uploads/images/timeline_post_image/<?=$data->cus_image; ?>">
                                            <?php } ?>


                                        </div>
                                        <div class="panel-body">
                                            <!--<button type="button" class="btn btn-default">Comment</button>-->
                                        </div>
                                    </div>
                                <?php  endforeach; ?>

                            </div>







                            <ul class="nav hidden-xs col-sm-offset-2" id="lg-menu" style=" position: fixed;bottom:2%; right: 10%">
                                <div class="col-sm-4 displaynone">
                                    <!-- messagebox start  -->
                                    <div id="messagebox" class="message-box" style="overflow: scroll">
                                        <?php
                                        if (!empty($friendData)):
                                            foreach ($friendData as $key):
                                                ?>
                                                <div class="col-md-offset-1">
                                                    <!-- <form id="frmrecord"> -->
                                                    <div class="col-md-12">
                                                        <?php if (empty($key->cthumbnail)){ ?>

                                                            <img style="height:30px;border: 1px solid #3d9ea0;border-radius:20px;vertical-align:middle" class="profile"  src="<?php echo base_url('') ?>/asset/images/default.jpg">
                                                        <?php }else{ ?>
                                                            <img style="height:30px;border: 1px solid #3d9ea0;border-radius:20px;vertical-align:middle" class="profile"  src="<?php echo base_url('') ?>/uploads/images/timeline_post_image/<?=$data->cus_image; ?>">
                                                        <?php }?>
                                                        <?=$key->cname;?>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="col-md-8" style="padding:0px 0px;">
                                                            <div class="input-group" class="">
                                                                <input  style="width: 100%;" type="text" class="form-control" id="message<?=$key->id;?>" name="message" placeholder="Aa" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2" style="padding-left:0px">
                                                            <button onclick="messageInsert($('#message<?php echo $key->id;?>').val(),'<?php echo $key->id;?>')" style="float: right"  id="messageSubmit" class="btn btn-default"><i style="color:#3D9EA0;" class="fa fa-paper-plane" aria-hidden="true"></i></button>
                                                        </div>
                                                        <div class="col-md-2">

                                                        </div>

                                                    </div>
                                                    <!-- </form> -->

                                                </div>

                                                <div class="clearfix"></div>
                                            <?php
                                            endforeach;
                                        endif;
                                        ?>

                                    </div>
                                    <!--messagebox end -->
                                    <li onclick="messengerbox()" id="messengerbox"><h3>Contacts</h3></li
                            </ul>
                        </div>
                    </div>
                    <!--/row-->
                    <div class="row" id="footer">
                        <div class="col-sm-6">

                        </div>
                        <div class="col-sm-6">
                            <p>
                            </p>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>
</div>
</div>


<!--post modal-->
<div id="postModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                Update Status
            </div>
            <div class="modal-body">
                <form class="form center-block">
                    <div class="form-group">
                        <textarea class="form-control input-lg" autofocus="" placeholder="What do you want to share?"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div>
                    <button class="btn btn-primary btn-sm" data-dismiss="modal" aria-hidden="true">Post</button>
                    <ul class="pull-left list-inline"><li><a href=""><i class="glyphicon glyphicon-upload"></i></a></li><li><a href=""><i class="glyphicon glyphicon-camera"></i></a></li><li><a href=""><i class="glyphicon glyphicon-map-marker"></i></a></li></ul>
                </div>
            </div>
        </div>
    </div>
</div>


<!--mobile messenger start-->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="text-align: center"  class="modal-title">Contacts</h4>
            </div>
            <div class="modal-body">
                <div>

                    <?php
                    if (!empty($friendData)):
                        foreach ($friendData as $key):
                            ?>
                            <div class="col-xs-offset-1 col-sm-offset-1">
                                <!-- <form id="frmrecord"> -->
                                <div class="col-xs-12 col-xs-offset-1">
                                    <?=$key->cname;?>
                                </div>
                                <div class="col-md-12 ">
                                    <div class="col-xs-2">
                                        <img style="height:30px;border: 1px solid #3d9ea0;border-radius:20px;vertical-align:middle" class="profile"  src="<?php echo base_url('') ?>/asset/images/default.jpg">
                                    </div>
                                    <div class="col-md-8 col-xs-8">
                                        <div class="input-group" class="">
                                            <input  style="width: 100%;" type="text" class="form-control" id="messagee<?=$key->id;?>" name="message" placeholder="Aa" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-xs-2" style="padding-left:0px">
                                        <button onclick="messageInsert($('#messagee<?php echo $key->id;?>').val(),'<?php echo $key->id;?>')"   id="messageSubmit" class="btn btn-default"><i style="color:#3D9EA0;" class="fa fa-paper-plane" aria-hidden="true"></i></button>
                                    </div>
                                </div>

                            </div>
                            <div class="clearfix"></div>

                        <?php
                        endforeach;
                    endif;
                    ?>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<!--mobile messenger end-->


<!--mobile inbox message start-->
<div class="modal fade" id="myModall" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 style="text-align: center"  class="modal-title">Inbox</h4>
            </div>
            <div class="modal-body">
                <div>

                    <ul>
                        <div id="inboxPanel" style="max-height:300px;max-width:80%;background:#FFFFFF;border: 2px solid green;overflow:scroll;">

                            <div class="row">
                                <?php foreach ($customerInboxMessage as $key):
                                    ?>
                                    <div class="col-md-3 col-xs-3">
                                        <p style="color: #3D9EA0;font-size: 10px"><?php echo (isset($key->senderName)) ? $key->senderName : ''; ?></p>
                                    </div>
                                    <div class="col-xs-3">

                                    </div>
                                    <div class="col-md-9 col-xs-6">
                                        <p style="color: black">
                                            <?=$key->message;?>
                                        </p>
                                    </div>
                                    <div class="clearfix"></div>

                                <?php endforeach;?>
                            </div>

                        </div>
                    </ul>




                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<!--mobile inbox message end-->



<script type="text/javascript" src="<?php echo base_url() ?>assets/fbAssets/js/jquery.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/fbAssets/js/bootstrap.js"></script>
<script type="text/javascript">

    $(document).ready(function() {

        // alert('hi');
        $('[data-toggle=offcanvas]').click(function() {
            $(this).toggleClass('visible-xs text-center');
            $(this).find('i').toggleClass('glyphicon-chevron-right glyphicon-chevron-left');
            $('.row-offcanvas').toggleClass('active');
            $('#lg-menu').toggleClass('hidden-xs').toggleClass('visible-xs');
            $('#xs-menu').toggleClass('visible-xs').toggleClass('hidden-xs');
            $('#btnShow').toggle();
        });
    });


    $(document).ready(function () {

        $("#srch-term").keyup(function () {

            // alert('hi')

            $("#lg-menu li a").hide();
            $("#hideList").hide();
            $("#logout").hide();

            if ($("#srch-term").val().length > 0) {
                $.ajax({
                    type: "post",
                    url: "<?= base_url();?>customerlogin/search",
                    cache: false,
                    data: 'search=' + $("#srch-term").val(),
                    success: function (response) {

                        // console.log(response);
                        $('#finalResult').html("");
                        var obj = JSON.parse(response);

                        if(obj.length>0){
                            try{
                                var items=[];

                                $.each(obj, function(i,val){
                                    //items.push(   $('<br/><a/ href="<?//= base_url();?>//customerlogin/customerProfile/'+val.id+'">').text(val.cname + " " + val.cname) );
                                    items.push(   $('<br/><a/ href="<?= base_url();?>customerlogin/customerProfile/'+val.id+'">').text(val.cname) );
                                });
                                $('#finalResult').append.apply($('#finalResult'), items);

                                // console.log(items);
                            }catch(e) {
                                alert('Exception while request..');
                            }
                        }else{
                            $('#finalResult').html($('<li/>').text("No Data Found"));
                        }

                        // console.log(response);
                    },
                    error: function () {
                        alert('Error while request..');
                    }
                });
            }
            return false;
        });
    });


    //comment insert
    function friendAdd(customerID) {

        jQuery.ajax({
            type: "post",
            url: "<?= base_url();?>customerlogin/friendAdd",
            data: {customerID: customerID},
            cache: false,
            success: function (response) {
                // console.log(response);
                swal("Good job!", "Business request has been sent!", "success");
                jQuery('#finalResult').html("");

                // var obj = JSON.parse(response);
            },
            error: function () {
                alert('Error while request..');
            }
        });


    }
    function receiveFriendRequest(customerID){
        // alert(customerID);
        jQuery.ajax({
            type: "post",
            url: "<?= base_url();?>customerlogin/receiveFriendRequest",
            data: {customerID: customerID},
            cache: false,
            success: function (response) {

                swal("Please, press ok to receive bussiness request.")
                    .then((value) => {
                        swal(`The returned value is: ${value}`);
                        if (value==true)
                        {
                            location.reload();
                        }
                    });

                // console.log(response);
                jQuery('#finalResult').html("");
                var obj = JSON.parse(response);


            },
            error: function () {
                alert('Error while request..');
            }
        });
    }


    function messengerbox()
    {
        // alert('hi');
        jQuery('#messagebox').show();

    }
    function inboxPanel()
    {
        // alert('hi');
        jQuery('#inboxPanel').show();
    }


    function mobileMessage(){

        // alert('hi');
    }

    function messageInsert(message,customerId){

        jQuery.ajax({
            type: "post",
            url: "<?=base_url();?>customerlogin/messageInsert",
            data: {message: message,customerId:customerId},
            cache: false,
            success: function (response) {

            },
            error: function () {
                alert('Error while request..');
            }
        });


    }

</script>
</body>
</html>
