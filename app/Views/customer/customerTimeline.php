<div class="well">
    <form action="<?php
$db = \Config\Database::connect(); echo base_url('Customerlogin/dashboard') ?>" method="post" class="form-horizontal"
          enctype="multipart/form-data">
        <h4>What's New</h4>
        <div class="form-group" style="padding:14px;">
            <textarea name="postTextContent" class="form-control" placeholder="Update your status"></textarea>
        </div>
        <ul class="list-inline" style="padding-bottom: 10px">
            <div class="col-xs-10">
                <li><input type="file" name="gallery[]" multiple></li>
            </div>
            <div class="col-xs-2">
                <button style="background:#3D9EA0" class="btn btn-primary pull-right" type="submit">Post</button>
            </div>
        </ul>
        <?php echo form_close(); ?>
</div>
<div class="container" style="padding-top:10px">
    <div class="col-md-12">
        <?php

        if (!empty($postData)) {

            foreach ($postData as $data) {
                if (!empty($data->id)) {

                    $db->where('post_id',$data->id);
                    $db->from("customer_comments");
                    $commentCount = $db->count_all_results();
                    $firstImage = explode(",", $data->cus_image);

                    ?>
                    <div class="col-md-3">
                        <!-- profile -->
                        <div class="col-md-12 col-xs-12">
                            <div class="col-md-2 col-xs-2">
                                <a href="<?php echo base_url('') ?>">
                                    <?php if (empty($data->cthumbnail)) { ?>
                                        <img class="profile" src="<?php echo base_url('') ?>asset/images/default.jpg">
                                    <?php } else { ?>
                                        <img class="profile" src="<?php echo base_url('') ?>uploads/images/business/<?= $data->cthumbnail; ?>">
                                    <?php } ?>
                                </a>
                            </div>

                            <div class="col-md-10 col-xs-10">

                                <a class="profile-font" style="color:#3D9EA0" href="<?php echo base_url('') ?>customerlogin/customerProfile/<?=$data->cus_id; ?>">
                                    <?=$data->cname; ?>
                                    <?php if(!empty($data->shared_cumtomer_name))
                                    {
                                        echo "Shared" ." ". $data->shared_cumtomer_name ." ". "Post";
                                    }
                                    ?>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <p class="companyinfo profile-font">
                                <?php echo $data->cus_post_content; ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6" style="margin-bottom: 2%;padding: 0% 3% 0% 3%">
                        <div>
                            <img style="width:100%; height:350px" src="<?php echo base_url('') ?>uploads/images/timeline_post_image/<?= $firstImage[0]; ?>">
                        </div>

                        <div class="col-md-12">

                        </div>

                        <div class="col-md-12 commentbackground">
                            <div class="col-md-6">
                                <a href="javascript:void(0)" class="comment commentCount <?php echo $data->id; ?>" onclick="PostId('<?php echo $data->id; ?>')">
                                    <i class="fa fa-comment"></i>
                                    Comment(<?php echo (!empty($commentCount)) ? $commentCount : 0; ?>)
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a  href="javascript:void(0)" class="comment pull-right" onclick="postShare('<?php echo $data->id; ?>')">
                                    <i class="fa fa-share"></i> Share
                                </a>
                            </div>
                        </div>

                        <div style="display: none;" class="col-md-12 commentbackground" id="<?php echo $data->id; ?>">
                            <div id="commentshow">
                                <ul id="finalResult<?php echo $data->id; ?>">
                                </ul>
                            </div>

                            <div class="form-group col-md-10">
                                <input type="text" name="comment" id="comment-text<?php echo $data->id;?>" autocomplete="off" class="form-control" placeholder="Write a comment...">
                            </div>
                            <div class="col-md-2">
                                <button onclick="commentInsert(jQuery('#comment-text<?php echo $data->id;?>').val(),'<?php echo $data->id;?>','<?php echo session()->get('CustomerAccessId') ?>','<?php echo $activeCustomerName; ?>')" class="btn btn-default"><i style="color:#3D9EA0;w" class="fa fa-paper-plane" aria-hidden="true"></i></button>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-3 aboutthird profile-font" style="overflow:hidden;">
                        <div class="col-md-12" >
                            <h5>About</h5>
                            <?= $data->cmap; ?>
                            <?php echo  substr($data->clongdetails,0,300); ?>
                            <span style="color:red;" id="dots<?=$data->id?>">...</span><span id="more<?=$data->id?>"> <?php echo  substr($data->clongdetails,300); ?> </span></p>
                            <button onclick="myFunction('<?php echo $data->id?>')" id="myBtn<?=$data->id?>">Read more</button>

                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <style>
                        #more<?=$data->id;?> {display: none;}
                    </style>
                <?php }
            }
        } ?>
    </div>
