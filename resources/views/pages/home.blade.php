@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<h1>أهلا بكم في متجري</h1>

<p>عندنا هواتف ولابتوبات وإكسسوارات بأسعار مناسبة</p>

<a class="btn btn-primary" href="{{ route('products.index') }}">شوف المنتجات</a>
@endsection
