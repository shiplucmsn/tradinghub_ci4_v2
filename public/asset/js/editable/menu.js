$(document).ready(function(){
        
    $("#homeedit").click(function(){
        var data=  $("#homeedit").text();
        $.ajax({
        type: "post",
        url: base_url+"WebsiteEditableController/homefunction/" + data,          
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function (data) {
                      
            if (data == true) {
                toastr.success(' success fully Updated', {
                    timeOut: 3000
                });
                
            }

        }
    });
    
    });
        
});

function menueditable(id){
// alert(123);
jQuery.ajax({
    type: "POST",
    url: base_url+"WebsiteEditableController/gettingDataMenuEditable/"+id, 
    contentType: "application/json; charset=utf-8",
    dataType: "json",
    success: function (data) {     
    
        // console.log(data);

        $("#menu_h_id").val(data.id);   

        $("#ehome").val(data.home);
        $(".ehome").text(data.home);

        $("#eabout").val(data.about);
        $(".eabout").text(data.about);

        $("#eservices").val(data.services);
        $(".eservices").text(data.services);

        $("#eblog").val(data.blog);
        $(".eblog").text(data.blog);

        $("#egallery").val(data.gallery);
        $(".egallery").text(data.gallery);

        $("#econtact").val(data.contact);
        $(".econtact").text(data.contact); 
        $("#eclients").val(data.clients);     
        $(".eclients").text(data.clients);  
        
        $("#mobileNumber").val(data.mobile_number);
        $("#menuSize").val(data.menuSize);     
        $("#header_bg_Color").val(data.header_bg_Color);     
        $("#menuColor").val(data.menuColor);     
        $("#menuHoverColor").val(data.menuHoverColor);     
        $("#menuHover_bg_Color").val(data.menuHover_bg_Color);     
        $("#menu_bg_Color").val(data.menu_bg_Color); 
        

    },
    failure: function (data) {
        alert(data.d);
    }

});

}


$("#menuUpdateForm").submit(function (event) {

event.preventDefault(); 
axios({
        method: 'post',
        url: base_url+"WebsiteEditableController/menuUpdateData",
        data: new FormData(this),
    })
    .then(function (response) {
        
        if (response.data == 'success') {
            toastr.success('Menu successfully Updated', {
                timeOut: 2000
            });
        
            setTimeout(() => {
                location.reload();
            }, 10000);
        
            $("#menuUpdateForm")[0].reset();
            
        }
        
        
    }); 
    
});

function openNavForMenu() {
    
    document.getElementById("menuSidebar").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";

}

function closeNavForMenu() {
    document.getElementById("menuSidebar").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}

$("#menu-custom").click(function(){
    $("#footerConfigurationSidebar").hide();
    $("#gallerySidebars").hide();
    $("#homeVideoSidebars").hide(); 
    $("#aboutSidebar").hide();
    $("#bannerSidebar").hide();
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
    $("#menuSidebar").show();
  });