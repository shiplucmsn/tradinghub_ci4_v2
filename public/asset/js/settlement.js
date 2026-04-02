function settlement() {
	// alert(12);
	var terminalid = $("#terminalidsession").text();
	var clarkid = $("#clarkidsession").text();
	$.ajax({
		type: "post",
		url: urllink + "sell/getDataSattlement",
		data: {
			'terminalid': terminalid,
			'clarkid': clarkid
		},
		dataType: "JSON",
		success: function (res) {

			//var obj = JSON.parse(res);
			let html = '';
			Object.values(res).forEach(function (val, index) {
				// var obj = JSON.parse(val);
				// console.log(val);
				// console.log(val[4]);
				// console.log(val[5]);

				html += `
        <div class="col-md-12">
    
        <div style="padding:0px">
            <p class="sattlement-header">Sales And Taxes Summery</p>
            <table style="width:100%;">
            <tbody>
            <tr>
            <td style="width:60%;">Total Net Sales </td>
            <td style="width:20%;text-align: center;"></td>
            <td style="width:20%;text-align: center;">${currency} <span id="totalvalue">${Number(val[0].totalsobtotal).toFixed(2)}</span></td>
            </tr>
            <tr>
            <td style="width:60%;">Tax</td>
            <td style="width:20%;text-align: center;"></td>
            <td style="width:20%;text-align: center;">${currency} <span id="totaltax">${Number(val[0].totalgst).toFixed(2)}</span></td>
            </tr>
            <tr>
            <td style="width:60%;">Discount</td>
            <td style="width:20%;text-align: center;"></td>
            <td style="width:20%;text-align: center;">${currency} <span id="discountval">${Number(val[0].discountamount).toFixed(2)}</span></td>
            </tr>
            </tbody>
            <tfoot style="width:100%;border-top: 1px solid #065d0ca1;">
            <tr>
            <td style="width:60%;font-weight: 600;">Total  Sales</td>
            <td style="width:20%;"></td>
            <td style="width:20%;text-align: center;font-weight: 600;">${currency} <span id="totalSales">${Number(val[0].totalamount).toFixed(2)}</span></td>
            </tr>
            </tfoot>
            </table>
            </div>
        <div class="col-md-12" style="padding:0px">
            <p class="sattlement-header"> Credit Card Breakdown</p>
            <table style="width:100%;">
                <tbody>
                
                    <tr >
                        <td style="width:60%;">Paypal</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${currency} 0.00</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">Master</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${currency} 0.00</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">Visa</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${currency} 0.00</td>
                    </tr>
                </tbody>
                <tfoot style="width:100%;border-top: 1px solid #065d0ca1;" >
                    <tr>
                        <td style="width:60%;font-weight: 600;">Total  Payments</td>
                        <td style="width:20%;"></td>
                        <td style="width:20%;text-align: center;font-weight: 600;">${currency} 0.00</td>
                    </tr>
                
                </tfoot>
            </table>
        </div>
        <div class="col-md-12" style="padding:0px">
            <p class="sattlement-header"> Others</p>
            <table style="width:100%;">
                <tbody>
                    <tr >
                        <td style="width:60%;">No. of Paying Customer's:</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${Number(val[1].totalcustomer).toFixed(2)}</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">No. of Transactions</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${Number(val[2].totaltrans).toFixed(2)}</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">Items Sold</td>
                        <td style="width:20%;text-align: center;">${val[3].totalqty}</td>
                        <td style="width:20%;text-align: center;">${currency} ${Number(val[3].totalprice).toFixed(2)}</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">No. of Refunds</td>
                        <td style="width:20%;text-align: center;">${val[4].totalreturn}</td>
                        <td style="width:20%;text-align: center;">${currency} ${Number(val[4].totalreturnamount).toFixed(2)}</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">No. of Suspended</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">0.00</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">No. of Voided</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">0.00</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">No. of Open Drower</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${Number(val[5].totalnosales).toFixed(2)}</td>
                    </tr>
                    <tr >
                        <td style="width:60%;">No. of Login</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">0.00</td>
                    </tr>
                </tbody>                
            </table>
        </div>
    
    
        <div class="col-md-12" style="padding:0px">
            <p class="sattlement-header">Total Discount</p>
            <table style="width:100%;">
                <thead style="border-bottom: 1px solid #065d0c9c">
                    <tr>
                        <th style="width:60%;">Discount Name </th>
                        <th style="width:20%;text-align: center;">Count</th>
                        <th style="width:20%;text-align: center;">Amount</th>
                    </tr>
                    </thead>
                <tbody>
                    <tr >
                        <td style="width:60%;">Rewards Card</td>
                        <td style="width:20%;text-align: center;">0</td>
                        <td style="width:20%;text-align: center;">${currency} 0</td>

                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-12" style="padding:0px">
            <p class="sattlement-header">Sales Categories</p>
            <table style="width:100%;">
                <thead style="border-bottom: 1px solid #065d0c9c">
                    <tr>
                        <th style="width:60%;">Category </th>
                        <th style="width:20%;text-align: center;">Quantity</th>
                        <th style="width:20%;text-align: center;">Net Sales</th>
                    </tr>
                    </thead>
                <tbody>`;
				let sumvalue = 0;
				Object.values(val[6]).forEach(function (value, ind) {
					var tqty = Number(value.quanitytotal);
					if (tqty > 0) {
						sumvalue += Number(value.pricetotal);
						//console.log(value);
						html += `
                  <tr >
                        <td style="width:60%;">${value.cat_id}</td>
                        <td style="width:20%;text-align: center;">(${value.quanitytotal})</td>
                        <td style="width:20%;text-align: center;">${currency} ${Number(value.pricetotal).toFixed(2)}</td>

                    </tr>`;
					}
				});


				html += `</tbody>
                <tfoot style="width:100%;border-top: 1px solid #065d0ca1;" >
                    <tr>
                        <td style="width:60%;font-weight: 600;">Total Net Sales</td>
                        <td style="width:20%;"></td>
                        <td style="width:20%;text-align: center;font-weight: 600;">${currency} ${Number(sumvalue).toFixed(2)}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        
        <div class="col-md-12" style="padding:0px">
            <p class="sattlement-header">Payment Details</p>
            <table style="width:100%;">
                <tbody>
                    <tr >
                        <td style="width:60%;">Cash </td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${currency}<span id="cashpayment">${Number(val[0].totalamount).toFixed(2)}</span></td>
                    </tr>
                    <tr >
                        <td style="width:60%;">Credit</td>
                        <td style="width:20%;text-align: center;"></td>
                        <td style="width:20%;text-align: center;">${currency} 0</td>
                    </tr>
                
                </tbody>
                <tfoot style="width:100%;border-top: 1px solid #065d0ca1;" >
                    <tr>
                        <td style="width:60%;font-weight: 600;">Total  Payments</td>
                        <td style="width:20%;"></td>
                        <td style="width:20%;text-align: center;font-weight: 600;">${currency} <span id="totalpayment">${Number(val[0].totalamount).toFixed(2)}</span></td>
                    </tr>
                    
                </tfoot>
            </table>
        </div>
        
    </div>
        `;

			});
			$("#settlementreportshow").html(html);


		}
	});

}
