<?php
$db = \Config\Database::connect(); include "header.php"; ?>
<!-- =================== shopping cart and calculator part  ================= -->
<div class="col-md-12 col-lg-12" style="padding:0px">
	<!-- --------------------loading Image start ---------------- -->
	<div style="position:absolute; z-index: 19999; margin-top:20%; margin-left:50%; display:none;" id="loadingimage">
		<img width="100%" src="<?php echo base_url('uploads/loading.gif'); ?>" />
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
	<div class="col-md-12 col-lg-12" style="padding:0px">
		<!-- <form action="<?php //	echo base_url('sell/sellproducts'); ?>" method="post"> -->
		<div class="col-md-6 col-lg-6" style="padding:0px 4px 0px 0px">

			<form class="" role="search">
				<div class="input-group add-on">
					<input class="form-control" placeholder="Search" name="srch-term" id="srch-term" type="text">
					<div class="input-group-btn">
						<button class="btn btn-primary" type="submit"><i
								class="glyphicon glyphicon-search"></i></button>
					</div>
				</div>
			</form>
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
			<!-- make paymanet  -->
			<div class="col-md-6" style="padding:12px;border-right: 1px solid #332e2e4f;">
				<div class="col-md-12">
					<p
						style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">
						Make Payment</p>
				</div>
				<div class="col-md-12" style="padding-bottom: 5px;">
					<div class="payment">
						<img src="<?php echo base_url('/assets/images/pay/paypal.png'); ?>" alt="paypal" class="paypal">
					</div>
				</div>
				<div class="col-md-12" style="padding-bottom: 5px;">
					<div class="payment">
						<img src="<?php echo base_url('/assets/images/pay/master.png'); ?>" alt="mastercard"
							class="mastercard">
					</div>
				</div>
				<div class="col-md-12">
					<div class="payment" style="height: 77px;">
						<img src="<?php echo base_url('/assets/images/pay/visa.png'); ?>" alt="visa" class="visa">
					</div>
				</div>
			</div>
			<!-- summary  -->
			<div class="col-md-6" style="padding:12px;background: #dbe4ecc2;">
				<div class="col-md-12">
					<p
						style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">
						Summary</p>
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">Sub total</p>
					</div>
					<div class="col-md-6 cartvalue subTotalVal"> 0.00
					</div>
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">GST (10%)</p>
					</div>
					<div class="col-md-6 cartvalue gstvalues" id="gstvalue"> 0.00
					</div>
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">Grand Total</p>
					</div>
					<div class="col-md-6 cartvalue" id="grandtotalvalue"> 0.00
					</div>
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">Discount (<span id="discountpercent">0%</span>)
						</p>
						<input type="hidden" id="hidden_discount_percentage" value="" name="discount_percentage" />
					</div>
					<div class="col-md-6 cartvalue" id="discount">
						0.00
					</div>
					<input type="hidden" id="hidden_discount" value="" name="discount_amount" />
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">Payable Total</p>
					</div>
					<div class="col-md-6 cartvalue">
						<span id="PayableTotal" class="paytotal"> 0.00</span>
					</div>
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">Paid</p>
					</div>
					<div class="col-md-6 cartvalue" id="paidvalue"> 0.00
					</div>
					<input type="hidden" name="paidvalue" id="hiddenpaidvalue" value="">
				</div>
				<div class="col-md-12">
					<div class="col-md-6">
						<p class="carttext">Change Given</p>
					</div>
					<div class="col-md-6 cartvalue" id="changevalue">
						0.00
					</div>
					<input type="hidden" name="hiddenchangevalue" value="" id="hiddenchangevalue">
				</div>
				<div class="col-md-12" style="padding:0px;">
					<input type="submit" class="sale" value="Sale" id="salebutton" onclick="saleproductajax();">
					<input type="submit" class="incompletesales" value="Incomplete Sales" id="salebutton"
						onclick="saleproductajax();">
				</div>
			</div>
		</div>
		<!-- calculator -->
		<div class="col-md-6 col-lg-6 " style="padding:0;">
			<div class="col-md-12" style="padding:0;">
				<input type="text" name="answer" value=" " id="result" class="calculatortext answer" />
				<div class="col-md-4" style="padding:0px;height: 296px;">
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
				<div class="col-md-3" style="padding:0px;">
					<input type="button" class="calculatordoller" id="hundred" value="$100"
						onclick="calculatorsum(100); calculatorsecond()">
					<input type="button" class="calculatordoller" value="$50"
						onclick="calculatorsum(50);calculatorsecond();">
					<br />
					<input type="button" class="calculatordoller" value="$20"
						onclick="calculatorsum(20); calculatorsecond();">
					<input type="button" class="calculatordoller" value="$10"
						onclick="calculatorsum(10); calculatorsecond();">
					<br />
					<input type="button" class="calculatordoller" value="X"
						onclick="calculatoraction('X'); calculatorsecond();">
					<input type="button" class="calculatordoller" value="$5"
						onclick="calculatorsum(5); calculatorsecond();">
					<br />
					<input type="button" class="extactcash" value="Exact Cash"
						onclick="calculatoraction('ExactCash'); calculatorsecond();">

				</div>
				<div class="col-md-5" style="padding:0px;">
					<input type="button" class="printrecipt" value="Print Receipt ">
					<input type="button" class="nosale" value="No Sale">
					<br />
					<input type="button" class="clerk" data-toggle="modal" data-target="#clark" value="Clark">
					<input type="button" class="void" onclick="voids();" value="Void">
					<input type="button" class="discount" onclick="discountmodal();" value="Discount">
					<br />
					<input type="button" class="customer" data-toggle="modal" data-target="#customermodal"
						onclick="customerlist();" value="Customer">
					<input type="button" class="manager" data-toggle="modal" data-target="#posmanager" value="Manager">
					<br />
					<input type="button" class="return" value="Return">
					<input type="button" class="refresh" value="Settlement">
					<br />
				</div>
			</div>
			<!-- =================== category part  ================= -->
			<div class="col-md-12 catoverflow" style="padding:0px;">
				<div class="">
					<?php
						$category_list = $db->query("select * from category where status=1 ORDER BY cat_name ASC ");
						foreach ($category_list->getResult() as $value) {
						$cat_name =  $value->caegory_title;
						$cid =  $value->cid;
						//	$products = $db->query("SELECT * from product WHERE cat_id='{$cat_name}'");
						?>
					<div class="categoryimg_text">
						<div style="padding:0;" data-toggle="modal" data-target="#myModal"
							onclick="GetSubCat('<?php echo $cat_name ?>')">
							<p class="btncustom category_name_size">
								<?php echo $value->cat_name  ?>
							</p>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
		<script type="text/javascript">
		</script>
	</div>
</div>
<!-- Modal category and sub category -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="myModalLabel">Showing ..</h4>
			</div>
			<div class="modal-body">
				<div id="categoryajax"></div>
				<script>
					$("ul").click(function (event) {
						var target = $(event.target);
					});

					function subcategoryid(scid) {
						// alert(id);
						$("#loadingimage").show();

						$.post("<?php echo base_url('Sell/subcategoryshow'); ?>/" + scid, function (response) {
							//$('#ajaxcategoryview').html(d);
							$('.modal-body #categoryproductshow').html(response);
							$("#loadingimage").hide();
						});
					}

				</script>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

			</div>
		</div>
	</div>
</div>

<!-- Modal customer -->
<div id="customermodal" class="modal fade" role="dialog">
	<div class="customermargin">
		<!-- Modal content-->
		<div class="modal-content">

			<div class="modal-body">
				<!-- Nav tabs -->
				<ul class="nav nav-tabs" role="tablist">
					<li role="presentation" class="active listtab"><a href="#list" aria-controls="home" role="tab"
							data-toggle="tab">List</a></li>
					<li role="presentation" class="listtab"><a href="#create" aria-controls="profile" role="tab"
							data-toggle="tab">Create</a></li>
				</ul>
				<!-- Tab panes -->
				<div class="tab-content">
					<br />
					<div class="input-group add-on">
						<input class="form-control" placeholder="Search" name="customersearch" id="customersearch"
							type="text">
						<div class="input-group-btn">
							<button class="btn btn-primary" type="submit"><i
									class="glyphicon glyphicon-search"></i></button>
						</div>
					</div>
					<div role="tabpanel" class="tab-pane active customeroverflow" id="list">
						<table class="table table-striped">
							<thead>
								<tr>
									<th width="30%">Name</th>
									<th width="30%">Mobile</th>
									<th width="40%">Email</th>
								</tr>
							</thead>
							<tbody id="customerlist" class="mytable">
							</tbody>
						</table>
					</div>
					<div role="tabpanel" class="tab-pane" id="create">
						<div class="col-md-6">
							<div class="form-group">
								<label for="name">Name:</label>
								<input type="text" class="form-control" id="customername" placeholder="Enter Name">
							</div>
							<div class="form-group">
								<label for="email">Email:</label>
								<input type="email" class="form-control" id="customeremail" placeholder="Enter email">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="mobile">Mobile</label>
								<input type="number" class="form-control" id="customermobile"
									placeholder="Enter Mobile">
							</div>
							<div class="form-group">
								<label for="address">Address</label>
								<textarea class="form-control" rows="2" id="customeraddress"></textarea>
							</div>
							<div class="btn btn-success pull-right" data-dismiss="modal" onclick="createcustomerajax()">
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
<!-- Modal Pos Manager  -->
<div class="modal fade" id="posmanager" role="dialog">
	<div class="modal-dialog-pos">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<div class="main_container">
					<div class="col-md-12 pos_admin_log">
						<?php echo form_open('sell/posmanagerLogin', array('class'=>'form-horizontal', 'style'=>'margin-bottom: 0px !important;')); ?>
						<div class="panel-body">
							<h4 class="text-center"
								style="margin-bottom: 25px; font-size: 25px; font-weight: 700;color: #072535;">Manager
								Log In </h4>
							<?php echo session()->getFlashdata('msg');?>
							<div class="form-group">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<div class="input-group">
										<span class="input-group-addon">
											<i class="fa fa-user"></i>
										</span>
										<input type="text" name="username" value="<?php echo set_value('username'); ?>"
											class="form-control" id="username" placeholder="Username">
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
<!-- Modal clark  -->
<div class="modal fade" id="clark" role="dialog">
	<div class="modal-dialog-clark">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header" style="background: #065d0c;color: white;">
				<h2 class="modal-title text-center"> <?php  echo session()->get('AdminAccessName'); ?></h4>
			</div>
			<style>
				/* .clark th, td {
				border: 1px solid black;
				border-collapse: collapse;
			}
			.clarkrow th, td {
				padding: 5px;
				text-align: left;
			} */
				.clark {
					border: 1px solid #065d0c73;
					padding: 5px;
					width: 40%;
				}

			</style>
			<div class="modal-body">
				<div class="main_container">
					<table style="width:100%;">
						<tbody>
							<tr>
								<th class="clark">ID </th>
								<td class="clark"><?php  echo session()->get('AdminAccessId'); ?></td>
							</tr>
							<tr>
								<th class="clark">Terminal </th>
								<td class="clark"><?php  echo session()->get('terminalnumber'); ?></td>
							</tr>
							<tr>
								<th class="clark">Email </th>
								<td class="clark"><?php  echo session()->get('AdminAccessMail'); ?></td>
							</tr>
							<tr>
								<th class="clark">Sales </th>
								<td class="clark"><?php echo session()->get('salescount')?></td>
							</tr>
							<tr>
								<th class="clark">No Sale </th>
								<td class="clark"></td>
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
</div>
<!-- Modal discount -->
<div id="discountmodal" class="modal fade" role="dialog">
	<div class="modal-sm discountmargin">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="5%"
					onclick="discount(5);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="10%"
					onclick="discount(10);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="20%"
					onclick="discount(20);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="30%"
					onclick="discount(30);">
				<br />
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="40%"
					onclick="discount(40);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="50%"
					onclick="discount(50);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="60%"
					onclick="discount(60);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="70%"
					onclick="discount(70);">
				</br>
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="80%"
					onclick="discount(80);">
				<input type="button" class="btndiscount btn-info" data-dismiss="modal" value="90%"
					onclick="discount(90);">

			</div>
			<script src="<?php echo base_url(); ?>assets/js/discount.js" type="text/javascript"></script>
		</div>
	</div>

	<?php include "footer.php"; ?>
