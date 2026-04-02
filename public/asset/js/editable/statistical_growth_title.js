
/*--- Start Mission Section---*/

function statisticalTitleDataEditFunc(id){ 
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataStatisticalTitleTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) { 
            console.log(data);
            
            $('#statisticaltitle_h_id').val(data.id);
            $('#updateStatisticalTitle').val(data.statistical_title);


        },
        failure: function (data) {
            alert(data.d);
        }

}); 
}

$("#statisticalGrowthTitleUpdateForm").submit(function (event) { 
event.preventDefault(); 
axios({
        method: 'post',
        url: base_url+"WebsiteEditableController/statisticalTitleUpdateData",
        data: new FormData(this),
    })
    .then(function (response) {
        if (response.data == 'success') {
            toastr.success('Statistical Title Successfully Updated', {
                timeOut: 2000
            });
            setTimeout(() => {
                location.reload();
            }, 2000);
            $("#statisticalGrowthTitleUpdateForm")[0].reset();
            
        }
    });		 

});



function openStatisticalTitleNav() {	
document.getElementById("statisticalGrowthTitleSidebars").style.width = "25%";
document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeStatisticalGrowthTitleNav() {
document.getElementById("statisticalGrowthTitleSidebars").style.width = "0";
document.getElementById("body_right_side").style.marginLeft = "0";
}

$("#statisticalTitle-custom").click(function(){ 
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    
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
    $("#homeVideoSidebars").hide();
    $("#statisticalProjectSidebars").hide();
    $("#statisticalGrowthTitleSidebars").show();

});

/*--- End Mission Section ---*/
