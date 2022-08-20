$(document).on("click", ".itemProduct", function(evt){
	evt.preventDefault();
	
	var myWindow = $("#detailProductView");
	myWindow.find(".modal-title").text($(this).attr("title"));
	myWindow.find(".modal-body").load($(this).attr("href"), function( response, status, xhr ) {
		if ( status == "success" ) {
	  		myWindow.modal("show");
	  	}
	  	else{
	  		alert("Hubo un error en el servidor.!");
	  		/*elm.addClass("alert-danger").find("span").html("Hubo un error en el servidor.");
	  		setTimeout(function(){
	  			elm.removeClass("alert-danger");
	  			elm.css("display", "none");
	  		}, 3000);*/
	  	}
	  	//$("#loadingBox").css("display", "none");
	});
});