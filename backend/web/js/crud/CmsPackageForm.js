/********************* Modal view ************************/
$(document).on("keyup", "#cmspackage-title", function(evt){
	$("#cmspackage-url").val(makeSlug($(this).val()));
});

$(document).on("blur", "#descriptiontj, #descriptiontr", function(){
	//alert($(this).val());
	var paymentData = $("#paymentData").data("payment");
	var transactioId = parseInt($(this).parent().parent().prev().find("input").val());
	paymentData.paymentAttr = '{"transactioId":'+transactioId+', "description":"'+$(this).val()+'"}';
	$("#paymentData").attr("data-payment", JSON.stringify(paymentData));
	console.log(paymentData);
});

var modalDelete;
$(document).on("click", ".deleteItem", function(){
	//alert($(this).val());
	modalDelete = $(this).parent();
	var paymentData = $(this).parent().data("section");
	//var transactioId = parseInt($(this).parent().parent().prev().find("input").val());
	//paymentData.paymentAttr = '{"transactioId":'+transactioId+', "description":"'+$(this).val()+'"}';
	$("#paymentData").attr("data-payment", JSON.stringify(paymentData));
	console.log(paymentData);
	$("#myModalDel").modal("show");
});
$(document).on("click", ".deleteItemAccept", function(){
	modalDelete.remove();
	$("#myModalDel").modal("hide");
});

