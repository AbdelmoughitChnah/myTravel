<header id="site-header" class="w3lhny-head fixed-top">
<div class="container"><nav class="navbar navbar-expand-lg stroke px-0" aria-label="Main navigation">
    <a class="navbar-brand" href="{{ route('dashboardUser') }}"><img src="/assets/images/IMG-20240707-WA0005-removebg-preview.png" alt="MyTravel" style="height:48px"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-navigation" aria-controls="main-navigation" aria-expanded="false" aria-label="Toggle navigation"><span class="fa fa-bars"></span></button>
    <div class="collapse navbar-collapse" id="main-navigation">
        <ul class="navbar-nav mx-lg-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('dashboardUser') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('aboutUsUser') }}">About us</a></li>
            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="{{ route('servicesUser') }}" id="trip-menu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Trips</a><div class="dropdown-menu" aria-labelledby="trip-menu"><a class="dropdown-item" href="{{ route('servicesUser') }}">All trips</a><a class="dropdown-item" href="{{ route('servicesUsersafaris') }}">Safaris</a><a class="dropdown-item" href="{{ route('servicesUsertrekking') }}">Trekking</a><a class="dropdown-item" href="{{ route('servicesUserbeach') }}">Beach</a></div></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('reservationUser') }}">Reservation</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('reviewsUser') }}">Reviews</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('contactUsUser') }}">Contact</a></li>
            <li class="nav-item"><a class="nav-link" href="#search" aria-label="Search trips"><span class="fa fa-search" aria-hidden="true"></span></a></li>
        </ul>
        <div class="account-links site-account d-flex align-items-center" style="gap:12px">
        @auth
            <a class="nav-link" href="{{ route('userprofile') }}">My account</a>
            @if(Auth::user()->isAdmin === 1)<a class="nav-link" href="{{ route('dashboardAdmin') }}">Admin</a>@endif
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-sm btn-outline-light">Log out</button></form>
        @else
            <a class="nav-link" href="{{ route('login') }}">Login</a><a class="nav-link" href="{{ route('register') }}">Register</a>
        @endauth
        </div>
    </div>
    <div class="theme-switch-wrapper ml-3"><label class="theme-switch" for="checkbox"><input type="checkbox" id="checkbox" aria-label="Dark mode"><span class="mode-container"><i class="gg-sun"></i><i class="gg-moon"></i></span></label></div>
</nav></div>
<div id="search" class="pop-overlay"><div class="popup"><form action="{{ route('search') }}" method="GET" class="w3l-hnyform d-sm-flex"><input type="search" name="q" aria-label="Search trips" placeholder="Search trips" maxlength="100" required><button type="submit">Search</button><a class="close" href="#" aria-label="Close search">&times;</a></form></div></div>
</header>
