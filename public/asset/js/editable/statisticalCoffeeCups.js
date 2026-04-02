
/*--- Start ourExpert Section---*/

function previewFile(input){
    var file = $("input[type=file]").get(0).files[0];
    if(file){
        var reader = new FileReader();

        reader.onload = function(){
            $("#previewCoffeCupsImg").attr("src", reader.result);
        }
        reader.readAsDataURL(file);
    }
}
    

function staCoffeeCupsDataEditFunc(id){      
        jQuery.ajax({
            type: "POST",
            url: base_url+"WebsiteEditableController/gettingDataStatisCoffeeCupsTable/"+id, 
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function (data) { 
                
                $('#statiscoffeecups_h_id').val(data.id);
                $('#StatisCoffeeCupsTitle').val(data.coffee_cups);
                $('#statisCoffeeCupsCount').val(data.coffee_cups_count);

                var photopath=  base_url+''+'uploads/images/website/'+''+data.coffee_cups_img;
                $("#previewCoffeCupsImg").attr("src",photopath); 


            },
            failure: function (data) {
                alert(data.d);
            }

    }); 
}

$("#statisCoffeeCupsUpdateForm").submit(function (event) { 
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/statisCoffeeCupsUpdateData",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Statistical Coffee Cups Successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("#statisCoffeeCupsUpdateForm")[0].reset();
                
            }
        });		 
 
});



function openStaCoffeeCupNav() {	
    document.getElementById("statisCoffeeCupsSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeStatisCoffeeCupstNav() {
    document.getElementById("statisCoffeeCupsSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#staCoffeCups-custom").click(function(){ 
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
    $("#footerNavSidebars").hide();
    $("#missionSidebars").hide(); 
    $("#visionSidebars").hide();
    $("#privacySidebars").hide();
    $("#serviceSidebars").hide();
    $("#testimonialSidebars").hide();
	$("#portfolioSidebars").hide();
	$("#workSidebars").hide();
	$("#ourExpertSidebars").hide();
    $("#statisticalGrowthTitleSidebars").hide();
    $("#statisticalProjectSidebars").hide();
    $("#statisCoffeeCupsSidebars").show();

  });

/*--- End ourExpert Section ---*/
