@extends('layouts.main')

@section('title', 'خدمات قهوجيين وصبابين قهوة بالرياض | ضيافة الرياض الاحترافية')
@section('meta_description', 'جميع خدمات الضيافة في الرياض: قهوجيين، صبابين قهوة، قهوجيات، مباشرات، ضيافة زواجات ومناسبات. احجز طاقمك عبر واتساب.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>الخدمات</span></nav>
            <h1 class="page-title">خدمات الضيافة والقهوة في الرياض</h1>
            <p class="page-desc">نغطي احتياجات المناسبات من طواقم القهوة والضيافة، مع تنسيق عدد الأفراد حسب نوع المناسبة وعدد الضيوف.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                @forelse($services as $service)
                    <a class="service-card card" href="{{ route('services.show', $service->slug) }}">
                        <div class="card-icon">☕</div>
                        <h3>{{ $service->title }}</h3>
                        <p>{{ $service->meta_description }}</p>
                        <span class="card-link">عرض الخدمة</span>
                    </a>
                @empty
                    <div class="card">لا توجد خدمات منشورة حاليا.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
