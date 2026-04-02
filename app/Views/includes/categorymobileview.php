<div class="panel-group" id="accordion">
	<?php
$db = \Config\Database::connect();
	$query_cat = $db->query("select * from category where status=1 order by cat_name asc");
	// echo "<pre>";
	// print_r($query_cat->getResult());

	foreach ($query_cat->getResult() as $row_cat) {
		$cid =  $row_cat->cid;
		//   die;
		$cat_id = $row_cat->caegory_title;


		$cat_name = $row_cat->cat_name;

		$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
		// echo "<pre>";
		// print_r($sub_cat->getResult());
		// die;
		$countdata = count($sub_cat->getResult());

		?>
		<div class="panel panel-default">
			<?php
			if ($countdata > 0) {
				?>
				<div class="panel-heading mobilecategorypointer" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $cid; ?>">
					<h4 class="panel-title">
						<a>
							<?php echo $cat_name ?> <span style="margin-left: 10px;">&#187;</span>
						</a>
					</h4>
				</div>
			<?php } else { ?>
				<div class="panel-heading mobilecategorypointer">
					<h4 class="panel-title">
						<a href="<?php echo base_url('/products/gallery/' . $row_cat->caegory_title); ?>">
							<?php echo $cat_name ?>
						</a>
					</h4>
				</div>
			<?php } ?>

			<div id="collapse<?php echo $cid; ?>" class="panel-collapse collapse ">
				<div class="panel-body mobilecategory">
					<ul>
						<?php
						$sub_cat = $db->query("select * from sub_category where status=1 && cat_id= '{$cat_id}' order by sub_cat_name asc ");
						// echo "<pre>";
						// print_r($sub_cat->getResult());
						foreach ($sub_cat->getResult() as $key => $value) {
							?>
							<li>
								<a href="<?php echo base_url('products/gallery/' . $value->cat_id . '/' . $value->sub_cat_title); ?>">
									<?php echo $value->sub_cat_name; ?>
								</a>
							</li>
						<?php
					} ?>
					</ul>
				</div>
			</div>
		</div>
	<?php
}
?>
</div>
