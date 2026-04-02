//   ***************************************************************
//   *                                                             *
//   *                          Customer JavaScript                *
//   *                                                             *
//   ***************************************************************

// Get Customer List

// <button title="Remove" type="button" style="color:#de5347;background:none; border:none; font-size:18px; border:1px solid; border-radius:6px; ">\
function customerlist() {
	var html = '';
	jQuery.ajax({

		type: "POST",
		url: "<?php echo base_url('sell/GetCustomer');?>",
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			$.each(data.d, function (i, item) {

				html += '<tr style="cursor:pointer" data-dismiss="modal" ">\
						   <td>' + item.customername + '</td>\
						   <td>' + item.customermobile + '</td>\
						   <td>' + item.customeraddress + '</td>\
						   <td>\
							 <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#customer_Purchase_Details_modal" onclick="getCustomerInvoice(' +
					item.ID + ')"><i class="fa fa-file-text" aria-hidden="true"> </i></button>\
						   </td>\
						   '

			});

			$("#customerlist").html(html);
			html = '';
		},
		failure: function (response) {
			alert(response.d);
		}
	});
}


// customer create
function createcustomerajax() {

	var customername = $('#customername').val();
	var customeremail = $('#customeremail').val();
	var customermobile = $('#customermobile').val();
	var customeraddress = $('#customeraddress').val();

	// var dataString = 'customername=' + customername + '&customeremail=' + customeremail + '&customermobile=' + customermobile + '&customeraddress=' + customeraddress;
	var customer = {
		ID: 1,
		customername: customername,
		customeremail: customeremail,
		customermobile: customermobile,
		customeraddress: customeraddress
	};

	$.ajax({
		type: "POST",
		url: "Sales.aspx/CreateCustomer",
		data: "{Data:'" + JSON.stringify(customer) + "'}",
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (html) {
			$('#customername').val('');
			$('#customeremail').val('');
			$('#customermobile').val('');
			$('#customeraddress').val('');

		}
	});
}

//customer search
$(document).ready(function () {
	$("#customersearch").on("keyup", function () {

		var value = $(this).val().toLowerCase();
		$(".mytable tr").filter(function () {
			$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
		});
	});

});


// Get Customer Invoice
function getCustomerInvoice(customerID) {

	var html = '';
	jQuery.ajax({

		type: "POST",
		url: "Sales.aspx/GetCustomerInvocie",
		data: "{CustomerId:'" + JSON.stringify(customerID) + "'}",
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			$.each(data.d, function (i, item) {

				html += '<tr style="cursor:pointer" data-dismiss="modal" ">\
						   <td>' + item.Id + '</td>\
						   <td>' + item.Date + '</td>\
						   <td>\
							 <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#customer_Invoice_Details_modal"  onclick="GetCustomerInvoiceDetails(' +
					item.Id + '); CompanyInfo()"><i class="fa fa-bars"> </i></button>\
						   </td>\
						   '

			});

			$("#invoicelist").html(html);
			html = '';
		},
		failure: function (response) {

			alert(response.d);
		}

	});

}


// Get Customer Invoice Details

function GetCustomerInvoiceDetails(InvoiceId) {
	var html = '';
	jQuery.ajax({

		type: "POST",
		url: "Sales.aspx/GetCustomerInvoiceDetails",
		data: "{InvoiceId:'" + JSON.stringify(InvoiceId) + "'}",
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			$.each(data.d, function (i, item) {

				html += '<tr style="cursor:pointer" data-dismiss="modal" ">\
						   <td>' + item.ItemName + '</td>\
						   <td>' + item.Qty + '</td>\
						   <td>' + item.UnitPrice + '</td>\
						   <td>' + item.TotalPrice + '</td>\
						   '

			});

			$("#invoiceDetailslist").html(html);
			html = '';
		},
		failure: function (response) {

			alert(response.d);
		}

	});

}
// Company  Information
function CompanyInfo() {


	jQuery.ajax({

		type: "POST",
		url: "Sales.aspx/CompanyInformation",
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			var logo = data.d.Logo;

			var ServerLogo = logo.replace("~", "..");
			$("#companyName").text(data.d.CompanyName);
			$("#address").text(data.d.Address);
			$("#phoneNumber").text(data.d.PhoneNumber);
			$("#email").text(data.d.Email);
			document.getElementById("logo").src = ServerLogo;

			$("#Logo").text(data.d.Logo);
			$("#VATRegistration").text(data.d.VATRegistration);
			$("#webaddress").text(data.d.WebAddress);

		},
		failure: function (response) {

			alert(response.d);
		}

	});

}


// Print Invocie
function PrintInvoice() {
	var companyName = $("#companyName").text();
	var address = $("#address").text();
	var phoneNumber = $("#phoneNumber").text();
	var email = $("#email").text();
	//document.getElementById("logo").src = ServerLogo;

	var Logo = $('#logo').attr('src');
	var VATRegistration = $("#VATRegistration").text();
	var webaddress = $("#webaddress").text();

	var companyInfo = ' 	<div class="col-md-12">\
									   <div class="col-md-12">\
										   <h2 id="companyName">' + companyName + ' </h2>\
										   <p style="margin: 0 0 0px;" id="address"> ' + address + ' </p>\
										   <p style="margin: 0 0 0px;" id="phoneNumber">' + phoneNumber + ' </p>\
										   <p style="margin: 0 0 0px;" id="email"> ' + email + '</p>\
										   <p style="margin: 0 0 0px;" id ="VATRegistration">' + VATRegistration + '</p>\
										   <p style="margin: 0 0 0px;" id="webaddress">' + webaddress + '</p>\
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



	// Print Report
	//var printContent1 = document.getElementById("printReportHeader").innerHTML;
	//var printContents2 = document.getElementById("printTableContaier").innerHTML;
	//var printContents3 = document.getElementById("printDiv").innerHTML;

	//var fullPrintBody = printContent1 + printContents2 + printContents3;
	//var originalContents = document.body.innerHTML;
	//document.body.innerHTML = fullPrintBody;
	//window.print();
	//document.body.innerHTML = originalContents;

}
