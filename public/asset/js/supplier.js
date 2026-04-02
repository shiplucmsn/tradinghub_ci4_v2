// ********************************************************
// *                  validiton 
// ********************************************************

/*
// companynamevalidation
function companynamevalidation() {
	var ss = $("#compnayname").val();
	if (ss == "") {
		$("#compnayname_response").show();
	} else {
		$("#compnayname_response").hide();
	}
}
// address_1validation
function address_1validation() {
	var ss = $('textarea#address_1').val();
	if (ss == "") {
		$("#address_1_response").show();
	} else {
		$("#address_1_response").hide();
	}
}

*/
// DescriptionValidation
function DescriptionValidation() {
	var ss = $('textarea#serviceDescription').val();
	if (ss == "") {
		$("#Description_response").show();
	} else {
		$("#Description_response").hide();
	}
}

// Contactnamevalidation
function Contactnamevalidation() {
	var ss = $("#contact_Name").val();
	if (ss == "") {
		$("#contact_Name_response").show();
	} else {
		$("#contact_Name_response").hide();
	}
}
// c_positionValidation
function c_positionValidation() {
	var ss = $("#c_position").val();
	if (ss == "") {
		$("#c_position_response").show();
	} else {
		$("#c_position_response").hide();
	}
}
/*
// contactnumberValidation
function contactnumberValidation() {
	var ss = $("#contact_number").val();
	if (ss == "") {
		$("#contact_number_response").show();
	} else {
		$("#contact_number_response").hide();
	}
}
*/
// passwordValidation
/*
function passwordValidation() {
	var ss = $("#password").val();
	if (ss == "") {
		$("#password_response").show();
	} else {
		$("#password_response").hide();
	}
}
*/
// emailvalidation
function emailvalidation() {
	var c_email = $("#c_email").val();
	if (c_email == "") {
		$("#email_response").show();
	} else {
		$("#email_response").hide();
	}
	//console.log(productcode);
	if (c_email != '') {
		$.ajax({
			url: cemailcheck,
			type: 'post',
			data: {
				c_email: c_email
			},
			success: function (data) {
				console.log(data);
				if (data > 0) {
					$("#email_response").html("<span class='not-exists'>* Email Already in use.</span>");
					$("#email_response").show();
				} else {
					$("#email_response").hide();
				}
			}
		});
	}
}

// ContactEmailValidation
 
function ContactEmailValidation() {
	var contact_email = $("#contact_email").val();
	if (contact_email == "") {
		$("#contact_email_response").show();
	} else {
		$("#contact_email_response").hide();
	}
	//console.log(productcode);
	if (contact_email != '') {
		$.ajax({
			url: contactemailcheck,
			type: 'post',
			data: {
				contact_email: contact_email
			},
			success: function (data) {
				console.log(data);
				if (data > 0) {
					$("#contact_email_response").html("<span class='not-exists'>* Contact Email Already in use.</span>");
					$("#contact_email_response").show();
				}
				if (data = "") {
					$("#contact_email_response").hide();
				}
			}
		});
	}
}
 
// ********************************************************
// *             supplier_registration                    *
// ********************************************************
function supplier_registration() {
 
	var date = $("#Date").val();
	var time = $("#time").val();
	//company name
	var compnayname = $("#compnayname").val();

	//company email 
	var c_email = $("#c_email").val();
	// alert(c_email);

	//country 
	var country = $('#country').find(":selected").text();
	// states
	var states = $('#stateshow').find(":selected").text();

	//address_1
	var address_1 = $('textarea#address_1').val();

	// address_2
	var address_2 = $('textarea#address_2').val();
	// c_p_number
	var c_p_number = $('#c_p_number').val();
	// zip_code
	var zip_code = $('#zip_code').val();
	// industry
	var industry = $('#industry').val();
	// serviceDescription
	var serviceDescription = $('textarea#serviceDescription').val();

	// contact_Name
	var contact_Name = $('#contact_Name').val();
	if (contact_Name == "") {
		$("#contact_Name_response").html("<span class='not-exists'>*Name must be filled out.</span>");
	} else {
		$("#contact_Name_response").hide();
	}
	// c_position
	var c_position = $('#c_position').val();

	// contact_email
	var contact_email = $('#contact_email').val();
 
	// contact_number
	var contact_number = $('#contact_number').val();

	// password
	var password = $('#password').val();
 
	if (!contact_Name == " ") {
		$.ajax({
			type: "POST",
			url: saveSupplierRegistration,
			dataType: "JSON",
			data: {
				date: date,
				time: time,
				compnayname: compnayname,
				c_email: c_email,
				country: country,
				states: states,
				address_1: address_1,
				address_2: address_2,
				c_p_number: c_p_number,
				zip_code: zip_code,
				industry: industry,
				serviceDescription: serviceDescription,
				contact_Name: contact_Name,
				c_position: c_position,
				contact_email: contact_email,
				contact_number: contact_number,
				password: password

			},
			success: function (data) {
				$('#date').val("");
				$('#compnayname').val("");
				$('#c_email').val("");
				$('#country').val("");
				$('#states').val("");
				$('#address_1').val("");
				$('#address_2').val("");
				$('#c_p_number').val("");
				$('#zip_code').val("");
				$('#industry').val("");
				$('#serviceDescription').val("");
				$('#contact_Name').val("");
				$('#c_position').val("");
				$('#contact_email').val("");
				$('#contact_number').val("");
				$('#password').val("");
				// $(".SupplierRegistrationMessages").hide();
				// $(".SupplierRegistrationMessages").show().delay(3000).fadeOut();
				// customerlist();
				toastr.success('Supplier Registation Successfully!', {
					timeOut: 5000
				});
			}
		});
	}
	return false;


}

// ********************************************************
// *                      getstate                        *
// ********************************************************
function getstate(id) {
	var html = '';
	jQuery.ajax({
		type: "POST",
		url: states + id,
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			//console.log(data);
			var html = '';
			for (var i = 0; i < data.length; i++) {
				html += '<option value="' + data[i].location_id + '">' + data[i].name + '</option>';
			}
			$("#stateshow").html(html);

		},
		failure: function (response) {
			alert(response.d);
		}
	});
}

// ********************************************************
// *                  date Time Picker                    *
// ********************************************************
$(document).ready(function () {
	$('.date-picker').daterangepicker({
		singleDatePicker: true,
		calender_style: "picker_4",
		format: 'YYYY-MM-DD'
	}, function (start, end, label) {
		console.log(start.toISOString(), end.toISOString(), label);
	});
});

// ********************************************************
// *                     data table                       *
// ********************************************************
$(document).ready(function () {
	$('#dataTables-example').DataTable({
		responsive: true
	});
});
