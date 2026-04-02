
/*--- Start Navigation Section Section---*/
function footerAddressDataEditFunc(id)
{
   
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataFooterAddressTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {
            console.log(data);
            
            $('#footerAddress_h_id').val(data.id);
            $('#updateFooterAddress').val(data.address1);

        },
        failure: function (data) {
            alert(data.d);
        }

});


$("#footerAddressUpdateForm").submit(function (event) { 
   
    // alert(123);
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/footerAddressUpdatedata",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Footer Address successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("footerAddressUpdateForm")[0].reset();
                
            }
        });		 
 
});
 
}


function openNavFooterAddress() {	
    document.getElementById("footerAddressSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeFooterAddresstNav() {
    document.getElementById("footerAddressSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}


	
$("#footerAddress-custom").click(function(){ 
$("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide();
    $("#menuSidebar").hide();
    $("#aboutSidebar").hide();
    $("#bannerSidebar").hide();
    $("#blogSidebars").hide();
    $("#clientsSidebars").hide();    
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
    $("#footerAddressSidebars").show();

  });




/*--- End Navigation Section ---*/
