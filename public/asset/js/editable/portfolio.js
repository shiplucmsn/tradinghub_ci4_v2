
	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewPortfolioImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	} 



$(document).ready(function(){
	
	$("#portfolioUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/portfolioUpdatedata",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Portfolio Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#portfolioUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});

	function portfolioDataEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataPortfolioTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 

				console.log(data);

				$("#portfolio_h_id").val(data.id);
				$("#portfoliotitle").val(data.title);
				$("#portfolio_link").val(data.link);
				$("#portfoliodescrition").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+data.image;				
				$("#previewPortfolioImg").attr("src",photopath);

				// alert(data.name);		
				
				

			}

		});
	}




function openPortfolioNav() {	
    document.getElementById("portfolioSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closePortfolioNav() {
    document.getElementById("portfolioSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#portfolio-custom").click(function(){ 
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
	$("#ourExpertSidebars").hide();
	$("#visionSidebars").hide();
	$("#privacySidebars").hide(); 
	$("#testimonialSidebars").hide();
	$("#serviceSidebars").hide();
	$("#workSidebars").hide();
	$("#sliderSidebar").hide();
	$("#chooseSidebars").hide();
	$("#portfolioSidebars").show();
  });
 
 

