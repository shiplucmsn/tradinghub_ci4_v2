
/*--- Start Navigation Section Section---*/
function customTitleDataEditFunc(id)
{
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataCustomTitleTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {
            // console.log(data);
            
            $('#customTitle_h_id').val(data.id);
            $('#updateCustomTitle').val(data.latest_work_title);
            $('#updateTitleDescrition').val(data.latest_work_description);
           
        },
        failure: function (data) {
            alert(data.d);
        }

});


$("#customTitleUpdateForm").submit(function (event) { 
   
    // alert(123);
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/customTitleUpdatedata",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Custom Title successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("customTitleUpdateForm")[0].reset();
                
            }
        });		 
 
});
 
}



function openCustomTitleNav() {	
    document.getElementById("customTitleSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeCustomTitleNav() {
    document.getElementById("customTitleSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#customTitle-custom").click(function(){ 
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();
    $("#bannerSidebar").hide();
    $("#blogSidebars").hide();
    $("#clientsSidebars").hide();
    $("#footerAddressSidebars").hide();
    $("#footerMapSidebars").hide();
    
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
    $("#footerNavSidebars").hide();
    $("#customTitleSidebars").show();

  });




/*--- End Navigation Section ---*/
