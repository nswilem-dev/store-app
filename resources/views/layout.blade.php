<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>متجري</title>
    <style>
        body{font-family:Arial; margin:0; background:#f5f5f5}
        nav{background:#111; padding:15px; text-align:center}
        nav a{color:white; margin:0 15px; text-decoration:none; font-weight:bold}
        .container{max-width:900px; margin:20px auto; background:white; padding:20px; border-radius:10px}
    </style>
</head>
<body>
    <nav>
        <a href="/">الرئيسية</a>
        <a href="/products">المنتجات</a>
        <a href="/about">من نحن</a>
        <a href="/contact">تواصل معنا</a>
                <a href="/cart">السلة</a>
        <a href="/orders">طلباتي 📦</a>
    </nav>
        @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:15px; margin:15px; border-radius:8px; text-align:center; font-weight:bold; font-size:18px">
            ✅ {{ session('success') }}
        </div>
    @endif
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
