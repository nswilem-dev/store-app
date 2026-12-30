@extends('layout')

@section('content')
<h1>طلباتي 📦</h1>

@if(count($orders) == 0)
    <p>لسه ما عندك طلبات.</p>
@else
    @foreach($orders as $order)
        <div style="border:1px solid #ddd; padding:15px; margin:15px 0; border-radius:8px">
            <strong>الاسم:</strong> {{ $order['name'] }} <br>
            <strong>الجوال:</strong> {{ $order['phone'] }} <br>
            <strong>العنوان:</strong> {{ $order['address'] }} <br>
            <strong>التاريخ:</strong> {{ $order['date'] }} <br>
            <strong>الإجمالي:</strong> {{ $order['total'] }} شيكل <br>
            <br>
            @foreach($order['items'] as $item)
                - {{ $item['name'] }} × {{ $item['quantity'] }} = {{ $item['price'] * $item['quantity'] }} شيكل <br>
            @endforeach
        </div>
    @endforeach
@endif
@endsection
