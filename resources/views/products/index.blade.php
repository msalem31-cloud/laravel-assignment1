@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')
<h1>المنتجات</h1>

<div class="row">
@forelse($products as $product)

<div class="col-md-4 mb-3">
<div class="card">
<div class="card-body">

<h5>{{ $loop->iteration }}. {{ $product['name'] }}</h5>

@if($loop->first)
<span class="badge bg-success">أول منتج</span>
@endif

@if($product['price'] < 50)
<span class="badge bg-danger">عرض خاص</span>
@endif

<p>{{ $product['description'] }}</p>

<p>السعر: {{ $product['price'] }} شيكل</p>

<a class="btn btn-primary" href="{{ route('products.show', $product['id']) }}">التفاصيل</a>

</div>
</div>
</div>

@empty
<p>لا يوجد عناصر حاليًا</p>
@endforelse
</div>
@endsection
