<div class="col-md-10">
	<div class="col-md-8" style="padding: 0;">
		<div class="col-md-12" style="padding: 0;">
			<div class="customTableOverall">
				<div class="table-responsive">
					<table class="customTabe" style="width:100%">
						<thead>
							<tr>
								<th>Branch Name</th>
								<th>Sales</th>
								<th>Cost on Sales</th>
								<th>Purchased</th>
								<th>Expences</th>
								<th>Wages</th>
								<th>GST</th>
								<th>Payable GST</th>
								<th>Profit on Sales</th>
								<th>Net Profit</th>
							</tr>
						</thead>
						<tbody class="customBody">
							<tr>
								<td style="text-align:left">CMSN Network</td>
								<td>$10000</td>
								<td>$8000</td>
								<td>$15000</td>
								<td>$5000</td>
								<td>$1000</td>
								<td>$4000</td>
								<td>$1600</td>
								<td>$100</td>
								<td>$100</td>
							</tr>
							<tr>
								<td style="text-align:left">CMSNBD</td>
								<td>$10000</td>
								<td>$8000</td>
								<td>$15000</td>
								<td>$5000</td>
								<td>$1000</td>
								<td>$4000</td>
								<td>$1600</td>
								<td>$100</td>
								<td>$100</td>
							</tr>
							<tr>
								<td style="text-align:left">Technodesk</td>
								<td>$10000</td>
								<td>$8000</td>
								<td>$15000</td>
								<td>$5000</td>
								<td>$1000</td>
								<td>$4000</td>
								<td>$1600</td>
								<td>$100</td>
								<td>$100</td>
							</tr>
							<tr>
								<td style="text-align:left">Bargainshop</td>
								<td>$10000</td>
								<td>$8000</td>
								<td>$15000</td>
								<td>$5000</td>
								<td>$1000</td>
								<td>$4000</td>
								<td>$1600</td>
								<td>$100</td>
								<td>$100</td>
							</tr>
							<tr>
								<td style="text-align:left">CMSN Host</td>
								<td>$10000</td>
								<td>$8000</td>
								<td>$15000</td>
								<td>$5000</td>
								<td>$1000</td>
								<td>$4000</td>
								<td>$1600</td>
								<td>$100</td>
								<td>$100</td>
							</tr>
							<tr>
								<td style="text-align:left">IT Practice</td>
								<td>$10000</td>
								<td>$8000</td>
								<td>$15000</td>
								<td>$5000</td>
								<td>$1000</td>
								<td>$4000</td>
								<td>$1600</td>
								<td>$100</td>
								<td>$100</td>
							</tr>

						</tbody>
					</table>
				</div>
			</div>
			<div>
				<table style="width:100%">

					<tfoot style="text-align:left">
						<tr></tr>
						<tr>
							<td>Total Profit/Loss</td>
							<td>$600</td>
						</tr>
					</tfoot>
				</table>
			</div>
			<div style="margin-top:20px">
				<div class="col-md-8"></div>
				<div class="col-md-4">
					<div class="col-md-6 col-xs-6"><a href="#" class="btn btnCustomcCreate">Create</a></div>
					<div class="col-md-6 col-xs-6"><a href="#" class="btn btnCustomcRemove">Remove</a></div>

				</div>
			</div>
		</div>

		<div class="col-md-12 col-xs-12 initial">
			<?php if(!empty($branchData)){ foreach($branchData as $value){
				// echo "<pre>";
				// print_r($value);

				?>
			<div class="col-md-4 col-xs-12 boxpadding">
				<a href="#" >
					<div class="box">
						<div class="col-md-12 col-xs-12">
							<img src="<?php echo base_url('asset/images/design/2.jpg')?>" alt="">
						</div>
						<div class="col-md-12 col-xs-12" style="padding: 0;">
							<div class="col-md-4 col-xs-4" style="padding: 0;"><span>ID#<?php echo $value->id;?></span></div>
							<div class="col-md-8 col-xs-8" style="padding: 0;">
								<span>Branch Login</span> <br>
								<span>Username #<?php echo $value->username;?></span><br>
								<span>Password#<?php echo $value->pass_hints;?></span>
							</div>
						</div>
						<div class="col-md-12 col-xs-12 address">
							<span>Contact# <?php echo $value->cname;?></span> <br> <br>
							<span><?php echo $value->streetname;?></span><br>
							<span><?php echo $value->state;?> <?php echo $value->postcode;?></span><br>
							<span>Phone <?php echo $value->cmobile;?></span><br>
							<span><?php echo $value->cemail;?></span><br>
							<span><?php echo $value->cwebsite;?></span>
							<br>
						</div>
					</div>
				</a>
			</div>	
			<?php }}?>	  
		</div>
	</div>
	<div class="col-md-4">
		Lorem ipsum dolor sit, amet consectetur adipisicing elit. Numquam sint saepe eveniet error, non, quod
		accusantium corporis, sed suscipit nesciunt maiores exercitationem aut deserunt est reprehenderit architecto.
		Explicabo, obcaecati fugiat!
	</div>

</div>
<!-- /#page-wrapper -->
 
