@extends('layouts.main')

@section('content')
<main class="ssf-blog-detail">
    <div class="ssf-blog-detail__shell">
        <nav class="ssf-blog-detail__breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('index') }}">Home</a><span> / </span><a href="{{ route('blogs') }}">Blog</a><span> / </span><span>{{ $blog->title }}</span>
        </nav>
        <header class="ssf-blog-detail__header">
            <p class="ssf-blog-detail__eyebrow">Skincare Journal</p>
            <h1 class="ssf-blog-detail__title">{{ $blog->title }}</h1>
            <time class="ssf-blog-detail__meta" datetime="{{ $blog->published_at->toIso8601String() }}">{{ $blog->published_at->format('F j, Y') }}</time>
            @if ($blog->excerpt)<p class="ssf-blog-detail__excerpt">{{ $blog->excerpt }}</p>@endif
        </header>
        @if ($blog->featuredImage)
            <img class="ssf-blog-detail__featured-image" src="{{ $blog->featuredImage
    ? asset('storage/' . $blog->featuredImage->url)
    : asset('assets/images/blog-1.webp') }}" alt="{{ $blog->title }}">
        @endif
        <article class="ssf-blog-detail__content">{!! $blog->content !!}</article>
    </div>
    @if ($relatedBlogs->isNotEmpty())
        <section class="ssf-blog-detail__related">
            <div class="ssf-blog-detail__shell">
                <h2 class="ssf-blog-detail__related-title">More From The Journal</h2>
                <div class="ssf-blog-detail__related-grid">
                    @foreach ($relatedBlogs as $relatedBlog)
                        <a class="ssf-blog-detail__related-card" href="{{ route('blog.show', $relatedBlog->slug) }}">
                            @if ($relatedBlog->featuredImage)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($relatedBlog->featuredImage->url) }}" alt="{{ $relatedBlog->title }}">@endif
                            <span>{{ $relatedBlog->title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</main>
@endsection

@section('css')
<style>
.ssf-blog-detail { background:#fbf5ec; color:#171717; }
.ssf-blog-detail__shell { width:min(100% - 2rem, 1080px); margin:0 auto; }
.ssf-blog-detail__breadcrumb { padding:1.5rem 0; font-size:.8rem; color:#6b625b; }
.ssf-blog-detail__breadcrumb a { color:inherit; }
.ssf-blog-detail__header { max-width:800px; padding:3rem 0 2rem; }
.ssf-blog-detail__eyebrow { margin:0 0 .75rem; color:#8b6f5b; font-size:.75rem; letter-spacing:.12em; text-transform:uppercase; }
.ssf-blog-detail__title { margin:0 0 1rem; font-size:clamp(2rem, 5vw, 4.5rem); line-height:1.05; }
.ssf-blog-detail__meta { color:#6b625b; font-size:.9rem; }
.ssf-blog-detail__excerpt { margin:1.5rem 0 0; max-width:680px; font-size:1.15rem; line-height:1.7; font-weight:500 !important; }
.ssf-blog-detail__featured-image { display:block; width:100%; max-height:600px; object-fit:cover; border-radius:8px; }
.ssf-blog-detail__content { max-width:760px; padding:3.5rem 0 5rem; font-size:1.05rem; line-height:1.85; }
.ssf-blog-detail__content h2, .ssf-blog-detail__content h3 { margin:2.5rem 0 1rem; line-height:1.2; }
.ssf-blog-detail__content p, .ssf-blog-detail__content ul, .ssf-blog-detail__content ol, .ssf-blog-detail__content blockquote { margin:0 0 1.25rem; }
.ssf-blog-detail__content img { max-width:100%; height:auto; border-radius:6px; }
.ssf-blog-detail__content blockquote { border-left:3px solid #c8aa92; padding-left:1.25rem; color:#6b625b; }
.ssf-blog-detail__related { padding:3rem 0 5rem; background:#f2e7d9; }
.ssf-blog-detail__related-title { margin:0 0 1.5rem; }
.ssf-blog-detail__related-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.25rem; }
.ssf-blog-detail__related-card { color:inherit; text-decoration:none; font-weight:700; }
.ssf-blog-detail__related-card img { display:block; width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:6px; margin-bottom:.75rem; }
@media (max-width: 700px) { .ssf-blog-detail__header { padding-top:1.5rem; } .ssf-blog-detail__content { padding-top:2rem; } .ssf-blog-detail__related-grid { grid-template-columns:1fr; } }
</style>
@endsection
