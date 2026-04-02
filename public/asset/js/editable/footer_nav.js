
/*--- Start Navigation Section Section---*/
function footerNavDataEditFunc(id)
{
    jQuery.ajax({
        type: "POST",
        url: base_url+"WebsiteEditableController/gettingDataFooterNavTable/"+id, 
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {
            // console.log(data);
            
            $('#footerNav_h_id').val(data.id);
            $('#update_home').val(data.home);
            $('#update_about').val(data.about);
            $('#update_services').val(data.services);
            $('#update_clients').val(data.clients);
            $('#update_gallery').val(data.gallery);
            $('#update_blog').val(data.blog);
            $('#update_contact').val(data.contact);

        },
        failure: function (data) {
            alert(data.d);
        }

});


$("#footerNavUpdateForm").submit(function (event) { 
   
    // alert(123);
    event.preventDefault(); 
    axios({
            method: 'post',
            url: base_url+"WebsiteEditableController/navigationUpdatedata",
            data: new FormData(this),
        })
        .then(function (response) {
            if (response.data == 'success') {
                toastr.success('Footer Navigation successfully Updated', {
                    timeOut: 2000
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);
                $("footerNavUpdateForm")[0].reset();
                
            }
        });		 
 
});
 
}



function openNavFooterNav() {	
    document.getElementById("footerNavSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeFooterNav() {
    document.getElementById("footerNavSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#foooterNav-custom").click(function(){ 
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
    $("#footerNavSidebars").show();

  });




/*--- End Navigation Section ---*/
