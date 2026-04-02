
<div style="clear:both"></div>
<div class="row">
<div class="col-md-12 col-sm-12" >
<div class="x_content">                  
<div class="container">
<div class="col-sm-12">			
<div class="col-sm-12" style="padding:0; margin:0">


<style>
  @media print {    
    .printleft {
        display: none !important;
    }
    .nav_menu {
        display: none !important;
    }
    .printhide {
        display: none !important;
    }
 }
</style>

<div class="col-md-12">
<h1 class="row" style="color: #5a5b5f; font-size:17px;"><img src="<?php echo base_url('uploads/images/company/').$companyinfo->logo; ?>" alt="" style="width:120px; height:auto;"> <br/>
<b><?php echo $cname; ?> </b></p>
</div>
<!--------------------------  invoice part --------------->
<div class="col-md-12">
<h1 class="row" style="color: #59607b; font-size:35px;"><b>INVOICE </b></h1>
</div>

<div style="clear:both"></div>
        <address> 
            <?php 
            echo $companyinfo->address;
            ?>
            <br/>
            Email :	<?php echo $companyinfo->email; ?>
                                        
        </address>
</div>
<div class="col-sm-12 row" style="width:100%;">
<div class="col-sm-3 col-md-3" style="width:30%;">
    <h2 style="color: #59607b;"><strong>BILL TO </strong></h2>
    <table width="100%" border="0" cellspacing="1" cellpadding="1">
            <!-------------------- Shipping Information -------------->
            <tbody>
            <tr>
                <td>
                    <strong id="customernamebill"><?php echo ($customerdata)? $customerdata->customername: ''; ?></strong> 
                </td>
            </tr>
            <tr>
                <td>
                <strong id="customeraddress"><?php echo ($customerdata)?$customerdata->customeraddress: ''; ?></strong>  
                </td>
            </tr>									
        </tbody>
        </table>
</div>
<div class="col-sm-3 col-md-3" style="width:30%;">
    <h2 style="color: #59607b;"><strong>SHIP TO </strong></h2>
    <table width="100%" border="0" cellspacing="1" cellpadding="1">
                <!-------------------- Shipping Information -------------->
                <tbody>
                <tr>
                    <td>
                        <strong>&nbsp; </strong> 
                    </td>
                </tr>
                <tr>
                    <td>
                    <strong> Same</strong>  
                    </td>
                </tr>								
            </tbody>
    </table>
</div>
<div class="col-sm-6 col-md-6" style="width:40%;">
<h2 style="color: #59607b;"><strong>INVOICE #<span id="invoiceid"> <?php echo ($invoicedata)? $invoicedata->id : ''; ?></span></strong></h2>
<table width="100%" border="0" cellspacing="1" cellpadding="1">
        <!-------------------- Shipping Information -------------->
        <tbody>
        <tr>
            <td><strong>PAYMENT</strong> </td>
            <td id="paymentdate"><?php echo ($invoicedata)? $invoicedata->date: ''; ?></td>
        </tr>
        <tr>
            <td><strong> P.O.#:</strong></td>
            <td>-- </td>
        </tr>
        <tr>
            <td><strong> DUE DATE:</strong></td>
            <td id="duedata"><?php echo ($invoicedata)? $invoicedata->date: ''; ?> </td>
        </tr>																		
    </tbody>
    </table>
</div>
</div>
</div>					

<div class="responsive">
<table class="table">
    <tr>   
        <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;"> <b> SL </b></th>                                
        <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;"> <b> Description </b></th>                                
        <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;"> <b>Qty</b></th>                                
        <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">  <b>Price </b></th>                                
        <th style="color: #59607b; font-size: 15px; border-top: 1px solid #e03f47; border-bottom: 1px solid #e03f47;">  <b> Amount </b></th> 							
    </tr>
    <tbody id="viewproductdetails">
    <?php
    $i = 1;
        foreach($invoicedataproduct as $key=>$value){ 
            
        if(!empty($value->qty)){
            ?>
    <tr>							
        <td colspan="1"><?php echo $i++; ?></td>
        <td colspan="1"><?php echo $value->productname; ?></td>
        <td colspan="1"><?php echo $value->qty; ?></td>
        <td colspan="1"><?php echo $value->price; ?></td>
        <td colspan="1"><?php echo $value->total; ?></td>
    </tr>
    <?php }} ?>
    </tbody>
    <tr>
        <td colspan="3" style="border-top: 0px solid #ddd;"></td>
        <td colspan="1">Sub Total</td>
        <td colspan="1" id="subtotal"><?php echo ($invoicedata)? $invoicedata->subtotal: ''; ?></td>
    </tr>
    <tr>
        <td colspan="3" style="border-top: 0px solid #ddd;"></td>
        <td colspan="1">GST (TAX)</td>
        <td colspan="1" id="gst"><?php echo ($invoicedata)? $invoicedata->gst : ''; ?></td>
    </tr>
    <tr>
        <td colspan="3" style="border-top: 0px solid #ddd;"></td>
        <td colspan="1">Discount</td>
        <td colspan="1" id="gst"><?php
        if($invoicedata->discount_amount){
            $discount = $invoicedata->discount_amount;
        }else{
            $discount = 0;
        }
        echo ($invoicedata)? $discount : ''; ?></td>
    </tr>
    <tr>
        <td colspan="3" style="border-top: 0px solid #ddd;"></td>
        <td colspan="1" style="border-top: 2px solid #150c0c; font-weight:700">Total</td>
        <?php         
            if($invoicedata){
                if($invoicedata->discount_amount){
                    $discount = $invoicedata->discount_amount;
                }else{
                    $discount = 0;
                }
            
                $totalAmount = (($invoicedata->subtotal + $invoicedata->gst) - $discount);
            }else{
                $totalAmount = 0;
            }
        ?>
        <td colspan="1" id="gst" style="border-top: 2px solid #150c0c; font-weight:700"><?php echo ($invoicedata)? $totalAmount : ''; ?></td>
    </tr>
    <tr>
        <td colspan="3" style="border-top: 0px solid #ddd;"></td>
        <td colspan="1" class="text-success" >Paid Amount</td>
        <td colspan="1" id="paidamount" class="text-success">
            <?php echo ($invoicedata)? $invoicedata->paidvalue : ''; ?>
        </td>
    </tr>
    <?php 
    if($invoicedata){
        if($invoicedata->due_amount){
    ?>
    <tr>
        <td colspan="3" style="border-top: 0px solid #ddd;"></td>
        <td colspan="1" class="text-danger">Due Amount</td>
        <td colspan="1" id="dueamount" class="text-danger">
        <?php 
            echo $invoicedata->due_amount; 
        ?>
        </td>
    </tr>
        <?php }} ?>
