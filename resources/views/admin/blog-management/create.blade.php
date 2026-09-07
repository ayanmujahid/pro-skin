@extends('admin.layouts.main')

@section('content')
    @include('admin.layouts.sidebar')
    <div class="dashboard-main-body">
        <div class="d-flex align-items-center justify-content-between mb-24">
            <h6 class="fw-semibold mb-0">Create Blog</h6>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Back to Blogs</a>
        </div>
        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.blog-management._form', ['blog' => new \App\Models\Blog()])
        </form>
    </div>
@endsection

@section('js')
<script>document.addEventListener('DOMContentLoaded', function () { if (window.CKEDITOR) CKEDITOR.replace('blogContent'); });</script>
@endsection
