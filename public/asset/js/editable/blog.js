
	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewServiceImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	}

$(document).ready(function(){
	
	$("#blogUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/blogUpdatedata",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Blog Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#blogUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});



	function blogDataEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataBlogTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 

				$("#blog_h_id").val(data.id);
				$("#blogtitle").val(data.title);
				$("#blogdescrition").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+data.image;				
				$("#previewBlogImg").attr("src",photopath);

			}

		});
	}




function openBlogNav() {	
    document.getElementById("blogSidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeBlogNav() {
    document.getElementById("blogSidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#blog-custom").click(function(){ 
	$("#footerConfigurationSidebar").hide();
	$("#gallerySidebars").hide();
	$("#homeVideoSidebars").hide();
	$("#menuSidebar").hide();
	$("#aboutSidebar").hide();
	$("#bannerSidebar").hide();
	 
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
	$("#blogSidebars").show();
  });
 
 

