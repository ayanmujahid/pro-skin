@extends('admin.layouts.main')

@section('content')
    @include('admin.layouts.sidebar')
    <div class="dashboard-main-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
            <h6 class="fw-semibold mb-0">Blogs List</h6>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ Add Blog</a>
        </div>

        <div class="card basic-data-table">
            <div class="card-header">
                <h5 class="card-title mb-0">All Blogs</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table bordered-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Published</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->id }}</td>
                                    <td>
                                        <img src="{{ $blog->featuredImage ? asset('storage/' . $blog->featuredImage->url) : asset('assets/images/blog-1.webp') }}"
                                            alt="{{ $blog->title }}" width="56" height="42" style="object-fit:cover"
                                            class="radius-8">
                                    </td>
                                    <td>{{ $blog->title }}</td>
                                    <td>{{ $blog->slug }}</td>
                                    <td>
                                        <span
                                            class="{{ $blog->status === 'published' ? 'bg-success-focus text-success-main' : 'bg-warning-focus text-warning-main' }} px-12 py-2 rounded-pill text-sm">
                                            {{ ucfirst($blog->status) }}
                                        </span>
                                    </td>
                                    <td>{{ optional($blog->published_at)->format('d M, Y') ?: '-' }}</td>
                                    <td>{{ $blog->created_at->format('d M, Y') }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.blogs.show', $blog) }}"
                                            class="w-32-px h-32-px bg-info-focus text-info-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <iconify-icon icon="lucide:eye"></iconify-icon>
                                        </a>
                                        <a href="{{ route('admin.blogs.edit', $blog) }}"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <iconify-icon icon="lucide:edit"></iconify-icon>
                                        </a>
                                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center border-0">
                                                <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No blogs found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-3">{{ $blogs->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
