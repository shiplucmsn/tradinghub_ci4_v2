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
    <!-- ======================== business search and backround  Developer : Md.Haidar Ali -------------------------------->
    <div class="col-md-12 col-xs-12" style="margin:0;padding:0;">
     
         <div class="col-md-12">
            <div style="clear:both"></div>
                <div style="padding-top:30px">
                <h1 class="text-center">Category Matching Jobs</h1>
                <table class="table">            
                <tbody>                    
                    <tr>
                        <td style="font-weight:600; border-top: 0px"> 10 to 1000 <small>Leads</small></td>
                        <td style="font-weight:600; border-top: 0px"> &nbsp; </td>
                        <td style="font-weight:600; border-top: 0px"> &nbsp; </td>
                        <td style="font-weight:600; border-top: 0px"> &nbsp; </td>
                        <td class="pull-right" style="border-top: 0px"><span >Sort by </span>
                            <select class="form-control" style="width:150px;display: inline;">
                                <option>LATEST</option>
                                <option>TRADING</option>
                                <option>POPULAR</option>
                            </select>
                        </td>                        
                    </tr>
                    
                <?php foreach($businessData as $value){ ?>
                    <tr>
                        <td><?php echo $value->job_title; ?></td>
                        <td>
                           <p><img style="width:20px;" src="https://img.icons8.com/dotty/20/000000/taxi-location.png"/>
                            <?php echo $value->buildingname.", ".$value->labelunit.", ".$value->streetnumber.", ".$value->streetname.", ".$value->state.", ".$value->postcode; ?><br/>
                           <span style="font-weight:600; font-size:15px;"> Web Design</span><br/>
                          <span style="font-size:12px;"> Posted 1h 43m ago</span>
                         </p>
                        </td>
                        <td>
                            <p class="text-center">
                                Aproximated Date to start<br/>
                               <?php echo $value->when_requird; ?>
                            </p>
                        </td>
                        <td>
                            
                                <?php if($value->status == 0){ ?>

                               <p class="text-danger"> <img src="<?php echo base_url("asset_aus_hub/images/newGIF.gif"); ?>" width="50px" /></p>
                               <a class="btn btn-danger" href="<?php echo  base_url("Customerlogin/updateStatus/".$value->id); ?>">Click here for approve?</a>
                                <?php }else{ ?>
                                    <button class="btn btn-primary"> Approved</button>
                                    <!-- Approved -->
                                <?php } ?>
                               
                               <?php //echo $value->when_requird; ?>
                           
                        </td>
                        <td>
                        <a href="<?php echo base_url('customerlogin/leadsDetails/'.$value->id); ?>" class="btn btn-default btn-lg btn-block">Go Details</a>
                       </td>
                    </tr>
                    <?php } ?>

                    
                </tbody>
                </table>
                <?php echo $links; ?>
            </div>

     </div>
    </div>
  

</div>
<div style="clear:both"></div>
