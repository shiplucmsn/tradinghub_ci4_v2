<!--*********************************************************
	*                           header                      *
	********************************************************* -->
<?php include "header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.js"></script>

<link rel="stylesheet" type="text/css" href="https://www.jqueryscript.net/demo/jQuery-Plugin-For-Built-In-Loading-Indicator-In-Buttons-Button-Loader/buttonLoader.css">
  
<script type="text/javascript" charset="utf8" src="https://www.jqueryscript.net/demo/jQuery-Plugin-For-Built-In-Loading-Indicator-In-Buttons-Button-Loader/jquery.buttonLoader.js"></script>

<script>
	$(function () {
		$('[data-toggle="tooltip"]').tooltip();
		$('[data-toggle="modal"][title]').tooltip();
	});
	function searchdata(){
		$('#ivoiceserarchid').DataTable();
	}
</script>
<style>
	.btn-primary{
		background-color: #00a65a !important;
		border-color: #00a65a !important;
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
		
		<div class="col-lg-7 col-md-7 col-sm-12 col-xs-12" style="padding:0;">
		<!-- calculator ------->
			<div class="headingber">
				<div class="header-nav">
					<ul class="nav navbar-nav pull-right">  
						<li class="dropdown hidden-xs">
							<a class="btn bred pos-tip" data-toggle="tooltip" data-placement="bottom" title="POS Support" target="_blank" href="http://cmsnpos.com/contact-us/" style="background: #0d804b; color: #fff; font-weight: 700; font-family: 'Lato', sans-serif;">
							<i class="fa fa-phone-square" aria-hidden="true"></i> HELP
							</a>
						</li>
						<li class="dropdown hidden-xs">
							<a class="btn bred pos-tip" data-toggle="tooltip" data-placement="bottom" title="Admin Login"  href="<?php echo base_url('administration'); ?>" style="background: #0d804b; color: #fff; font-weight: 700; font-family: 'Lato', sans-serif;">
							<i class="fa fa-sign-in" aria-hidden="true"></i> ADMIN
							</a>
						</li>

						<li class="dropdown">
							<a class="btn pos-tip" onclick="settlement();" data-toggle="modal" data-target="#sattlementModal" value="Settlement" data-toggle="tooltip" data-placement="bottom" title="Settlement" href="#" >
								<!-- <i class="fa fa-laptop"></i> -->
								<i class="fa fa-money" aria-hidden="true"></i>
								<!-- <i class="fa fa-cogs" aria-hidden="true"></i> -->
							</a>
						</li>
						<li class="dropdown">
							<a class="btn blightOrange pos-tip" data-toggle="modal" data-target="#customermodal" onclick="customerlist();" value="Customer" data-toggle="tooltip" data-placement="bottom" title="Customer"  href="#">
							<i class="fa fa-users" aria-hidden="true"></i>
							</a>
						</li>
						<!-- <li class="dropdown">
							<a class="btn bdarkGreen pos-tip" class="manager" data-toggle="modal" data-target="#posmanager" value="Manager" data-toggle="tooltip" data-placement="bottom" title="Manager"  href="#" >
							<i class="fa fa-user-circle" aria-hidden="true"></i>
							</a>
						</li> -->
					
					
						<li class="dropdown">
							<a class="btn bdarkGreen pos-tip" value="Print Receipt" data-toggle="tooltip" data-placement="bottom" title="Print Receipt" onclick="print(<?php echo session()->get('ClarkAccessId'); ?>);" href="#">
							<i class="fa fa-print" aria-hidden="true"></i>
							</a>
							<label class="checkbox" style="display:none;">
							<input type="checkbox" checked   id="useDefaultPrinter" /> 
							</label>
						</li>
						<li class="dropdown">
							<a class="btn bdarkGreen pos-tip" onclick="noSale();" data-toggle="tooltip" data-placement="bottom" title="No Sales" data-placement="bottom" data-html="true" href="#" >
							<i class="fa fa-file-powerpoint-o" aria-hidden="true"></i>
							</a>
						</li>
						<li class="dropdown hidden-xs">
							<a class="btn bblue pos-tip" onclick="discountmodal();" data-toggle="tooltip" data-placement="bottom"  title="Discount" data-placement="bottom" href="#" data-original-title="List Open Registers" tabindex="-1">
							<i class="fa fa-percent" aria-hidden="true"></i>
							</a>
						</li>
						<li class="dropdown hidden-xs">
							<a class="btn bred pos-tip"  data-placement="bottom" title="Return Product" data-toggle="modal" data-target="#returnproductmodal" data-placement="bottom" href="#" data-original-title="Clear all locally saved data" tabindex="-1">
								<!-- <i class="fa fa-registered" aria-hidden="true"></i> -->
								<i class="fa fa-retweet" aria-hidden="true"></i>
							</a>
						</li>
						<li class="dropdown" >
							<a style="background:#ea3737e0; color:#ffffff;" class="btn borange pos-tip" onclick='nosalecount()' data-toggle="modal" data-target="#clark" value="Clark" data-toggle="tooltip" data-placement="bottom" title="Log Out" href="#" >
							<span class="glyphicon glyphicon-log-out"></span>
							</a>
						</li>
						</ul>
						<div style="clear:both"></div>
				</div>
			</div>
			<!-------------- End calculator -------------->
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
										// let dd = data[i].cat_name;
										let productsRepStr = data[i].cat_name;
										// let productsRepStr = dd.slice(0, 5);;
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
								//alert(data.d);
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
										// alert(productsRepStr);
										// console.log(productsRepStr);
										// let dd = data[i].cat_name;
										// let productsRepStr = dd.slice(0, 5);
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
								//alert(data.d);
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
		<!--*********************************************************
			*                       calculator                      *
			********************************************************* -->


		<div class="col-lg-5 col-md-5 col-sm-12 " style="padding:0px 4px 0px 0px">
			<!-- <form class="" role="search"> -->
				<div class="input-group add-on">
					<input class="form-control" onfocus="this.value=''" placeholder="Search Barcode" name="input_resultado" id="input_resultado" type="text"> 
	
					<div class="input-group-btn">
						<button class="btn btn-primary" type="button"><i
								class="glyphicon glyphicon-search"></i></button>
					</div>
				</div>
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
			<input type="hidden" name="customeridhidden" id="customerid" value="0">
			<table class="table table-bordered table-responsive">
				<div class="loadingpage" id="loadingpage" style="z-index:1999; position:absolute; margin-left:38%; margin-top: 22%; display:none;">
					<img src="<?php echo base_url(); ?>asset/images/pageloading.gif" width="170"/>
				</div>
				<tbody>
					<thead>
						<tr id="optoin_bar">
							<td>P-Id</td>
							<td style="width:18%" >Name</td>
							<td>Sto</td>
							<td style="width:15%">Qty</td>
							<td style="width:15%">Dis</td>
							<td>Pri</td>
							<td>Tot</td>
							<td>Del</td>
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
				*                       summary                         *
				********************************************************* -->
				
			<div class="col-lg-12 col-md-12 col-sm-12" style="background: #dbe4ecc2;">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<h5>Whole Sale <input type="checkbox" name="wholesale" id="wholesale" value="1"/></h5>
					<script>
					$("#wholesale").click(function(){
						$("#loadingpage").show();
						
						var checkedValue = $('#wholesale:checked').val();
						var table = document.getElementById('carttable');
						if(checkedValue){
								for (var r = 0, n = table.rows.length; r < n; r++) {
									var productid = table.rows[r].cells[0].innerHTML;
									var totalrow = table.rows[r].cells.length;
								    var qty = $(".quantity"+productid).val();
									$.post("<?php echo base_url('posmanager/wholesales/'); ?>"+productid+'/'+qty,function(res)
									{
										 obj =  JSON.parse(res);
										 retailprice = Number(obj.price);
										 wholeprice = Number(obj.wholeSellPrice);
										 quantity = Number(obj.quantity);
										 product_id = Number(obj.product_id);
										 stock = Number(obj.qty);
										 $(".quantity"+product_id).attr('onkeyup',"onChangeItemQuantity("+quantity+","+wholeprice+","+product_id+","+stock+");subTotalSum(); stockValid("+product_id+","+stock+"); onChangeItemDiscount("+product_id+");");	
										 $("#add"+product_id).attr('onclick',"add("+product_id+"); onChangeItemQuantity("+quantity+","+wholeprice+","+product_id+","+stock+");subTotalSum(); stockValidPlus("+product_id+","+stock+"); onChangeItemDiscount("+product_id+");");	
										 $("#subtract"+product_id).attr('onclick',"subtract("+product_id+"); onChangeItemQuantity("+quantity+","+wholeprice+","+product_id+","+stock+");subTotalSum(); onChangeItemDiscount("+product_id+");");	
										for (var c = 0, m = totalrow; c < m; c++) {
											 $("#retailprice"+product_id).html(wholeprice);
											$("#cartTotal"+product_id).html(Number(quantity)*wholeprice);
											onChangeItemDiscount(product_id);
									}
								});	
							
								}
								
								
						}else{
							for (var r = 0, n = table.rows.length; r < n; r++) {
									var productid = table.rows[r].cells[0].innerHTML;
									var totalrow = table.rows[r].cells.length;
								       var qty = $(".quantity"+productid).val();
									$.post("<?php echo base_url('posmanager/wholesales/'); ?>"+productid+'/'+qty,function(res){
									//	alert(qty,'mamun');
										 obj =  JSON.parse(res);
										 retailprice = Number(obj.price);
										 wholeprice = Number(obj.wholeSellPrice);
										 quantity = Number(obj.quantity);
										 product_id = Number(obj.product_id);
										 stock = Number(obj.qty);
										 $(".quantity"+product_id).attr('onkeyup',"onChangeItemQuantity("+quantity+","+retailprice+","+product_id+","+stock+");subTotalSum(); stockValid("+product_id+","+stock+"); onChangeItemDiscount("+product_id+");");	
										 $("#add"+product_id).attr('onclick',"add("+product_id+"); onChangeItemQuantity("+quantity+","+retailprice+","+product_id+","+stock+");subTotalSum(); stockValidPlus("+product_id+","+stock+"); onChangeItemDiscount("+product_id+");");	
										 $("#subtract"+product_id).attr('onclick',"subtract("+product_id+"); onChangeItemQuantity("+quantity+","+retailprice+","+product_id+","+stock+");subTotalSum(); onChangeItemDiscount("+product_id+");");	
										for (var c = 0, m = totalrow; c < m; c++) {
											 $("#retailprice"+product_id).html(retailprice);										
											$("#cartTotal"+product_id).html(Number(quantity)*retailprice);
										onChangeItemDiscount(product_id);
										}									
								});							
							}
								
						}
						setTimeout(() => {
							subTotalSum();	
							$("#loadingpage").hide();
						}, 1000);	
						
					})

				
					</script>
					<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">
					Summary ( <span> customer:</span> <span style="color:#00a65a;" id="choosedcustomer"> </span>, 
					Invoice #<span style="color:#00a65a;" id="invoiceidshow">
					<?php echo ($lastinvoice)? $lastinvoice->id+1 : 1;  ?></span>, 
					<span class="text-danger"> Due:</span> <span class="text-danger" id="previousDueValue"> </span> )</p>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="payablebutton">
					<div class="col-lg-4 col-md-4 col-xs-4">
						<p class="carttext" style="font-size:14px; font-weight:700;">Pay amount</p>
					</div>
					<div class="col-lg-8  col-md-8 col-xs-8 cartvalue">
					<input type="text" name="answer" placeholder="Type amount" onkeyup="keypadfunction(this.value)" id="result" class="calculatortext answer form-control" /> 
					
					</div>
					<div style="clear:both"></div>
				</div>

				
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext" style="font-weight:400;">Sub total</p>
					</div>
					<div  style="font-weight:400;" class="col-lg-6 col-md-6 col-xs-6 cartvalue"> <span><?php echo $currency;?> </span><span class="subTotalVal">0.00</span>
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
						<p class="carttext">Due</p>
					</div>
					<div class="col-lg- col-md-6 col-xs-6 duevalue" > <span><?php echo $currency;?> </span>  <span id="duevalue" span class="text-danger" style="font-size:14px; font-weight:700;"> 0.00</span>
					</div>
			
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-xs-6">
						<p class="carttext" style="font-size:14px; font-weight:700;">Change Given</p>
					</div>
					<div class="col-lg-6  col-md-6 col-xs-6 cartvalue"><span style="font-size:14px; font-weight:700;"><?php echo $currency;?> </span>   <span id="changevalue" style="font-size:14px; font-weight:700;">0.00</span>
					
					</div>
					<input type="hidden"  name="hiddenchangevalue" value="" id="hiddenchangevalue">
				</div>
				
				
				<div class="col-lg-12 col-md-12 col-xs-12" style="padding:0px">
				<button class="sale btn btn-primary has-spinner btn-lg" value="Sale" id="salebutton" onclick="saleproductajax();" data-btn-text="Button1">Sale</button>
					<!-- <input type="submit" class="sale has-spinner"  > -->
					
					<input type="submit" class="incompletesales " value="Incomplete Sales" data-toggle="modal" data-target="#IncompleteSaleModal"
						onclick="MakeIncompleteSale(); IncompleteSaleLists(); ">
						<!-- IncompleteSaleLists() <button onclick="restoreproduct()" class="returnconfirm"> Confirm Return</button> -->
					<input type="submit" class="returnconfirm disabled" value="Confirm Return" onclick="restoreproduct()" disabled>
				</div>
			</div>
		</div>
	
		<script>
	
			$(document).ready(function () {				
				$('.has-spinner').click(function () {
					var btn = $(this);
					// -------
					var x = document.getElementsByClassName("item");
					var r = $("#result").val();
				//	alert(x.length);		
					if (x.length != 0) {
						if (r == null || r == '') {
						//	alert(btn);
							//   alert("no exact cash");
							$(".exactcashsmessages").hide();
							$(".exactcashsmessages").show().delay(3000).fadeOut();
						}else{
							
							$(btn).buttonLoader('start');
							setTimeout(function () {
								$(btn).buttonLoader('stop');
							}, 5000);
						}
					}
					// -------
					
				});
			});
			</script>
		<style>
		 .disabled{ color:#eae6e6;
			background: #4688471a;
			border: 1px solid #4688471c;}
		</style>
	</div>
</div>


<!--*********************************************************
	*              Modal category and sub category          *
	********************************************************* -->
<div class="modal fade" id="catproduct" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content category_modals">
			<div class="modal-header" style="background-color:#31708f;">
				<button type="button" class="close" style="color:#FFF;" data-dismiss="modal">&times;</button>
				<h4 class="modal-title" id="catName" style="text-align:center; font-weight:bold"></h4>
			</div>
			<div class="modal-body" id="getCode">

				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="col-lg-3 col-md-3 col-sm-3" style="border: 1px solid #555;border-radius: 8px;">
						<div>
							<h4 style="text-align:center">Sub Category</h4>

							<h4 style="border-bottom: 1px solid #555;"></h4>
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
					if(res[6] === 'cat' || res[6] === 'sub'){
						ajaxgetProduct(res[5],res[6],page);
					}else{
						ajaxgetProduct(res[4],res[5],page);
					}

					//ajaxgetProduct(res[5],res[6],page);
					 
					});

					function ajaxgetProduct(cid, catid, page){
						var getsearchvalue = $("#srch-terms").val();
					if(catid == 'cat'){
						if (cid!= 0){
						var html = '';
						//var params = '{SubCategoryId:' + subCatId + '}';
						$.ajax({
							type: "POST",
							url: "<?php echo base_url('Sell/GetProductForCategory'); ?>/" + cid+'/'+page+'/'+getsearchvalue,
							contentType: "application/json; charset=utf-8",
							dataType: "json",
							success: function (data) {
								// console.log(data);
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

									html += '<div class="col-md-3" style="padding:3px">\
									<div class="productCard">\
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' + productname +'\',\'' + data[i].product_id + '='+ data[i].qty+'\','+ data[i].price+',\''+data[i].cat_id+'\' )">\
											<img height="100px" width="100px" src="../uploads/images/product/main_img/' + data[i].main_image + '" style="margin: 46px;" />\
										</div>\
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 130px;padding: 0px 8px;">\
												<span>' + data[i].product_name + '</span>\
										</div>\
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">\
											<div class="col-md-7 price" >\
													<span> <?php echo $currency ?>' + data[i].price + '(EX.GST) </span>\
											</div>\
										</div>\
										<div style="clear:both"></div><br/>\
										</div>\
									</div>';
								}
							
								$("#productlist").html(html);
								html = ' ';
							}
						},
						failure: function (data) {
							//alert(data.d);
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
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"style="padding:0px; cursor:pointer" data-dismiss="modal" onclick="addtocart(\'' + productname +'\',\'' + data[i].product_id + '='+ data[i].qty+'\','+ data[i].price+',\''+data[i].cat_id+'\',\''+data[i].scat_id+'\' )">\
												<img height="100px" width="100px" src="' + data[i].main_image + '" style="margin: 46px;" />\
											</div >\
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height:130px;padding: 0px 8px;">\
													<span>' + data[i].product_name + '</span>\
											</div>\
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">\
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
								//alert(data.d);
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

						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
		   <div class="modal-header">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">	
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				<ul class="nav nav-tabs" id="modaltab" role="tablist">
					<li role="presentation" class="active listtab"><a href="#list" aria-controls="home" role="tab"
							data-toggle="tab"><i class="fa fa-list"></i> Customer list</a></li>
					<li role="presentation" class="listtab"><a href="#creates" style="color:#795548;" aria-controls="profile" role="tab"
							data-toggle="tab"><i class="fa fa-plus"></i> Create Customer</a></li>
				</ul>			
				</div>
			</div>

			<div class="modal-body">
				<!-- Nav tabs -->
				
				<style>
				.modal-header {
					padding: 15px;
					 border-bottom: 1px solid #FFFFFF;
				}
				#modaltab>.listtab>a:hover{
					background:white;
				}
				.listtab{font-size: 14px;}
				</style>
				<!-- Tab panes -->
				<div class="tab-content">
					<div role="tabpanel" class="tab-pane active customeroverflow" id="list">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="col-lg-6 col-md-6 col-sm-6">
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6" style="padding-left: 148px;padding-bottom: 6px;">
								<div class="col-lg-10 col-md-10 col-sm-10" style="padding-right:0px">
									<input class="form-control" placeholder="Search customer" name="customersearch"
										id="customersearch" type="text" />
								</div>
								<div class="col-lg-2 col-md-2 col-sm-2" style="padding-left:0px">
									<i class=" btn btn-success fa fa-search" style="padding:10px"></i>
								</div>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<table
								class="table table-striped table-hover table-responsive">
								<thead aria-busy="true">
									<tr>
										<th width="25%">Name</th>
										<th width="25%">Mobile</th>
										<th width="40%">Address</th>
										<th width="10%">Action</th>
									</tr>

								</thead>
								<tbody id="customerlist" class="mytable">
								</tbody>
							</table>
							
						</div>

					</div>
					<div role="tabpanel" class="tab-pane" id="creates">
					<form method="post" id="customerform">				
					<div class="modal-body">
						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="name">Name <span  style="color:red">*</span></label>
								<input required type="text" class="form-control" id="customername" name="customername" placeholder="Name">
							</div>
							<div class="form-group">
								<label for="name">Login Username <span  style="color:red">*</span></label>
								<input required type="text" class="form-control" id="username" name="username" placeholder="Username">
							</div>
							<div class="form-group">
								<label for="name">Login Password <span  style="color:red">*</span></label>
								<input required type="password" class="form-control" id="password" name="password" placeholder="Password">
							</div>
							<div class="form-group">
								<label for="mobile">Mobile <span  style="color:red">*</span></label>
								<input required type="number" step="any" class="form-control" id="customermobile" name="customermobile" placeholder="Mobile">
							</div>
							<div class="form-group">
								<label for="name">Date of birth</label>
								<input type="date" class="form-control" id="dateOfbirth" name="dateOfbirth" placeholder="Date of birth">
							</div>
						
							<div class="form-group">
								<label for="name">Website</label>
								<input type="text" class="form-control" id="website" name="website" placeholder="Website">
							</div>
							<div class="form-group">
								<label for="name">City</label>
								<input type="text" class="form-control" id="city" name="city" placeholder="City">
							</div>
							
							<div class="form-group">
								<label for="name">State</label>
								<input type="text" class="form-control" id="state" name="state" placeholder="State">
							</div>
							<div class="form-group">
								<label for="name">Zip</label>
								<input type="text" class="form-control" id="zip" name="zip" placeholder="Zip">
							</div>
							<div class="form-group">
								<label for="name">Profile Picture <span class="text-danger">( jpg, jpeg, png, gif )</span></label>
								<input type="file" class="form-control" id="file" name="file" placeholder="Profile Picture">
							</div>
						</div>

						<div class="col-lg-6 col-md-6 col-sm-6">
							
						<div class="form-group">
								<label for="email">Email </label>
								<input type="email" class="form-control" id="customeremail" name="customeremail" placeholder="Email">
							</div>
							
							<div class="form-group">
								<label for="name">Company Name</label>
								<input type="text" class="form-control" id="companyname" name="companyname" placeholder="Company Name">
							</div>
						
							<div class="form-group">
								<label for="name">Contact Person</label>
								<input type="text" class="form-control" id="contactPerson" name="contactPerson" placeholder="Contact Person">
							</div>
							<div class="form-group">
								<label for="name">Customer Type</label>
								<select  type="number" class="form-control" id="customerType" name="customerType">
									<?php foreach($customertypedata as $value){  ?>
									<option value="<?php echo $value->id; ?>"><?php echo $value->typeName; ?></option>
									<?php } ?>
								</select>
							</div>

							<div class="form-group">
								<label for="mobile">Phone </label>
								<input type="number" step="any" class="form-control" id="phone" name="phone" placeholder="Phone">
							</div>
							<div class="form-group">
								<label for="name">TAX Number</label>
								<input type="text" class="form-control" id="taxNumber" name="taxNumber" placeholder="TAX Number">
							</div>
						
							<div class="form-group">
								<label for="name">REGISTRATION NO</label>
								<input type="text" class="form-control" id="registrationNumber" name="registrationNumber" placeholder="REGISTRATION NO">
								<input type="hidden" class="form-control" value="<?php echo (session()->get('ClarkAccessId'))?session()->get('ClarkAccessId'): 0; ?>" name="employee_id" placeholder="REGISTRATION NO">
							</div>    
							
							<div class="form-group">
								<label for="address">Address One</label>
								<textarea class="form-control" rows="2" id="customeraddress" name="customeraddress"></textarea>
							</div>
							<div class="form-group">
								<label for="address">Address Two</label>
								<textarea class="form-control" rows="2" id="customeraddressTwo" name="customeraddressTwo"></textarea>
							</div>
							
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary">Save Informations</button>
					</div>
					</form>
					<style>
					.fade-scale {
						transform: scale(0);
						opacity: 0;
						-webkit-transition: all .55s linear;
						-o-transition: all .55s linear;
						transition: all .55s linear;
						}

					.fade-scale.in {
						opacity: 1;
						transform: scale(1);
					}
					</style>
					<script>
					$("#customerform" ).submit(function( event ) {         
						axios({
						method: 'post',
						url: "<?php echo base_url('posmanager/createCustomerInsert'); ?>",
						data: new FormData(this),
						})
						.then(function (response) {
							//console.log(response);
							if(response.data == 'exists'){
								toastr.warning('Customer Already Exists!')
							}
							if(response.data == 'picturepro'){
								toastr.warning('Please upload (jpg, png, JPEG) file')
							}
							if(response.data == 'success'){
								toastr.success(' Customer Added success fully', {timeOut: 5000});
								$("#customerform")[0].reset();
								$('#customermodal').modal('hide');
							}
							if(response.data == 'empty'){
								toastr.error('Please fill up required field!')
							}
							customerlist();
						
						});
						event.preventDefault();
					});

				
				</script>

						<!-- 
						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="name">Name <span class="text-danger">*</span></label>
								<input type="text" required class="form-control" id="customername" placeholder="Enter Name">
							</div>
							<div class="form-group">
								<label for="email">Email </label>
								<input type="email" required class="form-control" id="customeremail" placeholder="Enter email">
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6">
							<div class="form-group">
								<label for="mobile">Mobile <span class="text-danger">*</span></label>
								<input type="number" required class="form-control" id="customermobile"
									placeholder="Enter Mobile">
							</div>
							<div class="form-group">
								<label for="address">Address</label>
								<textarea class="form-control" required rows="2" id="customeraddress"></textarea>
							</div>
							<div class="btn btn-success pull-right"  onclick="saveCustomer()">
								Submit</div>
						</div> -->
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
			<div class="modal-header">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<button class="btn btn-info btn-xs" data-toggle="modal" value="0" id="customeridget" data-target="#customermodal" onclick="getCustomerInvoice(this.value);" data-dismiss="modal"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</button>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
			</div>
			<div class="modal-body">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-6 col-md-6 col-sm-6">
					</div>					
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="tab-content">
						<div role="tabpanel" class="tab-pane active" id="list" style=" overflow-y: scroll;min-height: 395px;overflow-x: hidden;max-height: 396px;">
							<table class="table table-striped" id="ivoiceserarchid">
								<thead>
									<tr>
										<th>Invoice</th>
										<th>Total</th>
										<th>Amount</th>
										<th class="text-danger">Due</th>
										<th>Date</th>
										<th>Actions</th>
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
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<!-- <input type="hidden" value="0" id="setinvoiceid"/> -->
				<button class="btn btn-info btn-xs" data-toggle="modal" value="0" id="setinvoiceid" data-target="#customer_Purchase_Details_modal" onclick="GetCustomerInvoiceDetails(this.value); CompanyInfo(); customerInvoiceSummery(this.value)" data-dismiss="modal"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back</button>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
			</div>
			<div class="modal-body">
				<div id="cuttingPoint">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="col-md-5">
							<img id="logo" src="" style="width:90%;height: 60px;" />
						</div>
						<div class="col-md-7">
							<p id="companyName" style="font-size:24px;font-weight: bold;">
								<p style="margin: 0 0 0px;" id="address"> </p>
								<p style="margin: 0 0 0px;" id="phoneNumber"> </p>
								<p style="margin: 0 0 0px;" id="email"> </p>
						</div>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<p id="InvoiceId"> </p>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<div class="col-lg-6 col-md-6 col-sm-6"></div>
								<div class="col-lg-6 col-md-6 col-sm-6" style="background: #dbe4ecc2;">
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">Summary</p>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Sub total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span><span id="subtotal_customer">0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">GST (10%)</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue "> <span><?php echo $currency;?></span>   <span id="gstvalue_customer">0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Grand Total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span>   <span id="grandtotalvalue_customer">0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Discount (<span id="discountpercent_customter">0%</span>%)
											</p>
											 
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
										<span><?php echo $currency;?> </span>  <span id="discount_customer">0.00</span>
										</div>
									 
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Payable Total</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
											<span><?php echo $currency;?></span> <span id="PayableTotal_customer" class="paytotal"> 0.00</span>
										</div>
									</div>
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext">Paid</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span><span id="paidvalue_customer"> 0.00</span>
										</div>
									 
									</div>
									
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="font-weight:800;">
										<div class="col-lg-6 col-md-6 col-sm-6">
											<p class="carttext text-danger">Due</p>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 cartvalue text-danger"><span><?php echo $currency;?></span><span id="changevalue_customer">0.00</span>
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
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="col-lg-6 col-md-6 col-sm-6" style="padding-bottom: 6px;">
								<h4> <i class="fa fa-list"></i> Incomplete Sales List</h4>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6" style="padding-left: 148px;padding-bottom: 6px;">
								<div class="col-lg-10 col-md-10 col-sm-10" style="padding-right:0px">
									<input class="form-control" placeholder="Search" name="customersearch"
										id="IncompleteSalesearch" type="text" />
								</div>
								<div class="col-lg-2 col-md-2 col-sm-2" style="padding-left:0px">
									<i class=" btn btn-success fa fa-search" style="padding:10px"></i>
								</div>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 incompletesalescroll">
							<table
								class="table table-striped table-bordered table-condensed table-hover table-responsive">
								<thead aria-busy="true">
									<tr>
										<th width="30%">In. Number</th>
										<th width="30%">DateTime</th>
										<th width="40%">Actions</th>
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
			<div class="input-group">
				<div class="col-md-12">
				<div class="col-md-8">
					<div class="row">
						<input type="number" class="form-control" placeholder="" id="discountcustom"/>
					</div>
				</div>
				<div class="col-md-4">
					<div class="row">
						<select name="discounttype" class="form-control" id="discounttype">
							<option value="%">%</option>
							<option value="TK">TK</option>
						</select>
					</div>
				</div>
				</div>
				<div class="input-group-btn">
				<button class="btn btn-info"  data-dismiss="modal" onclick="discount(document.getElementById('discountcustom').value)" type="button">
				<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
				</button>
				</div>				
			</div>
			<div style="clear:both"></div><br/>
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
