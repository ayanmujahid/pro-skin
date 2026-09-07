<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Repositories\FileRepository;
use App\Traits\MyTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    use MyTrait;

    public function __construct(private FileRepository $fileRepository)
    {
    }

    public function index()
    {
        $blogs = Blog::with('featuredImage')->latest()->paginate(10);

        return view('admin.blog-management.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog-management.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? now())
            : null;

        $blog = Blog::create($data);
        $this->storeFeaturedImage($request, $blog);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully!');
    }

    public function show(Blog $blog)
    {
        $blog->load('featuredImage');

        return view('admin.blog-management.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $blog->load('featuredImage');

        return view('admin.blog-management.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validatedData($request, $blog);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $blog);
        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? $blog->published_at ?? now())
            : null;

        $blog->update($data);
        $this->storeFeaturedImage($request, $blog, true);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        $this->fileRepository->deleteAll($blog, 'featured_image');
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully!');
    }

    private function validatedData(Request $request, ?Blog $blog = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:blogs,slug' . ($blog ? ',' . $blog->id : '')],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ]);
    }

    private function uniqueSlug(string $value, ?Blog $blog = null): string
    {
        $base = Str::slug($value) ?: 'blog';
        $slug = $base;
        $counter = 1;

        while (Blog::where('slug', $slug)->when($blog, fn ($query) => $query->whereKeyNot($blog->getKey()))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function storeFeaturedImage(Request $request, Blog $blog, bool $replace = false): void
    {
        if (!$request->hasFile('featured_image')) {
            return;
        }

        if ($replace) {
            $this->fileRepository->deleteAll($blog, 'featured_image');
        }

        $this->fileRepository->upload($request->file('featured_image'), $blog, 'featured_image');
    }
}