</table>


</div>				
</div>
</div>	
</div>

</div>
</form>
</div>

<div class="modal fade detailsmodal" id="exampleModal"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title" id="exampleModalLabel">Invoice Details (<span id="invoiceid"> </span>)</h4>
</div>
<div class="modal-body">
<div id="cuttingPoint">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="col-md-5">
        <img id="logo" src="<?php echo base_url(); ?>uploads/images/company/<?php echo $clogo; ?>" style="width:77%; height: 57px;">
    </div>
    <div class="col-md-7">
        <p id="companyName" style="font-size:24px;font-weight: bold;"><?php echo $cname; ?></p><p style="margin: 0 0 0px;" id="address"><?php echo $cadd; ?></p>
            <p style="margin: 0 0 0px;" id="phoneNumber">Mobile: <?php echo $cmob; ?></p>
            <p style="margin: 0 0 0px;" id="email">Email: <?php echo $cem; ?></p>
    </div>
</div>				

</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
<div class="tab-content">
    <div role="tabpanel" class="tab-pane active customeroverflow" id="ItemTable">
    
        <table class="table table-striped">
            <thead>
                <tr>
                    <th width="60%">Item Name</th>
                    <th width="10%">Qty</th>
                    <th width="15%">Unit Price</th>
                    <th width="15%">Total</th>
                </tr>
            </thead>
            <tbody id="invoiceDetailslist" class="mytable"><tr style="cursor:pointer" data-dismiss="modal">													
            </tbody>
        </table>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-4 col-md-4 col-sm-12"></div>
            <div class="col-lg-8 col-md-8 col-sm-12" style="background: #dbe4ecc2;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <p style="font-size: 20px;font-weight: bold;border-bottom: 1px solid lightgray;padding-bottom: 0px;">Summary</p>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="carttext">Sub total</p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span><span id="subtotal_customer">950.00</span>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="carttext">GST (10%)</p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 cartvalue "> <span><?php echo $currency;?></span>   <span id="gstvalue_customer">95.00</span>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="carttext">Grand Total</p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency;?> </span>   <span id="grandtotalvalue_customer">1045.00</span>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="carttext">Discount (<span id="discountpercent_customter">90</span>%)
                        </p>
                            
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
                    <span><?php echo $currency;?> </span>  <span id="discount_customer">0.00</span>
                    </div>
                    
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="carttext">Payable Total</p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 cartvalue">
                        <span><?php echo $currency;?></span> <span id="PayableTotal_customer" class="paytotal">1045.00</span>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="carttext">Change Given</p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 cartvalue"><span><?php echo $currency; ?></span> <span id="changevalue_customer">0.00</span>
                    </div>
                    
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <h4 class="carttext text-danger" style="margin-top: -5px;">Due Amount</h4>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 text-danger">
                        <h4 style="margin-top: -5px;"><span><?php echo  $currency; ?></span> <span id="dueamount" >500</span></h4>
                    </div>
                    
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-3 col-md-3 col-sm-3">
                        <h5 class="carttext text-success">Paid </h5>
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-9 cartvalue">
                    <table class="table table-bordered">
                            <thead>
                                <tr class="danger">
                                    <td scope="col"  style="padding: 2px 20px;">Date</td>
                                    <td scope="col"  style="padding: 2px 20px;">Amount</td>
                                </tr>
                                <tr class="success">
                                    <td style="padding: 2px 20px;" id="pay_date">00-00-00</td>
                                    <td style="padding: 2px 20px;" id="paidvalue_customer">0.00</td>
                                </tr>
                            </thead>
                            <tbody id="duepaydate">	
                                <tr class="success">
                                    <td style="padding: 2px 20px;">12-06-2018</td>
                                    <td style="padding: 2px 20px;">5000</td>
                                </tr>
                            </tbody>
                            </table>
                    </div>
                    
                </div>


            </div>
        </div>
    </div>
</div>
</div>
<div style="clear:both"></div>
</div>

</div>
</div>
</div>


