@extends('layouts.main')

@section('title', $seo['title'] ?? 'مدونة الضيافة والقهوة بالرياض')
@section('meta_description', $seo['description'] ?? 'نصائح عن تنظيم الضيافة، اختيار القهوجيين والصبابين، وتجهيز مناسبات القهوة العربية في الرياض.')
@section('canonical', $seo['canonical'] ?? route('blog.index'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>المدونة</span></nav>
            <h1 class="page-title">مدونة الضيافة والقهوة</h1>
            <p class="page-desc">إرشادات عملية لتجهيز الضيافة واختيار طاقم القهوة المناسب للمجالس والزواجات والفعاليات في الرياض.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if (isset($categories) && $categories->isNotEmpty())
                <div class="links-bar" style="margin-bottom:1.5rem;">
                    <a href="{{ route('blog.index') }}">كل المقالات</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('blog.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-3">
                @forelse($posts as $post)
                    <article class="card">
                        @if ($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->featured_image_alt ?? $post->title }}" style="width:100%;height:190px;object-fit:cover;border-radius:var(--radius);margin-bottom:1rem;" loading="lazy">
                        @endif
                        <h2 style="font-size:1.1rem;line-height:1.45;margin-bottom:.55rem;">
                            <a href="{{ route('blog.show', $post->slug) }}" style="text-decoration:none;">{{ $post->title }}</a>
                        </h2>
                        @if ($post->excerpt)
                            <p>{{ $post->excerpt }}</p>
                        @endif
                        <span class="card-link">{{ $post->published_at?->diffForHumans() }}</span>
                    </article>
                @empty
                    <div class="card" style="grid-column:1/-1;text-align:center;">
                        <h3>لا توجد مقالات منشورة حاليا</h3>
                        <p>سيتم نشر محتوى الضيافة والقهوة قريبا.</p>
                    </div>
                @endforelse
            </div>

            @if ($posts->hasPages())
                <div style="margin-top:2rem;">{{ $posts->withQueryString()->links() }}</div>
            @endif
        </div>
    </section>
@endsection
