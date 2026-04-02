 
 
<div class="row">
	<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
        <div  class="buttoniconone dashboard-stat2">
            <div class="col-md-8">
                <h3 class="font-yellow-gold"><?php echo $todayssmscount; ?></h3>
                <small>Daily SMS</small>
            </div>
            <div class="col-md-4">
               <img src="<?php echo base_url('assets/icons/sms.png')?>" alt="clark_list"	style="height:70px;">
            </div>             
		</div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
        <div  class="buttoniconone dashboard-stat2">
            <div class="col-md-8">
                <h3 class="font-yellow-gold"><?php echo $totalsmscount;?></h3>
                <small>Total SMS</small>
            </div>
            <div class="col-md-4">
               <img src="<?php echo base_url('assets/icons/sms.png')?>" alt="clark_list"	style="height:70px;">
            </div>             
		</div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6" style="padding:5px;">
        <div  class="buttoniconone dashboard-stat2">
            <div class="col-md-8">
                <h4 class="font-yellow-gold"><?php echo $getsmsbalance?></h4>                
            </div>
            <div class="col-md-4">
               <img src="<?php echo base_url('assets/icons/sms.png')?>" alt="clark_list"	style="height:70px;">
            </div>             
		</div>
    </div>
</div>
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 quicks" style="">
		<div class="text-center quicklink"> Quick Links</div>
	</div>
</div>
<?php echo view($quicklink);?>

 
 <style>
    .font-yellow-gold {
        color: #ff8800!important;
    }
    .dashboard-stat2 {
        border-radius: 4px;
        background: #fff;        
        height: 120px;
    }
 </style>
