@extends('layouts.main')

@section('title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description)
@section('canonical', $service->getEffectiveCanonical())

@push('schema')
    <script type="application/ld+json">{!! app(\App\Services\Seo\SchemaBuilder::class)->forServicePage($service) !!}</script>
    <script type="application/ld+json">{!! app(\App\Services\Seo\SchemaBuilder::class)->breadcrumb([
        ['name' => 'الرئيسية', 'url' => url('/')],
        ['name' => 'الخدمات', 'url' => route('services.index')],
        ['name' => $service->title, 'url' => $service->getEffectiveCanonical()],
    ]) !!}</script>
    @if (!empty($service->schema_faq))
        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "FAQPage",
            "mainEntity": [
                @foreach($service->schema_faq as $faq)
                {
                    "@@type": "Question",
                    "name": @json($faq['question']),
                    "acceptedAnswer": {"@@type": "Answer", "text": @json($faq['answer'])}
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ]
        }
        </script>
    @endif
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('home') }}">الرئيسية</a><span>/</span>
                <a href="{{ route('services.index') }}">الخدمات</a><span>/</span>
                <span>{{ $service->title }}</span>
            </nav>
            <h1 class="page-title">{{ $service->title }}</h1>
            @if ($service->meta_description)
                <p class="page-desc">{{ $service->meta_description }}</p>
            @endif
            <div class="hero-btns" style="margin-top:1.1rem;">
                <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="cta_whatsapp_click" data-placement="service_top" data-target="https://wa.me/{{ config('business.whatsapp') }}">احجز عبر واتساب</a>
                <a href="tel:{{ config('business.phone') }}" class="btn btn-call" data-track="cta_call_click" data-placement="service_top" data-target="tel:{{ config('business.phone') }}">اتصل الآن</a>
            </div>
        </div>
    </section>

    <div style="position:sticky;top:72px;z-index:90;background:#fff;border-bottom:1px solid var(--border);box-shadow:0 6px 18px rgba(36,27,20,.06);">
        <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;padding:.75rem 1.25rem;">
            <strong>احجز الآن — نغطي جميع أحياء الرياض</strong>
            <div class="hero-btns">
                <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="cta_whatsapp_click" data-placement="service_sticky" data-target="https://wa.me/{{ config('business.whatsapp') }}">واتساب</a>
                <a href="tel:{{ config('business.phone') }}" class="btn btn-primary" data-track="cta_call_click" data-placement="service_sticky" data-target="tel:{{ config('business.phone') }}">اتصال</a>
            </div>
        </div>
    </div>

    <div class="content-wrap">
        @if ($service->og_image)
            <img src="{{ asset('storage/' . $service->og_image) }}" alt="{{ $service->title }}" style="width:100%;border-radius:var(--radius);margin-bottom:1rem;" loading="lazy">
        @endif

        <article class="rich-content">
            {!! $service->content !!}
        </article>

        @if (!empty($service->schema_faq))
            <section class="section-sm">
                <h2 class="section-title">الأسئلة الشائعة</h2>
                <div class="card faq-card">
                    @foreach ($service->schema_faq as $faq)
                        <details>
                            <summary>{{ $faq['question'] }}</summary>
                            <div class="faq-answer">{{ $faq['answer'] }}</div>
                        </details>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="cta-banner">
            <h2>احجز {{ $service->title }} الآن</h2>
            <p>أرسل نوع المناسبة والحي والتاريخ وعدد الضيوف، وسنقترح الطاقم الأنسب.</p>
            <div class="hero-btns" style="justify-content:center;">
                <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="booking_inquiry" data-placement="service_bottom" data-target="https://wa.me/{{ config('business.whatsapp') }}">طلب عرض سعر</a>
                <a href="tel:{{ config('business.phone') }}" class="btn btn-light" data-track="cta_call_click" data-placement="service_bottom" data-target="tel:{{ config('business.phone') }}">اتصال مباشر</a>
            </div>
        </div>

        <section>
            <h3 style="margin-bottom:.8rem;">خدمات أخرى</h3>
            <div class="links-bar">
                <a href="{{ url('/services/قهوجيين-بالرياض') }}">قهوجيين بالرياض</a>
                <a href="{{ url('/services/صبابين-قهوة-بالرياض') }}">صبابين قهوة بالرياض</a>
                <a href="{{ url('/services/قهوجيات-وصبابات-بالرياض') }}">قهوجيات وصبابات</a>
                <a href="{{ url('/services/مباشرات-قهوة-بالرياض') }}">مباشرات قهوة</a>
                <a href="{{ url('/services/ضيافة-زواجات-بالرياض') }}">ضيافة زواجات</a>
                <a href="{{ url('/services/ضيافة-مناسبات-بالرياض') }}">ضيافة مناسبات</a>
            </div>
        </section>
    </div>
@endsection
