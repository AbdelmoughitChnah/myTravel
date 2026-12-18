<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>MyTravel Administration</title><link rel="stylesheet" href="/assets/css/bootstrap.min.css"><style>nav{gap:.5rem}main label{display:block;margin:1rem 0 .35rem}main .form-control{max-width:800px}nav form{margin:0}.table td{vertical-align:middle}main{min-height:80vh}button{cursor:pointer}</style></head>
<body>
<nav class="navbar navbar-light bg-light d-flex flex-wrap" aria-label="Admin navigation">
<a class="navbar-brand" href="{{ route('dashboardAdmin') }}">MyTravel Admin</a>
<a class="nav-link" href="{{ route('usersAdmin') }}">Users</a><a class="nav-link" href="{{ route('tripsAdmin') }}">Trips</a><a class="nav-link" href="{{ route('admin.reservations') }}">Reservations</a><a class="nav-link" href="{{ route('admin.messages') }}">Inbox</a><a class="nav-link" href="{{ route('admin.reviews') }}">Reviews</a><a class="nav-link" href="{{ route('accountAdmin') }}">My account</a><a class="nav-link" href="{{ route('dashboardUser') }}">Website</a>
<form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-secondary">Log out</button></form>
</nav>
<main class="container py-5">@include('layout.feedback') @yield('content')</main>
</body></html>
