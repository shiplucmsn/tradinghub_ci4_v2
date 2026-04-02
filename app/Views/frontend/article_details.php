<br/>
<br/>
<div class="container-fluid" >
	<div class="col-md-12 text-justify">
		<?php if($articledetails['headline']){?>
		<h2>
			<?php echo stripslashes($articledetails['headline']);?>
		</h2>
		<p>
			<?php echo stripslashes($articledetails['details']);?>
		</p>
		<?php 
    }
    else{
        echo '<h2>'.$title.'</h2>';
        echo '<h2 style="color:#f00; text-align:center; margin:5%;">No Data Found</h2>';
    } 
    ?>
	</div>
</div>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
 
