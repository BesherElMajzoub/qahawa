<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | {{ config('business.name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body{font-family:Tajawal,sans-serif;background:#FAF7F1;color:#241B14;min-height:100vh;display:grid;place-items:center;text-align:center;padding:2rem}
        .box{max-width:620px}.code{font-size:7rem;font-weight:900;color:#7A4E21;line-height:1}.btns{display:flex;gap:.7rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem}
        a{display:inline-flex;padding:.75rem 1rem;border-radius:8px;text-decoration:none;font-weight:800}.primary{background:#7A4E21;color:white}.wa{background:#25D366;color:white}.link{border:1px solid rgba(36,27,20,.15);color:#7A4E21}
    </style>
</head>
<body>
    <main class="box">
        <div class="code">404</div>
        <h1>الصفحة غير موجودة</h1>
        <p>قد يكون الرابط قديما أو تم نقله. يمكنك العودة للرئيسية أو التواصل لحجز قهوجيين وصبابين قهوة بالرياض.</p>
        <div class="btns">
            <a class="primary" href="{{ route('home') }}">الرئيسية</a>
            <a class="wa" href="https://wa.me/{{ config('business.whatsapp') }}" rel="nofollow noopener noreferrer">واتساب</a>
            <a class="link" href="{{ route('services.index') }}">الخدمات</a>
            <a class="link" href="{{ route('districts.index') }}">مناطق الرياض</a>
        </div>
    </main>
</body>
</html>
