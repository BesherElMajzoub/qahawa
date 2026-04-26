@extends('layouts.main')

@section('title', 'قهوجيين وصبابين في أحياء الرياض | مناطق التغطية')
@section('meta_description', 'نوفر قهوجيين وصبابين قهوة ومباشرات ضيافة في شمال وجنوب وشرق وغرب الرياض وأحياء النرجس والملقا والعليا والياسمين والسليمانية والرمال.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>مناطق الرياض</span></nav>
            <h1 class="page-title">مناطق تغطية الضيافة في الرياض</h1>
            <p class="page-desc">نصل إلى مواقع المناسبات في مختلف أحياء الرياض بطواقم قهوة وضيافة جاهزة للحجز المسبق.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                @forelse($districts as $district)
                    <a class="area-card card" href="{{ route('districts.show', $district->slug) }}">
                        <h3>{{ $district->title }}</h3>
                        <p>{{ $district->meta_description }}</p>
                        <span class="card-link">عرض المنطقة</span>
                    </a>
                @empty
                    <div class="card">لا توجد مناطق منشورة حاليا.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
