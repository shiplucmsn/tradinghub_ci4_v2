<div  >
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_content">
					<div class="col-md-12" style="padding:0px;">
						<div class="col-md-2">
							<?php
$db = \Config\Database::connect(); 
								$getCatid =$this->input->get('getCatid');
								$subCatid =$this->input->get('SubCatid');
								$db->from('category');
								$db->order_by("cat_name", "asc");
								$categoryData = $db->get(); 
							?>
						<a style="margin-top: 23px;" href="<?php echo base_url('sell/categorysalesreportprint?getCatid='.$getCatid.'&SubCatid='.$subCatid);?>"
							class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a>
						 </div>
						<form action="<?php echo base_url('sell/categorysalesreport');?>" method="get"
							accept-charset="utf-8">
							<div class="col-md-4">
								<div class="form-group">
									<label for="sel1">Category</label>
									<select class="form-control" onchange="Getcatdata(this.value);" id="cat_title_id" name="getCatid" style="background: #e8f5e9; padding: 5px 0px;">
										<option value="">All</option>
										<?php foreach($categoryData->getResult() as $value){
											$caegory_title_id= $value->caegory_title;
											$cat_name= $value->cat_name;
											if($getCatid == $caegory_title_id){
										?>
										<option selected value="<?php echo $caegory_title_id ?>"><?php echo  $cat_name;?></option>
										<?php }else{ ?>
											<option value="<?php echo $caegory_title_id ?>"><?php echo  $cat_name;?>
										</option>
										<?php } } ?>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="sel1">Sub Category</label>
									<select class="form-control" id="subcatshow" name="SubCatid" style="background: #e8f5e9; padding: 5px 0px;">
									 <?php if($subCatid){ ?>
									 <option value="<?php echo $subCatid; ?>"> <?php echo $subCatid; ?></option>
									 <?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-2">
								<input type="submit" class="btn btn-success" value="Search" style="margin-top:23px;" />
							</div>
						</form>
					</div>
					<div class="col-md-12">
						<table class="table table-striped">
							<thead>
								<tr>
									<th>Invoice#</th>
									<th>Category</th>
									<th>Sub Category</th>
									<th>Price</th>
									<th>QTY</th>
									<th>Total</th>
									<th>Date</th>

								</tr>
							</thead>
							<tbody class="salesInvoice">
								<?php  
									$pricesum=0;
									$totalsum=0;
									foreach($categorySaleReportList as $value) {
										// echo "<pre>";
										// print_r($value);
									$pricesum+=$value->price;
									$totalsum+=$value->total;;
									$sell_id= $value->sell_id;
									$cat_name=$value->cat_name;
									$sub_cat_name= $value->sub_cat_name;
									$qty=	 $value->qty;
									$price=	 $value->price;
									$total= $value->total;
									$date= $value->date;
								?>
								<tr>
									<td><?php echo $sell_id; ?></td>
									<td><?php echo $cat_name; ?></td>
									<td><?php echo $sub_cat_name; ?></td>
									<td><?php echo $this->currency;?> <?php echo $price; ?></td>
									<td><?php echo $qty; ?></td>
									<td><?php echo $this->currency;?> <?php echo $total; ?></td>
									<td><?php echo $date; ?></td>
								</tr>
								<?php } ?>
							</tbody>
							<tfoot>
								<tr>
									<td colspan="3">Total</td>
									<td  style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?><span><?php echo $pricesum; ?></span></td>
									<td style="font-size: 14px;font-weight:600;"><?php echo $this->currency;?><span><?php echo $totalsum; ?></span></td>
									<td colspan="2"></td>
								</tr>
							</tfoot>
						</table>
						<p><?php echo $links; ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	function subTotalInvoice() {
		var x = document.getElementsByClassName("getSalesData");
		var subTotal = 0;
		for (var i = 0; i < x.length; i++) {
			var sTotalss = x[i].cells[4].innerHTML;
			var sTotal = sTotalss.replace("$", "");
			const ssTotal = parseFloat(sTotal, 2);
			subTotal = subTotal + ssTotal;
		}
		var s = parseFloat(subTotal).toFixed(2)
		$('.subTotalInvoice').text(s);
	}
	window.onload = subTotalInvoice;


	// ********************************************************
	// *                     Getcatdata                        *
	// ********************************************************
	function Getcatdata(cid) {
		
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('sell/GetSubCat'); ?>/" + cid,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
			var html = ''; 
			for(var i=0; i<data.length; i++){
				html += '<option value="'+ data[i].sub_cat_title+'">'+data[i].sub_cat_name+'</option>';
			}
			$('#subcatshow').html(html);
			}
		});
	}

	// ********************************************************
	// *                    date time picker                  *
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
	// *                    Sales Invoice search              *
	// ********************************************************

	$(document).ready(function () {
		$("#salesInvoiceSearch").on("keyup", function () {
			var value = $(this).val().toLowerCase();
			$(".salesInvoice tr").filter(function () {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			});
		});

	});

</script>
