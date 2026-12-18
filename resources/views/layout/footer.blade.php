<footer class="w3l-footer-29-main">
<div class="footer-29-w3l py-5"><div class="container"><div class="row">
    <div class="col-md-4 mb-4"><a class="footer-brand-logo" href="{{ route('dashboardUser') }}">RAF<span class="sublog">IKI</span></a><p class="mt-3">Discover Tanzania. Plan your next safari, mountain trek or beach escape with us.</p></div>
    <div class="col-md-4 mb-4"><h2 class="h5 mb-3">Explore</h2><ul><li><a href="{{ route('servicesUsersafaris') }}">Safaris</a></li><li><a href="{{ route('servicesUsertrekking') }}">Trekking</a></li><li><a href="{{ route('servicesUserbeach') }}">Beach escapes</a></li><li><a href="{{ route('reviewsUser') }}">Traveler reviews</a></li></ul></div>
    <div class="col-md-4"><h2 class="h5 mb-3">Plan your trip</h2><ul><li><a href="{{ route('aboutUsUser') }}">About us</a></li><li><a href="{{ route('contactUsUser') }}">Contact our team</a></li><li><a href="{{ route('userprofile') }}">My reservations</a></li><li><a href="{{ route('search') }}">Find a trip</a></li></ul></div>
</div><p class="mt-4">&copy; {{ date('Y') }} MyTravel</p></div></div>
<button type="button" id="movetop" title="Go to top" aria-label="Go to top">&#10548;</button>
<script src="/assets/js/jquery-3.3.1.min.js"></script>
<script src="/assets/js/bootstrap.min.js"></script>
<script src="/assets/js/owl.carousel.js"></script>
<script src="/assets/js/theme-change.js"></script>
<script src="/assets/js/jquery.waypoints.min.js"></script>
<script src="/assets/js/jquery.countup.js"></script>
<script>
$(function () {
    $('.owl-one').owlCarousel({loop:true,items:1,autoplay:true,autoplayTimeout:5000,autoplayHoverPause:true});
    $('#owl-demo2').owlCarousel({loop:false,items:1,margin:30,responsive:{991:{items:2}}});
    $('.counter').countUp();
    $(window).on('scroll', function () { $('#site-header').toggleClass('nav-fixed', $(window).scrollTop() >= 80); $('#movetop').toggle($(window).scrollTop() > 20); });
    $('#movetop').hide().on('click', function () { window.scrollTo({top:0,behavior:'smooth'}); });
    $('.navbar-toggler').on('click', function () { $('header').toggleClass('active'); });
});
</script>
</footer>
