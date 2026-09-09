@csrf
@if ($blog->exists)
    @method('PUT')
@endif
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required maxlength="255">
                    @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $blog->slug) }}" placeholder="Leave blank to generate from title">
                    @error('slug')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Excerpt</label>
                    <textarea name="excerpt" class="form-control" rows="4" maxlength="1000">{{ old('excerpt', $blog->excerpt) }}</textarea>
                    @error('excerpt')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" id="blogContent" class="form-control" rows="14" required>{{ old('content', $blog->content) }}</textarea>
                    @error('content')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Publishing</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="draft" @selected(old('status', $blog->status ?: 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $blog->status) === 'published')>Published</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Published At</label>
                    <input type="datetime-local" name="published_at" class="form-control"
                        value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}">
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Featured Image</div>
            <div class="card-body">
                @if ($blog->featuredImage)
                    <img src="{{ $blog->featuredImage ? asset('storage/' . $blog->featuredImage->url) : asset('assets/images/blog-1.webp') }}" alt="{{ $blog->title }}" class="img-fluid rounded mb-3">
                @endif
                <input type="file" name="featured_image" class="form-control" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted d-block mt-2">JPEG, PNG, or WebP up to 4 MB.</small>
                @error('featured_image')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>
    </div>
</div>
<div class="text-end mt-4">
    <button type="submit" class="btn btn-primary">{{ $blog->exists ? 'Update Blog' : 'Create Blog' }}</button>
</div>
