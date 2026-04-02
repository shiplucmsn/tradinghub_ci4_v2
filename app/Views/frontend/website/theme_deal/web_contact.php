   
<?php   $uri3 = $this->uri->segment('3');    ?>
<?php if($busi_id){?>
   
 <!-- breadcrum -->
 <section class="w3l-deal-breadcrum">
 	<div class="breadcrum">
 		<div class="container">
 			<p><a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>">Home</a> &nbsp; / &nbsp; Contact</p>
 		</div>
 	</div>
 </section>
 <!-- //breadcrum -->
 <section class="w3l-contact" id="contact">
 	<div class="contact1-bg py-5">
 		<div class="container py-lg-3">
 			<div class="header-section text-center mb-md-5 mb-4">
 				<h3>Get in touch with us</h3>
 			</div>
 			<div class="contact-main row">
 				<div class="grid grid-column-2 col-lg-6">
 					<div class="column">
 						<h3 class="header">We are here for you</h3>
 						<p class="head-main">
							 <?php echo $web_contactData->buildingname;?> 
                                <?php echo $web_contactData->labelunit;?>
                                <?php echo $web_contactData->streetnumber;?>	<br>
                                <?php echo $web_contactData->postcode;?>
                                <?php echo $web_contactData->streetname;?>	<br>
                                <?php echo $web_contactData->businesssuberb;?>
                                <?php echo $web_contactData->state;?> 
                                <br>
                                <strong>ABN :</strong>&nbsp;<?php echo $web_contactData->abn;?><br>
                                <strong>Phone :</strong>&nbsp;<?php echo $web_contactData->cmobile;?><br>
                                <strong>Email:</strong>&nbsp;<?php echo $web_contactData->cemail;?> <br>
								<a href="<?php echo $web_contactData->cwebsite;?>" target="_blank">Website:</a>&nbsp;<?php echo $web_contactData->cwebsite;?>
						  </p>
 					</div>
 					 				 
 				</div>
 				<div class="col-lg-6 mt-lg-0 mt-5 map">
					<?php if(!empty($web_contactData->cmap)){ ?>	
						 <?php echo $web_contactData->cmap; ?>  
					<?php }else{?>
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3310.70947879778!2d150.9977169147803!3d-33.92287602929795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12be7dfcbeb2f1%3A0xa9d7d9c48f5388dd!2sCMSN%20Network!5e0!3m2!1sen!2sbd!4v1606018085578!5m2!1sen!2sbd" 
						style="height:200px;border: none;width:100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
					
					<?php }?>
 				</div>
 			</div>
 		</div>
 	</div>
	 <div class="contact-form py-5">
 		<div class="container py-lg-3">
 			<div class="contacts12-main">
 				<div class="header-section text-center mb-5">
 					<h3>We want to here from you</h3>
 				</div>
 				<form class="messageform" method="post">
 					<div class="main-input">
					 <input type="hidden" name="busi_id" id="busi_id" value="<?php echo $busi_id; ?>" class="contact-input" />
 						<div>
 							<label class="field-info">Name</label>
 							<input type="text" name="name" id="name" placeholder="Your Name" class="contact-input" />
 						</div>
 						<div>
 							<label class="field-info">Email <span class="compulsary">*</span></label>
 							<input type="email" name="email" id="email" placeholder="Your Email id"
 								class="contact-input" required />
 						</div>
 						<div>
 							<label class="field-info">Subject</label>
 							<input type="text" name="subject" id="subject" placeholder="Subject"
 								class="contact-input" />
 						</div>
 					</div>
 					<label class="field-info">Message <span class="compulsary">*</span></label>
 					<textarea class="contact-textarea" name="message" id="message" placeholder="Type your message here"
 						required></textarea>
 					<div class="text-center">
 						<button class="btn btn-primary theme-button px-5 py-2">Submit</button>
 					</div>
 				</form>
 			</div>
 		</div>
 	</div>
 
<script>
	// ********************************************************
	// *                      messageform                     *
	// ********************************************************
	$(".messageform").submit(function (event) {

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
 
 </section>


<style>
iframe{
		height:200px !important;
		border: none !important;
		width:100% !important;
	}
</style>

<?php }?>
