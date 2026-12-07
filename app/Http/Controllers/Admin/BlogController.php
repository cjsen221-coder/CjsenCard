<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'blog_category_id' => 'required|exists:blog_categories,id',
            'published_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ];
    }

    private function storeImage(Request $request): string
    {
        $originalName = $request->file('image')->getClientOriginalName();
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $originalName);
        $request->file('image')->move(public_path('blogs'), $filename);

        return 'blogs/' . $filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }

    public function index()
    {
        $blogs = Blog::with('category')->latest()->paginate(9);
        return view('blog.index', compact('blogs'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('id')->get();
        return view('blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }
        $data['published_at'] = $data['published_at'] ?? now()->toDateString();

        Blog::create($data);

        return redirect()->route('blogs.index')->with('success', 'Article créé avec succès !');
    }

    public function show(Blog $blog)
    {
        return view('blog.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::orderBy('id')->get();
        return view('blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $this->deleteImage($blog->image);
            $data['image'] = $this->storeImage($request);
        }

        $blog->update($data);

        return redirect()->route('blogs.index')->with('success', 'Article mis à jour avec succès !');
    }

    public function destroy(Blog $blog)
    {
        $this->deleteImage($blog->image);
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Article supprimé avec succès !');
    }
}
