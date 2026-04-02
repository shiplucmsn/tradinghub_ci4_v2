<!--*********************************************************
	*                           header                      *
	********************************************************* -->
<?php include "header.php"; ?>
<style>
	.btn-primary{
		background-color: #000 !important;
		border-color: #000 !important;
	}
</style>
<!--*********************************************************
	*             shopping cart and calculator part         *
	********************************************************* -->
<div class="col-lg-12 col-md-12 col-sm-12" style="padding:0px">
	<!-- --------------------loading Image start ---------------- -->
	<div style="position:absolute; z-index: 19999; margin-top:20%; margin-left:50%; display:none;" id="loadingimage">
		<img width="100%" src="<?php echo base_url('uploads/loading.gif'); ?>" />
	</div>
	<div class="salesmessagesreturn">
		<p> Sales Return Succesfully!!</p>
	</div>

	<div class="salesmessages">
		<p> Sales Succesfully!!</p>
	</div>
	<div class="productaddmessages">
		<p>Please Add Product !! </p>
	</div>
	<div class="discountprodutselect">
		<p>There is no product on cart screen !! </p>
	</div>
	<div class="exactcashsmessages">
		<p>Please Give Exact Amount !! </p>
	</div>
	 
	<div class=" col-lg-12 col-md-12 col-sm-12" style="padding:0px">
		<!-- <form action="<?php //	echo base_url('sell/sellproducts'); ?>" method="post"> -->
		<div class="col-lg-6 col-md-6 col-sm-12 " style="padding:0px 4px 0px 0px">
			<!-- <form class="" role="search"> -->
				<div class="input-group add-on">
					<input class="form-control" onfocus="this.value=''" placeholder="Search Barcode" name="input_resultado" id="input_resultado" type="text">
					<div class="input-group-btn">
						<button class="btn btn-primary" type="button"><i
								class="glyphicon glyphicon-search"></i></button>
					</div>
				</div>
			<!-- </form> -->

			<!-- <input id="input_resultado" class="form-control" type="text" /> -->
			<script>
			$("#input_resultado").keypress(function(event){
				if (event.which == '10' || event.which == '13') {
					event.preventDefault();
					var inputs = $('#input_resultado');
					var index = inputs.index(this);
					var getvalue = $(this).val();
					//console.log(getvalue);
					if(getvalue){
						inputs.eq(inputs.index(this) - 1).val('').focus();
						barcodeAdd(getvalue);
					}
				}
			});
			</script>
		
			<!--*********************************************************
				*                       cart                            *
				********************************************************* -->
			<input type="hidden" name="customeridhidden" id="customerid" value="">
			<table class="table table-bordered table-responsive">
				<tbody>
					<thead>
						<tr id="optoin_bar">
							<td style="width:16%;">Product Code</td>
							<td class="text-center" style="width:30%;">Name</td>
							<td class="text-center" style="width:20%;">Quantity</td>
							<td class="text-center" style="width:14.5%;">Unit Price</td>
							<td class="text-center" style="width:9.5%;">Total</td>
							<td class="text-center" style="width:10%;">Remove</td>
						</tr>
					</thead>
				</tbody>
			</table>
			<div class="shoppingcartscroll">
				<table class="table table-bordered table-responsive recorddata" id="carttable">
					<tbody>
					</tbody>
				</table>
			</div>
			<!--*********************************************************
				*                    make paymanet                      *
				********************************************************* -->
			<div class="col-lg-6 col-md-6 col-sm-6" style="padding:12px;border-right: 1px solid #332e2e4f;">
				
				<div class="col-md-12" style="padding-bottom: 5px;">
				<div class="row">
				 	<button onclick="restoreproduct()" class="returnconfirm"> Confirm Return</button>
				 </div> 
				<div class="row">
						
						<input type="button" class="manager" data-toggle="modal" data-target="#posmanager" value="Manager">	
						<input type="button" class="clerk" onclick='nosalecount()' data-toggle="modal" data-target="#clark" value="Clark">
						
				 </div>				
				 <div class="row">
				 <input type="button" class="customer" data-toggle="modal" data-target="#customermodal" onclick="customerlist();" value="Customer">
					   <input type="button" class="refresh" onclick="settlement();" data-toggle="modal" data-target="#sattlementModal" value="Settlement">
				 </div>
				</div>
				<div style="clear:both"></div>
				<div class="col-lg-12 col-md-12 col-sm-12">
						<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">
							Make Payment</p>
				</div>
				<div class="col-md-4">
					<div class="payment">
						<img src="<?php echo base_url('/assets/images/pay/paypal.png'); ?>" alt="paypal" class="paypal">
					</div>
				</div>
				<div class="col-md-4">
					<div class="payment">
						<img src="<?php echo base_url('/assets/images/pay/master.png'); ?>" alt="mastercard"
							class="mastercard">
					</div>
				</div>
				<div class="col-md-4">
					<div class="payment">
						<img src="<?php echo base_url('/assets/images/pay/visa.png'); ?>" alt="visa" class="visa">
					</div>
				</div>
			</div>

			<!--*********************************************************
				*                       summary                         *
				********************************************************* -->
			<div class="col-lg-6 col-md-6 col-sm-6" style="padding:12px;background: #dbe4ecc2;">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">Summary</p>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext">Sub total</p>
					</div>
					<div class="col-lg-6 col-md-6 col-xs-6 cartvalue"> <span><?php echo $currency;?> </span><span class="subTotalVal">0.00</span>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext"><?php echo $gstorvatname;?> (<span id="gstorvatvalue"><?php echo $gstorvatvalue;?></span>%)  </p>
					</div>
					<div class="col-lg-6 col-md-6 col-xs-6 cartvalue "><span><?php echo $currency;?> </span>   <span class="gstvalues" id="gstvalue">0.00</span>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext">Grand Total</p>
					</div>
					<div class="col-lg-6 col-md-6 col-xs-6 cartvalue"><span><?php echo $currency;?> </span>   <span id="grandtotalvalue">0.00</span>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext">Discount (<span id="discountpercent">0%</span>)
						</p>
						<input type="hidden" id="hidden_discount_percentage" value="" name="discount_percentage" />
					</div>
					<div class="col-lg-6 col-md-6 col-xs-6 cartvalue" >
					<span><?php echo $currency;?> </span>  <span id="discount">0.00</span>
					</div>
					<input type="hidden" id="hidden_discount" value="" name="discount_amount" />
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext">Payable Total</p>
					</div>
					<div class="col-md-6 cartvalue">
						<span><?php echo $currency; ?> </span>  	<span id="PayableTotal" class="paytotal"> 0.00</span>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext">Paid</p>
					</div>
					<div class="col-lg- col-md-6 col-xs-6 cartvalue" > <span><?php echo $currency;?> </span>  <span id="paidvalue"> 0.00</span>
					</div>
					<input type="hidden" name="paidvalue" id="hiddenpaidvalue" value="">
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext">Change Given</p>
					</div>
					<div class="col-lg-6  col-md-6 col-xs-6 cartvalue"><span><?php echo $currency;?> </span>   <span id="changevalue">0.00</span>
					
					</div>
					<input type="hidden" name="hiddenchangevalue" value="" id="hiddenchangevalue">
				</div>
				<div class="col-lg-12 col-md-12 col-xs-12" style="padding:0px">
					<input type="submit" class="sale" value="Sale" id="salebutton" onclick="saleproductajax();">
					<input type="submit" class="incompletesales" value="Incomplete Sales" data-toggle="modal" data-target="#IncompleteSaleModal"
						onclick="MakeIncompleteSale(); IncompleteSaleLists()">
				</div>
			</div>
		</div>
		<!--*********************************************************
			*                       calculator                      *
			********************************************************* -->
		<div class="col-lg-6  col-md-6 col-sm-12" style="padding:0;">
			<div class="col-lg-12 col-md-12 col-sm-12" style="padding:0;">
				<input type="text" name="answer" value=" " onkeyup="keypadfunction(this.value)" id="result" class="calculatortext answer" />
				<div class="col-lg-4 col-md-4 col-sm-4" style="padding:0px;height: 296px;">
					<input type="button" class="calculatordigit" value="7" onclick="calculator(7); calculatorsecond();">
					<input type="button" class="calculatordigit" value="8" onclick="calculator(8); calculatorsecond();">
					<input type="button" class="calculatordigit" value="9" onclick="calculator(9); calculatorsecond();">
					<br />
					<input type="button" class="calculatordigit" value="4" onclick="calculator(4); calculatorsecond();">
					<input type="button" class="calculatordigit" value="5" onclick="calculator(5); calculatorsecond();">
					<input type="button" class="calculatordigit" value="6" onclick="calculator(6); calculatorsecond();">
					<br />
					<input type="button" class="calculatordigit" value="1" onclick="calculator(1); calculatorsecond();">
					<input type="button" class="calculatordigit" value="2" onclick="calculator(2); calculatorsecond();">
					<input type="button" class="calculatordigit" value="3" onclick="calculator(3); calculatorsecond();">
					<br />
					<input type="button" class="calculatordigit" value="C" onclick="calculatoraction('C')">
					<input type="button" class="calculatordigit" value="0" onclick="calculator(0); calculatorsecond();">
					<input type="button" class="calculatordigit" value="."
						onclick="calculator('.'); calculatorsecond();">
					<br />
				</div>
				<div class="col-lg-3 col-md-3 col-sm-3" style="padding:0px;">
					<input type="button" class="calculatordoller" id="hundred" value="<?php echo $currency;?>100"
						onclick="calculatorsum(100); calculatorsecond()">
					<input type="button" class="calculatordoller" value="<?php echo $currency;?>50"
						onclick="calculatorsum(50);calculatorsecond();">
					<br />
					<input type="button" class="calculatordoller" value="<?php echo $currency;?>20"
						onclick="calculatorsum(20); calculatorsecond();">
					<input type="button" class="calculatordoller" value="<?php echo $currency;?>10"
						onclick="calculatorsum(10); calculatorsecond();">
					<br />
					<input type="button" class="calculatordoller" value="X"
						onclick="calculatoraction('X'); calculatorsecond();">
					<input type="button" class="calculatordoller" value="<?php echo $currency;?>5"
						onclick="calculatorsum(5); calculatorsecond();">
				</div>
				<div class="col-md-5" style="padding:0px;">
					<input type="button" class="printrecipt" value="Print Receipt" onclick="print(<?php echo session()->get('ClarkAccessId'); ?>);">				
					<label class="checkbox" style="display:none;">
							<input type="checkbox" checked   id="useDefaultPrinter" /> 
					</label>					
					<input type="button" class="nosale" onclick="noSale();" value="No Sale">
					<br/>					
					<input type="button" class="void" onclick="voids();" value="Void">
					<input type="button" class="discount" onclick="discountmodal();" value="Discount">
					<br/>					
					<input type="button" class="return" value="Return Product" data-toggle="modal" data-target="#returnproductmodal">
					<br/>
					<input type="button" class="extactcash" value="Exact Cash"
						onclick="calculatoraction('ExactCash'); calculatorsecond();">					
					<br/>
				</div>
			</div>

			<!--*********************************************************
				*                        category part                  *
				********************************************************* -->
			<div class="col-md-12 catoverflow" style="padding:0px;">
					<script>
						$(document).on("click", ".categorypagination li a", function(event){
						event.preventDefault();
						var url = $(this).attr("href");
					//	console.log(123);
						var res = url.split("/");
						var page = $(this).data("ci-pagination-page");
						if(page == null || page== undefined){
							page = 0;
						}
					
					categoryshow(page);
					});

					function categoryshow(page){
						var html = '';
							//var params = '{SubCategoryId:' + subCatId + '}';
							$.ajax({
								type: "POST",
								url: "<?php echo base_url('poslogin/clarkLoginpagination'); ?>/"+page,
								contentType: "application/json; charset=utf-8",
								dataType: "json",
								success: function (data) {
									//console.log(data);
								$('#country_tablee').html(data.country_table);
								$('#pagination_linkk').html(data.pagination_link);
								data =data.country_table;
							
								if (data.length == 0) { 
									html = '<p style="text-algin:center; color: red"> Product has no found.</p>';
									$("#categoryimg_text").html(html);
								} else {
									for (var i = 0; i < data.length; i++) {
										let productsRepStr = data[i].cat_name;
										let categoryname = data[i].caegory_title;
										let imagevar = data[i].image;
										// var  productsRepStr = data[i].product_name;
										// var productname = productsRepStr.replace(/['"]/g,'');
										html += `<div class="categoryimg_text">
											<div style="padding:0;" data-toggle="modal" data-target="#catproduct"
												onclick="GetSubCat('${categoryname}'); GetProduct('','${categoryname}')">
												<p class="btncustom category_name_size">`;
												if(imagevar){
											html +=`<img src="<?php echo base_url('uploads/images/product_category/category/'); ?>${imagevar}" class="img-thumbnail"  height=""/><br/><br/>`;
													}else{ 
											html +=`<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg'); ?>" class="img-thumbnail" height=""/><br/><br/>`;
													}
											html +=`${productsRepStr}
												</p>
											</div>
										</div>`;
									}
									$("#categoryimg_text").html(html);
									html = '';
								}
							},
							failure: function (data) {
								alert(data.d);
							}

						});
					}

					$(function(){
						var html = '';
							//var params = '{SubCategoryId:' + subCatId + '}';
							$.ajax({
								type: "POST",
								url: "<?php echo base_url('poslogin/clarkLoginpagination'); ?>",
								contentType: "application/json; charset=utf-8",
								dataType: "json",
								success: function (data) {
									//console.log(data);
								$('#country_tablee').html(data.country_table);
								$('#pagination_linkk').html(data.pagination_link);
								data =data.country_table;
								if (data.length == 0) { 
									html = '<p style="text-algin:center; color: red"> Product has no found.</p>';
									$("#categoryimg_text").html(html);
								} else {
									for (var i = 0; i < data.length; i++) {
										let productsRepStr = data[i].cat_name;
										let categoryname = data[i].caegory_title;
										let imagevar = data[i].image;
										// var  productsRepStr = data[i].product_name;
										// var productname = productsRepStr.replace(/['"]/g,'');
										html += `<div class="categoryimg_text">
											<div style="padding:0;" data-toggle="modal" data-target="#catproduct"
												onclick="GetSubCat('${categoryname}'); GetProduct('','${categoryname}')">
												<p class="btncustom category_name_size">`;
												if(imagevar){
											html +=`<img src="<?php echo base_url('uploads/images/product_category/category/'); ?>${imagevar}" class="img-thumbnail"  height=""/><br/><br/>`;
													}else{ 
											html +=`<img src="<?php echo base_url('uploads/images/product_category/no-image.jpg'); ?>" class="img-thumbnail" height=""/><br/><br/>`;
													}
											html +=`${productsRepStr}
												</p>
											</div>
										</div>`;
									}
									$("#categoryimg_text").html(html);
									html = '';
								}
							},
							failure: function (data) {
								alert(data.d);
							}

						});
					});
					</script>
					
					<div id="categoryimg_text"></div>
					<div style="clear:both"></div>
					<div align="left" id="pagination_linkk"></div>					
				   <div class="table-responsive" id="country_tablee"></div>
				<style>
				.pagination>li>a, .pagination>li>span {
					position: relative;
					float: left;
					padding: 9px 15px;
					margin-left: -1px;
					line-height: 1.728571;
					color: #337ab7;
					text-decoration: none;
					background-color: #fff;
					border: 1px solid #ddd;
					font-size: 17px;
				}
				/* .pagination a{display:none} */
				</style>
			</div>			
		</div>
	</div>
