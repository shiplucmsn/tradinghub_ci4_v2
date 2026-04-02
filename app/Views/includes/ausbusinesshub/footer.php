<div class="clearfix"></div>
<div class="col-md-12" style="padding:0">
  <div class="quates" >
	   <div class="col-md-4 col-md-offset-4 col-xs-12">
			<p class="quatestext">Have something to do? Get it done today.</p>
			<a class="quateslink" href=""> Get quote now</a>

	   </div>
  </div>
</div>
<div class="container">
	<div class="col-md-12">
		<div class="col-md-3 col-xs-6">
			<h3 style="margin-left: 35px">Customer</h3>
			<ul class="footer-gd-16">
				<li><a href="<?php echo base_url('')?>">Post a Job</a></li>
				<li><a href="<?php echo base_url('')?>">Business Directory</a></li>
				<li><a href="<?php echo base_url('')?>">Find a Business</a></li>
				<li><a href="<?php echo base_url('')?>">Job cost guides</a></li>
				<li><a href="<?php echo base_url('')?>">Inspiration</a></li>
			</ul>
		</div>
		<div class="col-md-3 col-xs-6">
			<h3 style="margin-left: 35px">Businesses</h3>
			<ul class="footer-gd-16">
				<li><a href="<?php echo base_url('')?>">Register my Business</a></li>
				<li><a href="<?php echo base_url('')?>">Awards</a></li>
				<li><a href="<?php echo base_url('')?>">Win work guide</a></li>
				<li><a href="<?php echo base_url('')?>">Help</a></li>
			</ul>
		</div>
		<div class="col-md-2 col-xs-6">
			<h3 style="margin-left: 35px">About</h3>
			<ul class="footer-gd-16">
				<li><a href="<?php echo base_url('')?>">About</a></li>				 
			</ul>
		</div>
		<div class="col-md-4 col-xs-6">
			<h3 style="font-weight:700;color:black">Support</h3> 
			 <div style="font-weight:700;color:black" >Phone # <?php if(!empty($cmob)){ echo $cmob;}?></div> 
			 <div style="font-weight:700;color:black">Email # <?php if(!empty($cem)){echo $cem;}?></div> 		 
		</div>
	</div>
</div>
<script src="<?php echo base_url('asset_aus_hub/');?>js/bootstrap.bundle.min.js"></script>

 <script src="<?php echo base_url('asset_aus_hub/');?>js/bootstrap-datepicker.min.js"></script>
 <script src="<?php echo base_url('asset_aus_hub/');?>js/plugins.js"></script>
 <script src="<?php echo base_url('asset_aus_hub/');?>js/main.js"></script>

 <link rel="stylesheet" href="<?php echo base_url('asset_aus_hub/');?>css/bootstrap-datepicker.min.css">
 </body>

 </html>


 <style>


.quates{
	background:#3d9ea0;
	height:200px;
	padding:0px;
	margin:20px 0px;
}
.quatestext{
	font-size: 20px;
    padding-top: 59px;
    color: #fff;
}
.quateslink{
    color: #fff !important;
    margin-left: 124px;
    border: 1px solid #fff;
    padding: 10px;
}
 .footer-gd-16 li {
    display: block;
    list-style: none;
    margin: 10px 0;
}
.footer-gd-16 li a {
    color: #656f7b;
    font-weight: normal;
    font-size: 15px;
    line-height: 25px;
    padding: 0;
    text-transform: capitalize;
}

@media screen and (max-width: 420px) {
    .quateslink{   
		margin-left: 1px !important;  
	}

}
 </style>
