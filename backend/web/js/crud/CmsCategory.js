/********************* Modal create ************************/
$("#openModal").click(function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalForm");
	myWindow.find(".modal-title").text($(this).attr("title"));
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});
/********************* Modal update ************************/
$(document).on("click", ".link_update", function(evt){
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
				$.pjax.reload({container: "#gridAjaxCmsCategory"});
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
			$.pjax.reload({container: "#gridAjaxCmsCategory"});
			myWindow.modal("hide");
		}
	});
});

/********************* Modal view ************************/
$(document).on("click", ".link_view", function(evt){
	evt.preventDefault();
	var myWindow = $("#myModalView");
	//myWindow.find(".modal-title").text("Modificar");
	myWindow.find(".modal-body").load($(this).attr("href"));
	myWindow.modal("show");
});

/********************* Modal view ************************/
$(document).on("keyup", "#cmscategory-title", function(evt){
	$("#cmscategory-url").val(makeSlug($(this).val()));
});

function makeSlug(text) {
	var a = 'àáäâèéëêìíïîòóöôùúüûñçßÿœæŕśńṕẃǵǹḿǘẍźḧ·/_,:;';
	var b = 'aaaaeeeeiiiioooouuuuncsyoarsnpwgnmuxzh------';
	var p = new RegExp(a.split('').join('|'), 'g');

	return text.toString().toLowerCase().replace(/\s+/g, '-')
		.replace(p, function (c) {
			return b.charAt(a.indexOf(c));
		})
		.replace(/&/g, '-y-')
		.replace(/[^\w\-]+/g, '')
		.replace(/\-\-+/g, '-')
		.replace(/^-+/, '')
		.replace(/-+$/, '');
}
function crearURL(slug) {
    // Reemplaza los carácteres especiales | simbolos con un espacio 
    slug = slug.replace(/[`~!@#$%^&*()_\-+=\[\]{};:'"\\|\/,.<>?\s]/g, ' ').toLowerCase();
    // Corta los espacios al inicio y al final del sluging 
    slug = slug.replace(/^\s+|\s+$/gm, '');
    // Reemplaza el espacio con guión  
    slug = slug.replace(/\s+/g, '-');
    // Creo la URL en el campo de texto 'url' 
    return slug;
}