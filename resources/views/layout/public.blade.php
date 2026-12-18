<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyTravel')</title>
    <link rel="icon" href="/assets/images/favicon.ico">
    <link rel="stylesheet" href="/assets/css/style-starter.css">
    <link rel="stylesheet" href="/assets/css/site.css">
    <style>
        .app-content{min-height:45vh}.app-content label{display:block;margin:1rem 0 .35rem}.app-content .form-control{height:auto;min-height:44px}.app-content textarea{min-height:130px}.app-content select{max-width:100%}.app-content .card{background:var(--bg-color);color:var(--heading-color);border:1px solid var(--border-color-light)}.app-content .card-body{padding:1.5rem}.app-content .card-title{font-size:1.4rem}.app-content .action-row{display:flex;gap:.75rem;flex-wrap:wrap;align-items:center}.app-content .table{color:var(--heading-color)}.app-content .pagination{flex-wrap:wrap}.app-content .alert ul{padding-left:1.3rem}.app-content .alert li{list-style:disc}.app-content pre{white-space:pre-wrap;word-break:break-word}.app-content .review-body{white-space:pre-wrap;overflow-wrap:anywhere}.account-links{display:flex;gap:.75rem;align-items:center}.account-links button{background:none;border:0;color:inherit;cursor:pointer}.site-account{font-size:.9rem}#site-header .navbar-brand img{height:48px;max-width:120px;object-fit:contain}@media(max-width:991px){.account-links{padding:1rem 0}#site-header .navbar-collapse{max-height:75vh;overflow-y:auto}}
    </style>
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
