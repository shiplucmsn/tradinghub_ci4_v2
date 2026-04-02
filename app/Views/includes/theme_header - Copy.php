<?php include('admin_tophead.php');?>
<script>
	$(document).ready(function () {
		//alert('dfd');
		$("#instock_menu").click(function () {
			$("#instock_item").slideToggle();
		});
		$("#prestock_menu").click(function () {
			$("#prestock_item").slideToggle();
		});
	});

</script>
<style>
	.sidebar {
		width: 234px;
	}

	.navbar-toggle .icon-bar {
		display: block;
		width: 22px;
		height: 2px;
		border-radius: 1px;
		background: black;
	}

	.navbar-brand,
	.navbar-nav>li>a {
		font-weight: 500;
		color: #000000 !important;
		margin-left: 0 !important;
		line-height: 32px;
	}

</style>


<body class="nav-md" onload="paddyCashOpen();">
	<!-- admin top header  -->
	<div class="top_nav">
		
	</div>
	<!-- left side bar  -->
	

	<script>
			$('#clickleftber').on('click', function(){
				// $('.printleft').removeClass('current');
				$(".switchingicon").toggleClass("switchingiconCss");
				$('.printleft').toggleClass("collapse-left", 10000);
				$(".right-side").toggleClass("strech", 10000);				
			});
			/* for message timeout */
			$(document).ready(function(){	
				$(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function(){
				$(".alertDismissible").slideUp(1000);
				});
			});
	</script>
		<style>
			.left-side {
				display:block;				
			}
			.right-side{
				width:80%;
			}
			.left-side{
				width:20%;
			}
			.navbar-header{
				width:20%;
			}
			@media screen and (max-width: 870px){
				.right-side{
				width:100%;
				}
				.left-side{
					width:100%;
				}
			}

			.switchingiconCss{                   
				transform: rotate(180deg);
			}
			@media screen and (min-width: 992px){
				.left-side.collapse-left {				
					display:none;
					-webkit-animation: slide-down .3s ease-out;
    				-moz-animation: slide-down .3s ease-out;
				}
			}

			@media screen and (min-width: 992px){
			.right-side.strech {
				margin-left: 0;
				width:100%;
			}
			
			}
			
			</style>


	<!-- content -->
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
