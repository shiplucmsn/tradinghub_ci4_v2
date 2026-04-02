
/*--- Start Navigation Section Section---*/
function footerConfigurationEditFunc(id)
{
    
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDatafooterConfigurationTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {           
            
            $('#f_c_id').val(data.id);
            $('#addressFontSize').val(data.addressFontSize);
            $('#footerLogoHeight').val(data.footerLogoHeight);
            $('#footerLogoWidth').val(data.footerLogoWidth);
            $('#footerLogoWidth').val(data.footerLogoWidth);            
            $('#navigationSize').val(data.navigationSize);
            $('#footerBGColor').val(data.footerBGColor);
            $('#addressColor').val(data.addressColor);
            $('#bottomFooterBGColor').val(data.bottomFooterBGColor);
            $('#bottomFooterColor').val(data.bottomFooterColor);
            $('#navigationColor').val(data.navigationColor);
            $('#bottomFooterTitle').val(data.bottomFooterTitle);
            $('#bottomFooterLink').val(data.bottomFooterLink);

        },
        failure: function (data) {
            alert(data.d);
        }

    });
}


$("#footerConfigurationUpdateForm").submit(function (event) { 
   
    
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/footerConfigurationsUpdatedata",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Footer Configuration successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("footerConfigurationUpdateForm")[0].reset();
                
            }
        });		 
 
});
 
 

function openNavFooterConfiguration () {	
    document.getElementById("footerConfigurationSidebar").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeNavFooterConfiguration() {
    document.getElementById("footerConfigurationSidebar").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#footerConfiguration").click(function(){ 
 
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();$("#bannerSidebar").hide();
    $("#blogSidebars").hide();
    $("#clientsSidebars").hide();
    $("#footerAddressSidebars").hide();
    $("#footerMapSidebars").hide();
    $("#footerNavSidebars").hide();
    $("#missionSidebars").hide();
    $("#ourExpertSidebars").hide();
    $("#visionSidebars").hide();
    $("#privacySidebars").hide();
    $("#serviceSidebars").hide();
    $("#testimonialSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#workSidebars").hide();
	$("#sliderSidebar").hide();
	$("#chooseSidebars").hide();
    $("#footerConfigurationSidebar").show();

  });




/*--- End Navigation Section ---*/
