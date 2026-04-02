<!DOCTYPE html>
<html lang="en" id="fullscreen">

<head>
	<title>POS</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="description"
		content="<?php echo $cname; ?>" />
	<meta name="keywords"
		content="<?php echo $cname; ?>" />
	<link rel="canonical" href="<?php echo base_url(); ?>" />
	<meta name="distribution" content="global" />
	<meta name="coverage" content="Worldwide" />
	<meta name="revisit-after" content="1 hour">
	<meta property="og:url" content="<?php echo base_url(); ?>">
	<meta property="og:type" content="<?php echo $webtitle; ?>" />
	<meta property="og:site_name" content="<?php echo $cname; ?>" />
	<meta property="og:title"
		content="<?php echo $cname; ?>" />
	<meta property="og:description"
		content="<?php echo $cname; ?>" />
	<meta property="og:image" content="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>"/>
	<meta name="twitter:image:src" content="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>">
	<meta name="theme-color" content="#ffffff">
	<script>
		var urllink = "<?php echo base_url(); ?>";
		var currency = "<?php echo $this->currency; ?>";

	</script>
	
	<script src="<?php echo base_url(); ?>assets/javascript/jquery-3.4.1.min.js" type="text/javascript"></script>
	<link href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen" />
	<!-- <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'> -->
	<!--<link href="<?php echo base_url(); ?>assets/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href="<?php echo base_url(); ?>assets/css/stylesheet.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>assets/css/responsive.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>assets/owl-carousel/owl.carousel.css" type="text/css" rel="stylesheet"
		media="screen" />
	<link href="<?php echo base_url(); ?>assets/owl-carousel/owl.transitions.css" type="text/css" rel="stylesheet"
		media="screen" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/animate.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/table_responsive.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pagination.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pos.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/posresponsive.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/font-awesome.min.css">

	<script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/javascript/jstree.min.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/javascript/template.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/owl-carousel/owl.carousel.min.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/js/jquery.zoom.min.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/javascript/global.js" type="text/javascript"></script>


	<script src="<?php echo base_url(); ?>assets/thumnail-slider/thumbnail-slider.js" type="text/javascript"></script>
	<link href="<?php echo base_url(); ?>assets/thumnail-slider/thumbnail-slider.css" type="text/css" rel="stylesheet"
		media="screen" />
	<script src="<?php echo base_url(); ?>assets/js/jquery.json.min.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/js/poscustomer.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>asset/js/settlement.js" type="text/javascript"></script>

	<!-------------------------- Start thermal Print ----------------------->
	<?php if($printerStatus == 1){ ?>
	<script src="<?php echo base_url(); ?>assets/WebContent/zip.js"></script>
	<script src="<?php echo base_url(); ?>assets/WebContent/zip-ext.js"></script>
	<script src="<?php echo base_url(); ?>assets/WebContent/deflate.js"></script>
	<script src="<?php echo base_url(); ?>assets/WebContent/JSPrintManager.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/bluebird/3.3.5/bluebird.min.js"></script>

	<script src="<?php echo base_url(); ?>asset/js/printreceipt.js" type="text/javascript"></script>
	<?php } ?>
	<!-------------------------- End thermal Print ----------------------->
	<link rel="apple-touch-icon" sizes="60x60"
		href="<?php echo base_url(); ?>assets/images/favicons/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32"
		href="<?php echo base_url(); ?>assets/images/favicons/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16"
		href="<?php echo base_url(); ?>assets/images/favicons/favicon-16x16.png">
	<link rel="mask-icon" href="<?php echo base_url(); ?>assets/images/favicons/safari-pinned-tab.svg" color="#5bbad5">
	<link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicons/favicon.ico">
	<link href="<?php echo base_url(); ?>asset/css/toastr.min.css" rel="stylesheet"/>
	<script src="<?php echo base_url(); ?>asset/js/toastr.min.js"></script>
	<script src="<?php echo base_url(); ?>asset/js/axios.min.js"></script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-131348927-2"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());
		gtag('config', 'UA-131348927-2');

		// ********************************************************
		// *                    full screen                       * 
		// ********************************************************
		function goFullscreen() {
			var element = document.getElementById("fullscreen");
			if (element.mozRequestFullScreen) {
				element.mozRequestFullScreen();
			} else if (element.webkitRequestFullScreen) {
				element.webkitRequestFullScreen();
			}
		}
		// ********************************************************
		// *                 sub category show                    * 
		// ******************************************************** 
		function GetSubCat(cid) {
			// alert(cid);
			// console.log(cid);
			$("#srch-terms").attr('cat_value', cid)
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/GetSubCat'); ?>/" + cid,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
				
					//console.log(data);
					if (data.length == 0) {
						html = '<p style="text-algin:center; color: red"> Sub Category has no found.</p>';
						$("#subcatlist").html(html);
					} else {
						for (var i = 0; i < data.length; i++) {
							html +=
								'<ul>\
								<li>\
									<a onclick="GetProduct(\'' + data[i].sub_cat_title + '\',\'' + data[i].cat_id + '\');">' + data[i].sub_cat_name + '</a>\
								</li>\
							</ul>'
						}
						$("#subcatlist").html(html);
						html = '';
					}
				},
				failure: function (response) {
					alert(response.d);
				}
			});
		}

		function serachform() {
			var searchvalue = $("#srch-terms").val();
			var cid = $("#srch-terms").attr('cat_value');
			var html = '';
			//account = 'jewel';
			//var params = '{SubCategoryId:' + subCatId + '}';
			$.post("<?php echo base_url('Sell/GetProductForCategory'); ?>/" + cid, {
					searchvalue: searchvalue
				},
				function (data) {
					var data = JSON.parse(data);
					$('#country_table').html(data.country_table);
					$('#pagination_link').html(data.pagination_link);
					data = data.country_table;
					//console.log(data);
					if (data.length == 0) {
						html = '<p style="text-algin:center; color: red"> Product has not found.</p>';
						$("#productlist").html(html);
					} else {
						for (var i = 0; i < data.length; i++) {
							imageval = data[i].main_image;
							if (imageval.indexOf("http://") == 0 || imageval.indexOf("https://") == 0) {
								var mainimage = imageval;
							} else {
								var mainimage = "<?php echo base_url('uploads/images/product/main_img/'); ?>" + imageval;
							}
							var productsRepStr = data[i].product_name;
							var productname = productsRepStr.replace(/['"]/g, '');
							html += '<div class="col-md-3" style="padding:3px" >\
							   <div class="productCard" >\
								   <div class="col-md-12"style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' +
								productname + '\',\'' + data[i].product_id + '='+ data[i].qty+'\',' + data[i].price + ',' + data[i].salegst+')">\
									   <img height="100px" width="100px" src="' + mainimage + '" style="margin: 46px;" />\
								   </div >\
								   <div class="col-md-12" style="height: 40px;">\
										  <span>' + data[i].product_name + '</span>\
								   </div>\
								   <div class="col-md-12" style="height: 40px;">\
										  <span>' + data[i].measurement_amount + '/ ' + data[i].measurement_type + '</span>\
								   </div>\
								   <div class="col-md-12">\
									   <div class="price" >\
											<span> <?php echo $this->currency; ?>' + data[i].price + '(EX.<?php echo $this->gstorvatname; ?>) </span>\
									   </div>\
								   </div>\
								   </div>\
							</div>';
						}

						$("#productlist").html(html);
						html = ' ';
					}


				});


		}
		// ********************************************************
		// *                    Get proudcts                      * 
		// ******************************************************** 
		function GetProduct(sid = null, cid = null) {
			// alert(cid);
			// get products for category
			if (cid != 0 && sid == 0) {
				// alert(cid);
				var html = '';
				//var params = '{SubCategoryId:' + subCatId + '}';
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('sell/GetProductForCategory'); ?>/" + cid,
					contentType: "application/json; charset=utf-8",
					dataType: "json",
					success: function (data) {
					//	console.log(data);
						$('#country_table').html(data.country_table);
						$('#pagination_link').html(data.pagination_link);
						data = data.country_table;
						
						if (data.length == 0) {
							html = '<p style="text-algin:center; color: red"> Product has no found.</p>';
							$("#productlist").html(html);
						} else {
							for (var i = 0; i < data.length; i++) {
								//console.log(data[i].discount);
								imageval = data[i].main_image;
								if (imageval.indexOf("http://") == 0 || imageval.indexOf("https://") == 0) {
									var mainimage = imageval;
								} else {
									var mainimage =
										"<?php echo base_url('uploads/images/product/main_img/'); ?>" + imageval;
								}
								var productsRepStr = data[i].product_name;
								var productname = productsRepStr.replace(/['"]/g, '');
								html += '<div class="col-md-3" style="padding:3px" >\
							   <div class="productCard" >\
								   <div class="col-md-12"style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' +
									productname + '\',\'' + data[i].product_id + '='+ data[i].qty+'\',' + data[i].price + ', \'' +
									data[i].cat_id + '\',' + data[i].salegst+' )">\
									   <img height="100px" width="100px" src="' + mainimage + '" style="margin: 46px;" />\
								   </div >\
								   <div class="col-md-12" style="height: 40px;">\
										  <span>' + data[i].product_name + '</span>\
								   </div>\
								   <div class="col-md-12" style="height: 40px;">\
										  <span>' + data[i].measurement_amount + '/ ' + data[i].measurement_type + '</span>\
								   </div>\
								   <div class="col-md-12">\
									   <div class="price" >\
											<span> <?php echo $this->currency; ?>' + data[i].price + '(EX.<?php echo $this->gstorvatname; ?>) </span>\
									   </div>\
								   </div>\
								   </div>\
							</div>';
							}
							$("#productlist").html(html);
							html = ' ';
						}
					},
					failure: function (data) {
						alert(data.d);
					}
				});

			}
			// Get products for sub category.
			if (sid != 0 && cid != 0) {
				var html = ' ';
				//var params = '{SubCategoryId:' + subCatId + '}';
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('sell/GetProduct'); ?>/" + sid+"="+cid,
					contentType: "application/json; charset=utf-8",
					dataType: "json",
					success: function (data) {
						$('#country_table').html(data.country_table);
						$('#pagination_link').html(data.pagination_link);
						data = data.country_table;
						if (data.length == 0) {
							html +='<p style="text-algin:center; color: red"> Sub Category Product has no found.</p>';
							$("#productlist").html(html);
							imageval = data[i].main_image;
							if (imageval.indexOf("http://") == 0 || imageval.indexOf("https://") == 0) {
								var mainimage = imageval;
							} else {
								var mainimage = "<?php echo base_url('uploads/images/product/main_img/'); ?>" + imageval;
							}
						} else {
							for (var i = 0; i < data.length; i++) {
								imageval = data[i].main_image;
								if (imageval.indexOf("http://") == 0 || imageval.indexOf("https://") == 0) {
									var mainimage = imageval;
								} else {
									var mainimage =
										"<?php echo base_url('uploads/images/product/main_img/'); ?>" + imageval;
								}
								var productsRepStr = data[i].product_name;
								var productname = productsRepStr.replace(/['"]/g, '');
								html += '<div class="col-md-3" style="padding:3px" >\
							   <div class="productCard" >\
								   <div class="col-md-12"style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' +
									productname + '\', \'' + data[i].product_id  + '='+ data[i].qty+'\',' + data[i].price + ',\'' +
									data[i].cat_id + '\',\'' + data[i].scat_id + '\','+ data[i].salegst + ')">\
									   <img height="100px" width="100px" src="' + mainimage + '" style="margin: 46px;" />\
								   </div >\
								   <div class="col-md-12" style="height: 40px;">\
										  <span>' + data[i].product_name + '</span>\
								   </div>\
								   <div class="col-md-12" style="height: 40px;">\
										  <span>' + data[i].measurement_amount + '/ ' + data[i].measurement_type + '</span>\
								   </div>\
								   <div class="col-md-12">\
									   <div class="price" >\
											<span> <?php echo $this->currency; ?>' + data[i].price + '(EX.<?php echo $this->gstorvatname; ?>) </span>\
									   </div>\
								   </div>\
								   </div>\
							</div>'
							}
							$("#productlist").html(html);
							html += ' ';
						}
					},
					failure: function (data) {
						alert(data.d);
					}

				});
			}
		}
		// ********************************************************
		// *                    saveCustomer                      * 
		// ******************************************************** 
		function saveCustomer() {
			var customername = $('#customername').val();
			var customeremail = $('#customeremail').val();
			var customermobile = $('#customermobile').val();
			var customeraddress = $('#customeraddress').val();
			if(customername && customermobile)
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/saveCustomer')?>",
				dataType: "JSON",
				data: {
					customername: customername,
					customeremail: customeremail,
					customermobile: customermobile,
					customeraddress: customeraddress
				},
				success: function (data) {
					if(data.length == 1){
						alert('User already Exists');
					}else{
						$('#customername').val("");
						$('#customeremail').val("");
						$('#customermobile').val("");
						$('#customeraddress').val("");
						customerlist();
						alert('Customer added success.');
					}
					
				}
			});
			else
			alert("Please add customer required informations");
			return false;
		}
		// ********************************************************
		// *                    customer list                     *
		// ********************************************************
		function customerlist() {
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/GetCustomer');?>",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					console.log(data);
					for (var i = 0; i < data.length; i++) {
						html += '<tr style="cursor:pointer" data-dismiss="modal" onclick="customeridget(' + data[
								i].id + '); customeridgetname(\'' + data[i].customername + '\'); customerDue(' + data[
								i].id + ');">\
									<td>' + data[i].customername + '</td>\
									<td>' + data[i].customermobile + '</td>\
									<td>' + data[i].customeraddress + '</td>\
									<td>\
										<button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#customer_Purchase_Details_modal" onclick="getCustomerInvoice(' +
							data[i].id + ')"><i class="fa fa-file-text" aria-hidden="true"> </i></button>\
									</td>\
								</tr>\
								'
					}
					$("#customerlist").html(html);
					html = '';
				},
				failure: function (response) {
					alert(response.d);
				}
			});
		}
		// ********************************************************
		// *                     Get customer invoice             *
		// ********************************************************
		function getCustomerInvoice(customerID) {
			$("#customeridget").val(customerID);
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/GetCustomerInvocie'); ?>/" + customerID,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (response) {
					//	console.log(data);
					if (response.length == 0) {
						html = '<p style="text-algin:center; color: red"> No Invoice has found.</p>';
						$("#invoicelist").html(html);
					} else {
						for (var i = 0; i < response.length; i++) {
							html += '<tr style="cursor:pointer" data-dismiss="modal" ">\
							<td>' + response[i].id + '</td>\
							<td>' + response[i].paytotal + '</td>\
							<td>' + response[i].paidvalue + '</td>\
							<td class="text-danger">' + response[i].due_amount + '</td>\
							<td>' + response[i].datetime + '</td>\
							<td>\
							<button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#customer_Invoice_Details_modal"  onclick="GetCustomerInvoiceDetails(' +
								response[i].id + '); CompanyInfo(); customerInvoiceSummery(' + response[i].id + ')"><i class="fa fa-bars"> </i></button>\
							</td>\
							</tr>\
							'
						}
						$("#invoicelist").html(html);
						html = '';
					}
					searchdata();
				},
				failure: function (response) {
					alert(response.d);
				}
			});
		}
		// ********************************************************
		// *                  Get customer invoice detail         *
		// ********************************************************
		function GetCustomerInvoiceDetails(InvoiceId) {			
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/GetCustomerInvoiceDetails');?>/" + InvoiceId,
				// data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					for (var i = 0; i < data.length; i++) {
						html += '<tr style="cursor:pointer" data-dismiss="modal" ">\
							<td>' + data[i].productname + '</td>\
							<td>' + data[i].qty + '</td>\
							<td>' + data[i].price + '</td>\
							<td>' + data[i].total + '</td>\
							</tr>\
							'
					}
					$("#invoiceDetailslist").html(html);
					html = '';
				},
				failure: function (data) {
					alert(data.d);
				}
			});

		}
		// ********************************************************
		// *                  customerInvoiceSummery              *
		// ********************************************************
		function customerInvoiceSummery(InvoiceId) {
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/customerInvoiceSummery');?>/" + InvoiceId,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					//console.log(data);
					$("#subtotal_customer").text(data.subtotal);
					$("#gstvalue_customer").text(data.gst);
					$("#grandtotalvalue_customer").text(data.GrandTotal);
					$("#discountpercent_customter").text(data.discount_percentage);
					$("#discount_customer").text(data.discount_amount);
					$("#PayableTotal_customer").text(data.paytotal);
					$("#paidvalue_customer").text(data.paidvalue);
					$("#changevalue_customer").text(data.due_amount);


				},
				failure: function (data) {
					alert(data.d);
				}
			});

		}
		// ********************************************************
		// *                    company Information               *
		// ********************************************************
		function CompanyInfo() {
			// alert(3);
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/CompanyInformation')?>",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
					$("#companyName").text(data.cname);
					$("#address").text(data.cadd);
					$("#phoneNumber").text(data.cmob);
					$("#email").text(data.cem);
					var path = "<?php echo base_url('uploads/images/company/')?>";
					$("#logo").attr("src", path + data.clogo);
				},
				failure: function (response) {
					alert(response.d);
				}
			});

		}
		// ********************************************************
		// *                    Print Invocie                     *
		// ********************************************************
		function PrintInvoice() {
			var companyName = $("#companyName").text();
			var address = $("#address").text();
			var phoneNumber = $("#phoneNumber").text();
			var email = $("#email").text();
			var Logo = $('#logo').attr('src');
			var companyInfo =
				' <div class="col-md-12">\
				<div class="col-md-12">\
					<div  style="width:35%;float:left;">\
						<img src="' + Logo + '" style="width:90%;height: 80px;" />\
					</div>\
					<div  style="width:65%;float:left;">\
						<h2 id="companyName">' + companyName + ' </h2>\
						<p style="margin: 0 0 0px;" id="address"> ' + address + ' </p>\
						<p style="margin: 0 0 0px;" id="phoneNumber">' + phoneNumber + ' </p>\
						<p style="margin: 0 0 0px;" id="email"> ' + email + '</p>\
					</div>\
				</div>\
			</div>\
			<div class="col-md-12" style="padding-top:22px">\
				<h4 class="modal-title" style="text-align:center; font-weight:bold">Invoice Details <span style="color:red">(Duplicate Copy)<\span></h4> \
			</div>';
			//   var c = document.getElementById('cuttingPoint').innerHTML;
			var printContents = document.getElementById("ItemTable").innerHTML;
			var OriginalContent = document.body.innerHTML;
			document.body.innerHTML = companyInfo + printContents;
			window.print();
			document.body.innerHTML = OriginalContent;
			location.reload();
		}
		// ********************************************************
		// *                    customer search                   *
		// ********************************************************

		$(document).ready(function () {
			$("#customersearch").on("keyup", function () {
				var value = $(this).val().toLowerCase();
				$(".mytable tr").filter(function () {
					$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
				});
			});

		});
		// ********************************************************
		// *                    customer id get                   *
		// ********************************************************
		function customeridget(id) {
			// console.log(id);
			// $( ".my-shop" ).attr('value','');
			$("#customerid").attr("value", id);
		}

		function customeridgetname(name) {
			$("#choosedcustomer").text(name);
		}

		function customerDue(id) {
			axios({
				method: 'post',
				url: "<?php echo base_url('Posmanager/ajaxcustomerdue'); ?>",
				data: {'id':id}
				})
				.then(function (response) {		
					//console.log(response);		
					$("#previousDueValue").html(response.data.totaldue);
				});

			// console.log(id);
			// $( ".my-shop" ).attr('value','');
			$("#customerid").attr("value", id);
		}
		// ********************************************************
		// *                    sales product                     *
		// ********************************************************
		function saleproductajax() {
			//console.log(3);
			var x = document.getElementsByClassName("item");
			var dueValue = $("#duevalue").text();
			var customerid = $("#customerid").val();
			//alert(customerid);
			if(dueValue>0 && customerid == '0'){
				toastr.error('<h4>Please choose customer</h4>');
				return false;
			}
			
			var r = $("#result").val();
			// console.log(r);	     	
			if (x.length != 0) {
				if (r == null || r == '') {
					//   alert("no exact cash");
					$(".exactcashsmessages").hide();
					$(".exactcashsmessages").show().delay(3000).fadeOut();
				} else {
					var subTotalVal = $('.subTotalVal').text();
					var gstvalue = $('#gstvalue').text();
					var grandtotalvalue = $('#grandtotalvalue').text();
					
					var hidden_discount_percentage = $('#hidden_discount_percentage').val();
					var discount = $('#discount').text();
					var PayableTotal = $('#PayableTotal').text();
					var paidvalue = $('#paidvalue').text();
					var changevalue = $('#changevalue').text();
					var customerid = $('#customerid').val();
					var resultvalue = $('#result').val();
					var duevalue = $('#duevalue').text();
					var dataString = '&subTotalVal=' + subTotalVal + '&gstvalue=' + gstvalue +
						'&grandtotalvalue=' + grandtotalvalue + '&hidden_discount_percentage=' + hidden_discount_percentage +
						'&discount=' + discount + '&PayableTotal=' + PayableTotal + '&paidvalue=' + paidvalue +
						'&changevalue=' + changevalue + '&customerid=' + customerid+ '&duevalue=' + duevalue;
						// console.log(dataString);
					var TableData;
					TableData = storeTblValues()
					TableData = $.toJSON(TableData);
					
					function storeTblValues() {
						var TableData = new Array();
						$('#carttable tr').each(function (row, tr) {
							var proId = tr.cells[0].innerHTML;
							var proDis = $('#discount'+proId).val();
							var proDisType = $('#discountType'+proId).val();
							var unitprice = tr.cells[5].innerHTML;
							var TotalPrice = tr.cells[6].innerHTML;
							var catidhidden = tr.cells[8].innerHTML;
							var scatidhidden = tr.cells[9].innerHTML;
						//	var qty = Number(TotalPrice) / Number(unitprice);
							qty = $('.quantity'+proId).val();
							var intQty = parseInt(qty);
							var rowid = (row + 1);
							// console.log(rowid);
							TableData[row] = {
								"product_id": tr.cells[0].innerHTML,
								"quantity": intQty,
								"proDis": proDis,
								"proDisType": proDisType,
								"catidhidden": catidhidden,
								"scatidhidden": scatidhidden,
								"unitprice": tr.cells[5].innerHTML,
								"total": tr.cells[6].innerHTML
							}
							//	console.log(TableData[row]);

						});
						return TableData;
					}
					$.ajax({
						type: "POST",
						url: "<?php echo base_url('Sell/sellproducts'); ?>",
						data: 'pTableData=' + TableData + '&dataString=' + dataString,
						cache: false,
						success: function (res) {
							var objcondition = JSON.parse(res);
							
							//	alert(34);
							//console.log(objcondition[0].printerOption);
							if(objcondition[0].printerOption == 1){
								// console.log(obj);								
								var HTML = '';
								Object.values(objcondition).forEach(function (value, ind) {									
									//console.log(value);
								 HTML += `<div  style="width:100%;">
											<div style="clear:both"></div>
											<div class="row">
											<div  style="width:100%;">
											<div class="x_content">
											<div class="container">
											<div  style="width:100%;">
											<div  style="width:100%;padding:0; margin:0">
											<style>
											@media print {    
												.printleft {
													display: none !important;
												}
												.nav_menu {
													display: none !important;
												}
												.printhide {
													display: none !important;
												}
											}
											</style>

											<div  style="width:100%;">
											<h1 class="row" style="color: #5a5b5f; font-size:17px;"><img src="${urllink}uploads/images/company/${value.logo}" alt="" style="width:120px; height:auto;"> <br>
											<b>${value.company_name} </b><p></p>
											</h1></div>
											<!--------------------------  invoice part --------------->
										
											<div style="clear:both"></div>
													<address> 
														Email :	${value.email}<br/>
														Mobile: ${value.contact}<br/>
													    Address: ${value.address}  <br>													
													</address>
											</div>
											<div   style="width:100%;">
												<div  style="width:50%;float:left;">
													<h2 style="color: #59607b;"><strong>BILL TO </strong></h2>
													<table width="100%" border="0" cellspacing="1" cellpadding="1">
														
															<tbody>
															<tr>
																<td>
																	<strong id="customernamebill">${value.customername}</strong> 
																</td>
															</tr>
															<tr>
																<td>
																<strong id="customeraddress">${value.customeraddress}</strong>  
																</td>
															</tr>
														</tbody>
														</table>
												</div>
												
											<div  style="width:50%;float:left;">
											<h2 style="color: #59607b;"><strong>INVOICE #<span id="invoiceid"> 165</span></strong></h2>
												<table width="100%" border="0" cellspacing="1" cellpadding="1">
													<!-------------------- Shipping Information -------------->
													<tbody>
														<tr>
															<td><strong>PAYMENT</strong> </td>
															<td id="paymentdate">${value.datetime}</td>
														</tr>
														<tr>
															<td><strong> P.O.#:</strong></td>
															<td>-- </td>
														</tr>
														<tr>
															<td><strong> DUE DATE:</strong></td>
															<td id="duedata">${value.datetime} </td>
														</tr>
													</tbody>
												</table>
											</div>
											</div>
											</div>

											<div class="">
											<table  style="width:100%;">
												<tbody><tr>   
													<th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47; width:5%;" > <b> SL </b></th>                                
													<th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47; width:60%;"> <b> Name </b></th>                                
													<th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47; width:10%;"> <b>Qty</b></th>                                
													<th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47; width:10%;">  <b>Price </b></th>                                
													<th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47; width:15%;">  <b> Amount </b></th> 							
												</tr>
												</tbody>
												<tbody id="viewproductdetails">`;
												// productdetailsd = value.productdetails;
												 let productdetailss = value.productdetails;
												 productdetailss.forEach(function (pvalue, pind) {
													 	HTML += `<tr>
														<td  style="width:5%;" >${pind+1}</td>
														<td  style="width:60%;">${pvalue.productname}</td>
														<td  style="width:10%;text-align:center">${pvalue.qty}</td>
														<td  style="width:10%;text-align:center">${pvalue.price}</td>
														<td  style="width:15%; text-align:center" >${pvalue.total}</td>
													</tr>`;
											   });
													HTML += `</tbody>
												<tbody>
													<tr>
														<td colspan="3" style="border-top: 0px solid #ddd;"></td>
														<td colspan="1">Sub Total</td>
														<td colspan="1" style="text-align:center" id="subtotal">${value.subtotal}</td>
													</tr>
													<tr>
														<td colspan="3" style="border-top: 0px solid #ddd;"></td>
														<td colspan="1">GST (TAX)</td>
														<td colspan="1" style="text-align:center" id="gst">${value.gst}</td>
													</tr>
													<tr  >
														<td colspan="3" ></td>
														<td colspan="1">Discount</td>
														<td colspan="1" style="text-align:center;" id="gst">${value.discount_amount}</td>
													</tr>
													<tr>
														<td colspan="3" style="border-top: 0px solid #ddd;"></td>
														<td colspan="1" style="border-top: 2px solid #150c0c; font-weight:700">Total</td>
														<td colspan="1" style="text-align:center" id="gst" style="border-top: 2px solid #150c0c; font-weight:700">${value.paytotal}</td>
													</tr>	
													<tr>
														<td colspan="3" style="border-top: 0px solid #ddd;"></td>
														<td colspan="1" class="text-success">Paid Amount</td>
														<td colspan="1" style="text-align:center" id="paidamount" class="text-success">${value.paidvalue}</td>
													</tr>
													<tr>
														<td colspan="3" style="border-top: 0px solid #ddd;"></td>
														<td colspan="1" class="text-danger">Due Amount</td>
														<td colspan="1" style="text-align:center" id="dueamount" class="text-danger">${value.due_amount} </td>
													</tr>
												</tbody>
											</table>
											</div>
											</div>
											</div>	
											</div>

											</div>

										</div>`;
									});
								var WindowObject = window.open("", "PrintWindow", "width=750,height=650,top=50,left=50,toolbars=no,scrollbars=yes,status=no,resizable=yes");
								WindowObject.document.writeln(HTML);
								WindowObject.document.close();
								WindowObject.onfocus = function () { setTimeout(function () { WindowObject.close(); }, 1000); }
								WindowObject.print();
								
							
							}else{
								if (jspmWSStatus()) {
										var d = new Date();
										var curr_day = d.getDate();
										var curr_month = d.getMonth() + 1;
										var curr_year = d.getFullYear();
										var datee = curr_day + '-' + curr_month + '-' + curr_year;

										var getHours = d.getHours();
										var getMinutes = d.getMinutes();
										var getSeconds = d.getSeconds();
										var timee = getHours + 'h:' + getMinutes + 'm:' + getSeconds + 's';
										// End  Date 
										//console.log(res);
										var GS = String.fromCharCode("29");
										//Create a ClientPrintJob
										var cpj = new JSPM.ClientPrintJob();
										//Set Printer type (Refer to the help, there many of them!)
										if ($('#useDefaultPrinter').prop('checked')) {
											cpj.clientPrinter = new JSPM.DefaultPrinter();
										} else {
											cpj.clientPrinter = new JSPM.InstalledPrinter($('#installedPrinterName')
											.val());
										}
										//Set content to print...
										//Create ESP/POS commands for sample label
										var esc = '\x1B'; //ESC byte in hex notation
										var newLine = '\x0A'; //LF byte in hex notation

										var cmds = esc + "@"; //Initializes the printer (ESC @)
										cmds += esc + '!' +
										'\x28'; //Emphasized + Double-height + Double-width mode selected (ESC ! (8 + 16 + 32)) 56 dec => 38 hex

										//cmds += NewLine;

										var obj = JSON.parse(res);
										//console.log(obj);
										//let html = '';
										Object.values(obj).forEach(function (val, index) {

											cmds += "     " + val.company_name; //text to print
											cmds += newLine + newLine;
											cmds += esc + '!' + '\x00'; //Character font A selected (ESC ! 0)

											//********** Header ****************
											//cmds += companyInfo.Logo;
											// cmds += esc + "!" + "0x38"; //Emphasized + Double-height + Double-width mode selected (ESC ! (8 + 16 + 32)) 56 dec => 38 hex

											cmds += esc + "!" +
											"\x00"; //Character font A selected (ESC ! 0)                             
											cmds += newLine;
											cmds += "        Phone No:  " + val.contact;
											cmds += newLine;
											cmds += "        VAT Reg No:   " + val.abn;
											cmds += newLine;
											cmds += "        Invoice No: " + val.id;
											cmds += newLine;
											cmds += "Date:" + datee + "               Time:" + timee;
											cmds += newLine + newLine;
											cmds += "---------------------------------------------";
											cmds += newLine;

											//console.log(val);
											let productdetails = val.productdetails;
											productdetails.forEach(function (value, ind) {
												cmds += ind + 1 + ') ' + value.productname + '    (' +
													value.qty + 'X' + value.price + ') = ' + Number((value
														.qty * value.price)).toFixed(2);

												cmds += newLine + newLine;
											});

											cmds += "---------------------------------------------";
											cmds += newLine;
											cmds += 'SUB TOTAL                    ' + val.subtotal;
											cmds += newLine;
											cmds += 'GST                          ' + val.gst;
											cmds += newLine;
											cmds += 'Discount                     ' + val.discount_amount;
											cmds += newLine;
											cmds += 'GRAND TOTAL                  ' + val.GrandTotal;
											cmds += newLine;
											cmds += 'CASH                         ' + val.GrandTotal;

										});
										//************ Footer *************
										cmds += newLine + newLine;
										cmds += "                  Thank You! ";
										cmds += newLine;
										cmds += "            ** CUSTOMER COPY ** ";
										cmds += newLine + newLine;
										cmds += "            @Powered By CMSNBD.COM";
										cmds += newLine + newLine + newLine + newLine + newLine;
										//cmds += '11/03/13  19:53:17';
										//  cmds +=  "ASCII FF";
										cmds += GS + "V" + "1";

										cpj.printerCommands = cmds;
										//Send print job to printer!
										cpj.sendToClient();
										/// End thermal printer 
										//console.log(res);
									}
								}						
							
							var objinvoice = JSON.parse(res);
							var invoice = 0;
							if(objinvoice){
								invoice = parseInt(objinvoice[0].id) + 1;
							}
							$("#invoiceidshow").html(invoice);
							toastr.success('Sales Success fully', {timeOut: 5000});
							voids();
							$("#choosedcustomer").html('');
							$("#customerid").val(0);
							$("#previousDueValue").html(0);
						}
						
					});
				}

			} else {
				toastr.error('Product select please!');
			}
		}
		// ********************************************************
		// *                    calculate SubTotal                *
		// ********************************************************
		function subTotalSum() {			
			var x = document.getElementsByClassName("item");
			var subTotal = 0;
			var gstTotal = 0;
			var subTotalGst = 0;
			for (var i = 0; i < x.length; i++) {
				var sTotal = x[i].cells[6].innerHTML;
				const ssTotal = parseFloat(sTotal, 2);
				subTotal = subTotal + ssTotal;
				var salesGst = x[i].cells[10].innerHTML;
				//console.log(salesGst);
				let gstTotalsales = parseFloat(salesGst, 2);
				
				if(gstTotalsales != 1){
						subTotalGst += ssTotal;
				}
			}
			// console.log(subTotalGst);
			var s = parseFloat(subTotal).toFixed(2)
			var sGST = parseFloat(subTotalGst).toFixed(2)
						
			$('.subTotalVal').text(s);

			var v = document.getElementsByClassName("subTotalVal");
			var subTotal = v[0];

			var ss = parseFloat(subTotal.innerHTML).toFixed(2)
			var gstorvatvalue = $("#gstorvatvalue").text();
			var GST = (sGST * gstorvatvalue) / 100;
			var GST = parseFloat(GST).toFixed(2)
			$('.gstvalues').text(GST);

			var ggrandTotal = Number(ss) + Number(GST);
			var grandTotal = parseFloat(ggrandTotal).toFixed(2);

			var discountpercents = $('#discountpercent').text();
			if(discountpercents.includes("%") !== false){
				var ddiscountpercent = discountpercents.replace("%", "");
				var discountpercent = parseFloat(ddiscountpercent);
				var gg = (grandTotal * discountpercent) / 100;
				var discountpercent = parseFloat(gg).toFixed(2);
			}else{
				var ddiscountpercent = discountpercents.replace("TK", "");
				var discountpercent = parseFloat(ddiscountpercent);
				var gg = discountpercent;
				var discountpercent = parseFloat(gg).toFixed(2);
			}

			

			var grandTotalpercent = Number(grandTotal) - Number(discountpercent);
			var grandTotalpercent = parseFloat(grandTotalpercent).toFixed(2);
			$('#grandtotalvalue').text(grandTotal);
			$('#discount').text(discountpercent);
			$('#PayableTotal').text(grandTotalpercent);
		}
		// ********************************************************
		// *   Recalculate subTotal upon removing item from Cart  *
		// ********************************************************
		function RecalculateSubTortal(ItemCode) {
			var gstorvatvalue = $("#gstorvatvalue").text();
			var x = document.getElementsByClassName("item");
			if(x.length==1){
				$('#salebutton').prop('disabled', false);
				$('#salebutton').attr('class', 'sale');
				$('.incompletesales').prop('disabled', false);
				$('.incompletesales').attr('class', 'incompletesales');
				$('.returnconfirm').prop('disabled', true);
				$('.returnconfirm').attr('class', 'returnconfirm disabled');
				$('#payablebutton').attr('style', 'display:block;');
			}
			var subTotal = 0;
			var Subtreacted = 0;
			var subTotalGst = 0;
			for (var i = 0; i < x.length; i++) {
				var sTotal = x[i].cells[6].innerHTML;
				const ssTotal = parseFloat(sTotal, 2);
				subTotal = subTotal + ssTotal;
				var pCode = x[i].cells[0].innerHTML;
				if (pCode == ItemCode) {
					Subtreacted = x[i].cells[6].innerHTML;
					var salesGst = x[i].cells[10].innerHTML;
					//console.log(salesGst);
					let gstTotalsales = parseFloat(salesGst, 2);
					
					if(gstTotalsales != 1){
							subTotalGst += ssTotal;
					}
				}
			}
			//console.log(subTotalGst)
			var s = parseFloat(subTotal).toFixed(2);
			var TotalAfterSubtraction = Number(s) - Number(Subtreacted);
			var Perse_TotalAfterSubtraction = parseFloat(TotalAfterSubtraction).toFixed(2);
			$('.subTotalVal').text(Perse_TotalAfterSubtraction);

			var v = document.getElementsByClassName("subTotalVal");
			var subTotal = v[0];
			var ss = parseFloat(subTotal.innerHTML).toFixed(2)
			var sStotal = parseFloat(subTotalGst).toFixed(2)
			
			var gstvalu = $("#gstvalue").text();
			var gstvalue = Number(gstvalu);
			if(subTotalGst>0){
			var GSTT = (gstvalue - (subTotalGst * gstorvatvalue) / 100);
			}else{
				if(ss>0){
				 GSTT = gstvalue;
				}else{
				GSTT = 0;
				}
			}
			var GST = parseFloat(GSTT).toFixed(2)
			$('.gstvalues').text(GST);

			var ggrandTotal = Number(ss) + Number(GST);
			var grandTotal = parseFloat(ggrandTotal).toFixed(2);
			$('#grandtotalvalue').text(grandTotal);

			var discountpercents = $('#discountpercent').text();
			var ddiscountpercent = discountpercents.replace("%", "");
			var discountpercent = parseFloat(ddiscountpercent);
			var gg = (grandTotal * discountpercent) / 100;
			var discountpercent = parseFloat(gg).toFixed(2);

			var grandTotalpercent = Number(grandTotal) - Number(discountpercent);
			var grandTotalpercent = parseFloat(grandTotalpercent).toFixed(2);
			$('#discount').text(discountpercent);
			$('#PayableTotal').text(grandTotalpercent);

		}
		// ********************************************************
		// *                     add to cart                      *
		// ********************************************************
		function stockValid(productId,stock){	
			$('.quantity' + productId).on('input', function () { 
			var value = $(this).val();	
			if(value){
				value = value;
			}else{
				value = 0
			}
			//alert(value);				
				if($.isNumeric(value)){
					if ((value !== '') && (value.indexOf('.') === -1)) {					
						$(this).val(Math.max(Math.min(value, stock), -stock));
					}
				}else{
					$(this).val(value);
				}
			});
		}

		function stockValidPlus(productId,stock){	
			let value = $('.quantity' + productId).val();
			numberValue = Number(value);
			numberStock = Number(stock);
			if(numberStock>numberValue){
				$('.quantity' + productId).val(numberValue);
			}else{
				$('.quantity' + productId).val(numberStock);
			}
			
		}
		
		function addtocart(ItemName, productdata, RetailPrice, cid, sid, salesGST) {		
			//   alert(RetailPrice);
			splidevalue = productdata.split('=');
			// alert(splidevalue);
			//console.log(splidevalue);
			if(splidevalue){
				var productId = parseInt(splidevalue[0]);
				var stock = parseInt(splidevalue[1]);
			}else{
				var productId = 0;
				var stock = 0;
			}

			var checkedValue = $('#wholesale:checked').val();
		//	alert(checkedValue);
			if(checkedValue){
				$.post("<?php echo base_url('posmanager/wholesalesAddcart/'); ?>"+productId,function(res){	
					obj =  JSON.parse(res);
					//console.log(obj);
					RetailPrice = Number(obj.wholeSellPrice);	
					var trHTML = '';
					var Total = 1 * RetailPrice
					var totals = parseFloat(Number(Total)).toFixed(2);
					var qty = 1;

					trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
					<td id="productid">' + productId + '</td>\
					<td id="itemname" style="width:28%;">' + ItemName + ' </td>\
					<td id="productid">' + stock + '</td>\
					<td style="width:21%;">\
					<div class="cart_quantitys">\
					<div class="qty_areas">\
					<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + productId + '); onChangeItemQuantity(' + qty + ',' +
						RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); onChangeItemDiscount(' + productId + ');">\
						<i class="fa fa-minus"></i>\
					</a>\
					<input class="input_qty quantity' + productId + '" type="text" value="1" onkeyup="onChangeItemQuantity(' + qty +
						',' + RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); stockValid('+ productId +
						',' + stock +'); onChangeItemDiscount(' + productId + ');" />\
					<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + productId + '); onChangeItemQuantity(' + qty + ',' + RetailPrice +
						',' + productId + ',' + stock + ');subTotalSum();stockValidPlus('+ productId +
						',' + stock +'); onChangeItemDiscount(' + productId + ');">\
						<i class="fa fa-plus"></i></a>\
					</div>\
					</div>\
					</td>\
					<td style="width:18%;" ><div class="input-group">\
							<input style="width:35px" type="text" placeholder="" name="discount" id="discount' + productId + '" onkeyup="onChangeItemDiscount(' + productId + ');">\
							<select style="width:35px;padding: 1px;margin-left: -3px;" name="discounttype" id="discountType' + productId + '" onchange="onChangeItemDiscount(' + productId + ');">\
								<option value="%">%</option>\
								<option value="TK">Tk</option>\
							</select>\
				</div>\
					</td>\
					<td id="retailprice' + productId + '">'+ RetailPrice +'</td>\
					<td id="cartTotal' + productId + '" class="total">'+ totals +'</td>\
					<td>\
					<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:18px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + productId + ');remove(this)">\
					<i class="fa fa-trash-o" aria-hidden="true"></i>\
					</button></td>\
					<td style="display:none" id="">' + cid + '</td>\
					<td style="display:none" id="">' + sid + '</td>\
					<td style="display:none" id="">' + salesGST + '</td>\
					</tr>';
					
					var x = document.getElementsByClassName("item");
					
					if (x.length != 0) {
						var countter = 0;
						for (var i = 0; i < x.length; i++) {
							countter++;
							var ProductCode = x[i].cells[0].innerHTML;

							if (ProductCode == productId) {
								break;
							} else {
								if (ProductCode != productId) {
									if (countter == x.length)
										$('.recorddata').append(trHTML);
								} else {
									// alert("Old product.");
									//  onChangeItemQuantity(RetailPrice, qty, PCode)
								}
							}

						}
					} else {
						$('.recorddata').append(trHTML);
					}
					
				});
				subTotalSum();
			}else{
				var trHTML = '';
				var Total = 1 * RetailPrice
				var totals = parseFloat(Number(Total)).toFixed(2);
				var qty = 1;

				trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
				<td id="productid">' + productId + '</td>\
				<td id="itemname" style="width:25%;">' + ItemName + ' </td>\
				<td id="productid">' + stock + '</td>\
				<td style="width:18%;">\
				<div class="cart_quantitys">\
				<div class="qty_areas">\
				<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + productId + '); onChangeItemQuantity(' + qty + ',' +
					RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); onChangeItemDiscount(' + productId + ');">\
					<i class="fa fa-minus"></i>\
				</a>\
				<input class="input_qty quantity' + productId + '" type="text" value="1" onkeyup="onChangeItemQuantity(' + qty +
					',' + RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); stockValid('+ productId +
					',' + stock +'); onChangeItemDiscount(' + productId + ');" />\
				<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + productId + '); onChangeItemQuantity(' + qty + ',' + RetailPrice +
					',' + productId + ',' + stock + ');subTotalSum();stockValidPlus('+ productId +
					',' + stock +'); onChangeItemDiscount(' + productId + ');">\
					<i class="fa fa-plus"></i></a>\
				</div>\
				</div>\
				</td>\
				<td style="width:18%;"><div class="input-group">\
						<input style="width:35px" type="text" placeholder="" id="discount' + productId + '" onkeyup="onChangeItemDiscount(' + productId + ');" >\
						<select style="width:35px;padding: 1px;margin-left: -3px;" name="discounttype" id="discountType' + productId + '" onchange="onChangeItemDiscount(' + productId + ');">\
							<option value="%">%</option>\
							<option value="TK">Tk</option>\
						</select>\
			</div>\
				</td>\
				<td id="retailprice' + productId + '">'+ RetailPrice +'</td>\
				<td id="cartTotal' + productId + '" class="total">'+ totals +
					'</td>\
				<td>\
				<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:12px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + productId + ');remove(this)">\
				<i class="fa fa-trash-o" aria-hidden="true"></i>\
				</button></td>\
				<td style="display:none" id="">' + cid + '</td>\
				<td style="display:none" id="">' + sid + '</td>\
				<td style="display:none" id="">' + salesGST + '</td>\
				</tr>';
				var x = document.getElementsByClassName("item");
				// console.log(x);
				if (x.length != 0) {
					// alert(1);
					var countter = 0;
					for (var i = 0; i < x.length; i++) {
						
						countter++;
						var ProductCode = x[i].cells[0].innerHTML;
						// console.log(x[i].cells[7].innerHTML);
						if (ProductCode == productId) {
							break;
						} else {
							if (ProductCode != productId) {
								if (countter == x.length)
									$('.recorddata').append(trHTML);
							} else {
								// alert("Old product.");
								//  onChangeItemQuantity(RetailPrice, qty, PCode)
							}
						}

					}
				} else {
					// alert(2);
					$('.recorddata').append(trHTML);
				}
				subTotalSum();
			}
			//console.log(productid);
			
		}

		

		function onChangeItemDiscount(id){
		//	var TableData = new Array();
				disvalue = $("#discount"+id).val();
				totalValue = $("#cartTotal"+id).html();
				disType = $("#discountType"+id).val();
				qty = $(".quantity"+id).val();
				retail = $("#retailprice"+id).html();
				total = (retail*qty);
				//alert(disType);
				if(disType == 'TK'){
				 var actualVal = (total - disvalue); 
				}else{
					 var percent = ((total * disvalue)/100); 
					 var actualVal = (total - percent); 
				}
				$("#cartTotal"+id).html(actualVal);
				subTotalSum();	
		}
		// ********************************************************
		// *                     add to cart                      *
		// ********************************************************
		function addtocartReturn(ItemName, productdata, RetailPrice, totalprice, totalqty) {
		//	alert(totalprice);
			splidevalue = productdata.split('=');
			//console.log(splidevalue);
			if(splidevalue){
				var productId = parseInt(splidevalue[0]);
				var stock = parseInt(splidevalue[1]);
			}else{
				var productId = 0;
				var stock = 0;
			}		

			//$("#salebutton").
			$('#salebutton').prop('disabled', true);
			$('#salebutton').attr('class', 'sale disabled');
			$('.incompletesales').prop('disabled', true);
			$('.incompletesales').attr('class', 'incompletesales disabled');
			$('.returnconfirm').prop('disabled', false);
			$('.returnconfirm').attr('class', 'returnconfirm');
			$('#payablebutton').attr('style', 'display:none;');
			//console.log(totalqty);
			$('#' + productId).remove();
			// console.log(cid);
			// console.log(sid);
			//console.log(ItemName,productId,RetailPrice,cid,sid);
			var trHTML = '';
			var Total = (Number(totalqty) * Number(RetailPrice));
			var totals = parseFloat(Number(totalprice)).toFixed(2);
			var qty = Number(totalqty);

			trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
			<td id="productid">' + productId + '</td>\
			<td id="itemname" style="width:28%;">' + ItemName + ' </td>\
			<td id="productid">' + stock + '</td>\
			<td style="width:21%;">\
					<div class="cart_quantitys">\
					<div class="qty_areas">\
					<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + productId + '); onChangeItemQuantity(' + qty + ',' +
						RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); onChangeItemDiscount(' + productId + ');">\
						<i class="fa fa-minus"></i>\
					</a>\
					<input class="input_qty quantity' + productId + '" type="text" value="' + qty +
						'" onkeyup="onChangeItemQuantity(' + qty +
						',' + RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); stockValid('+ productId +
						',' + stock +'); onChangeItemDiscount(' + productId + ');" />\
					<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + productId + '); onChangeItemQuantity(' + qty + ',' + RetailPrice +
						',' + productId + ',' + stock + ');subTotalSum();stockValidPlus('+ productId +
						',' + stock +'); onChangeItemDiscount(' + productId + ');">\
						<i class="fa fa-plus"></i></a>\
					</div>\
					</div>\
					</td>\
					<td style="width:18%;" ><div class="input-group">\
							<input style="width:35px" type="text" placeholder="" name="discount" id="discount' + productId + '" onkeyup="onChangeItemDiscount(' + productId + ');">\
							<select style="width:35px;padding: 1px;margin-left: -3px;" name="discounttype" id="discountType' + productId + '" onchange="onChangeItemDiscount(' + productId + ');">\
								<option value="%">%</option>\
								<option value="TK">Tk</option>\
							</select>\
				</div>\
					</td>\
			<td id="retailprice">  ' + RetailPrice + '</td>\
			<td id="cartTotal" class="total" > ' + totals +
				'</td>\
			<td>\
			<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:18px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + productId + ');remove(this)">\
			<i class="fa fa-trash-o" aria-hidden="true"></i>\
			</button></td>\
			</tr>';
			var x = document.getElementsByClassName("item");
			if (x.length != 0) {
				var countter = 0;
				for (var i = 0; i < x.length; i++) {
					countter++;
					var ProductCode = x[i].cells[0].innerHTML;
				
					if (ProductCode == productId) {
						break;
					} else {
						if (ProductCode != productId) {
							if (countter == x.length)
								$('.recorddata').append(trHTML);
						} else {
							// alert("Old product.");
							//  onChangeItemQuantity(RetailPrice, qty, PCode)
						}
					}

				}
			} else {
				$('.recorddata').append(trHTML);
			}
			subTotalSum();
		}

		function searchinvoice() {
			let invoicevalue = $("#returninvoicevalue").val();
			$("#returninvoicevalue").attr("value", invoicevalue);
			$.post("<?php echo base_url('Sell/salesproduct'); ?>/" + invoicevalue, function (res) {
				var obj = JSON.parse(res);
				let html = '';
				obj.forEach(function (val, index) {
					//console.log(index);
					html += `<tr id="${val.product_id}">
								<td>${val.productname}</td>
								<td>${val.date}</td>
								<td>${val.qty}</td>
								<td>${val.price}</td>
								<td>${val.total}</td>
								<td>
									<input type="hidden" id="resoreid${val.product_id}" data-sellid="${val.sell_id}" data-price="${val.price}" data-totalprice="${val.total}" value="${val.qty}">
									<div class="btn btn-danger pull-right"  onclick="addtocartReturn('${val.productname}','${val.product_id}=${val.stock}',${val.price},${val.total},${val.qty});">
										<span aria-hidden="true" class="glyphicon glyphicon-refresh"></span> Re-Store
									</div>
								</td>
							</tr>`;
				});
				//console.log(totalval);
				$("#salesvalueshow").html(html);
			});
		}

		function restoreproduct(id=null) {
			$('#salebutton').prop('disabled', false);
			$('#salebutton').attr('class', 'sale');
			$('.incompletesales').prop('disabled', false);
			$('.incompletesales').attr('class', 'incompletesales');
			$('.returnconfirm').prop('disabled', true);
			$('.returnconfirm').attr('class', 'returnconfirm disabled');
			$('#payablebutton').attr('style', 'display:block;');
			
			// let qty = $("#resoreid"+id).val();
			// let unitprice = $("#resoreid"+id).attr('data-price');
			// let totalprice = $("#resoreid"+id).attr('data-totalprice');
			// let sellid = $("#resoreid"+id).attr('data-sellid');

			/* start form here */
			let invoiceid = $("#returninvoicevalue").val();

			//		console.log(sellid);
			var x = document.getElementsByClassName("item");
			var r = $("#result").val();
			if (x.length != 0) {
				var subTotalVal = $('.subTotalVal').text();
				var gstvalue = $('#gstorvatvalue').text();
				// alert(gstvalue);
				// return false;
				var grandtotalvalue = $('#grandtotalvalue').text();
				var hidden_discount_percentage = $('#hidden_discount_percentage').val();
				var discount = $('#discount').text();
				var PayableTotal = $('#PayableTotal').text();
				var paidvalue = $('#paidvalue').text();
				var changevalue = $('#changevalue').text();
				var customerid = $('#customerid').val();
				var dataString = '&subTotalVal=' + subTotalVal + '&gstvalue=' + gstvalue +
					'&grandtotalvalue=' + grandtotalvalue + '&hidden_discount_percentage=' + hidden_discount_percentage +
					'&discount=' + discount + '&PayableTotal=' + PayableTotal + '&paidvalue=' + paidvalue +
					'&changevalue=' + changevalue + '&customerid=' + customerid;
				var TableData;
				TableData = storeTblValues()
				TableData = $.toJSON(TableData);
				// console.log(TableData);
				function storeTblValues() {
					var TableData = new Array();
					$('#carttable tr').each(function (row, tr) {
						var unitprice = tr.cells[5].innerHTML;
						var TotalPrice = tr.cells[6].innerHTML;
						// alert(TotalPrice);
						// return false;
					//	var qty = Number(TotalPrice) / Number(unitprice);
						var qty = $('.quantity'+proId).val();
						var intQty = parseInt(qty);
						var rowid = (row + 1);
						TableData[row] = {
							"product_id": tr.cells[0].innerHTML,
							"quantity": intQty,
							"unitprice": tr.cells[5].innerHTML,
							"total": tr.cells[6].innerHTML,
							"vatgst": gstvalue
						}
					});
					return TableData;
				}
				//console.log(TableData);

				$.ajax({
					type: "POST",
					url: "<?php echo base_url('Sell/restoreproduct'); ?>/" + invoiceid,
					data: 'pTableData=' + TableData + '&dataString=' + dataString,
					cache: false,
					success: function (res) {
						//console.log(res);
						toastr.success('Product Return Success!', {timeOut: 5000});
						// $(".salesmessagesreturn").hide();
						// $(".salesmessagesreturn").show().delay(3000).fadeOut();
						voids();
					}

				});


			} else {
				toastr.error('Please Add Product !!', {timeOut: 5000});
			//	toastr.success('Product Return Success!', {timeOut: 5000});
				//alert("no  product");
				// $(".productaddmessages").hide();
				// $(".productaddmessages").show().delay(3000).fadeOut();
			}
			//let object = 
			//$.post("<?php //echo base_url('Sell/restoreproduct'); ?>/"+id,{qty:qty,unitprice:unitprice,totalprice:totalprice,productid:id,sellid:sellid}, function(res){
			//var obj = JSON.parse(res);

			//$('#'+id).remove();

			//	});
		}
		//function barcodeAdd(ItemName, productId, RetailPrice)
		function barcodeAdd(barcodeid) {
			$.post("<?php echo base_url('Sell/barcodedataget'); ?>/" + barcodeid, function (res) {

				var obj = JSON.parse(res);
				//  console.log(obj);
				//  return false;
				var trHTML = '';
				var Total = 1 * obj.price;
				var Totalwhole = 1 * obj.wholeSellPrice;
				var totals = parseFloat(Number(Total)).toFixed(2);
				var totalsWhole = parseFloat(Number(Totalwhole)).toFixed(2);
				var qty = 1;
				var productId = obj.product_id;
				var ItemName = obj.product_name;
				var wholeSellPrice = obj.wholeSellPrice;
				var RetailPrice = obj.price;
				var stock = obj.qty;
				var cid = obj.cat_id;
				var sid = obj.scat_id;
				var checkedValue = $('#wholesale:checked').val();
		    	if(checkedValue){
				trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
					<td id="productid">' + productId + '</td>\
					<td id="itemname" style="width:28%;">' + ItemName + ' </td>\
					<td id="productid">' + stock + '</td>\
					<td style="width:21%;">\
					<div class="cart_quantitys">\
					<div class="qty_areas">\
					<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + productId + '); onChangeItemQuantity(' + qty + ',' +
					wholeSellPrice + ',' + productId + ',' + stock + ');subTotalSum(); onChangeItemDiscount(' + productId + ');">\
						<i class="fa fa-minus"></i>\
					</a>\
					<input class="input_qty quantity' + productId + '" type="text" value="1" onkeyup="onChangeItemQuantity(' + qty +
						',' + wholeSellPrice + ',' + productId + ',' + stock + ');subTotalSum(); stockValid('+ productId +
						',' + stock +'); onChangeItemDiscount(' + productId + ');" />\
					<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + productId + '); onChangeItemQuantity(' + qty + ',' + RetailPrice +
						',' + productId + ',' + stock + ');subTotalSum();stockValidPlus('+ productId +
						',' + stock +'); onChangeItemDiscount(' + productId + ');">\
						<i class="fa fa-plus"></i></a>\
					</div>\
					</div>\
					</td>\
					<td id="retailprice' + productId + '">'+ wholeSellPrice +'</td>\
					<td id="cartTotal' + productId + '" class="total">'+ totalsWhole +
						'</td>\
					<td>\
					<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:18px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + productId + ');remove(this)">\
					<i class="fa fa-trash-o" aria-hidden="true"></i>\
					</button></td>\
					<td style="display:none" id="">' + cid + '</td>\
					<td style="display:none" id="">' + sid + '</td>\
					</tr>';
					
					var x = document.getElementsByClassName("item");
					if (x.length != 0) {
						var countter = 0;
						for (var i = 0; i < x.length; i++) {
							countter++;
							var ProductCode = x[i].cells[0].innerHTML;

							if (ProductCode == productId) {
								break;
							} else {
								if (ProductCode != productId) {
									if (countter == x.length)
										$('.recorddata').append(trHTML);
								} else {
									// alert("Old product.");
									//  onChangeItemQuantity(RetailPrice, qty, PCode)
								}
							}

						}
					} else {
						$('.recorddata').append(trHTML);
					}
					
				
				
			}else{
				var trHTML = '';
				var Total = 1 * RetailPrice
				var totals = parseFloat(Number(Total)).toFixed(2);
				var qty = 1;

				trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
				<td id="productid">' + productId + '</td>\
				<td id="itemname" style="width:28%;">' + ItemName + ' </td>\
				<td id="productid">' + stock + '</td>\
				<td style="width:21%;">\
				<div class="cart_quantitys">\
				<div class="qty_areas">\
				<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + productId + '); onChangeItemQuantity(' + qty + ',' +
					RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); onChangeItemDiscount(' + productId + ');">\
					<i class="fa fa-minus"></i>\
				</a>\
				<input class="input_qty quantity' + productId + '" type="text" value="1" onkeyup="onChangeItemQuantity(' + qty +
					',' + RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); stockValid('+ productId +
					',' + stock +'); onChangeItemDiscount(' + productId + ');" />\
				<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + productId + '); onChangeItemQuantity(' + qty + ',' + RetailPrice +
					',' + productId + ',' + stock + ');subTotalSum();stockValidPlus('+ productId +
					',' + stock +'); onChangeItemDiscount(' + productId + ');">\
					<i class="fa fa-plus"></i></a>\
				</div>\
				</div>\
				</td>\
				<td id="retailprice' + productId + '">'+ RetailPrice +'</td>\
				<td id="cartTotal' + productId + '" class="total">'+ totals +
					'</td>\
				<td>\
				<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:18px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + productId + ');remove(this)">\
				<i class="fa fa-trash-o" aria-hidden="true"></i>\
				</button></td>\
				<td style="display:none" id="">' + cid + '</td>\
				<td style="display:none" id="">' + sid + '</td>\
				</tr>';
				
				var x = document.getElementsByClassName("item");
				if (x.length != 0) {
					var countter = 0;
					for (var i = 0; i < x.length; i++) {
						countter++;
						var ProductCode = x[i].cells[0].innerHTML;

						if (ProductCode == productId) {
							break;
						} else {
							if (ProductCode != productId) {
								if (countter == x.length)
									$('.recorddata').append(trHTML);
							} else {
								// alert("Old product.");
								//  onChangeItemQuantity(RetailPrice, qty, PCode)
							}
						}

					}
				} else {
					$('.recorddata').append(trHTML);
				}
			}
			subTotalSum();
		});
			
			//console.log(productid);
			
			

		/*		trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
			<td style="width:4%;" id="productid">' + obj.product_id + '</td>\
			<td style="width:40%;" id="itemname">' + obj.product_name + '</td>\
			<td style="width:20%;">\
			<div class="cart_quantitys">\
			<div class="qty_areas">\
			<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + obj.product_id + '); onChangeItemQuantity(1,' + obj
					.price + ',' + obj.product_id + ');subTotalSum();">\
				<i class="fa fa-minus"></i>\
			</a>\
			<input class="input_qty quantity' + obj.product_id + '" type="text" value="1" onkeyup="onChangeItemQuantity(1,' +
					obj.price + ',' + obj.product_id + ');subTotalSum();stockValid('+ productId +
				',' + stock +');"/>\
			<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + obj.product_id + '); onChangeItemQuantity(1,' + obj.price + ',' +
					obj.product_id + ');subTotalSum();stockValidPlus('+ productId +
				',' + stock +');">\
				<i class="fa fa-plus"></i></a>\
			</div>\
			</div>\
			</td>\
			<td style="width:14.5%;text-align: center;" id="retailprice">' + obj.price + '</td>\
			<td style="width:9.5%;text-align: center;" id="cartTotal" class="total" >' + obj.price +
					'</td>\
			<td style="width:10%;text-align: center; ">\
			<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:18px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + obj
					.product_id + ');remove(this)">\
			<i class="fa fa-trash-o" aria-hidden="true"></i>\
			</button></td></tr>';
				var x = document.getElementsByClassName("item");
				if (x.length != 0) {
					var countter = 0;
					for (var i = 0; i < x.length; i++) {
						countter++;
						var ProductCode = x[i].cells[0].innerHTML;

						if (ProductCode == obj.product_id) {
							break;
						} else {
							if (ProductCode != obj.product_id) {
								if (countter == x.length)
									$('.recorddata').append(trHTML);
							} else {
								// alert("Old product.");
								//  onChangeItemQuantity(RetailPrice, qty, PCode)
							}
						}

					}
				} else {
					$('.recorddata').append(trHTML);
				}
				subTotalSum();


			});
			*/
			//console.log(ItemName,productId,RetailPrice);

		}
		// ********************************************************
		// *                 onChangeItemQuantity                 *
		// ********************************************************
		function onChangeItemQuantity(qty, retailPrice, PCode, Stock) {
			var qtyy = $(".quantity" + PCode).val();
			
			if(Number(Stock)>= Number(qtyy)){
				qty = qtyy;
			}else{
				qty = Stock;
			}
		//	alert(qtyy);
			var tTotal = retailPrice * qty;
			var Total = parseFloat(tTotal).toFixed(2);
			var x = document.getElementsByClassName("item");
			for (var i = 0; i < x.length; i++) {
				var Itemcode = x[i].cells[0].innerHTML;
				var OldQty = x[i].cells[3].value;
				var NewQty = OldQty + qty;
				if (PCode == Itemcode) {
					x[i].cells[6].innerHTML = Total;
					x[i].cells[3].value = NewQty;
				}
			}
		}
		// ********************************************************
		// *                remove item from cart                 *
		// ********************************************************
		function remove(row) {
			$(row).closest('tr').remove();
			return false;
		}
		// ********************************************************
		// *                         void                         *
		// ********************************************************
		function voids() {
			$('#carttable').empty();
			$('.subTotalVal').text("0.00");
			$('#gstvalue').text("0.00");
			$('#grandtotalvalue').text("0.00");
			$('#discount').text("0.00");
			$('.paytotal').text("0.00");
			$('#paidvalue').text("0.00");
			$('#changevalue').text("0.00");
			$('#duevalue').text("0.00");
			$('#discountpercent').text("0%");
			document.getElementById('result').value = '';
		}
		// ********************************************************
		// *                        add qty                       *
		// ********************************************************
		function add(id) {
			var counter = $(".quantity" + id).val();
			// alert(counter);
			counter = Number(counter) + 1;
			$(".quantity" + id).val(counter);
		}
		// ********************************************************
		// *                        subtract qty                  *
		// ********************************************************
		function subtract(id) {
			var counter = $(".quantity" + id).val();
			if (Number(counter != 1)) {
				counter = Number(counter) - 1;
				$(".quantity" + id).val(counter);
			}

		}
		// ********************************************************
		// *             discount modal open and close            *
		// ********************************************************
		function discountmodal() {
			var x = document.getElementsByClassName("item");
			if (x.length != 0) {
				$('#discountmodal').modal('toggle');
				$('#discountmodal').modal('show');
			} else {
				toastr.warning('There is no product on cart screen !')
				//$(".discountprodutselect").show().delay(3000).fadeOut();
			}

		}
		// **************************************************************
		// *   Get the table data from cart and sent it the database.   *
		// **************************************************************

		function MakeIncompleteSale() {
			//console.log(234);
			var x = document.getElementsByClassName("item");
			if (x.length != 0) {
				var subTotalVal = $('.subTotalVal').text();
				var gstvalue = $('#gstvalue').text();
				var grandtotalvalue = $('#grandtotalvalue').text();
				var hidden_discount_percentage = $('#hidden_discount_percentage').val();
				var discount = $('#discount').text();
				var PayableTotal = $('#PayableTotal').text();
				var paidvalue = $('#paidvalue').text();
				var changevalue = $('#changevalue').text();
				var duevalue = $('#duevalue').text();
				var customerid = $('#customerid').val();
				var dataString = '&subTotalVal=' + subTotalVal + '&gstvalue=' + gstvalue +
					'&grandtotalvalue=' + grandtotalvalue + '&hidden_discount_percentage=' + hidden_discount_percentage +
					'&discount=' + discount + '&PayableTotal=' + PayableTotal + '&paidvalue=' + paidvalue +
					'&changevalue=' + changevalue + '&customerid=' + customerid + '&duevalue=' + duevalue;
				var TableData;
				TableData = storeTblValues()
				TableData = $.toJSON(TableData);
				// console.log(TableData);
				function storeTblValues() {
					var TableData = new Array();
					$('#carttable tr').each(function (row, tr) {					 
						var unitprice = tr.cells[5].innerHTML;
						var TotalPrice = tr.cells[6].innerHTML;						
						var qty = Number(TotalPrice) / Number(unitprice);
						var intQty = parseInt(qty);
						var rowid = (row + 1);
						TableData[row] = {
							"product_id": tr.cells[0].innerHTML,
							"productname": tr.cells[1].innerHTML,
							"quantity": intQty,
							"unitprice": tr.cells[5].innerHTML,
							"total": tr.cells[6].innerHTML,
							"cat_id": tr.cells[8].innerHTML,
							"sub_cat": tr.cells[9].innerHTML,
						}
					});
					return TableData;
				}
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('Sell/saveIncompleteSale'); ?>",
					// data: "pTableData=" + TableData,
					data: 'pTableData=' + TableData + '&dataString=' + dataString,

					cache: false,
					success: function (html) {}
				});

				$(".incompletesalesmessages").hide();
				$(".incompletesalesmessages").show().delay(3000).fadeOut();
				voids();

			}
		}
		// **************************************************************
		// *                    IncompleteSalelist                      *
		// **************************************************************
		function IncompleteSaleLists() {
			var html = '';
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/IncompleteSalelist')?>",
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
				//	console.log(data);
					for (var i = 0; i < data.length; i++) {
						html += '<tr style="cursor:pointer" data-dismiss="modal" ">\
							<td>' + data[i].id + '</td>\
							<td>' + data[i].datetime + '</td>\
							<td>\
								<button class="btn btn-success btn-sm" onclick="reAddProducts(' + data[i].id + ')"><i class=" fa fa-cart-arrow-down"> </i> Continue Shoping</button>\
							</td>\
							'
					}
					$("#IncompleteSalelist").html(html);
					html = '';
					// Empty the cart table
					table = document.getElementById("records_table");
					var totallength = table.rows.length;
					if (Number(totallength) != 0) {
						location.reload();
					}
				},
				failure: function (response) {

					alert(response.d);
				}

			});
		}
		// **************************************************************
		// *             re-add the products to the table               *
		// **************************************************************
		function reAddProducts(id) {
			jQuery.ajax({
				type: "POST",
				url: "<?php echo base_url('sell/GetProductsToReaddInCart')?>/" + id,
				contentType: "application/json; charset=utf-8",
				dataType: "json",
				success: function (data) {
				//	console.log(data);
					for (var i = 0; i < data.length; i++) {
						addtocartIncomplete(data[i].productname, data[i].product_id+"="+data[i].stock, data[i].price, data[i].qty, data[i].cat_id, data[i].sub_cat);
					}
				},
				failure: function (response) {
					alert(response.d);
				}

			});

		}


		function addtocartIncomplete(ItemName, productdata, RetailPrice, quantity,cid,sid) {
			splidevalue = productdata.split('=');
			if(splidevalue){
				var productId = parseInt(splidevalue[0]);
				var stock = parseInt(splidevalue[1]);
			}else{
				var productId = 0;
				var stock = 0;
			}
			//console.log(productid);
			var trHTML = '';
			var Total = quantity * RetailPrice
			var totals = parseFloat(Number(Total)).toFixed(2);
			var qty = quantity;

			trHTML += '<tr class="success item" style="border-bottom: 1px solid #b3a8a85c;">\
			<td id="productid">' + productId + '</td>\
			<td id="itemname" style="width:25%;">' + ItemName + ' </td>\
			<td id="productid">' + stock + '</td>\
			<td style="width:18%;">\
			<div class="cart_quantitys">\
			<div class="qty_areas">\
			<a class="qty_minuss" id="subtract'+ productId +'" onclick="subtract(' + productId + '); onChangeItemQuantity(' + qty + ',' +
				RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); onChangeItemDiscount(' + productId + ');">\
				<i class="fa fa-minus"></i>\
			</a>\
			<input class="input_qty quantity' + productId + '" type="text" value="'+quantity+'" onkeyup="onChangeItemQuantity(' + qty +
				',' + RetailPrice + ',' + productId + ',' + stock + ');subTotalSum(); stockValid('+ productId +
				',' + stock +'); onChangeItemDiscount(' + productId + ');"/>\
			<a class="qty_pluss"  id="add'+ productId +'" onclick="add(' + productId + '); onChangeItemQuantity(' + qty + ',' + RetailPrice +
				',' + productId + ',' + stock + ');subTotalSum(); stockValidPlus('+ productId +
				',' + stock +'); onChangeItemDiscount(' + productId + ');">\
				<i class="fa fa-plus"></i></a>\
			</div>\
			</div>\
			</td>\
			<td style="width:18%;" ><div class="input-group">\
				<div class="row">\
					<input style="width:35px" type="text" placeholder="" name="discount" id="discount' + productId + '" onkeyup="onChangeItemDiscount(' + productId + ');">\
					<select style="width:35px;padding: 1px;margin-left: -3px;" name="discounttype" id="discountType' + productId + '" onchange="onChangeItemDiscount(' + productId + ');">\
						<option value="%">%</option>\
						<option value="TK">Tk</option>\
					</select>\
				</div>\
			</div>\
			</td>\
			<td id="retailprice">  ' + RetailPrice + '</td>\
			<td id="cartTotal" class="total" > ' + totals +
				'</td>\
			<td>\
			<button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:12px; border-radius:6px; border:1px solid red" onclick="RecalculateSubTortal(' + productId + ');remove(this)">\
			<i class="fa fa-trash-o" aria-hidden="true"></i>\
			</button></td>\
			<td style="display:none" id="">' + cid + '</td>\
			<td style="display:none" id="">' + sid + '</td>\
			</tr>';
			var x = document.getElementsByClassName("item");
			if (x.length != 0) {
				var countter = 0;
				for (var i = 0; i < x.length; i++) {
					countter++;
					var ProductCode = x[i].cells[0].innerHTML;

					if (ProductCode == productId) {
						break;
					} else {
						if (ProductCode != productId) {
							if (countter == x.length)
								$('.recorddata').append(trHTML);
						} else {
							// alert("Old product.");
							//  onChangeItemQuantity(RetailPrice, qty, PCode)
						}
					}

				}
			} else {
				$('.recorddata').append(trHTML);
			}
			subTotalSum();
		}

		// **************************************************************
		// *                       Invoice search                       *
		// **************************************************************
		$(document).ready(function () {
			$("#IncompleteSalesearch").on("keyup", function () {
				var value = $(this).val().toLowerCase();
				$(".mytable tr").filter(function () {
					$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
				});
			});
		});
		// **************************************************************
		// *                           noSale                           *
		// **************************************************************
		function noSale() {
			var clarkid = $("#clarkidsession").text();
			var terminalid = $("#terminalidsession").text();
			$.ajax({
				type: "POST",
				data: {
					'clarkid': clarkid,
					'terminalid': terminalid
				},
				url: "<?php echo base_url('Sell/noSale'); ?>",
				cache: false,
				success: function (html) {}
			});
			$(".noSaleMessage").hide();
			$(".noSaleMessage").show().delay(3000).fadeOut();
		}

 	    // **************************************************************
		// *                         no sale  count                    *
		// **************************************************************
		function nosalecount(){
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('Sell/nosalecount');?>",
				success: function (data) {
					let obj = JSON.parse(data);
				//	console.log(obj.nosale);
					$("#nosalecount").text(obj.nosale);
					$("#salecount").text(obj.sale);
				},
				error: function () {
					alert('Error occured');
				}
			});
		}

		/* for message timeout */
		$(document).ready(function(){	
				$(".alertDismissible").fadeTo(3000, 800).slideUp(1000, function(){
				$(".alertDismissible").slideUp(1000);
				});
			});

	</script>

</head>

<body onload="goFullscreen();">
