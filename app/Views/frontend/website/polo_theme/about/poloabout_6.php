<p style="color:red"><?php $sesiondata= session()->get('AdminAccessName');?></p> 
 
 <!-- banner -->
  <!-- <div class="banner inner-banner" id="home">
		<div class="container">

		</div>
	</div> -->
  <div class="d-flex flex-column justify-content-center align-items-center">
      <div class="page-banner-wrapper">
          <img src="<?php echo base_url('uploads/images/website/'.$wbackgroundimage);?>" alt="Los Angeles">
      </div>
  </div>
  <!-- //banner -->

  <!-- breadcumb Navbar -->
  <div class="breadcumb-menu-wrap">
      <ul class="breadcumb-menu">
          <li>
              <a href="<?php echo base_url();?>">Home</a>
          </li>
          <li>&nbsp;&nbsp;About Us</li>
      </ul>
  </div>
  <!-- about -->
  <section class="about-us-section about-style-form-mobile ptb-100">
      <div class="container">

          <?php foreach($webAboutData->getResult() as $key=> $aboutValue)
		{			
		?>
          <div class="row align-items-center">
              <div class="col-lg-6">
                  <div class="about-us-img me-15 wow fadeInLeft delay-0-8s"
                      style="visibility: visible; animation-name: fadeInLeft;">
                      <img src="<?php echo base_url('uploads/images/website/'.$aboutValue->image);?>" alt="Image">

                      <div class="experience">
                          <div class="experience-bg">
                              <span>37+ Experience</span>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-lg-6">
                  <?php if($sesiondata) {?>
                  <div class="edit-icon-wrapper">
                      <a onclick="aboutDataEditFunc(<?php echo $aboutValue->id?>);openNavAbout();"><i
                              class="fa fa-pencil"></i>
                      </a>
                  </div>
                  <?php } ?>
                  <div class="about-content ms-15 wow fadeInRight delay-0-8s"
                      style="visibility: visible; animation-name: fadeInRight;">
                      <span class="up-title">Our About Us</span>
                      <h2>We Have 37+ Years Of Experience Helped Succeed Service!</h2>
                      <?php echo $aboutValue->details; ?>


                  </div>
              </div>
          </div>

          <?php } ?>

      </div>
  </section>

  <!-- Our Exparties html code start  -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
      integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
      crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
      integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
      crossorigin="anonymous" referrerpolicy="no-referrer"></script>


  <!-- Our Works Process  -->
  <section class="space">
      <div class="container">
          <div class="title-area text-center">
              <div class="header-section mb-4">
                  <!-- <h3>Meet Our Experts</h3> -->
                  <h4 class="section-heading-title-left wow fadeInLeft text-align-left" data-wow-delay="0.2s"
                      style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">Our Work Process
                  </h4>
              </div>
              <!-- <span class="sub-title">OUR WORK PROCESS</span>
			<h2 class="sec-title">How We Works</h2> -->
          </div>
          <div class="row">
              <div class="col-md-6 col-lg-3 process-box-wrap">
                  <div class="process-box">
                      <div class="process-box_icon">
                          <img src="<?php echo base_url('uploads/images/website/process_1_1.svg');?>"
                              alt="service image">
                      </div>
                      <h3 class="process-box_title">Identify Issues</h3>
                      <p class="process-box_text">Extensible for web iterate process before meta services impact with
                          olisticly enable client.</p>
                  </div>
              </div>
              <div class="col-md-6 col-lg-3 process-box-wrap">
                  <div class="process-box">
                      <div class="process-box_icon">
                          <img src="<?php echo base_url('uploads/images/website/process_1_2.svg');?>"
                              alt="service image">
                      </div>
                      <h3 class="process-box_title">Prepare Solution</h3>
                      <p class="process-box_text">Vulnerable for web iterate process before meta services impact with
                          olisticly enable geting.</p>
                  </div>
              </div>
              <div class="col-md-6 col-lg-3 process-box-wrap">
                  <div class="process-box">
                      <div class="process-box_icon">
                          <img src="<?php echo base_url('uploads/images/website/process_1_3.svg');?>"
                              alt="service image">
                      </div>
                      <h3 class="process-box_title">Working On This</h3>
                      <p class="process-box_text">Of setting for web iterate process before meta services impact with
                          olisticly enable power.</p>
                  </div>
              </div>
              <div class="col-md-6 col-lg-3 process-box-wraps">
                  <div class="process-box">
                      <div class="process-box_icon">
                          <img src="<?php echo base_url('uploads/images/website/process_1_4.svg');?>"
                              alt="service image">
                      </div>
                      <h3 class="process-box_title">Deliver On Hand</h3>
                      <p class="process-box_text">Getting on for web iterate process before meta services impact with
                          olisticly enable silent.</p>
                  </div>
              </div>
          </div>
      </div>
  </section>
