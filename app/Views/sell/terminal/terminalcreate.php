<div >
<?php 
if($terminalUpdate->getNumRows()>0){
	foreach($terminalUpdate->getResult() as $value);
	$terminalid=$value->id;
	$terminalnumber=$value->terminalnumber;
	$terminalname=$value->terminalname;
	$terminalposition=$value->terminalposition;
	$active=$value->active;
 
} 
else{
	$terminalid='';
	$terminalnumber=set_value('username');
	$terminalname='';
	$terminalposition='';
	$active='';
}
?>
	<div class="row">
		<div class="col-lg-12" style="padding-bottom: 9px;margin: 10px 0 15px; border-bottom: 1px solid #eee;">
			<?php echo session()->getFlashdata('successMsg');?>
			<div class="col-md-6">
				<h1 class="">Terminal Information </h1>
			</div>
			<div class="col-md-6">
				<a href="<?php echo base_url('sell/terminallist');?>" class="btn btn-success pull-right"
					style="margin-top: 30px;">Terminal List</a>
			</div>
		</div>
		<!-- /.col-lg-12 -->
	</div>

	<div class="row">
		<div class="col-lg-12 ">
			<div class="panel-body" style="border: 1px solid #93bf9369; border-radius: 10px;margin-bottom: 20px;">
				<?php echo session()->getFlashdata('successMsg');?>
				<?php echo form_open_multipart('');?>
				<div class="col-md-6">
					<div class="form-group">
						<label class="control-label" for="terminal">Termianl Number<span class="required"
								style="color:red;">*</span> </label>
						<input type="number" name="terminalnumber" id="terminal" required
							value="<?php echo $terminalnumber ?>" class="form-control" placeholder='Such as : 1,2,3,4'
							onFocus="this.placeholder=''" onBlur="this.placeholder='Such as : 1,2,3,4'">
					</div>
					<div class="form-group">
						<label class="control-label" for="terminalposition">Terminal
							Position</label>
						<input type="text" value="<?php echo $terminalposition ?>" name="terminalposition"
							id="terminalposition" class="form-control" placeholder='Such as: East,West,North,South'
							onFocus="this.placeholder=''" onBlur="this.placeholder='East,West,North,South'">
					</div>
				</div>
				<div class="col-md-6">

					<div class="form-group">
						<label class="control-label" for="terminalname">Terminal
							Name</label>
						<input type="text" value="<?php echo $terminalname ?>" name="terminalname" id="terminalname"
							class="form-control" placeholder='Such as : A,B,C,D' onFocus="this.placeholder=''">
					</div>
					<div class="form-group">
						<label class="control-label" for="active">Active</label>
						<select name="active" id="active" class="form-control">
							<option value="1" <?php if($active == 1 ){ echo "selected='selected'";}else{ echo " ";} ?>>
								ON</option>
							<option value="0" <?php if($active == 0 ){ echo "selected='selected'";}else{ echo " ";} ?>>
								OFF</option>
						</select>

					</div>
				</div>
				<div class="form-group">
					<div class="col-md-12 col-xs-12">
						<input type="hidden" name="terminalid" value="<?php echo $terminalid; ?>">
						<input type="reset" class="btn btn-danger pull-left" value="Reset">
						<input type="submit" name="registration" class="btn btn-success pull-right" value="Submit">
					</div>
				</div>
				<?php echo form_close();?>
			</div>
		</div>
	</div>
</div>	
