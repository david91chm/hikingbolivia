$(".owl-carousel").owlCarousel({
	items: 1,
	smartSpeed: 1000,
	autoplay: true,
	nav: true,
	rtl:false,
	loop:true,
	navText: ['<span class="icon-keyboard_arrow_left">', '<span class="icon-keyboard_arrow_right">']
});
AOS.init({
 	duration: 800,
 	easing: 'slide',
 	once: false
});
$('#sidebarCollapse').on('click', function () {
	// open or close navbar
	$('#sidebar').toggleClass('active');
	// close dropdowns
	$('.collapse.in').toggleClass('in');
	// and also adjust aria-expanded attributes we use for the open/closed arrows
	// in our CSS
	$('a[aria-expanded=true]').attr('aria-expanded', 'false');
});
$('.closebtn').on('click', function () {
	// open or close navbar
	$('#sidebar').toggleClass('active');
});

$(".navbar-toggler1").click(function(){
	$("#mySidenav").css({"width":"250px"});
})
$(".closebtn").click(function(){
	$("#mySidenav").css({"width":"0px"});
})