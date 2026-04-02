<br/>

<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/docs.css'); ?>">
<style>
    .approvebutton{
        border-radius: 5px;
        z-index: 199;
        position: absolute;
        background: #8bc34a9e;
        width: 87.5%;
        height: 73%;
    }
    .imageApprove{
        margin-top: 115px;
        margin-left: 172px;
    }
</style>
<div class="right_col" role="main">
<div class="clearfix"></div>
<div class="row">
    
<div class="col-md-12 col-sm-12 col-xs-12">
<div class="x_panel">
<?php 
$themValue = $themedata->customeTheme;
$id = $themedata->id;
?>
	<div class="x_title">
		<h2>Theme Settings</h2>
	</div>
	<div class="x_content">
<!------------------------------------ Defult Theme   --------------------------->
    <div class="col-md-6">   
       <form method="post" action="">
        <input type="hidden" value="0" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-info" id="callout-inline-form-width"> 
        <?php if($themValue ==0){ ?>
            <div class="approvebutton">
            <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
            </div>
        <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/defult/home.png'); ?>"/>
           <hr/>
            <h4>Defult Theme</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4">            
                    <div class="screenshot_d">
                        <a href="<?php echo base_url('assets/images/themes/defult/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/defult/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/defult/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/defult/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/defult/screenshot/3.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/defult/screenshot/3.PNG');?>"alt="Screenshorts 3" style="display:none" />
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/defult/screenshot/4.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/defult/screenshot/4.PNG');?>"alt="Screenshorts 4" style="display:none" />
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/defult/screenshot/5.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/defult/screenshot/5.PNG');?>"alt="Screenshorts 5" style="display:none" />
                        </a>                   
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_d a'
                        });
                    </script>

                </div>
                <div class="col-md-4">
                <?php 
                if($themValue == 0){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue == 0)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue == 0)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>
<!------------------------------------ One Theme --------------------------->    
    <div class="col-md-6">
        <form method="post" action="">
        <input type="hidden" value="1" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-danger" id="callout-inline-form-width"> 
        <?php if($themValue == 1){ ?>
            <div class="approvebutton">
            <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
            </div>
        <?php } ?>

            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/1/home.png'); ?>"/>
           <hr/>
            <h4>Theme One</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4"> 
                    <div class="screenshot_1">
                        <a href="<?php echo base_url('assets/images/themes/1/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/1/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/1/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/1/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/1/screenshot/3.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/1/screenshot/3.PNG');?>"alt="Screenshorts 3" style="display:none" />
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/1/screenshot/4.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/1/screenshot/4.PNG');?>"alt="Screenshorts 4" style="display:none" />
                        </a>
                                        
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_1 a'
                        });
                    </script>

                </div>
                <div class="col-md-4">
                    <?php 
                if($themValue == 1){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==1)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==1)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>

    <!------------------------------------ TWO Theme   --------------------------->
    <div class="col-md-6">
      <form method="post" action="">
        <input type="hidden" value="2" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-warning" id="callout-inline-form-width"> 
            <?php if($themValue == 2){ ?>
                <div class="approvebutton">
                <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
                </div>
            <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/2/home.png'); ?>"/>
           <hr/>
            <h4>Theme Two</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4"> 
                    <div class="screenshot_2">
                        <a href="<?php echo base_url('assets/images/themes/2/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/2/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/1/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/2/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>              
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_2 a'
                        });
                    </script>
                </div>
                <div class="col-md-4">
                    <?php 
                if($themValue == 2){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==2)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==2)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>
<!------------------------------------ Three Theme  --------------------------->    
    <div class="col-md-6">
      <form method="post" action="">
        <input type="hidden" value="3" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-info" id="callout-inline-form-width"> 
            <?php if($themValue == 3){ ?>
                <div class="approvebutton">
                <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
                </div>
            <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/3/home.png'); ?>"/>
           <hr/>
            <h4>Theme Three</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4"> 
                    <div class="screenshot_3">
                        <a href="<?php echo base_url('assets/images/themes/3/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/3/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/3/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/3/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>              
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_3 a'
                        });
                    </script>
                </div>
                <div class="col-md-4">
                     <?php 
                if($themValue == 3){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==3)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==3)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>


    <!------------------------------------ Four Theme   --------------------------->
    <div class="col-md-6">
       <form method="post" action="">
        <input type="hidden" value="4" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-defult" id="callout-inline-form-width"> 
            <?php if($themValue == 4){ ?>
                <div class="approvebutton">
                <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
                </div>
            <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/4/home.png'); ?>"/>
           <hr/>
            <h4>Theme Four</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4">                     
                    <div class="screenshot_4">
                            <a href="<?php echo base_url('assets/images/themes/4/screenshot/1.PNG');?>" title="Screenshorts 1">
                            <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                            <img src="<?php echo base_url('assets/images/themes/4/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                            </a>
                            <a href="<?php echo base_url('assets/images/themes/4/screenshot/2.PNG');?>" title="Screenshorts 2">
                                <img src="<?php echo base_url('assets/images/themes/4/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                            </a>                                    
                        </div>
                        <script>
                            new SimpleLightbox({
                                elements: '.screenshot_4 a'
                            });
                        </script>
                </div>
                <div class="col-md-4">
                    <?php 
                if($themValue == 4){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==4)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==4)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>
