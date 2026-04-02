<style>
    .form-control {
        border: 1px solid #246aa8;
    }
    .searchbutton input[type=submit] {
        cursor: pointer;
        background: #777;
        color: #ffffff;
    }

</style>
<div class="frontend_content">
<div class="slider-page"></div>
<div class="col-md-12 col-xs-12" style="margin:0;padding:0;">    
        <div class="col-md-12"><br/>
        <div class="row">
           
            <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29565.918504395035!2d90.21776293599183!3d22.135893868806342!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30aa93f0c6bcdf9d%3A0x93a6c5d820912f96!2z4KaG4Kau4Kak4Kay4KeA!5e0!3m2!1sbn!2sbd!4v1605424944273!5m2!1sbn!2sbd" width="100%" height="350" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe> -->
            <iframe src="<?php echo $businessdata->cmap; ?>" width="100%" height="350" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>
        
        <div style="clear:both"></div>
        <div class="col-md-12">
            <div style="padding-top:30px">
            <table class="table">            
            <tbody>
                <tr>
                    <td style="font-weight:600; font-size:20px; border-top: 0px"> BARNATALE<br/>
                    Location: <?php echo $businessdata->buildingname.", ".$businessdata->labelunit.", ".$businessdata->streetnumber.", ".$businessdata->streetname.", ".$businessdata->state.", ".$businessdata->postcode; ?>
                    </td>
                    <td style="font-weight:600; border-top: 0px"> 
                    Job Details<br/>
                    <?php echo $businessdata->job_details; ?>
                    </td>
                    <td style="border-top: 0px"><span >When Required </span><br/>
                        <?php echo $businessdata->when_requird; ?>
                    </td>
                    <td style="border-top: 0px">
                    <span >Notes </span><br/>
                        <?php echo $businessdata->notes; ?>
                    </td>                        
                </tr>
            </tbody>
            </table>

            <table class="table">            
            <tbody>
                    <tr>
                    <td style="font-weight:600; border-top: 0px"> Mobile Phone<br/>
                     <?php echo $businessdata->mobile; ?>
                    <hr/>
                    Email Address <br/> <?php echo $businessdata->email_address; ?>
                    </td>
                    
                    <!-- <td style="border-top: 0px"><span >Quotation Cost: $<?php //echo $businessdata->quotation_cost; ?> </span>
                    </td>
                    <td style="border-top: 0px"><span >Estimited Quotation Amount:  <?php //echo $businessdata->estimate_quotation_amount; ?></span>
                    </td> -->
                    <td style="border-top: 0px"><span >
                        <input type="text" name="quotation_amount" class="form-control input-lg" placeholder="Enter Quotation Amount Here"/>
                        <br/>
                        <button class="btn-block btn-primary btn-lg">SEND QUOTATION</button>
                    </td>
                    <td style="border-top: 0px">
                    <span ><input type="checkbox" name="gst_inclusive"/> </span>
                        GST Inclusive
                    </td>                        
                </tr>
            </tbody>
            </table>
        </div>
        </div>
    </div>
</div>
</div>
<div style="clear:both"></div>
