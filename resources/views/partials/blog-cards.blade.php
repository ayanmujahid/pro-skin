@forelse ($blogs as $blog)
    <div class="col-lg-4 col-md-6">
        <article class="blog-section-card">
            @if ($blog->featuredImage)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($blog->featuredImage->url) }}" class="img-fluid" alt="{{ $blog->title }}" loading="lazy">
            @else
                <img src="{{ asset('assets/images/blog-1.webp') }}" class="img-fluid" alt="{{ $blog->title }}" loading="lazy">
            @endif
            <div class="blog-section-overlay">
                <small>{{ optional($blog->published_at)->format('M d, Y') }}</small>
                <h4>{{ $blog->title }}</h4>
                <p>{{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 90) }}</p>
                <a href="{{ route('blog.show', $blog->slug) }}">Read More &rarr;</a>
            </div>
        </article>
    </div>
@empty
    <div class="col-12 text-center py-5">
        <p>No published blogs yet.</p>
    </div>
@endforelse