<!------------------------------------ Five Theme  --------------------------->    
    <div class="col-md-6">
       <form method="post" action="">
        <input type="hidden" value="5" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-warning" id="callout-inline-form-width"> 
            <?php if($themValue == 5){ ?>
                <div class="approvebutton">
                <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
                </div>
            <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/5/home.png'); ?>"/>
           <hr/>
            <h4>Theme Five</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4"> 
                    <div class="screenshot_5">
                        <a href="<?php echo base_url('assets/images/themes/5/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/5/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/5/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/5/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>                                    
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_5 a'
                        });
                    </script>
                </div>
                <div class="col-md-4">
                     <?php 
                if($themValue == 5){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==5)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==5)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>

    <!------------------------------------ Six Theme   --------------------------->
    <div class="col-md-6">
       <form method="post" action="">
        <input type="hidden" value="6" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-info" id="callout-inline-form-width">
            <?php if($themValue == 6){ ?>
                <div class="approvebutton">
                <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
                </div>
            <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/6/home.png'); ?>"/>
           <hr/>
            <h4>Theme Six</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4"> 
                    <div class="screenshot_6">
                        <a href="<?php echo base_url('assets/images/themes/6/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/6/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/6/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/6/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>  
                        <a href="<?php echo base_url('assets/images/themes/6/screenshot/3.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/6/screenshot/3.PNG');?>"  alt="Screenshorts 3" style="display:none" />
                        </a>                                    
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_6 a'
                        });
                    </script>
                </div>
                <div class="col-md-4">
                    <?php 
                if($themValue == 6){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==6)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==6)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>
<!------------------------------------ Seven Theme  --------------------------->    
    <div class="col-md-6">
       <form method="post" action="">
        <input type="hidden" value="7" name="customeTheme"/>
        <input type="hidden" value="<?php echo $id; ?>" name="id"/>
        <div class="bs-callout bs-callout-defult" id="callout-inline-form-width"> 
            <?php if($themValue == 7){ ?>
                <div class="approvebutton">
                <img class="img-rounded imageApprove" width="120" height="120" src="<?php echo base_url('assets/images/approve.png'); ?>">
                </div>
            <?php } ?>
            <img class="img-rounded" width="100%" height="200" src="<?php echo base_url('assets/images/themes/7/home.png'); ?>"/>
           <hr/>
            <h4>Theme Seven</h4> 
            <p>
                Responsive web design simply means making websites that can <b>adapt to the size of the visitor’s viewport. </b>
                The goal is for content to render differently depending on the device or screen size 
                so that visitors have an optimal experience no matter how they access a website.
            </p>
            <div class="row">  
                <div class="col-md-4"> 
                    <div class="screenshot_7">
                        <a href="<?php echo base_url('assets/images/themes/7/screenshot/1.PNG');?>" title="Screenshorts 1">
                        <button type="button" class="btn btn-info btn-sx btn-block outlet">Screenshorts</button>
                        <img src="<?php echo base_url('assets/images/themes/7/screenshot/1.PNG');?>"alt="Screenshorts 1"  style="display:none"/>
                        </a>
                        <a href="<?php echo base_url('assets/images/themes/7/screenshot/2.PNG');?>" title="Screenshorts 2">
                            <img src="<?php echo base_url('assets/images/themes/7/screenshot/2.PNG');?>"  alt="Screenshorts 2" style="display:none" />
                        </a>  
                        <a href="<?php echo base_url('assets/images/themes/7/screenshot/3.PNG');?>" title="Screenshorts 3">
                            <img src="<?php echo base_url('assets/images/themes/7/screenshot/3.PNG');?>"  alt="Screenshorts 3" style="display:none" />
                        </a>                                    
                    </div>
                    <script>
                        new SimpleLightbox({
                            elements: '.screenshot_7 a'
                        });
                    </script>
                </div>
                <div class="col-md-4">
                     <?php 
                if($themValue == 7){ ?>
                    <a  target="_blank" href="<?php echo base_url('index');?>" type="button" class="btn btn-primary btn-sx btn-block">Live Preview</a>
                <?php } ?>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-<?php echo ($themValue ==7)? 'warning':'success'; ?> btn-sx btn-block"><?php echo ($themValue ==7)? '<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>  Activated':"Active"; ?></button>
                </div>
            </div>
        </div>
        </form>
    </div>


</div>
</div>
</div>
</div>
</div>
