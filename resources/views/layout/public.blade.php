<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyTravel')</title>
    <link rel="icon" href="/assets/images/favicon.ico">
    <link rel="stylesheet" href="/assets/css/style-starter.css">
    <link rel="stylesheet" href="/assets/css/site.css">
</head>
<body>
@include('layout.navbar')
<div class="inner-banner"></div>
<main class="container py-5 app-content">
    @include('layout.feedback')
    @yield('content')
</main>
@include('layout.footer')
</body>
</html>
