<html>

<head>
	<script>
		function clear_cart() {
			setTimeout("location.href = '<?php echo base_url(); ?>cart/remove/all'", 5000);
		}

	</script>
</head>

<body onLoad="clear_cart();"> 
	 <!-- thank-you section start -->
    <section class="section-b-space light-layout">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="success-text"><i class="fa fa-check-circle" aria-hidden="true"></i>
                        <h2>thank you</h2>
                        <p>Payment is successfully processsed and your order is on the way</p>
						<p class="col-sm-12"> 
						<?php echo $cname; ?> 
						Your Shopping Information Details already sent to your email address</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section ends -->

</body>

</html>