</div>


<!--*********************************************************
	*              Modal category and sub category          *
	********************************************************* -->
<div class="modal fade" id="catproduct" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content category_modals">
			<div class="modal-header" style="background-color:#53b700">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title" id="catName" style="text-align:center; font-weight:bold"></h4>
			</div>
			<div class="modal-body" id="getCode">

				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="col-lg-3 col-md-3 col-sm-3" style="border: 1px solid #53b700;border-radius: 8px;">
						<div>
							<h4 style="text-align:center">Sub Category</h4>

							<h4 style="border-bottom: 1px solid #53b700;"></h4>
						</div>
						
						<div class="vertical-menu catname" id="subcatlist">
						</div>
					</div>
				
					<script>
						$(document).on("click", ".paginatesearchwisepagi li a", function(event){
						event.preventDefault();
						var url = $(this).attr("href");
						var res = url.split("/");
						var page = $(this).data("ci-pagination-page");
						if(page == null || page== undefined){
							page = 0;
						}
					//console.log(res[5]);
					//console.log(res[6]);
					
					ajaxgetProduct(res[5],res[6],page);
					});

					function ajaxgetProduct(cid, catid, page){
						
					if(catid == 'cat'){
						if (cid!= 0){
						var html = '';
						//var params = '{SubCategoryId:' + subCatId + '}';
						$.ajax({
							type: "POST",
							url: "<?php echo base_url('Sell/GetProductForCategory'); ?>/" + cid+'/'+page,
							contentType: "application/json; charset=utf-8",
							dataType: "json",
							success: function (data) {
								$('#country_table').html(data.country_table);
								$('#pagination_link').html(data.pagination_link);
								data =data.country_table;
							if (data.length == 0) {
								html = '<p style="text-algin:center; color: red"> Product has no found.</p>';
								$("#productlist").html(html);
							} else {
								
								for (var i = 0; i < data.length; i++) {
									var  productsRepStr = data[i].product_name;
									var productname = productsRepStr.replace(/['"]/g,'');

									html += '<div class="col-lg-3 col-md-3 col-sm-3" style="padding:3px" >\
									<div class="productCard" >\
										<div class="col-lg-12 col-md-12 col-sm-12"style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' + productname +'\', '+  data[i].product_id+','+ data[i].price+',\''+data[i].cat_id+'\' )">\
											<img height="100px" width="100px" src="' + data[i].main_image + '" style="margin: 46px;" />\
										</div >\
										<div class="col-lg-12 col-md-12 col-sm-12" style="height: 130px;padding: 0px 8px;">\
												<span>' + data[i].product_name + '</span>\
										</div>\
										<div class="col-lg-12 col-md-12 col-sm-12">\
											<div class="col-md-7 price" >\
													<span> <?php echo $currency ?>' + data[i].price + '(EX.GST) </span>\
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
					}else{
						
							sid = cid;
							var html = '';
							//var params = '{SubCategoryId:' + subCatId + '}';
							$.ajax({
								type: "POST",
								url: "<?php echo base_url('sell/GetProduct'); ?>/" + sid+'/'+page,
								contentType: "application/json; charset=utf-8",
								dataType: "json",
								success: function (data) {
									//console.log(data);
								$('#country_table').html(data.country_table);
								$('#pagination_link').html(data.pagination_link);
								data =data.country_table;
								if (data.length == 0) { 
									html = '<p style="text-algin:center; color: red"> Product has no found.</p>';
									$("#productlist").html(html);
								} else {
									for (var i = 0; i < data.length; i++) {
										var  productsRepStr = data[i].product_name;
										var productname = productsRepStr.replace(/['"]/g,'');
										html += '<div class="col-lg-3 col-md-3 col-sm-3" style="padding:3px" >\
										<div class="productCard" >\
											<div class="col-lg-12 col-md-12 col-sm-12"style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' + productname +'\', '+  data[i].product_id+','+ data[i].price+',\''+data[i].cat_id+'\',\''+data[i].scat_id+'\' )">\
												<img height="100px" width="100px" src="' + data[i].main_image + '" style="margin: 46px;" />\
											</div >\
											<div class="col-lg-12 col-md-12 col-sm-12" style="height:130px;padding: 0px 8px;">\
													<span>' + data[i].product_name + '</span>\
											</div>\
											<div class="col-lg-12 col-md-12 col-sm-12">\
												<div class="col-md-7 price">\
														<span> $' + data[i].price + '(EX.GST)</span>\
												</div>\
											</div>\
											</div>\
										</div>'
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
						
					}
					</script>
					<div class="col-lg-9 col-md-9 col-sm-9">
					<form class="" role="search">
						<div class="input-group add-on">
						<input class="form-control" placeholder="Search" name="srch-term" cat_value="" id="srch-terms" value="" onkeyup="serachform()"  type="text">
							<div class="input-group-btn">
								<button class="btn btn-primary" onkeyup="serachform()" type="button"><i class="glyphicon glyphicon-search"></i></button>
							</div>
						</div>
						</form>
					</div>
					<div class=" col-md-9" id="productlist"></div>									
					<div align="left" id="pagination_link"></div>					
				   <div class="table-responsive" id="country_table"></div>
				   
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>

	

</div>

<!--*********************************************************
	*                   Reaturn Modal                        *
	********************************************************* -->
<div id="returnproductmodal" class="modal fade" role="dialog">
	<div class="customermargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span class="btn btn-danger" aria-hidden="true">&times;</span>
        </button>
				<!-- Nav tabs -->
				<h2 class="text-center">Return Product</h2>
			
				<!-- Tab panes -->
				
					<div role="tabpanel"  id="create">

						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="form-group">
								<label for="name">Search Invoice:</label>
								<input type="text" class="form-control" id="returninvoicevalue" placeholder="Enter Invoice.">
							</div>							
						    <div class="btn btn-info pull-right"  onclick="searchinvoice()">
								<span aria-hidden="true" class="glyphicon glyphicon-refresh"></span> Search Invoice
							</div>
						
						
						<table class="table">
							<thead>
							<tr>
								<th>Product Name</th>
								<th>Date</th>
								<th>Quantity</th>
								<th>Price</th>
								<th>Total Price</th>
								<th>Actions</th>
							</tr>
							</thead>
							<tbody id="salesvalueshow"></tbody>
						</table>
						</div>
					</div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>


<!--*********************************************************
	*                   pos customer                        *
	********************************************************* -->
<div id="customermodal" class="modal fade" role="dialog">
	<div class="customermargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<!-- Nav tabs -->
				<ul class="nav nav-tabs" role="tablist">
					<li role="presentation" class="active listtab"><a href="#list" aria-controls="home" role="tab"
							data-toggle="tab"><i class="fa fa-list"></i> List</a></li>
					<li role="presentation" class="listtab"><a href="#creates" aria-controls="profile" role="tab"
							data-toggle="tab"><i class="fa fa-plus"></i> Create </a></li>
				</ul>
				<!-- Tab panes -->
				<div class="tab-content">
					<br />
					<div role="tabpanel" class="tab-pane active customeroverflow" id="list">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="col-lg-6 col-md-6 col-sm-6">
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6" style="padding-left: 148px;padding-bottom: 6px;">
								<div class="col-lg-10 col-md-10 col-sm-10" style="padding-right:0px">
									<input class="form-control" placeholder="Search" name="customersearch"
										id="customersearch" type="text" />
								</div>
								<div class="col-lg-2 col-md-2 col-sm-2" style="padding-left:0px">
									<i class=" btn btn-success fa fa-search" style="padding:9px"></i>
								</div>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12">
							<table
								class="table table-striped table-bordered table-condensed table-hover table-responsive">
								<thead aria-busy="true">
									<tr>
										<th width="25%">Name</th>
										<th width="25%">Mobile</th>
										<th width="40%">Email</th>
										<th width="10%">Action</th>
									</tr>

								</thead>
								<tbody id="customerlist" class="mytable">
								</tbody>
							</table>
							
						</div>

					</div>
					<div role="tabpanel" class="tab-pane" id="creates">
						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="name">Name:</label>
								<input type="text" class="form-control" id="customername" placeholder="Enter Name">
							</div>
							<div class="form-group">
								<label for="email">Email:</label>
								<input type="email" class="form-control" id="customeremail" placeholder="Enter email">
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="mobile">Mobile</label>
								<input type="number" class="form-control" id="customermobile"
									placeholder="Enter Mobile">
							</div>
							<div class="form-group">
								<label for="address">Address</label>
								<textarea class="form-control" rows="2" id="customeraddress"></textarea>
							</div>
							<div class="btn btn-success pull-right" data-dismiss="modal" onclick="saveCustomer()">
								Submit</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<!--*********************************************************
	*                  customer purchase detai model        *
	********************************************************* -->
<div id="customer_Purchase_Details_modal" class="modal fade" role="dialog">
	<div class="customermargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="col-lg-6 col-md-6 col-sm-6">
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6">
						<div class="col-lg-10 col-md-10 col-sm-10" style="padding-right:0px">
							<input class="form-control" placeholder="Search" name="invoicesearch" id="invocesearch"
								type="text" />
						</div>
						<div class="col-lg-2 col-md-2 col-sm-2" style="padding-left:0px">
							<i class=" btn btn-success fa fa-search" style="padding:9px"></i>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="tab-content">
						<div role="tabpanel" class="tab-pane active" id="list" style=" overflow-y: scroll;min-height: 395px;overflow-x: hidden;max-height: 396px;">
							<table class="table table-striped">
								<thead>
									<tr>
										<th width="50%">Invoice No</th>
										<th width="40%">Date</th>
										<th width="10%">Action</th>
									</tr>
								</thead>
								<tbody id="invoicelist" class="mytable">
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<!--*********************************************************
	*                 customer invoice details model         *
	********************************************************* -->
<div id="customer_Invoice_Details_modal" class="modal fade" role="dialog">
	<div class="customermargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<div class="col-lg-12 col-md-12 col-sm-12">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
			</div>
			<div class="modal-body">
				<div id="cuttingPoint">
					<div class="col-lg-12 col-md-12 col-sm-12">
						<div class="col-md-5">
							<img id="logo" src="" style="width:90%;height: 80px;" />
						</div>
						<div class="col-md-7">
							<p id="companyName" style="font-size:24px;font-weight: bold;">
								<p style="margin: 0 0 0px;" id="address"> </p>
								<p style="margin: 0 0 0px;" id="phoneNumber"> </p>
								<p style="margin: 0 0 0px;" id="email"> </p>
						</div>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12" style="padding-top:22px">
						<h4 class="modal-title" style="text-align:center; font-weight:bold">Invoice Details</h4>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12">
						<p id="InvoiceId"> </p>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="tab-content">
						<div role="tabpanel" class="tab-pane active customeroverflow" id="ItemTable">
							<table class="table table-striped">
								<thead>
									<tr>
										<th width="60%">Item Name</th>
										<th width="10%">Qty</th>
										<th width="15%">Unit Price</th>
										<th width="15%">Total</th>
									</tr>
								</thead>
								<tbody id="invoiceDetailslist" class="mytable">
								</tbody>
							</table>
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="col-lg-6 col-md-6 col-sm-6"></div>
								<div class="col-lg-6 col-md-6 col-sm-6" style="padding:12px;background: #dbe4ecc2;">
									<div class="col-lg-12 col-md-12 col-sm-12">
										<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">Summary</p>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Sub total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span><span id="subtotal_customer">0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">GST (10%)</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue "> <span><?php echo $currency;?></span>   <span id="gstvalue_customer">0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Grand Total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span>   <span id="grandtotalvalue_customer">0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Discount (<span id="discountpercent_customter">0%</span>%)
											</p>
											 
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
										<span><?php echo $currency;?> </span>  <span id="discount_customer">0.00</span>
										</div>
									 
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Payable Total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
											<span><?php echo $currency;?></span> <span id="PayableTotal_customer" class="paytotal"> 0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Paid</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span><span id="paidvalue_customer"> 0.00</span>
										</div>
									 
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Change Given</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?></span><span id="changevalue_customer">0.00</span>
										</div>
									 
									</div>
									
								</div>
							</div>
						</div>
					</div>
				</div>
				
			</div>
			<div class="modal-footer">
				<div class="col-lg-offset-5">
					<!-- <button class="btn btn-primary " style="padding-left: 25px;" onclick="PrintInvoice()">Print A4 <i
							class="fa fa-print"> </i></button>
					<button class="btn btn-success " style="padding-left: 25px;">Print Thermal <i class="fa fa-print"></i></button> -->
				</div>

			</div>
		</div>
	</div>
</div>
<!--*********************************************************
	*                    modal incomplete sale                  *
	********************************************************* -->
<div id="IncompleteSaleModal" class="modal fade" role="dialog">
	<div class="customermargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<!-- Tab panes -->
				<div class="tab-content">
					<br />
					<div class="active customeroverflow">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="col-lg-6 col-md-6 col-sm-6" style="padding-bottom: 6px;">
								<h4> <i class="fa fa-list"></i> Incomplete Sales</h4>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6" style="padding-left: 148px;padding-bottom: 6px;">
								<div class="col-lg-10 col-md-10 col-sm-10" style="padding-right:0px">
									<input class="form-control" placeholder="Search" name="customersearch"
										id="IncompleteSalesearch" type="text" />
								</div>
								<div class="col-lg-2 col-md-2 col-sm-2" style="padding-left:0px">
									<i class=" btn btn-success fa fa-search" style="padding:9px"></i>
								</div>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 incompletesalescroll">
							<table
								class="table table-striped table-bordered table-condensed table-hover table-responsive">
								<thead aria-busy="true">
									<tr>
										<th width="30%">Invoice Id</th>
										<th width="30%">Date</th>
										<th width="40%">Action</th>
									</tr>
								</thead>
								<tbody id="IncompleteSalelist" class="mytable">
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<!--*********************************************************
	*                    Modal Pos Manager                  *
	********************************************************* -->
<div class="modal fade" id="posmanager" role="dialog">
	<div class="modal-dialog-pos">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<div class="main_container">
					<div class="col-lg-12 col-md-12 col-sm-12 pos_admin_log">
						<?php echo form_open('sell/posmanagerLogin', array('class'=>'form-horizontal', 'style'=>'margin-bottom: 0px !important;')); ?>
						<div class="panel-body">
							<h4 class="text-center"
								style="margin-bottom: 25px; font-size: 25px; font-weight: 700;color: #072535;">Manager
								Log In </h4>
							<?php echo session()->getFlashdata('msg');?>
							<div class="form-group">
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon">
											<i class="fa fa-user"></i>
										</span>
										<input type="text" name="posmanageremail"
											class="form-control" id="username" placeholder="POS Manager Email">
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon">
											<i class="fa fa-lock"></i>
										</span>
										<input type="password" name="password" class="form-control" id="password"
											placeholder="Password">
									</div>
								</div>
							</div>
						</div>
						<div style="padding: 10px 10px 50px 10px;background-color: #f5f5f5;">
							<div class="pull-left">
								<input type="reset" name="Reset" value="Reset" class="btn btn-danger">
							</div>
							<div class="pull-right">
								<input type="submit" name="submit" value="Log In" class="btn btn-success">
							</div>
						</div>
						</form>
					</div>
				</div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<!--*********************************************************
	*                      Modal clark                      *
	********************************************************* -->
<div class="modal fade" id="clark" role="dialog">
	<div class="modal-dialog-clark">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header" style="background: #065d0c;color: white;">
				<h2 class="modal-title text-center"> <?php  echo session()->get('ClarkAccessName'); ?></h4>
			</div>
			<div class="modal-body">
				<div class="main_container">
					<table style="width:100%;">
						<tbody>
							<tr>
								<th class="clark">Clark ID </th>
								<td class="clark" id="clarkidsession"><?php  echo session()->get('ClarkAccessId'); ?></td>
							</tr>
							<tr>
								<th class="clark">Terminal ID </th>
								<td class="clark" id="terminalidsession"><?php  echo session()->get('terminalnumber');?></td>
							</tr>
							<tr>
								<th class="clark">Email </th>
								<td class="clark"><?php  echo session()->get('ClarkAccessMail'); ?></td>
							</tr>
							<tr>
								<th class="clark">Sales Count </th>
								<td class="clark" id="salecount"></td>
							</tr>
							<tr>
								<th class="clark">No Sale </th>
								<td class="clark" id="nosalecount"></td>
							</tr>

						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<a href="<?php echo base_url('poslogin/poslogout')?>" class="btn btn-danger pull-right"><i
						class="fa fa-sign-out pull-right" style="margin-top: 4px;"></i> Logout </a>
			</div>
		</div>
	</div>
</div>
<!--*********************************************************
	*                      Modal discount                   *
	********************************************************* -->
<div id="discountmodal" class="modal fade" role="dialog">
	<div class="modal-sm discountmargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="0%"
					onclick="discount(0);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="5%"
					onclick="discount(5);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="10%"
					onclick="discount(10);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="20%"
					onclick="discount(20);">
				<br />
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="30%"
					onclick="discount(30);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="40%"
					onclick="discount(40);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="50%"
					onclick="discount(50);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="60%"
					onclick="discount(60);">
				<br />
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="70%"
					onclick="discount(70);">

				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="80%"
					onclick="discount(80);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="90%"
					onclick="discount(90);">

			</div>
			<script src="<?php echo base_url(); ?>assets/js/discount.js" type="text/javascript"></script>
		</div>
	</div>
</div>
<!--*********************************************************
	*                     Modal sattlement                    *
	********************************************************* -->
<div class="modal fade" id="sattlementModal" role="dialog">
	<div class="modal-dialog-sattlement">
		<!-- Modal content-->
		<div class="modal-content col-md-8 col-md-offset-2">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span class="btn btn-danger" aria-hidden="true">×</span>
					</button>
			<div class="modal-header">
				<div class="col-lg-6 col-md-6 col-sm-6">
					<h4 class="pull-left">Z-Report</h4>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6">
					<h4 class="pull-right"><?php echo date('Y/m/d'); ?></h4>
				</div>
			</div>
				
		  	<div class="modal-body">
					<div class="main_container" id="settlementreportshow">
					
					</div>
				</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>




<!--*********************************************************
	*                           Footer                      *
	********************************************************* -->
<?php include "footer.php"; ?>
