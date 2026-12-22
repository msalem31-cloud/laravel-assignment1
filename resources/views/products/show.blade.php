@extends('layouts.app')

@section('title', $product['name'])

@section('content')
<h1>{{ $product['name'] }}</h1>

<p>الرقم: {{ $product['id'] }}</p>

<p>السعر: {{ $product['price'] }} شيكل</p>

<p>التصنيف: {{ $product['category'] }}</p>

<p>{{ $product['description'] }}</p>

<a class="btn btn-secondary" href="{{ route('products.index') }}">رجوع</a>
@endsection
