<div class="container-fluid">
		<?php 
			$b_cat_id =$this->input->get('b_cat_id');
			$b_s_cat_id =$this->input->get('b_s_cat_id');
			$postcode =$this->input->get('postcode');

		?>
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="col-md-12">
			<div class="col-md-6"> 
				<h2>Total Business Email (<?php echo count($this->Index_model->businessListEmail());?>)</h2>			 
			</div>
			<?php if($b_cat_id || $postcode){?>
				<div class="col-md-6">
						<a href="<?php echo base_url('admin/exportBusinessEmail/'.$b_cat_id.'-'.$b_s_cat_id.'-'.$postcode )?>"
							class="btn btn-link btn-float has-text pull-right">
							<i class="glyphicon glyphicon-download"></i>Export Business Email</a>		
				</div>
			<?php }else{?>
				<div class="col-md-6">
					<a href="<?php echo base_url('admin/exportTableFromdatabase/'.'businessEmail')?>"
						class="btn btn-link btn-float has-text pull-right">
						 <i class="glyphicon glyphicon-download"></i>Export Business Email</a>		
				</div>
			<?php }?>
		
		</div>
	
		<div class="col-md-12">
			<form action="<?php echo base_url('admin/allbusinesslistEmail/');?>" method="get"
				accept-charset="utf-8">
				<div class="form-group col-md-4" style="padding:0">
					<label class="control-label">Business Category</label>
					<select class="form-control" name="b_cat_id" onchange="getbuscatID(this.value);">
					<option value="">Select Business Category</option >
						<?php foreach($cld_job_category as $value){?>
						<option value="<?php echo $value->id;?>" <?php if($value->id==$b_cat_id){echo 'selected';}?> ><?php echo $value->category_name;?></option>
						<?php }?>
					</select>
				</div>			
				<div class="form-group col-md-4" style="padding:0">
					<label class="control-label">Business Sub Category </label>
					<select   class="form-control" name="b_s_cat_id" id="showcatData">
						<option value="">Select Business  Sub Category</option >
						<?php foreach($b_s_categoryData as $value){?>
						<option value="<?php echo $value->id?>" <?php if($value->id==$b_s_cat_id){echo 'selected';}?> ><?php echo $value->sub_category_name;?></option>
						<?php }?>
					</select>
				</div>
				<div class="form-group col-md-2" style="padding:0">
					<label class="control-label">Post Code</label>
					<input type="text" class="form-control" value="<?php if($postcode){echo $postcode;}?>" name="postcode">
					
				</div>
				<div class="form-group col-md-2" style="padding:0"> 			 				
					<button type="submit" style="margin-top:23px;"  class="btn btn-success" > <i class="fa fa-search"></i> Search</button>
				</div>
			</form>

		</div>
		<div class="col-md-12">
			<div class="table-responsive">
				<table class="customtable">
					<thead>
						<tr>
							<th style="width:5%">SI</th>
							<th style="width:10%">Bus Name</th>
							<th style="width:10%">Category</th>
							<th style="width:10%">Subcategory</th>
							<th style="width:10%">ABN</th>
							<th style="width:10%">Email</th>
							<th style="width:10%">Mobile</th>
					
							<th style="width:10%">Address</th>
							<th style="width:10%">Webstie</th>
							<th style="width:5%">Post Code</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$i=0;
							foreach($allbusinesslist as $value):
							$id=$value->id; 														
							$i++;
	
						?>
						<tr>
							<td  ><?php echo $i;?></td>
							<td  ><?php echo $cname=$value->cname;; ?></td>
							<td  ><?php echo $value->category_name; ?></td>
							<td  ><?php echo $value->sub_category_name; ?></td>
							<td  ><?php echo $value->abn; ?></td>
							<td class="text-center"  ><?php echo $value->cemail; ?></td>
							<td  ><?php echo $value->cmobile; ?></td>
						
							<td  ><?php echo $value->streetname; ?></td>

							<td ><?php echo $value->cwebsite; ?></td>
							<td><?php echo $value->postcode; ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

		
			</div>
		</div> 
		<div style="clear:both"></div>
		<div class="row pull-right">

			<?php echo $links  ?>
		</div>
	</div>
</div>

<script>
	// ********************************************************
	// *            getbuscatID                    *
	// ********************************************************
	function getbuscatID(id) { 
		
		$.ajax({
			type: "POST",
			url: "<?php echo base_url('Employee/getsubCatData'); ?>/"+id,
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success : function(data){
				// console.log(data)
			var html = ''; 
			for(var i=0; i<data.length; i++){
				html += '<option value="'+ data[i].id+'">'+data[i].sub_category_name+'</option>';
			}
			$('#showcatData').html(html);
			}
		});
	}

 
</script>
<style> 

/* .customtable thead th{ 
	text-align:center;
} */
.customtable tbody tr{
	border-top: 1px solid #13111140;
	height: 50px; 
}
 
</style>
