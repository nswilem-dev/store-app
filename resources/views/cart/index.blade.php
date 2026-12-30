@extends('layout')

@section('content')
<h1>سلة التسوق 🛒</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(count($cart) == 0)
    <p>السلة فاضية. <a href="/products">روح تسوق</a></p>
@else
    <table border="1" cellpadding="10" style="width:100%; text-align:right">
        <tr>
            <th>المنتج</th>
            <th>السعر</th>
            <th>الكمية</th>
            <th>المجموع</th>
            <th></th>
        </tr>
        @php $total = 0; @endphp
        @foreach($cart as $id => $item)
            @php $total += $item['price'] * $item['quantity']; @endphp
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['price'] }} شيكل</td>
                <td>{{ $item['quantity'] }}</td>
                <td>{{ $item['price'] * $item['quantity'] }} شيكل</td>
                <td><a href="{{ route('cart.remove', $id) }}">حذف ❌</a></td>
            </tr>
        @endforeach
    </table>
    <h3>الإجمالي: {{ $total }} شيكل</h3>
    <br>
<a href="{{ route('cart.checkout') }}" style="background:green; color:white; padding:12px 25px; border-radius:5px; text-decoration:none">اتمام الطلب ✅</a>

@endif
@endsection
