$(function () {
    $('.owl-one').owlCarousel({loop:true,items:1,autoplay:true,autoplayTimeout:5000,autoplayHoverPause:true});
    $('#owl-demo2').owlCarousel({loop:false,items:1,margin:30,responsive:{991:{items:2}}});
    $('.counter').countUp();
    $(window).on('scroll', function () { $('#site-header').toggleClass('nav-fixed', $(window).scrollTop() >= 80); $('#movetop').toggle($(window).scrollTop() > 20); });
    $('#movetop').hide().on('click', function () { window.scrollTo({top:0,behavior:'smooth'}); });
    $('.navbar-toggler').on('click', function () { $('header').toggleClass('active'); });
});
