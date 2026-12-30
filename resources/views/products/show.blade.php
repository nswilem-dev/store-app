@extends('layout')

@section('content')
<h1>تفاصيل المنتج: {{ $product['name'] }}</h1>
<p>السعر: {{ $product['price'] }} شيكل</p>

<form action="{{ route('cart.add', $product['id']) }}" method="POST">
    @csrf
    <button type="submit" style="background:green; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer">أضف للسلة</button>
</form>

<br>
<a href="/products">رجوع للمنتجات</a>
@endsection