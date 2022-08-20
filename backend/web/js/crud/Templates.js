/********************* Modal create ************************/
$("#openModal").click(function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-title").text($(this).attr("title"));
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});
/********************* Modal update ************************/
$(document).on("click", ".link_update1", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-title").text("Modificar");
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});

/********************* Submit form ************************/
$(document).on("click", ".saveForm", function(evt){
	$(".modal-body form").submit();
});
$( document ).on("submit", ".modal-body form", function(e){
	e.preventDefault();
	var elm=$(this);
	var myWindow = $("#myModalForm");
	var action=elm.attr("action");
	$.ajax({
		url:action,
		type:"POST",
		contentType:false,
		//data:data,
		data: new FormData( this ),
		processData:false,
		//datatype: 'json',
		cache:false,
		success : function(resp) {
			var id = Number(resp);
			if(!isNaN(id)){
				//$("#alertMain").addClass("");
				$("#alertMain").html('<p class="alert alert-success" role="alert">Gurdado correctamente!<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></p>');
				setTimeout(function(){
					//$("#alertMain").removeClass("alert alert-success");
					$("#alertMain").html("");
				}, 3500);
				elm[0].reset();
				$.pjax.reload({container: "#gridAjaxTemplates"});
				myWindow.modal("hide");
			}
			else{				
				myWindow.find(".modal-body").html(resp);
			}
		},
	});
});

/********************* Modal delete ************************/
$(document).on("click", ".link_delete", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalDel");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.attr("data-href", $(this).attr("href"));
	myWindow.find(".modal-body").html("<p class='alert alert-danger'>¿Estás seguro de eliminar este elemento?</p>");
	myWindow.modal("show");
});
$(document).on("click", ".delItem", function(evt){
	var myWindow = $("#myModalDel");
	//alert(myWindow.attr("data-href"));
	$.post(myWindow.attr("data-href"), {}, function(resp){
		if(resp==1){
			$.pjax.reload({container: "#gridAjaxTemplates"});
			myWindow.modal("hide");
		}
	});
});

/********************* Modal view ************************/
$(document).on("click", ".link_view1", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalView");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});

$(document).on("change", "#fileImage", function(){
	var formData = new FormData();
	formData.append("fileImage", $(this)[0].files[0]);
	var url = $(this).data("url");
	$.ajax({
	    url: url,
	    data: formData,
	    type: "POST",
	    contentType: false,
	    processData: false,
	    // ... Other options like success and etc
		dataType: "json",
		success:function(resp){
			$("#template-imagepath").val(resp.url);
			$("#imageFile").attr("src", resp.url);
		},
		error: function(resp, status){
			//console.log(resp);
			if(resp.status==422){
				$("#errorMessagge").html('<p class="alert alert-danger">'+resp.responseJSON.file[0]+'</p>');
			}
			else{
				alert("Hubo errores en el servidor");
			}
		}
	});
});