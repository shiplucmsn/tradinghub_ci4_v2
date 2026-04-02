
function albumModelFunc(id){

	jQuery.ajax({
		type: "POST",
		url: base_url+"WebsiteEditableController/gettingDataAlbumTable/"+id, 
		contentType: "application/json; charset=utf-8",
		dataType: "json",
		success: function (data) {
	
			$("#albumname_h_id").val(data.id);       
			$("#albumname").val(data.title); 

		},
		failure: function (data) {
			alert(data.d);
		}

  });
}


$("#albumUpdateForm").submit(function (event) {  
	event.preventDefault(); 
	axios({
			method: 'post',			
		   url: base_url+"WebsiteEditableController/albumUpdatedata",
			data: new FormData(this),
		})
		.then(function (response) {
			if (response.data == 'success') {
				toastr.success('Album Successfully Updated', {
					timeOut: 2000
				});
				setTimeout(() => {
					location.reload();
				}, 2000);
				$("#albumUpdateForm")[0].reset();
				
			}
		});		 
 
});
	
	
	
	
	
	
	function previewFile(input){
		var file = $("input[type=file]").get(0).files[0];
		if(file){
			var reader = new FileReader();

			reader.onload = function(){
				$("#previewGalleryImg").attr("src", reader.result);
			}
			reader.readAsDataURL(file);
		}
	}

$(document).ready(function(){
	
	$("#galleryUpdateForm").submit(function (event) {  
		 event.preventDefault(); 
		 axios({
				 method: 'post',			
				url: base_url+"WebsiteEditableController/galleryUpdateData",
				 data: new FormData(this),
			 })
			 .then(function (response) {
				 if (response.data == 'success') {
					 toastr.success('Gallery Successfully Updated', {
						 timeOut: 2000
					 });
					 setTimeout(() => {
						 location.reload();
					 }, 2000);
					 $("#galleryUpdateForm")[0].reset();
					 
				 }
			 });		 
	  
	 });
	  

});



	function galleryDataEditFunc(id)
	{	
		jQuery.ajax({
			type: "POST",
			url: base_url+"WebsiteEditableController/gettingDataGalleryTable/"+id, 
			contentType: "application/json; charset=utf-8",
			dataType: "json",
			success: function (data) { 
				console.log(data);
				$("#gallery_h_id").val(data.id);
				$("#gallerytitle").val(data.title);
				$("#gallerydescrition").text(data.details);			
				var photopath=  base_url+''+'uploads/images/website/'+''+data.image;				
				$("#previewGalleryImg").attr("src",photopath);

				
				
				var previousid =data.album_id;
				html='';
				jQuery.ajax({
					type: "POST",
					url: base_url+"WebsiteEditableController/gettingGalleryAlbumData/", 
					contentType: "application/json; charset=utf-8",
					dataType: "json",
					success: function (albumdata) {
						
						for (var i = 0; i < albumdata.length; i++) {

							if(previousid==albumdata[i].id){
								html+=`
									<option selected    value="${albumdata[i].id}">${albumdata[i].title} </option>
								`;
							}else{
								html+=`
									<option  value="${albumdata[i].id}">${albumdata[i].title} </option>
								`;
							}							
						}
						$("#gallerycategory").html(html);	
					}
		
				});
				

			}

		});
	}




function openGalleryNav() {	
    document.getElementById("gallerySidebars").style.width = "25%";
    document.getElementById("body_right_side").style.marginLeft = "25%";
}

function closeGalleryNav() {
    document.getElementById("gallerySidebars").style.width = "0";
    document.getElementById("body_right_side").style.marginLeft = "0";
}
	
$("#gallery-custom").click(function(){ 
	$("#footerConfigurationSidebar").hide(); 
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
	$("#gallerySidebars").show();
  });
  

