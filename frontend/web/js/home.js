$(".owl-carousel").owlCarousel({
	items: 1,
	smartSpeed: 1000,
	autoplay: true,
	nav: true,
	rtl:false,
	loop:true,
	//navText: ['<i class="fas fa-chevron-circle-left"><<<</i>', '<i class="fas fa-chevron-circle-right">>>>></i>']
	navText : ["<i class='fa fa-chevron-circle-left fa-2x'></i>","<i class='fa fa-2x fa-chevron-circle-right'></i>"]
});
$(window).scroll(function () {
        if ($(this).scrollTop() > 200) {
            $('.navbar').addClass('down-menu');
        } else {
            $('.navbar').removeClass('down-menu');
        }
    });
