
/*--- Start Navigation Section Section---*/
function footerMapDataEditFunc(id)
{
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataFooterMapTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {
            // console.log(data);
            
            $('#footerMap_h_id').val(data.id);
            $('#updateFooterMap').val(data.maplink);

        },
        failure: function (data) {
            alert(data.d);
        }

});


$("#footerMapUpdateForm").submit(function (event) { 
   
    // alert(123);
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/footerMapUpdatedata",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Footer Map successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("footerMapUpdateForm")[0].reset();
                
            }
        });		 
 
});
 
}


function openNavFooterMap() {
	
    document.getElementById("footerMapSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeFooterMapNav() {
    document.getElementById("footerMapSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#foooterMap-custom").click(function(){ 
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();
    $("#bannerSidebar").hide();
    $("#blogSidebars").hide();
    $("#clientsSidebars").hide();
    $("#footerAddressSidebars").hide(); 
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
    $("#footerMapSidebars").show();

  });




/*--- End Navigation Section ---*/
