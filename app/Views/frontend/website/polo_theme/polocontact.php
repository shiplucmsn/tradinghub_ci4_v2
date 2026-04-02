        <!-- Page title -->
        <section id="page-title"
        	data-bg-parallax="<?php echo base_url('uploads/images/website/'.$web_serviceDataDealBackground->image);?>">
        	<div class="container">
        		<div class="page-title">
        			<h1>Contact Us</h1>
        			<span>The most happiest time of the day!.</span>
        		</div>
        		<div class="breadcrumb">
        			<ul>
        				<li><a href="<?php echo base_url('/')?>">Home</a> </li>
        				<li class="active"><a href="<?php echo base_url('WebsiteTheme/contact')?>">Contact Us</a> </li>
        			</ul>
        		</div>
        	</div>
        </section>
        <!-- end: Page title -->
        <!-- CONTENT -->
        <section>
        	<div class="container">
        		<div class="row">
        			<div class="col-lg-6">
        				<h3 class="text-uppercase">Get In Touch</h3>
        				<p><?php echo $wdetails;?></p>

        				<div class="m-t-30">
        					<form class="widget-contact-form" data-success-message-delay="40000" novalidate
        						id="messageform" role="form" method="post">
        						<div class="row">
        							<div class="form-group col-md-6">
        								<label for="name">Name</label>
        								<input type="text" aria-required="true" name="name" required
        									class="form-control required name" placeholder="Enter your Name">
        							</div>
        							<div class="form-group col-md-6">
        								<label for="email">Email</label>
        								<input type="email" aria-required="true" name="email" required
        									class="form-control required email" placeholder="Enter your Email">
        							</div>
        						</div>
        						<div class="row">
        							<div class="form-group col-md-12">
        								<label for="subject">Your Subject</label>
        								<input type="text" name="subject" required class="form-control required"
        									placeholder="Subject...">
        							</div>
        						</div>
        						<div class="form-group">
        							<label for="message">Message</label>
        							<textarea type="text" name="message" required rows="5" class="form-control required"
        								placeholder="Enter your Message"></textarea>
        						</div>        					 
        						<button class="btn btn-primary" type="submit" id="form-submit"><i
        								class="fa fa-paper-plane"></i>&nbsp;Send message</button>
        					</form>
        				</div>
        			</div>
        			<div class="col-lg-6">
        				<h3 class="text-uppercase">Address & Map</h3>
        				<div class="row">
        					<div class="col-lg-6">
        						<address>
									<?php echo $web_contactData->address1; ?>
        						</address>
        					</div>
        					<div class="col-lg-6">
        						<address>
									<?php echo $web_contactData->address2; ?>
        						</address>
        					</div>
        				</div>
        				<!-- Google Map -->
        				<iframe 	src="<?php echo $web_contactData->maplink; ?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        				<!-- end: Google Map -->
        			</div>
        		</div>
        	</div>
        </section>
        <!-- end: Content -->

        <script>
        	// ********************************************************
        	// *                      messageform                     *
        	// ********************************************************
        	$("#messageform").submit(function (event) {
        		// alert(3);		    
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
