@extends('layout')

@section('content')
<h1>اتمام الطلب ✅</h1>

@if(count($cart) == 0)
    <p>السلة فاضية. <a href="/products">روح تسوق</a></p>
@else
    <form action="{{ route('cart.placeOrder') }}" method="POST">
        @csrf
        <label>الاسم الكامل:</label><br>
        <input type="text" name="name" required style="width:100%; padding:10px; margin:5px 0"><br>

        <label>رقم الجوال:</label><br>
        <input type="text" name="phone" required style="width:100%; padding:10px; margin:5px 0"><br>

        <label>العنوان:</label><br>
        <input type="text" name="address" required style="width:100%; padding:10px; margin:5px 0"><br>

        <button type="submit" style="background:green; color:white; border:none; padding:12px 25px; border-radius:5px; cursor:pointer; margin-top:10px; font-size:16px">تأكيد الطلب ✅</button>
    </form>
@endif
@endsection