$(document).on("keyup", ".itemTitle", function(){
	var sectionItem = $(this).parent().data("section");
	sectionItem.title = $(this).val();
	$(this).parent().attr("data-section", JSON.stringify(sectionItem));
	console.log(sectionItem);
	//totalPayment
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

CKEDITOR.config.filebrowserUploadUrl= '/api/v1/upload-file';
CKEDITOR.config.filebrowserImageUploadUrl= '/api/v1/upload-file';
/*CKEDITOR.config.toolbarGroups = [
		{ name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
		{ name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
		{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
		{ name: 'forms', groups: [ 'forms' ] },
		{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
		{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
		{ name: 'links', groups: [ 'links' ] },
		{ name: 'insert', groups: [ 'insert' ] },
		{ name: 'styles', groups: [ 'styles' ] },
		{ name: 'colors', groups: [ 'colors' ] },
		{ name: 'tools', groups: [ 'tools' ] },
		{ name: 'others', groups: [ 'others' ] },
		{ name: 'about', groups: [ 'about' ] }
	];*/

CKEDITOR.config.removeButtons = 'Save,NewPage,ExportPdf,Preview,Print,Cut,Copy,Paste,PasteText,PasteFromWord,Find,Replace,SelectAll,Scayt,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,Templates,Undo,Redo';
CKEDITOR.config.removePlugins = 'easyimage, cloudservices';

/*document.querySelector(".contentSection").addEventListener("input", function() {
    console.log("input event fired");
}, false);*/

/*const elem = document.querySelector(".contentSection");
  elem.onkeyup = (event) => {
    console.log("si", event.target.innerHTML);
  };
  elem.onblur = (event) => {
    console.log("si", event.target.innerHTML);
  }
*/
function getContent(event){
	//console.log(event.target.innerHTML);
	//var sectionItem = $(this).parent().data("section");
	//sectionItem.title = event.target.innerHTML;
	//$(this).parent().attr("data-section", JSON.stringify(sectionItem));*/
	console.log("vacío: ", event.target.innerHTML);
}
/*$('.contentSection').on('input', function(event) {
  var text = $('textarea').val();
  console.log("input: ", event.target.innerHTML);
});*/
$(document).on('focus', '[contenteditable]', e => {
	console.log("focus: ", e.target.innerHTML);
})
$(document).on('blur', '[contenteditable]', e => {
	$(event.target).prev().prev().val(e.target.innerHTML);
	console.log($(event.target).prev().prev(), e.target.innerHTML);
})

$(document).on("click", "#addItemSection", function(){
	const d = new Date();
	var itemId = 'itemSection_'+d.getTime();
	var itemHtml = '<div class="section sectionPages" data-section=\'{"id":"", "title":"", "content":""}\'>';
		itemHtml += '<input type="hidden" placeholder="id" class="form-control" name="sections[id][]">';
		itemHtml += '<input type="text" placeholder="Título" class="form-control itemTitle" name="sections[title][]">';
		itemHtml += '<input type="hidden" placeholder="content" class="form-control" name="sections[content][]" value="<p>Nuevo Contenido</p>"> ';
		itemHtml += '<button class="btn btn-light deleteItem" type="button" ><i class="fas fa-trash-alt text-danger"></i></button>';
		itemHtml += '<div id="'+itemId+'" class="contentSection" contenteditable="true" oninput="getContent(event)">';
			itemHtml += 'Nuevo Contenido ';
		itemHtml += '</div>';
	itemHtml += '</div>';
	var el = $(itemHtml);
	$("#pageContent").append(el);
	CKEDITOR.inline( itemId );
	console.log(el.find(".contentSection"));
});

/********************* Add Photo ************************/
var countFile = 0;
$(document).on("change", "#addFilesImages", function(evt){
	console.log($(this)[0].files);
	$("#galleryContent .row .newAddItem").remove();
	if ($(this)[0].files && $(this)[0].files[0]) {
		for (var i = 0; i < $(this)[0].files.length; i++) {
			countFile = i;
			//alert($(this)[0].files[i].name);
			var file = $(this)[0].files[i];
			var fileItem = this;
			var reader = new FileReader();
			var read = reader.onload = function (e) {
				var itemHtml = '';
				itemHtml += '<div class="col-md-3 newAddItem">';
					itemHtml += '<div class="card" style="width: 100%;">';
						itemHtml += '<img src="'+e.target.result+'" class="card-img-top mx-auto d-block" alt="..." style="width: auto; max-width: 100%; max-height: 100px; min-height: 100px;" />';
						itemHtml += '<div class="card-body" style="padding: 0.5rem;">';
							itemHtml += '<p class="card-text text-right">';
								itemHtml += '<a class="deleteItemPhoto" href="#" title="Eliminar" aria-label="Eliminar" data-pjax="0"><span class="fa fa-trash"></span></a>';
							itemHtml += '</p>';
						itemHtml += '</div>';
					itemHtml += '</div>';
				itemHtml += '</div>';
				var elmAdd = $(itemHtml);
				$('#galleryContent .row').append(elmAdd);
				//$('#imageView').attr('src', e.target.result);
				//alert($(this)[0].files[i].name);
			}
			//console.log("item: ", read);
			reader.readAsDataURL(file);
			//itemHtml = '';
		}
		countFile = 0;
    }
	/*if ($(this)[0].files && $(this)[0].files[0]) {
		var reader = new FileReader();
		reader.onload = function (e) {
			$('#imageView').attr('src', e.target.result);
		}
		reader.readAsDataURL($(this)[0].files[0]);
	}*/
});

$(document).on("click", "#galleryContent .row .deleteItemPhoto", function(evt){
	evt.preventDefault();
	const dt = new DataTransfer();
	//alert($(this).index($(this)));
	console.log("len:", $(this).parents(".row").find(".newAddItem").length);
	//alert($(this).parents("#galleryContent").find(".newAddItem").index($(this)));
	var itemIndexFile = $(this).parents(".row").find(".newAddItem").index($(this).parents(".newAddItem"));
	//alert(itemIndexFile);
	var itemFiles = $("#addFilesImages")[0].files;
	var itemCount = 0;
	for (let file of itemFiles) {
		if(itemIndexFile!=itemCount){
			dt.items.add(file);
		}
		itemCount++;
	}
	$("#addFilesImages")[0].files = dt.files;
	console.log("Eliminado: ", $("#addFilesImages")[0].files);
	$(this).parents(".newAddItem").remove();
	//console.log($("#addFilesImages")[0].files, fileListArr);
	//$('.result').text('Clicked button #' + $(this).index());
});

///////////////////////// view image /////////////////////
$(document).on("click", "#galleryContent .link_view", function(evt){
	evt.preventDefault();
	var img = $(this).parents(".galleryItem").find("img").clone();
	img.attr("style", "width:100%; height:100%; max-width:100%; max-height: 100%;");
	//console.log(img[0].outerHTML);
	var myModal = $("#modalViewGallery");
	
	//myModal.find(".delete").val($(this).attr("href")).attr("data-id", $(this).parents(".galleryItem").data("id"));
	myModal.find(".modal-body").html(img);
	myModal.modal("show");
});
///////////////////////// delete image /////////////////////
$(document).on("click", "#galleryContent .link_delete", function(evt){
	evt.preventDefault();
	var myModal = $("#modalDeleteGallery");
	myModal.find(".delete").val($(this).attr("href")).attr("data-id", $(this).parents(".galleryItem").data("id"));
	myModal.modal("show");
});
$(document).on("click", ".delete", function(){
	var elm = $(this);
	$.post($(this).val(), function(resp){
		if(resp==0){
			$(".galleryid_"+elm.data("id")).remove();
			$("#modalDeleteGallery").modal("hide");
		}
	})
});