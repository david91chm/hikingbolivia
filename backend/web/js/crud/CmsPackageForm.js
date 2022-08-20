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