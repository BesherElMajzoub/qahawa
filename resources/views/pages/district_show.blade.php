@extends('layouts.main')

@section('title', $district->meta_title ?? $district->title)
@section('meta_description', $district->meta_description)
@section('canonical', $district->getEffectiveCanonical())

@push('schema')
    <script type="application/ld+json">{!! app(\App\Services\Seo\SchemaBuilder::class)->breadcrumb([
        ['name' => 'الرئيسية', 'url' => url('/')],
        ['name' => 'مناطق الرياض', 'url' => route('districts.index')],
        ['name' => $district->title, 'url' => $district->getEffectiveCanonical()],
    ]) !!}</script>
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">الرئيسية</a><span>/</span>
                <a href="{{ route('districts.index') }}">مناطق الرياض</a><span>/</span>
                <span>{{ $district->title }}</span>
            </nav>
            <h1 class="page-title">{{ $district->title }}</h1>
            <p class="page-desc">{{ $district->meta_description }}</p>
            <div class="hero-btns" style="margin-top:1.1rem;">
                <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="cta_whatsapp_click" data-placement="district_top" data-target="https://wa.me/{{ config('business.whatsapp') }}">احجز عبر واتساب</a>
                <a href="tel:{{ config('business.phone') }}" class="btn btn-call" data-track="cta_call_click" data-placement="district_top" data-target="tel:{{ config('business.phone') }}">اتصل الآن</a>
            </div>
        </div>
    </section>

    <div class="content-wrap">
        <article class="rich-content">
            {!! $district->content !!}
        </article>

        @if (!empty($district->schema_faq))
            <section class="section-sm">
                <h2 class="section-title">أسئلة شائعة</h2>
                <div class="card faq-card">
                    @foreach ($district->schema_faq as $faq)
                        <details>
                            <summary>{{ $faq['question'] }}</summary>
                            <div class="faq-answer">{{ $faq['answer'] }}</div>
                        </details>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="cta-banner">
            <h2>احجز طاقم ضيافة في منطقتك</h2>
            <p>أرسل الحي والتاريخ ونوع المناسبة، وسنؤكد التوفر بسرعة.</p>
            <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="booking_inquiry" data-placement="district_bottom" data-target="https://wa.me/{{ config('business.whatsapp') }}">طلب عرض سعر</a>
        </div>

        <h3 style="margin-bottom:.8rem;">خدماتنا في الرياض</h3>
        <div class="links-bar">
            <a href="{{ url('/services/قهوجيين-بالرياض') }}">قهوجيين بالرياض</a>
            <a href="{{ url('/services/صبابين-قهوة-بالرياض') }}">صبابين قهوة</a>
            <a href="{{ url('/services/ضيافة-زواجات-بالرياض') }}">ضيافة زواجات</a>
            <a href="{{ url('/services/ضيافة-مناسبات-بالرياض') }}">ضيافة مناسبات</a>
        </div>
    </div>
@endsection
