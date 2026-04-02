
             JSPM.JSPrintManager.auto_reconnect = true;
             JSPM.JSPrintManager.start();
             JSPM.JSPrintManager.WS.onStatusChanged = function () {
             	if (jspmWSStatus()) {
             		//get client installed printers
             		JSPM.JSPrintManager.getPrinters().then(function (myPrinters) {
             			var options = '';
             			for (var i = 0; i < myPrinters.length; i++) {
             				options += '<option>' + myPrinters[i] + '</option>';
             			}
             			$('#installedPrinterName').html(options);
             		});
             	}
             };


             //Check JSPM WebSocket status
             function jspmWSStatus() {
             	if (JSPM.JSPrintManager.websocket_status == JSPM.WSStatus.Open)
             		return true;
             	else if (JSPM.JSPrintManager.websocket_status == JSPM.WSStatus.Closed) {
             		alert('JSPrintManager (JSPM) is not installed or not running! Download JSPM Client App from ');
             		return false;
             	} else if (JSPM.JSPrintManager.websocket_status == JSPM.WSStatus.BlackListed) {
             		alert('JSPM has blacklisted this website!');
             		return false;
             	}
             }

             //Do printing...
             function print(id) {
             	if (jspmWSStatus()) {
                     $.post("./printreceipt/" + id,
                     	function (res) {
                               /* Start For Date */
                               
                               var d = new Date();
                               var curr_day = d.getDate();
                               var curr_month = d.getMonth() + 1;
                               var curr_year = d.getFullYear();
                               var datee = curr_day + '-' + curr_month + '-' + curr_year;

                               var getHours = d.getHours();
                               var getMinutes = d.getMinutes();
                               var getSeconds = d.getSeconds();
                               var timee = getHours + 'h:' + getMinutes + 'm:' + getSeconds + 's';
                               /* End  Date */
                             //console.log(res);
                             var GS = String.fromCharCode("29");
                             //Create a ClientPrintJob
                             var cpj = new JSPM.ClientPrintJob();
                             //Set Printer type (Refer to the help, there many of them!)
                             if ($('#useDefaultPrinter').prop('checked')) {
                             	cpj.clientPrinter = new JSPM.DefaultPrinter();
                             } else {
                             	cpj.clientPrinter = new JSPM.InstalledPrinter($('#installedPrinterName').val());
                             }
                             //Set content to print...
                             //Create ESP/POS commands for sample label
                             var esc = '\x1B'; //ESC byte in hex notation
                             var newLine = '\x0A'; //LF byte in hex notation

                             var cmds = esc + "@"; //Initializes the printer (ESC @)
                             cmds += esc + '!' + '\x28'; //Emphasized + Double-height + Double-width mode selected (ESC ! (8 + 16 + 32)) 56 dec => 38 hex
                            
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
                             
                              cmds += esc + "!" + "\x00"; //Character font A selected (ESC ! 0)                             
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
                                    productdetails.forEach(function(value,ind){
                                        cmds += ind+1 +') ' + value.productname + '    (' + value.qty + 'X' + value.price + ') = ' + Number((value.qty * value.price)).toFixed(2);
                                   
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
                                     cmds += 'GRAND TOTAL                  ' + val.paytotal;
                                     cmds += newLine;
                                     cmds += 'CASH                         ' + val.paytotal;
                                    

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
                         });
             		//var GS = "29";
             		
             	}
             }
          //console.log(res); 
    // function printreceipt(id) {
    //     $.post("printreceipt/" + id,
    //             function (res) {
    //     });
    // }

    /* 
    //********** Header ****************
    //cmds += companyInfo.Logo;
    cmds += ESC + "!" + "0x38"; //Emphasized + Double-height + Double-width mode selected (ESC ! (8 + 16 + 32)) 56 dec => 38 hex
    cmds += "  " + companyInfo.CompanyName; //text to print
    cmds += ESC + "!" + "0x00"; //Character font A selected (ESC ! 0)
    cmds += NewLine;
    cmds += "       " + companyInfo.Address;
    cmds += NewLine;
    cmds += "        Phone No:  " + companyInfo.PhoneNumber;
    cmds += NewLine;
    cmds += "        VAT Reg No:   " + companyInfo.VATRegistration;
    cmds += NewLine;
    cmds += "        Invoice No: " + Sales_Invoice_Id;
    cmds += NewLine;
    cmds += "Date:" + DateTime.Today.ToString("dd-MMM-yyyy") + "               Time:" + DateTime.Now.ToString("HH:mm:ss");
    cmds += NewLine + NewLine;

    cmds += ESC + "!" + "0x00"; //Character font A selected (ESC ! 0)
    cmds += "Description        Quantity   Price  Total";
    cmds += NewLine;

    cmds += "---------------------------------------------";

    cmds += NewLine;
    // ********** Body Items **************
    //  the page  contains 47 lines
    //  Description (20) + Qty (5) + Price(5) + *(5) + tk(3) Total(9)



    for (int i = 0; i < Items.Count; i++) {
    	string qty = Items[i].Qty.ToString();
    	string price = Items[i].Price.ToString();
    	double ItemTotal = Items[i].Price * Items[i].Qty;
    	string Total_in_String = ItemTotal.ToString();

    	StrLenghtItemName = Items[i].ItemName.Length;
    	StrLengthQty = qty.Length;
    	StrLength_Price = price.Length;
    	StrLength_x = "X".Length;
    	StrLength_Currency = companyInfo.Currency.Length;
    	StrLength_Total = Total_in_String.Length;

    	cmds += Items[i].ItemName + generate_space(20 - StrLenghtItemName) + Items[i].Qty + generate_space(5 - StrLengthQty) + "x" + generate_space(5 - StrLength_x) + Items[i].Price + generate_space(5 - StrLength_Price) + "=" + generate_space(0) + companyInfo.Currency + generate_space(3 - StrLength_Currency) + Items[i].Qty * Items[i].Price + generate_space(9 - StrLength_Total);
    	//cmds += NewLine;
    }
    cmds += "---------------------------------------------";
    cmds += NewLine;
    cmds += "Total Item Count: " + Items.Count;

    //************ Item Summary *************
    cmds += NewLine;
    cmds += "----------------------------------------------";
    cmds += NewLine;
    cmds += "   SUB TOTAL                    : " + companyInfo.Currency + " " + GST_TAX_AMT;
    cmds += NewLine;
    cmds += "   GST (" + companyInfo.VAT + "%)                    : " + companyInfo.Currency + " " + GST;
    cmds += NewLine;
    cmds += "   GRAND TOTAL                  : " + companyInfo.Currency + " " + Total;
    cmds += NewLine;
    cmds += "   DISCOUNT (" + Items[1].discount + "%)                : " + companyInfo.Currency + " " + Discount;
    cmds += NewLine;
    cmds += "-----------------------------------------------";
    cmds += NewLine;
    cmds += ESC + "!" + "0x18"; //Emphasized + Double-height mode selected (ESC ! (16 + 8)) 24 dec => 18 hex
    cmds += "   TOTAL                        : " + companyInfo.Currency + " " + Total_Payable;
    cmds += NewLine;
    cmds += ESC + "!" + "0x00"; //Character font A selected (ESC ! 0)
    cmds += "   PAID                         : ";
    cmds += NewLine;
    cmds += "   CHANGE GIVEN                 : ";
    cmds += NewLine;

    //************ Footer *************

    cmds += NewLine;
    cmds += "                  Thank You! ";
    cmds += NewLine;
    cmds += "            ** CUSTOMER COPY ** ";
    cmds += NewLine + NewLine;
    cmds += "            @Powered By CMSNBD.COM";
    cmds += NewLine + NewLine + NewLine + NewLine + NewLine;
    cmds += GS + "V" + (char) 1;
    */