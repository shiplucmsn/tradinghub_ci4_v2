
<script>

	// **************************************************************
	// *                       Opening Amount List                  *
	// **************************************************************
	function OpeningAmountList() {
		var html = '';
		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/OpeningAmountList');?>",
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				if (data.length == 0) {
					html = '<p style="text-algin:center; color: red"> Currency has no found.</p>';
					$("#OpeningAmountList").html(html);
				} else {
					for (var i = 0; i < data.length; i++) {
						html +='<tr>\
							<td >'+ data[i].terminalid+'</td>\
							<td>'+ data[i].clarkid+'</td>\
							<td>'+ data[i].managerid+'</td>\
							<td class="text-center" style="font-weight:700"> <?php echo $this->currency;?> '+ data[i].countTotal+'</td>\
							<td>\
						</tr>\
						'
					}
					$("#OpeningAmountList").html(html);
					html = '';
				}
			},
			failure: function (response) {
				alert(response.d);
			}
		});
	}
  function paddyCashLastAmount(terminalid){
	$.ajax({  
		type: "POST",
		url: "<?php echo base_url('sell/paddyCashLastAmount'); ?>/" + terminalid,
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
			if (data.length == 0) {
				html = '<p style="text-algin:center; color: red"> Sub Category has no found.</p>';
				$("#subcatlist").html(html);
			} else {
				for (var i = 0; i < data.length; i++) {
					html +=
						'<ul>\
						<li>\
							<a onclick="GetProduct(\'' + data[i].sub_cat_title + '\',\'' + 0 + '\',);">' + data[i].sub_cat_name + '</a>\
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
	// **************************************************************
	// *                    Create Input field                      *
	// **************************************************************

	$(document).ready(function() {
		var max_fields      = 15; //maximum input boxes allowed
		var wrapper   		= $(".input_fields_wrap"); //Fields wrapper
		var add_button      = $("#add_field_button"); //Add button ID
		
		var x = 1; 
		//initlal text box count
		$(add_button).click(function(e){ //on add input button click
			e.preventDefault();
			if(x < max_fields){ // max input box allowed
				x++; //text box increment
				$(wrapper).append(
					'<div class="col-md-12" id="removeRow" style="padding-top:10px">\
						<div class="col-md-5">\
							<input type="number" name="currencyValue[]" class="form-control" placeholder="Currency Value Such As:100" />\
						</div>\
						<div class="col-md-5">\
							<input type="text" name="currencyName[]" class="form-control" placeholder="Currency Field" />\
						</div>\
						<div class="col-md-2">\
							<a href="#" class="remove_field" style="color: #ef0f0f; font-size: 24px;"><i class="fa fa-remove"></i></a>\
						<div>\
					</div>'); //add input box
			}
		});
		$(wrapper).on("click",".remove_field", function(e){ //user click on remove text
			e.preventDefault(); $('#removeRow').remove(); x--;
		})
	});

	// **************************************************************
	// *                  Save data from input Field                *
	// **************************************************************

	$(document).ready(function() {
		$('#submit').click(function(){
			//  alert(23);
			$.ajax({  
				// alert(23);
					url:"<?php echo base_url('sell/AddInputFieldCurrency')?>",
					method:"POST",  
					data:$('#add_name').serialize(),
					type:'json',
					success:function(data)  
					{
						i=1;
						$('.dynamic-added').remove();
						$('#add_name')[0].reset();
						//alert('Record Inserted Successfully.');
						
					}  
			});  
		});
	});
	// **************************************************************
	// *                           getCurrency                      *
	// **************************************************************
	function getCurrency(){
		var html = '';
		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/getCurrency');?>",
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				if (data.length == 0) {
					html = '<p style="text-algin:center; color: red"> Currency has no found.</p>';
					$("#currencyList").html(html);
				} else {
					for (var i = 0; i < data.length; i++) {
						html +=
						'<div class="col-md-12" style="padding-bottom:5px;">\
							<div class="col-md-6">\
								<input type="text" onkeyup="updateCurrency('+ data[i].id+')" value=" '+ data[i].currencyValue+' "  name="currencyValue[]" class="form-control currencyVal'+ data[i].id+' " placeholder="'+ data[i].currencyValue+'">\
							</div>\
							<div class="col-md-6">\
								<input type="text"  onkeyup="updateCurrency('+ data[i].id+')" value=" '+ data[i].currencyName+' " name="currencyName[]" class="form-control currencyName'+ data[i].id+' " placeholder="'+ data[i].currencyName+'">\
							</div>\
						</div>\
						'
					}
					$("#currencyList").html(html);
					html = '';
				}
			},
			failure: function (response) {
				alert(response.d);
			}
		});
	}
	// **************************************************************
	// *                       update Currency                      *
	// **************************************************************
	function updateCurrency(id){
		//   alert(id);
		//console.log(itemstring);r
		//return false;
		var currencyValue =$(".currencyVal" +id).val();
		var currencyName =$(".currencyName" +id).val();
		// alert( currencyName);
		$.ajax({  
			// alert(23);
				data : {id:id, currencyValue:currencyValue, currencyName:currencyName},
				url:"<?php echo base_url('sell/UpdateCurrency')?>",
				method:"POST",  
				// data:$('#add_name').serialize(),
				
				type:'json',
				success:function(data)  {}  
		});  
	}
	// **************************************************************
	// *                       paddyCashOpen                      *
	// **************************************************************
	function paddyCashOpen(){
		// alert(12);
		var html = '';
		jQuery.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/paddyCashOpenCurrency'); ?>",
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) {
				if (data.length == 0) {
					html = '<p style="text-algin:center; color: red"> Currency has no found.</p>';
					$("#currencyListPaddycash").html(html);
				} else {
					for (var i = 0; i < data.length; i++) {
						html +=
						' <tr id="cash">\
							<th style="width: 20%;text-align: center;">\
								<label style="margin-top:5px;" for="" id="currencyValue'+data[i].id+'" class="control-label"><?php echo $this->currency;?> '+ data[i].currencyValue +'</label>\
								<input type="hidden"  class="form-control"    value="'+ data[i].currencyName + '" placeholder="0">\
							</th>\
							<td style="width: 40%;">\
								<input type="number"  class="form-control"  id="currencyNumber'+data[i].id+'" onkeyup="currencyCount('+data[i].id+');"  value="" style="margin-top:5px;" placeholder="0">\
							</td>\
							<td style="width: 40%;">\
								<input type="number"  class="form-control" value="" id="currencyTotal'+data[i].id+'" style="margin-left:5px; margin-top:5px;" placeholder="0.00">\
							</td>\
						</tr>\
						'
					}
					$("#currencyListPaddycash").html(html);
					html = '';
				}
			},
			failure: function (response) {
				alert(response.d);
			}
		}); 
	}
	// **************************************************************
	// *                       currencyCount                        *
	// **************************************************************
	function currencyCount(id){
		// alert(id);
		var currencyValues =$("#currencyValue" +id).text();
		var currencyNumber = $("#currencyNumber" +id).val();	
		var currencyNumberflot = parseFloat(currencyNumber);
		var currencyValue =  parseFloat(currencyValues.substring(1));
		var currencyValueflot = parseFloat(currencyValue);
		var currencyMultiple =currencyValueflot * currencyNumberflot;
		var currencyMultiple =currencyMultiple.toFixed(2);

		$("#currencyTotal" +id).val(currencyMultiple); // send multiple value  on currency value Field
		// var currencyValue = parseFloat(currencyValue);
		var Currency = [];
		var table = document.getElementById("currencyListPaddycash");
		//Loop through eaech row and get  the Input value
		for (var r=0; r<table.rows.length; r++)
		{
			var currencyVal = table.rows[r].cells[2].getElementsByTagName('input')[0].value;
			Currency.push({CurrencyValue: currencyVal});
		}
		var sum=0;
	     for ( var i =0 ; i<Currency.length; i++)
		{
             var cc =Currency[i].CurrencyValue;
			 sum =Number(sum) + Number(cc);
			 sums =sum.toFixed(2);
		}
		$("#countTotal").val(sums);	 
	}
	// **************************************************************
	// *                       savePaddyCash                        *
	// **************************************************************
	function savePaddyCash()
	{
		var Currency = [];
		var table = document.getElementById("currencyListPaddycash");
		var tableRows = table.rows.length;
	    var rr =0;
		//Loop through eaech row and get  the Input value
		for (var r=0; r<table.rows.length; r++)
		{
			rr++; 
			var currencyVal = table.rows[r].cells[1].getElementsByTagName('input')[0].value;
			if (currencyVal>0){
            // submit  the table 
            // get terminal id 

			var e = document.getElementById("terminalid");
			var terminalid = e.options[e.selectedIndex].value;
			//get clark id 
			var e = document.getElementById("clarkid");
			var clarkid= e.options[e.selectedIndex].value;
			//get total count
			var countTotalValue = $('#countTotal').val();
			var openingAmount = $('#openingAmount').val();
			var dataString = '&terminalid=' + terminalid + '&clarkid=' + clarkid + '&countTotalValue=' + countTotalValue + '&openingAmount'+ openingAmount ;

			var Currency = [];
			var table = document.getElementById("currencyListPaddycash");
			//Loop through eaech row and get  the Input value
			for (var r=0; r<table.rows.length; r++)
			{
				var currencyVal = table.rows[r].cells[1].getElementsByTagName('input')[0].value;
				var CurrencyName = table.rows[r].cells[0].getElementsByTagName('input')[0].value;
				Currency.push({currencyVal: currencyVal, CurrencyName: CurrencyName});
			}
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('Sell/savePaddyCash');?>", 
				data : {terminalid:terminalid, clarkid:clarkid, countTotalValue:countTotalValue , Currency},
				cache: false,
				success: function (html) {
					var Currency = [];
					var table = document.getElementById("currencyListPaddycash");
					//Loop through eaech row and get  the Input value
					for (var r=0; r<table.rows.length; r++)
					{
						table.rows[r].cells[1].getElementsByTagName('input')[0].value=0;
						table.rows[r].cells[2].getElementsByTagName('input')[0].value=0.00;
					}
				}
			});
			$(".openAmountMessages").hide();
			$(".openAmountMessages").show().delay(3000).fadeOut();
                break; 
			}	
		}
		if (tableRows == rr){
			$(".AmountMessages").hide();
			$(".AmountMessages").show().delay(3000).fadeOut();
		}
	}
	// **************************************************************
	// *                       saveCountCash                        *
	// **************************************************************
	function saveCountCash(){
		var Currency = [];
		var table = document.getElementById("currencyListPaddycash");
		var tableRows = table.rows.length;
	    var rr =0;
		//Loop through eaech row and get  the Input value
		for (var r=0; r<table.rows.length; r++)
		{
			rr++; 
			var currencyVal = table.rows[r].cells[1].getElementsByTagName('input')[0].value;
			if (currencyVal>0){
            // submit  the table 
            // get terminal id 

			var e = document.getElementById("terminalid");
			var terminalid = e.options[e.selectedIndex].value;
			//get clark id 
			var e = document.getElementById("clarkid");
			var clarkid= e.options[e.selectedIndex].value;
			//get total count
			var countTotalValue = $('#countTotal').val();
			var openingAmount = $('#openingAmount').val();
			var dataString = '&terminalid=' + terminalid + '&clarkid=' + clarkid + '&countTotalValue=' + countTotalValue + '&openingAmount'+ openingAmount ;

			var Currency = [];
			var table = document.getElementById("currencyListPaddycash");
			//Loop through eaech row and get  the Input value
			for (var r=0; r<table.rows.length; r++)
			{
				var currencyVal = table.rows[r].cells[1].getElementsByTagName('input')[0].value;
				var CurrencyName = table.rows[r].cells[0].getElementsByTagName('input')[0].value;
				Currency.push({currencyVal: currencyVal, CurrencyName: CurrencyName});
			}
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('Sell/saveCountCash');?>", 
				data : {terminalid:terminalid, clarkid:clarkid, countTotalValue:countTotalValue , Currency},
				cache: false,
				success: function (html) {
					var Currency = [];
					var table = document.getElementById("currencyListPaddycash");
					//Loop through eaech row and get  the Input value
					for (var r=0; r<table.rows.length; r++)
					{
						table.rows[r].cells[1].getElementsByTagName('input')[0].value=0;
						table.rows[r].cells[2].getElementsByTagName('input')[0].value=0.00;
					}
				}
			});
			$(".openAmountMessages").hide();
			$(".openAmountMessages").show().delay(3000).fadeOut();
                break; 
			}	
		}
		if (tableRows == rr){
			$(".AmountMessages").hide();
			$(".AmountMessages").show().delay(3000).fadeOut();
		}
	}



</script>
