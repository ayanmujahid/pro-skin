@extends('admin.layouts.main')

@section('content')
    @include('admin.layouts.sidebar')
    <div class="dashboard-main-body">
        <div class="d-flex align-items-center justify-content-between mb-24">
            <h6 class="fw-semibold mb-0">Blog Preview</h6>
            <div>
                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Back to Blogs</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                @if ($blog->featuredImage)
                    <img src="{{ $blog->featuredImage
    ? asset('storage/' . $blog->featuredImage->url)
    : asset('assets/images/blog-1.webp') }}" alt="{{ $blog->title }}" class="img-fluid rounded mb-4" style="max-height:420px; width:100%; object-fit:cover;">
                @endif
                <h1 class="h3">{{ $blog->title }}</h1>
                <p class="text-muted">/{{ $blog->slug }} · {{ ucfirst($blog->status) }} · {{ optional($blog->published_at)->format('M d, Y H:i') ?: 'Not published' }}</p>
                @if ($blog->excerpt)<p class="lead">{{ $blog->excerpt }}</p>@endif
                <div class="mt-4">{!! $blog->content !!}</div>
            </div>
        </div>
    </div>
@endsection
