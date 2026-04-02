  <?php
$db = \Config\Database::connect();   $uri3 = $this->uri->segment('3');  
  
  $businessData =$db->query("SELECT * FROM cld_businesses where id =$uri3" )->getFirstRow();
  $subcatId=$businessData->b_s_cat_id;
  $subcatData =$db->query("SELECT * FROM cld_business_sub_category where id =$subcatId" )->getFirstRow();
//   echo "<pre>";
//   print_r($subcatData);
  $subgallery=$subcatData->gallery; 
 
 ?>
 
  <!-- //breadcrumbs -->
  <base href="https://s3-us-west-2.amazonaws.com/s.cdpn.io/4273/wanaka-tree.jpg">
  <?php if($busi_id){?>
  <?php if(!empty($web_galleryData)){?>
  <!-- breadcrumbs -->
  <nav aria-label="breadcrumb">
  	<ol class="breadcrumb d-flex justify-content-center ">
  		<li class="breadcrumb-item">
  			<a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>" class="m-0">Home</a>
  		</li>
  		<li class="breadcrumb-item active" aria-current="page">Our Gallery</li>
  	</ol>
  </nav>
  <div id="carousel">
  	<figure id="spinner">
  		<?php foreach($web_galleryData as  $value){?>
  		<img src="<?php echo base_url('uploads/images/website/'.$value->image);?>" alt="" style="height:350px">
  		<?php } ?>
  	</figure>
  </div>
  <span style="float:left" class="ss-icon" onclick="galleryspin('-')">&lt;</span>
  <span style="float:right" class="ss-icon" onclick="galleryspin('')">&gt;</span>
  <?php }else{?>

  <!-- breadcrumbs -->
  <nav aria-label="breadcrumb">
  	<ol class="breadcrumb d-flex justify-content-center ">
  		<li class="breadcrumb-item">
  			<a href="<?php echo base_url('WebsiteTheme/index/'.$uri3)?>" class="m-0">Home</a>
  		</li>
  		<li class="breadcrumb-item active" aria-current="page">Our Gallery</li>
  	</ol>
  </nav> 
  <?php  $subGallerySlice= explode(',',$subgallery); ?>
  <div id="carousel">
  	<figure id="spinner">
	  <?php  foreach($subGallerySlice as $value){?>
			<img src="<?php echo base_url('uploads/images/business/gallery/'.$value); ?>" alt="" style="height:350px">
		<?php }?>
  	</figure>
  </div>
  <span style="float:left" class="ss-icon" onclick="galleryspin('-')">&lt;</span>
  <span style="float:right" class="ss-icon" onclick="galleryspin('')">&gt;</span>
  <?php }?>

  <style>
  	div#carousel {
  		perspective: 1200px;
  		background: #100000;
  		padding: 10%;
  		font-size: 0;
  		margin-bottom: 3rem;
  		overflow: hidden;
  	}

  	figure#spinner {
  		transform-style: preserve-3d;
  		height: 300px;
  		transform-origin: 50% 50% -500px;
  		transition: 1s;
  	}

  	figure#spinner img {
  		width: 40%;
  		max-width: 425px;
  		position: absolute;
  		left: 30%;
  		transform-origin: 50% 50% -500px;
  		outline: 1px solid transparent;
  	}

  	figure#spinner img:nth-child(1) {
  		transform: rotateY(0deg);
  	}

  	figure#spinner img:nth-child(2) {
  		transform: rotateY(-45deg);
  	}

  	figure#spinner img:nth-child(3) {
  		transform: rotateY(-90deg);
  	}

  	figure#spinner img:nth-child(4) {
  		transform: rotateY(-135deg);
  	}

  	figure#spinner img:nth-child(5) {
  		transform: rotateY(-180deg);
  	}

  	figure#spinner img:nth-child(6) {
  		transform: rotateY(-225deg);
  	}

  	figure#spinner img:nth-child(7) {
  		transform: rotateY(-270deg);
  	}

  	figure#spinner img:nth-child(8) {
  		transform: rotateY(-315deg);
  	}

  	div#carousel~span {
  		color: #fff;
  		margin: 5%;
  		display: inline-block;
  		text-decoration: none;
  		font-size: 2rem;
  		transition: 0.6s color;
  		position: relative;
  		margin-top: -6rem;
  		border-bottom: none;
  		line-height: 0;
  	}

  	div#carousel~span:hover {
  		color: #888;
  		cursor: pointer;
  	}
  </style>

  <script>
  	var angle = 0;

  	function galleryspin(sign) {
  		spinner = document.querySelector("#spinner");
  		if (!sign) {
  			angle = angle + 45;
  		} else {
  			angle = angle - 45;
  		}
  		spinner.setAttribute("style", "-webkit-transform: rotateY(" + angle + "deg); -moz-transform: rotateY(" + angle +
  			"deg); transform: rotateY(" + angle + "deg);");
  	}
  </script>

  <?php }?>
