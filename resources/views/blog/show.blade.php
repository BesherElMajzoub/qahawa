@extends('layouts.main')

@section('title', $post->getEffectiveMetaTitle())
@section('meta_description', $post->meta_description)
@section('canonical', $post->getEffectiveCanonical())
@section('og_type', 'article')

@push('schema')
    <script type="application/ld+json">{!! $schema !!}</script>
    <script type="application/ld+json">{!! $breadcrumbSchema !!}</script>
@endpush

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">الرئيسية</a><span>/</span>
                <a href="{{ route('blog.index') }}">المدونة</a><span>/</span>
                <span>{{ Str::limit($post->title, 48) }}</span>
            </nav>
            <h1 class="page-title">{{ $post->title }}</h1>
            <p class="page-desc">
                @if ($post->author_name) {{ $post->author_name }} · @endif
                {{ $post->published_at?->format('Y-m-d') }}
                @if ($post->reading_time) · {{ $post->reading_time }} دقائق قراءة @endif
            </p>
        </div>
    </section>

    <div class="content-wrap">
        @if ($post->featured_image)
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->featured_image_alt ?? $post->title }}" style="width:100%;max-height:460px;object-fit:cover;border-radius:var(--radius);margin-bottom:1.25rem;" loading="eager">
        @endif

        <article class="rich-content">
            {!! $post->content !!}
        </article>

        <div class="cta-banner">
            <h2>تحتاج قهوجي أو صباب قهوة لمناسبتك؟</h2>
            <p>أرسل تفاصيل المناسبة وسنقترح لك الطاقم المناسب في الرياض.</p>
            <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="booking_inquiry" data-placement="blog_article_cta" data-target="https://wa.me/{{ config('business.whatsapp') }}">تواصل واتساب</a>
        </div>

        @if ($relatedPosts->isNotEmpty())
            <section class="section-sm">
                <h2 class="section-title">مقالات ذات صلة</h2>
                <div class="grid grid-3">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="card" style="text-decoration:none;">
                            <h3>{{ $related->title }}</h3>
                            <p>{{ $related->excerpt }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
