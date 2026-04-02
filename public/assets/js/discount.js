function calculator(id) {
	var oldVal = document.getElementById('result').value;
	// alert(id);
	var newVal = oldVal + id;
	document.getElementById('result').value = newVal;
}


function calculatorsecond() {
	var getoldVal = document.getElementById('result').value;
	// alert(getoldVal);
	var setnewVal = getoldVal;
	var rvalue = Number(setnewVal); // making number result value

	// document.getElementById('paidvalue').value = newVal; 
	var getValval = $('#PayableTotal').text();
	var remspaceval = $.trim(getValval);
	var pvlauee = remspaceval.replace("$", "");
	var pvlaue = Number(pvlauee);

	var givene = (rvalue - pvlaue); //  result value insert in paids 
	var given = givene.toFixed(2);
	$("#paidvalue").text(rvalue);
	$("#hiddenpaidvalue").val(rvalue);
	$("#changevalue").text(given);
	$("#hiddenchangevalue").val(given);
	if (given != '') {
		$("#changevalue").text(given);
		$("#hiddenchangevalue").val(given);
	}

	//alert(pvlaue);
	// if (pvlaue > rvalue) {
	// 	//alert(123);
	// 	var givene = (rvalue - pvlaue);
	// 	var given = givene.toFixed(2);
	// 	$("#paidvalue").text(rvalue);
	// 	$("#hiddenpaidvalue").val(rvalue);
	// 	$("#changevalue").text(given);
	// 	$("#hiddenchangevalue").val(given);
	// } else {
	// 	var givene = (rvalue - pvlaue);
	// 	var given = givene.toFixed(2);
	// 	$("#paidvalue").text(pvlaue);
	// 	$("#hiddenpaidvalue").val(pvlaue);
	// 	if (given != '') {
	// 		$("#changevalue").text(given);
	// 		$("#hiddenchangevalue").val(given);
	// 	}
	// }
}

function calculatorsum(id) {
	var oldVal = document.getElementById('result').value;
	var newVal = Number(oldVal) + Number(id);
	document.getElementById('result').value = newVal;
}

function calculatoraction(id) {
	var oldVal = document.getElementById('result').value;
	if (id == 'C') {
		document.getElementById('result').value = '';

		// document.getElementById('paidvalue').value = ' ';
		// document.getElementById('changevalue').value = ' ';
		$("#paidvalue").text("0.00");
		$("#changevalue").text("0.00");
	}
	if (id == 'X') {
		var oldVal = document.getElementById('result').value;
		var sillyString = oldVal.slice(0, -1);
		document.getElementById('result').value = sillyString;
	}
	if (id == 'ExactCash') {
		var resultVal1 = $('#result').val();
		// alert(resultVal1);
		var getValval = $('#PayableTotal').text();
		var remspaceval = $.trim(getValval);
		var rvalue = remspaceval.replace("$", "");
		document.getElementById('result').value = rvalue;
	}
	// if (id =='Sale') {
	// 	var getresultVal = $('#result').val(); // get
	// 	// alert(getresultVal1);
	// 	var getPayableTotal = $('#PayableTotal').text();
	// 	var remspaceval = $.trim(getPayableTotal);
	// 	var paidvalue = remspaceval.replace("$", "");
	// 	$("#paidvalue").text(paidvalue); 


	// }
}

function keypadfunction(typevalue) {
	var getoldVal = typevalue;
	// alert(getoldVal);
	var setnewVal = getoldVal;
	var rvalue = Number(setnewVal); // making number result value
	// document.getElementById('paidvalue').value = newVal; 
	var getValval = $('#PayableTotal').text();
	var remspaceval = $.trim(getValval);
	var pvlauee = remspaceval.replace("$", "");
	var pvlaue = Number(pvlauee);
	var givenecheck = (rvalue - pvlaue); //  result value insert in paids 

	if(pvlaue>rvalue){
		//alert(rvalue);
		var duevale = (pvlaue - rvalue); //  result value insert in paids 
	}else{
		var duevale = 0;
	}

	if(rvalue>pvlaue){
		//alert(rvalue);
		var givene = givenecheck; //  result value insert in paids 
	}else{
		var givene = 0;
	}
	
	var given = givene.toFixed(2);
	$("#paidvalue").text(rvalue);
	$("#hiddenpaidvalue").val(rvalue);
	$("#changevalue").text(given);
	$("#duevalue").text(duevale);
	$("#hiddenchangevalue").val(given);
	if (given != '') {
		$("#changevalue").text(given);
		$("#hiddenchangevalue").val(given);
	}

}

// discount 

function discount(id = null) {
	//alert(id)
	var discounttype = $("#discounttype").val();
	var paidVal = $("#hiddenpaidvalue").val(); 
	if(discounttype == "TK"){
	var gval = document.getElementById('grandtotalvalue').innerHTML;
	// console.log(gval);
	var gTotal = gval.replace("$", "");
	var removeComma = gTotal.replace(",", "");
	const count2 = parseFloat(removeComma, 2) //1234
	var percentage_of_gTotal = (count2 + id);
	const persent = parseFloat(id, 2) //1234
	var count3 = persent.toFixed(2);
	var TotalPayable = count2 - count3;
	var count4 = TotalPayable.toFixed(2);
	
	document.getElementById('discountpercent').innerHTML = id + "TK";
	document.getElementById('hidden_discount_percentage').value = id + "TK";
	document.getElementById('discount').innerHTML = count3;
	document.getElementById('hidden_discount').value = count3;
	document.getElementById('PayableTotal').innerHTML = count4;
	document.getElementById('duevalue').innerHTML = parseFloat((count4-paidVal), 2);
	}else{
	var gval = document.getElementById('grandtotalvalue').innerHTML;
	var gTotal = gval.replace("$", "");
	var removeComma = gTotal.replace(",", "");
	const count2 = parseFloat(removeComma, 2) //1234
	var percentage_of_gTotal = (count2 * id / 100);
	const persent = parseFloat(percentage_of_gTotal, 2) //1234
	var count3 = persent.toFixed(2);
	var TotalPayable = count2 - count3;
	var count4 = TotalPayable.toFixed(2);
	document.getElementById('discountpercent').innerHTML = id + "%";
	document.getElementById('hidden_discount_percentage').value = id + "%";
	document.getElementById('discount').innerHTML = count3;
	document.getElementById('hidden_discount').value = count3;
	document.getElementById('PayableTotal').innerHTML = count4;
	document.getElementById('duevalue').innerHTML = parseFloat((count4-paidVal), 2);
	}
	

}
