
<link href="<?php echo base_url('asset/css/pricing2.css'); ?>" rel="stylesheet">

<style>
.searchmobile{display:none;}

.plan-item {
	border: solid 2px #05467E;
    border-radius: 3px;
    background-color: #fff;
    box-shadow: 0 2px 8px 0 rgba(0,0,0,0.14);
    text-align: center;
    border: solid 2px transparent;
    -webkit-transition: border 0.5s ease-out;
    transition: border 0.5s ease-out;
	height: 480px;
}
.plan-details {
    position: relative;
}
.plan-name {
	color: #333E48;
    font-size: 25px;
    font-weight: 700;
    line-height: 37px;
    text-align: center;
    padding-top: 22px;
}
.plan-sillver{
	background-color:#6b787f0f;
}
.plan-sillver:hover{
	border: solid 2px #6B787F!important;
}
.plan-golden{
	background-color:#f9be0033;
}
.plan-golden:hover{
	border: solid 2px #f9be00!important;
}
.plan-premimum{
	background:#05467e1f;
}
.plan-premimum:hover{
	border: solid 2px #204d74!important;
}
.goldensignup{
	background-color: #f9be00;
    border: 1px solid #ffc714;
}
.goldensignup:hover{
	background-color: #f26d3c;
	border: 1px solid #f26d3c;
}
.primumsignup{
	background-color: #204d74;
    border-color: #122b40;
}
.primumsignup:hover{
	background-color: #204d74;
    border-color: #122b40;
}
ul li:hover {background: #dddddd6b;}
</style>

<div class="col-md-12">
<br/>
<!---------------------- Second Column ----------------------->

<!------------------ First Pricing ----------------->
<div class="col-lg-4 col-md-4 col-sm-4">
<form method="get" action="<?php echo base_url("membership/pricingform"); ?>">
<div class="col-md-12 plan-item plan-sillver">
	<div class="plan-details ">        
		<div class="plan-name">SILVER</div>
		<div class="plan-price package-price">            
			<strong class="notranslate number"><span class="notranslate price">$79.99</span></strong>				           
			
		</div>
		<div class="plan-billing-text">            
		Membership / Yearly
		</div>
		<div class="plan-callout-annual">            
				<span>&nbsp;</span>            
		</div>
	</div>
<button type="submit" class="btn btn-primary btn-block"> SILVER MEMBER</button>
<div>                            
<ul class="plan-feature-list">  
	<li class="plan-feature-item" data-feature="summary_collector_white_label_enabled">
		<span class="plan-feature-text ">
			<a>
				 Free Shipping
			</a>
		</span>					
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>
				 1% Discount
			</span>
		</span>		
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>Free Computer breakdown repair 1PC (Once) / Sydney</span>
		</span>		
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>
				Price <strong>$79.99</strong>
				<input type="hidden" name="price" value="79.99"/>
				<input type="hidden" name="package" value="silver"/>
				<input type="hidden" name="type" value="1"/>
			</span>
		</span>		
		</li>
	</ul>
</div>

</div>
<div style="clear:both"></div>
<br/>
<div class="col-md-8 col-md-offset-2">
	<button type="submit" class="btn btn-primary btn-block"> SIGN UP</button>
</div>
</form>
<div style="clear:both"></div>
<br/><br/><br/>
</div>
<!----------------- second Package -------------->
<div class="col-lg-4 col-md-4 col-sm-4">
<form method="get" action="<?php echo base_url("membership/pricingform"); ?>">
<div class="col-md-12 plan-item plan-golden">
	<div class="plan-details ">        
		<div class="plan-name">GOLDEN</div>
		<div class="plan-price package-price">            
			<strong class="notranslate number"><span class="notranslate price">$149.99</span></strong>				           
			
		</div>
		<div class="plan-billing-text">            
		Membership / Yearly
		</div>
		<div class="plan-callout-annual">            
				<span>&nbsp;</span>            
		</div>
	</div>
<button type="submit" class="btn btn-primary btn-block goldensignup"> GOLDEN MEMBER</button>
<div>                            
<ul class="plan-feature-list">  
	<li class="plan-feature-item" data-feature="summary_collector_white_label_enabled">
		<span class="plan-feature-text ">
			<span>
				Shipping Free
			</span>
		</span>					
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>
				2% Discount
			</span>
		</span>		
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>Free Computer breakdown repair 2PC (Once) / Sydney</span>
		</span>		
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>
				Price <strong>$149.99</strong>
				<input type="hidden" name="price" value="149.99"/>
				<input type="hidden" name="package" value="golden"/>
				<input type="hidden" name="type" value="2"/>
			</span>
		</span>		
		</li>
	</ul>
</div>

</div>
<div style="clear:both"></div>
<br/>
<div class="col-md-8 col-md-offset-2">
	<button type="submit" class="btn btn-primary btn-block goldensignup"> SIGN UP</button>
</div>
</form>
<div style="clear:both"></div>
<br/><br/><br/>
</div>

<!------------------------- third Package ------------------>
<div class="col-lg-4 col-md-4 col-sm-4">
<div class="col-md-12 plan-item plan-premimum">
<form method="get" action="<?php echo base_url("membership/pricingform"); ?>">
	<div class="plan-details ">        
		<div class="plan-name">PLATINUM</div>
		<div class="plan-price package-price">            
			<strong class="notranslate number"><span class="notranslate price">$299.99</span></strong>				           
		</div>
		<div class="plan-billing-text">            
		Membership / Yearly
		</div>
		<div class="plan-callout-annual">            
				<span>&nbsp;</span>            
		</div>
	</div>
<button type="submit" class="btn btn-primary btn-block primumsignup"> PREMIMUM MEMBER</button>
<div>                            
<ul class="plan-feature-list">  
	<li class="plan-feature-item" data-feature="summary_collector_white_label_enabled">
		<span class="plan-feature-text ">
			<span>
				Shipping Free
			</span>
		</span>					
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>
				 5% Discount
			</span>
		</span>		
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>Free Computer breakdown repair 4PC (Once) / Sydney</span>
		</span>		
		</li>
		<li class="plan-feature-item" data-feature="summary_multilingual">
		<span class="plan-feature-text ">
			<span>
				Price <strong>$299.99</strong>
				<input type="hidden" name="price" value="299.99"/>
			   <input type="hidden" name="package" value="premimum"/>
			   <input type="hidden" name="type" value="3"/>
			</span>
		</span>		
		</li>
	</ul>
</div>

</div>
<div style="clear:both"></div>
<br/>
<div class="col-md-8 col-md-offset-2">
	<button type="submit" class="btn btn-primary btn-block primumsignup"> SIGN UP</button>
</div>
</form>
</div>


</div>
