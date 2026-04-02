

<!-- Inspiro Slider -->
<div id="slider" class="inspiro-slider" data-height-xs="360">
<!-- Slide 1 -->
<?php foreach($bannerslider->getResult() as $key=> $value){ ?>
<div class="slide" style="background-image:url('uploads/images/website/<?php echo $value->image; ?>');">
	<div class="container">
		<div class="slide-captions text-dark">
			<!-- Captions -->
			<?php 
				if($key % 2 == 0){ ?>
					<h1 data-caption-animation="rotateInUpLeft"><?php echo $value->title;?></h1>
					<h3 data-caption-animation="rotateInUpLeft" data-caption-delay="300"><?php echo $value->details;?></h3>
			<?php 	}else{ ?>
				<h1 data-caption-animation="rotateInUpRight"><?php echo $value->title;?></h1>
				<h3 data-caption-animation="rotateInUpRight" data-caption-delay="300"><?php echo $value->details;?></h3>
			<?php	} ?>
			
			<!-- end: Captions -->
		</div>
	</div>
</div>
<?php } ?>
<!-- end: Slide 1 -->

</div>
<!--end: Inspiro Slider -->


<!-- Services -->
<section class="p-b-20">
<div class="container">
	<div class="row">
		<!-- features box -->
		<?php foreach($web_serviceData->getResult() as $key=>$value){ 
			// print "<pre>";
			// print_r($value);
		?>
		<div class="col-lg-4">
			<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"><img width="352" height="235" style="width:352px; height:235px;" src="<?php echo base_url('uploads/images/website/'.$value->image);?>" class="img-fluid m-b-20"></a>
			<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"><h4><?php echo $value->title;?></h4></a>
			<a href="<?php echo base_url('WebsiteTheme/blogdetails/'.$value->id);?>"><p><?php echo $value->details;?></p></a>
		</div>
		<?php } ?>
		<!-- end: features box -->
	</div>
	<!-- end features box -->
</div>
</section>
<!-- end: Services -->

<!-- Our numbers -->
<section class="background-grey p-t-100 p-b-80">
<div class="container xs-text-center sm-text-center">
	<div class="row">
		<div class="col-lg-3">
			<div class="text-center">
				<div class="counter text-lg"> <span data-speed="3000" data-refresh-interval="50" data-to="12416" data-from="600" data-seperator="true"></span> </div>
				<div class="seperator seperator-small"></div>
				<p>LINES OF CODE</p>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="text-center">
				<div class="counter text-lg"> <span data-speed="4500" data-refresh-interval="23" data-to="365" data-from="100" data-seperator="true"></span> </div>
				<div class="seperator seperator-small"></div>
				<p>CUPS OF COFFEE</p>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="text-center">
				<div class="counter text-lg"> <span data-speed="3000" data-refresh-interval="12" data-to="114" data-from="50" data-seperator="true"></span> </div>
				<div class="seperator seperator-small"></div>
				<p>FINISHED PROJECTS</p>
			</div>
		</div>
		<div class="col-lg-3">

			<div class="text-center">
				<div class="counter text-lg"> <span data-speed="4550" data-refresh-interval="50" data-to="14825" data-from="48" data-seperator="true"></span> </div>
				<div class="seperator seperator-small"></div>
				<p>SATISFIED CLIENTS</p>
			</div>
		</div>
	</div>
</div>
</section>
<!-- end: Our numbers -->

<!-- Services -->
<section class="p-b-40">
<div class="container">
	<div class="row">
		<!-- features box -->
		<?php foreach($web_blogData->getResult() as $key=>$value){
			// echo "<pre>";
			// print_r($value);
			?>
		<div class="col-lg-4">
			<h4><i class="fa fa-heart"></i> <?php echo $value->title;?></h4>
			<p><?php echo $value->details;?></p>
		</div>
		<!-- end: features box -->
		<?php } ?>

		
		<!-- end features box -->
	</div>

</div>
</section>
<!-- end: Services -->

<div class="separator"></div>

<!-- Know more -->
<section>
<div class="container">
	<div class="row">
		
		<div class="col-lg-12">
			<h4 class="m-b-20">Best services around</h4>
			<div class="accordion fancy radius clean">
				<div class="ac-item ac-active">
					<h5 class="ac-title"><i class="fa fa-rocket"></i>Suscipit laboriosam</h5>
					<div class="ac-content ac-active">We’re POLO, a creative agency located in the heart of New York city. A true story, that never been told!.
						<br />
						<br /> Fusce id mi diam, Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora</div>
				</div>
				<div class="ac-item">
					<h5 class="ac-title"><i class="fa fa-heart"></i>Aliquam voluptatem</h5>
					<div class="ac-content">Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam
						<br />
						<br /> Fusce id mi diam, Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora</div>
				</div>
				<div class="ac-item">
					<h5 class="ac-title"><i class="fa fa-shopping-cart"></i>Labore et dolore</h5>
					<div class="ac-content">Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.
						<br />
						<br /> Fusce id mi diam, Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet</div>
				</div>
			</div>
		</div>
		
	</div>
</div>
</section>
<!-- end: Know more -->

<!-- Contact -->
<section class="p-t-150 p-b-200" style="background-image:url(web_asset/polo_theme/images/background-4.png); background-position:71% 22%;">
<div class="container">
	<div class="row">
		<div class="col-lg-5">
			<div class="row">
				<div class="col-lg-12">
					<h2 class="m-b-10">Get in Touch with Us</h2>
					
				</div>
				<div class="col-lg-12 m-b-30">
					<address>
						<?php echo $condetails; ?>						
					</address>
					
				</div>
				
				
			</div>
		</div>
		<div class="col-lg-6 offset-1">
			<form class="widget-contact-form" novalidate   id="messageform"  role="form" method="post">
				<div class="row">
					<div class="form-group col-md-6">
						<label for="name">Name</label>
						<input type="text" aria-required="true" required  name="name"  class="form-control required name" placeholder="Enter your Name">
					</div>
					<div class="form-group col-md-6">
						<label for="email">Email</label>
						<input type="email" aria-required="true" required name="email" class="form-control required email" placeholder="Enter your Email">
					</div>
				</div>
				<div class="form-group">
					<label for="message">Message</label>
					<textarea type="text" required  name="message" rows="8" class="form-control required" placeholder="Enter your Message"></textarea>
				</div>
				<div class="form-group">
					<button class="btn btn-light" type="submit" id="form-submit"><i class="fa fa-paper-plane"></i>&nbsp;Send message</button>
				</div>
			</form>

		</div>
	</div>
</div>
</section>
<!-- end: Contact -->
 
	<script>

		// ********************************************************
		// *                      messageform                     *
		// ********************************************************
		$("#messageform").submit(function(event) 
		{   	
			// alert(3);		    
			axios({
			method: 'post',
			url: "<?php echo base_url('WebsiteTheme/messageformInsert'); ?>",
			data: new FormData(this),
			})
			.then(function (response) {
				// console.log(response); 				 
				// toastr.success('Message Send successfully', {timeOut: 10000});
				// // $("#example").ajax.reload();
				// setTimeout(() => {
				// location.reload(); 
				// }, 1000);

				$("#messageform")[0].reset(); 
				
			});

			event.preventDefault();
		});


	</script>

<!-- Subscribe form -->
<section class="background-colored text-center p-t-80  p-b-10">

</section>
<!-- end: Subscribe form -->
