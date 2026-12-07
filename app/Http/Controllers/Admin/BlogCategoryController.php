<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('blogs')->orderBy('id')->get();

        return view('blog.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('blog_categories', 'name')],
        ], [
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        BlogCategory::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
        ]);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, BlogCategory $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100',
                Rule::unique('blog_categories', 'name')->ignore($category->id)],
        ], [
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name'], $category->id),
        ]);

        return back()->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(BlogCategory $category)
    {
        if ($category->blogs()->exists()) {
            return back()->withErrors([
                'name' => 'Impossible de supprimer « ' . $category->name . ' » : des articles y sont rattachés.',
            ]);
        }

        $category->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (BlogCategory::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
