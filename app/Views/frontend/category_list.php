 <link rel="stylesheet" href="<?php
$db = \Config\Database::connect(); echo base_url('/assets/css/categorylist.css'); ?>">
   <?php
	$query_cat = $db->query("select * from category where status=1 order by cat_name asc ");
	 
	?>
 <div class="nav-side-menu menuheight6">
 	<div class="menu-list">
 		<ul id="menu-content" class="menu-content collapse out">
			<?php if($customeTheme != 6 && $customeTheme != 7){ ?>
		   <!-- <div class="brand">
 				<a href="<?php //echo base_url('index'); ?>">
 					<img src="<?php //echo base_url('uploads/images/company/' . $clogo); ?>"  alt="<?php echo $cname; ?>" style="width: 70%; padding: 10px;" />
 				</a>
 			</div> -->
 			<i class="fa fa-bars fa-2x toggle-btn" data-toggle="collapse" data-target="#menu-content"></i>
			
			<?php } ?>
 			<?php
				foreach ($query_cat->getResult() as $row_cat) {
					// echo "<pre>";
					// print_r($row_cat);
					$cid =  $row_cat->cid;
					//   die;
					$cat_id = $row_cat->caegory_title;
					$cat_name = $row_cat->cat_name;
					//$cat_name = word_limiter($row_cat[cat_name],2);

					$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
					// echo "<pre>";
					// print_r($sub_cat->getResult());
					$countdata = count($sub_cat->getResult());

					if ($countdata > 0) {
					?>
 						<a>
 					<li data-toggle="collapse" data-target="#products<?php echo $cid; ?>" class="collapsed out categoryback">
 							<?php echo $cat_name ?> <span class="arrow"></span>
						</li>
					</a>
					<?php
					} else { ?>
					<a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>">
 					<li>
 						
 							<?php echo $cat_name ?>
						</li>
					</a>
					<?php
					} ?>
 				<ul class="sub-menu collapse" id="products<?php echo $cid; ?>">
 					<?php
						$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
						// echo "<pre>";
						// // print_r($sub_cat->getResult());
						// $subcat=$sub_cat->sub_cat_title;
						foreach ($sub_cat->getResult() as $key => $value) { ?>
 							<a href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>">
 						<li class="active">
 								<?php echo $value->sub_cat_name; ?>
							</li>
						</a>
 					<?php
					} ?>
 				</ul>
 			<?php
			} ?>
 		</ul>
 	</div>
 </div>
