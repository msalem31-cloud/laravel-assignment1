<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>@yield('title', 'متجري')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand bg-dark navbar-dark">
<div class="container">
<a class="navbar-brand" href="{{ route('home') }}">متجري</a>
<div class="navbar-nav">

<a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>

<a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>

<a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>

<a @class(['nav-link', 'active' => request()->routeIs('offers')]) href="{{ route('offers') }}">العروض</a>

<a @class(['nav-link', 'active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}">المنتجات</a>

</div>
</div>
</nav>

<div class="container mt-4">
@yield('content')
</div>

<footer class="text-center mt-5 p-3 bg-light">
متجري {{ date('Y') }}
</footer>

</body>
</html>
