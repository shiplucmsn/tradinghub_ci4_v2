 
<!-- contact page breadcrumns -->
<section class="inner-banner">

</section>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-padding">
        <li class="breadcrumb-item"><a href="<?php echo base_url('/')?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contact</li>
    </ol>
</nav>
<!-- contact page breadcrumns -->

<!-- contact section -->
<section class="w3l-contact3">
    <div class="contact1-bg section-gap">
        <div class="container">
            <div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12 px-lg-3 px-0">
                <h4 class="section-title">Get in touch with us</h4>
                <p class="text-center"><?php echo $wdetails; ?></p>
            </div>
            <div class="row contact-main mt-5">
                <div class="col-md-6 ">
                    <div class="column">
                        <h3 class="header">We are here for you</h3>
                        <p class="head-main"><?php echo $web_contactData->details; ?></p>
                    </div>
                     
                </div>
                <!-- map iframe-->
                <div class="col-md-6 map mt-lg-0 mt-4">
                    <iframe    src="<?php echo $web_contactData->maplink; ?>"
                        frameborder="0" style="border:0" allowfullscreen=""></iframe>
                </div>
                <!-- //map iframe -->
            </div>
        </div>
    </div>
</section>

<section class="contact-form">
    <div class="container">
        <div class="contacts12-main">
            <div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12 mb-md-5 mb-3">
                <h4 class="section-title">we want to here from you</h4>
            </div>
            <!-- contact form -->
            <form id="messageform" method="post">
                <div class="main-input">
                    <div>
                        <input type="text" name="name" id="name" placeholder="Your Name" class="contact-input"
                            required />
                    </div>
                    <div>
                        <input type="email" name="email" id="email" placeholder="Your Email id"
                            class="contact-input" required />
                    </div>
                    <div>
                        <input type="text" name="subject" id="subject" placeholder="Subject" class="contact-input"
                            required />
                    </div>
                </div>
                <textarea class="contact-textarea" name="message" id="message"
                    placeholder="Type your message here" required></textarea>
                <div class="text-right">
                    <button class="btn btn-style btn-primary">Submit</button>
                </div>
            </form>
            <!-- //contact form -->
        </div>
    </div>
</section>
<!-- //contact section -->
 

<script>
 	// ********************************************************
 	// *                      messageform                     *
 	// ********************************************************
 	$("#messageform").submit(function (event) {
 		 
 		axios({
 				method: 'post',
 				url: "<?php echo base_url('WebsiteTheme/messageformInsert'); ?>",
 				data: new FormData(this),
 			})
 			.then(function (response) {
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
