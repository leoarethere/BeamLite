<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DashboardPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        // ✅ PERUBAIKAN: Logika diubah untuk menangani semua filter gabungan
        $query = Post::with(['user', 'category']);

        // Terapkan filter pencarian
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            $q->where('title', 'like', '%' . $search . '%');
        });

        // Terapkan filter kategori
        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('category', function ($subQuery) use ($request) {
                $subQuery->where('slug', $request->category);
            });
        });

        // Terapkan filter urutan (sort)
        if ($request->input('sort') === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->latest(); // Default adalah 'latest'
        }

        // Ambil data postingan dengan paginasi
        $posts = $query->paginate(10)->withQueryString();

        // Ambil semua kategori untuk dropdown filter
        $categories = Category::orderBy('name')->get();

        return view('backend.postingan.index', compact('posts', 'categories'));
    }

    /**
     * Menampilkan form untuk membuat postingan baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('backend.postingan.create', compact('categories'));
    }

    /**
     * Menyimpan postingan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'excerpt' => 'nullable|string|max:300',
            'status' => 'nullable|in:draft,published',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:160',
            'action' => 'required|in:draft,publish',
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('post-images', 'public');
            $validated['featured_image'] = $path;
        }

        if (empty($validated['excerpt'])) {
            $validated['excerpt'] = Str::limit(strip_tags($validated['body']), 150);
        }

        if ($request->input('action') === 'publish') {
            $validated['status'] = 'published';
            $validated['published_at'] = $request->filled('published_at') ? $request->published_at : now();
        } else {
            $validated['status'] = 'draft';
            $validated['published_at'] = null;
        }

        Post::create($validated);

        $message = $validated['status'] === 'published' ? 'Postingan berhasil dipublikasikan!' : 'Postingan berhasil disimpan sebagai draft!';
        
        return redirect()->route('dashboard.posts.index')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // Biasanya tidak digunakan di dashboard, arahkan ke frontend
        return redirect()->route('posts.show', $post);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // Implementasi untuk menampilkan form edit (Belum dibuat)
        // Anda perlu membuat view 'backend.postingan.edit'
        $categories = Category::orderBy('name')->get();
        return view('backend.postingan.edit', compact('post', 'categories')); // Contoh
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Implementasi untuk update post (Belum dibuat)
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        // Hapus gambar jika ada sebelum menghapus post
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
        
        $post->delete();

        return redirect()->route('dashboard.posts.index')
                         ->with('success', 'Postingan "' . $post->title . '" berhasil dihapus!');
    }
}
