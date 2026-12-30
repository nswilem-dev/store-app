@extends('layout')

@section('content')
<h1>المنتجات</h1>
<div style="display:flex; gap:15px;">
@foreach($products as $product)
    <div style="border:1px solid #ddd; padding:10px; border-radius:10px; width:200px; text-align:center;">
        <h3>{{ $product['name'] }}</h3>
        <p>{{ $product['price'] }} شيكل</p>
        <a href="/products/{{ $product['id'] }}">عرض التفاصيل</a>
        <form action="{{ route('cart.add', $product['id']) }}" method="POST" style="display:inline">
    @csrf
    <button type="submit" style="background:green; color:white; border:none; padding:8px 15px; border-radius:5px; cursor:pointer; margin-top:5px">أضف للسلة 🛒</button>
</form>
    </div>
@endforeach
</div>
@endsection