</div>
</div>
<script>
    $('#newsletterform').each(function () {
        this.reset();
    });


    $("#comment-form").submit(function (e) {
        e.preventDefault();

    });


    function PostId(post_id)
    {
        // alert("#"+PostId);
        var id = "#"+post_id;
        jQuery(id).show();

        jQuery.ajax({
            type: "post",
            url: "<?= base_url();?>customerlogin/customerPrint",
            data: {post_id: post_id},
            cache: false,
            success: function (data) {

                var finalResult = "#finalResult"+post_id;
                jQuery(finalResult).html(data);
                // console.log(data);

            },
            error: function () {
                alert('Error while request..');
            }

        });

    }


    //comment insert
    function commentInsert(comment_text, post_id, cus_id,activeCustomerName) {

        if (comment_text.length > 0) {

            jQuery.ajax({
                type: "post",
                url: "<?= base_url();?>customerlogin/customerComment",
                data: {post_id: post_id, cus_id: cus_id, comment_text: comment_text,activeCustomerName:activeCustomerName},
                cache: false,
                success: function (data) {

                    var finalResult = "#finalResult"+post_id;
                    jQuery(finalResult).html(data);

                },
                error: function () {
                    alert('Error while request..');
                }
            });
        }

        return false;

    }

    function postShare(postId)
    {

        jQuery.ajax({
            type: "post",
            url: "<?= base_url();?>customerlogin/shareAdd",
            data: {postId: postId},
            cache: false,
            success: function (response)
            {
                console.log(response);

                swal("Please, Press ok to share your post.")
                    .then((value) => {
                        swal(`The returned value is: ${value}`);
                        if (value==true)
                        {
                            location.reload();
                        }
                    });
            },
            error: function () {
                alert('Error while request..');
            }
        });
    }


    function myFunction(id)
    {

        var dots = document.getElementById("dots"+id);
        var moreText = document.getElementById("more"+id);
        var btnText = document.getElementById("myBtn"+id);

        if (dots.style.display === "none") {
            dots.style.display = "inline";
            btnText.innerHTML = "Read more";
            moreText.style.display = "none";
        } else {
            dots.style.display = "none";
            btnText.innerHTML = "Read less";
            moreText.style.display = "inline";
        }
    }



</script>

<style>
    .mapd {
        height: 100px;
        border: none;
        width: 100%;
        padding: 0;
    }

    .aboutthird {
        background: #fff;
        min-height: 267px;
    }

    .companyinfo {
        text-align: justify;
        /*margin-left: 50%;*/
    }

    .cominfotext {
        font-size: 16px;
        font-weight: 500;
    }

    .comment {
        font-size: 16px;
        color: #131010a3;
    }

    .commentbackground {
        background: #fff;
    }

    #commentshow ul li {
        list-style-type: none;
    }

    iframe{
        height: 100px !important;
        width:100% !important;
    }

    /*#more55 {display: none;}*/

    .profile-font{

        font-family: Helvetica Neue,arial,sans-serif;
        font-style: normal;
        font-weight: 400;
        font-size:15px;
        line-height:20px;
        color: #050505;
    }


</style>





