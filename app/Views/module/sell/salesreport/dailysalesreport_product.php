<div>
<br>
<a href="<?php echo base_url("sell/dailysalesreport"); ?>" class="btn-sm btn-info"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Back </a>
	<div class="row">
		<div class="col-md-3">
		    <p style="font-size:17px; font-weight:700;">Total Amunt: <span class="text-success"><?php echo round($dailyreportsum->totolAmount, 2); ?></span>,<br/>
			Total Qty: <span class="text-success"><?php echo round($dailyreportsum->totolQty, 2); ?></span></p>
			<?php 
			$from_date=$this->input->get('from_date');
			$to_date=$this->input->get('to_date');
			?>
			<a href="<?php echo base_url('sell/dailysalesreportprintProduct?from_date='.$from_date.'&to_date='.$to_date.'&serarchValue='.$this->input->get('serarchValue')); ?>"
				class="btn btn-primary"> <span class="glyphicon glyphicon-print"></span> Print</a><br/>			
		</div>
		<div class="col-md-9">
			<table width="100%" style="margin-top:-4px">
				<tr>
					<form action="<?php echo base_url('sell/dailysalesreportProduct');?>" method="get" accept-charset="utf-8">
						<td style="width:38%">
							<input name="serarchValue" autocomplete="off" value="<?php echo $this->input->get('serarchValue'); ?>" class="form-control" type="text" 
								placeholder="Product, Category, Sub Category" />
						</td>
						<td style="width:25%">
							<input name="from_date" autocomplete="off" value="<?php echo $from_date; ?>" class="form-control date-picker"  type="text" 
								placeholder="Search From Date" />
						</td>
						<td style="width:25%">
							<input name="to_date" autocomplete="off" value="<?php echo $to_date; ?>"	class="form-control date-picker"  type="text" id="to_date"
								placeholder="Search To Date">
						</td>
						<td style="width:12%">
							<input type="submit" class="btn btn-success" value="Search" />
						</td>
					</form>
				</tr>
			</table>
		</div>
	</div>
	<br>
	<div class="row">
	<div class="table-responsive">	
			<table class="table  table-striped">
				<thead>
					<tr>
						<th>SL</th>
						<th>Name</th>
						<th>Category</th>
						<th>Sub Category </th>
						<th>Qty</th>
						<th>Total</th>
						<th>Date</th>
					</tr>
				</thead>
				<tbody class="salesInvoice">
                    <?php  	
                    $uri = $this->uri->segment(3);				
					   $i = 0;
					//    print "<pre>";
					//    print_r($salesList);
						foreach($salesList as $key=>$value) { 
							$i++;	
							if($value->totalQty>0){						
					?>
					<tr class="getSalesData">
						<td><?php echo $uri+$i; ?></td>
						<td><?php echo $value->productname; ?></td>
						<td><?php echo $value->cat_id; ?></td>
						<td><?php echo $value->sub_cat_id; ?></td>
						<td><a data-toggle="modal" data-target=".invoiceshowmodal" onclick="invoiceshowmodal(<?php echo $value->product_id; ?>,'<?php echo $value->productname; ?>','<?php echo $value->date; ?>')"><?php echo $value->totalQty; ?></a></td>
						<td><?php echo $this->currency;?><span><?php echo round($value->totalprice, 2); ?></td>		
                        <td><?php echo $value->date; ?></td>				
					</tr>
					<?php } } ?>
				</tbody>
			</table>
			<p><?php echo $links; 
			 $from_date= $this->input->get('from_date');
			 $to_date=$this->input->get('to_date');
			 $keywords=$this->input->get('serarchValue');
			
			?></p>
			<script>
				function invoiceshowmodal(id, name,date){
					//alert(id);
					$("#productnamemodal").text(name);
					$.post("<?php echo base_url('sell/dailysalesreportProductAjax'); ?>",{'id':id,'datevalue':date,'keywords':"<?php echo $keywords; ?>"},function(res){
						obj = JSON.parse(res);
						HTML = '';
						obj.forEach(function(value,index){
							if(value.qty>0)
							HTML +=`<tr>
								<th scope="row">${index+1}</th>
								<td>${value.sell_id}</td>
								<td>${value.qty}</td>
							</tr>`;
						})
						$("#invoicevalue").html(HTML);
					})
				}
			</script>
			<div class="modal fade invoiceshowmodal" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">			
				<div class="modal-body">
					<h1 id="productnamemodal">---</h1>
			    	<table class="table">
						<thead>
							<tr>
							<th scope="col">#</th>
							<th scope="col">Invoice</th>
							<th scope="col">Qty</th>
							</tr>
						</thead>
						<tbody id="invoicevalue">
							<tr>
								<th scope="row">1</th>
								<td>245</td>
								<td>654</td>
							</tr>
							<tr>
								<th scope="row">2</th>
								<td>2145</td>
								<td>9855</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger btn-secondary" data-dismiss="modal">Close</button>
				</div>
				</div>
			</div>
			</div>
		</div>
	</div>
</div>
