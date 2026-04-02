<p style="color:red"><?php   $sesiondata= session()->get('AdminAccessName');?></p>

<!-- contact -->
<section class="contact-wthree align-w3" id="contact">
    <div class="container">
        <div class="wthree_pvt_title text-center">
            <h4 class="w3pvt-title">contact us
            </h4>

        </div>

        <div class="row mt-4">
            <div class="col-lg-7">
                <h5 class="cont-form">Send us a note</h5>
                <div class="contact-form-wthreelayouts">
                    <form id="messageform" method="post" class="register-wthree">
                        <div class="form-group">
                            <label>
                                Your Name
                            </label>
                            <input class="form-control" type="text" placeholder="Johnson" name="name" required="">
                        </div>
                        <div class="form-group">
                            <label>
                                Mobile
                            </label>
                            <input class="form-control" type="text" placeholder="xxxx xxxxx" name="mobile" required="">
                        </div>
                        <div class="form-group">
                            <label>
                                Email
                            </label>
                            <input class="form-control" type="email" placeholder="example@email.com" name="email"
                                required="">
                        </div>
                        <div class="form-group">
                            <label>
                                Your message
                            </label>
                            <textarea placeholder="Type your message here" class="form-control"
                                name="message"></textarea>
                        </div>
                        <div class="form-group mb-0">
                            <button type="submit"
                                class="btn btn-w3layouts btn-block  bg-theme text-wh w-100 font-weight-bold text-uppercase">Send</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <h5 class="cont-form">get in touch</h5>
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#footerAddressection" id="footerAddress-custom"
                        onclick="footerAddressDataEditFunc(<?php echo $web_aboutData->id?>);openNavFooterAddress();"><i
                            class="fa fa-pencil"></i></a>

                </div>

                <?php } ?>
                <div class="row flex-column">
                    <div class="contact-w3">
                        <span class="fa fa-envelope-open  mb-3"></span>
                        <div class="d-flex flex-column">
                            <?php echo $web_contactData->address1; ?>
                        </div>
                    </div>

                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php foreach($web_map->getResult() as $key=>$mapValue)
                {
                ?>
                <?php if($sesiondata) {?>
                <div class="edit-icon-wrapper">
                    <a href="#footerAddressection" id="footerAddress-custom"
                        onclick="footerMapDataEditFunc(<?php echo $mapValue->id?>);openNavFooterMap();"><i
                            class="fa fa-pencil"></i></a>

                </div>

                <?php } ?>
                <div class="mx-auto text-center">
                    <iframe class="mt-lg-4 contact-form-wthreelayouts" src="<?php echo $mapValue->maplink; ?>"
                        allowfullscreen></iframe>

                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<!-- //contact -->


<script>
// ********************************************************
// *                      messageform                     *
// ********************************************************
$("#messageform").submit(function(event) {
    // alert(3);		    
    axios({
            method: 'post',
            url: "<?php echo base_url('WebsiteTheme/messageformInsert'); ?>",
            data: new FormData(this),
        })
        .then(function(response) {
            // console.log(response); 

            toastr.success('Message Send successfully', {
                timeOut: 10000
            });
            // $("#example").ajax.reload();
            setTimeout(() => {
                location.reload();
            }, 1000);
            $("#messageform")[0].reset();




        });

    event.preventDefault();
});
</script>
