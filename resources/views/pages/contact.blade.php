@extends('layouts.main')

@section('title', 'تواصل معنا — احجز طاقم ضيافتك الآن')
@section('meta_description', 'تواصل مع ضيافة الرياض الاحترافية لحجز قهوجيين وصبابين قهوة ومباشرات للمناسبات في الرياض. واتساب واتصال مباشر على 0553797377.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>تواصل معنا</span></nav>
            <h1 class="page-title">تواصل معنا</h1>
            <p class="page-desc">للحجز السريع، أرسلوا نوع المناسبة، الحي، التاريخ، وقت بداية الخدمة، وعدد الضيوف المتوقع. سنرد عليكم بالعدد المناسب والتكلفة.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-2">
                <div class="card">
                    <h2>بيانات التواصل</h2>
                    <p>يمكنكم التواصل معنا مباشرة لحجز قهوجيين وصبابين قهوة بالرياض، أو للاستفسار عن عدد الطاقم المناسب لمناسبة قادمة.</p>
                    <p><strong>الجوال:</strong> <a href="tel:{{ config('business.phone') }}" data-track="cta_call_click" data-placement="contact_content" data-target="tel:{{ config('business.phone') }}">{{ config('business.phone') }}</a></p>
                    <p><strong>واتساب:</strong> <a href="https://wa.me/{{ config('business.whatsapp') }}" target="_blank" rel="nofollow noopener noreferrer" data-track="cta_whatsapp_click" data-placement="contact_content" data-target="https://wa.me/{{ config('business.whatsapp') }}">{{ config('business.whatsapp') }}</a></p>
                    <p><strong>البريد:</strong> {{ config('business.email') }}</p>
                    <p><strong>نطاق الخدمة:</strong> {{ config('business.address') }}</p>
                    <div class="hero-btns" style="margin-top:1rem;">
                        <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="booking_inquiry" data-placement="contact_buttons" data-target="https://wa.me/{{ config('business.whatsapp') }}">اطلب عرض سعر مجاني</a>
                        <a href="tel:{{ config('business.phone') }}" class="btn btn-call" data-track="cta_call_click" data-placement="contact_buttons" data-target="tel:{{ config('business.phone') }}">اتصل الآن</a>
                    </div>
                </div>

                <div class="card">
                    <h2>ما الذي ترسله لنا؟</h2>
                    <p>حتى نعطيكم عرضا دقيقا، نحتاج هذه المعلومات:</p>
                    <ul style="padding-right:1.25rem;">
                        <li>نوع المناسبة: زواج، مجلس، حفل، معرض، استقبال.</li>
                        <li>الحي أو موقع المناسبة داخل الرياض.</li>
                        <li>التاريخ ووقت بداية الخدمة.</li>
                        <li>عدد الضيوف المتوقع.</li>
                        <li>هل تحتاجون قهوجيين، صبابين، قهوجيات، أو مباشرات؟</li>
                    </ul>
                    <p>بعد استلام التفاصيل، نراجع التوفر ونقترح عدد أفراد الطاقم والمدة المناسبة.</p>
                </div>
            </div>

            <div class="card" style="margin-top:1.25rem;">
                <h2>موقع الخدمة</h2>
                <p>نخدم مدينة الرياض وأحياءها، ويتم تأكيد وقت الوصول بعد معرفة موقع المناسبة والتاريخ.</p>
                <iframe src="{{ config('business.google_maps_embed') }}" title="موقع الخدمة - الرياض" style="width:100%;height:300px;border:0;border-radius:var(--radius);margin-top:1rem;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
    </section>
@endsection
