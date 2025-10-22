<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PostController extends Controller
{
    /**
     * Menampilkan semua postingan dengan filter dan judul dinamis.
     */
    public function index(Request $request)
    {
        $title = 'Semua Postingan Blog';

        if ($request->filled('category')) {
            $category = Category::firstWhere('slug', $request->category);
            if ($category) {
                $title = 'Postingan di Kategori: ' . $category->name;
            }
        }

        if ($request->filled('author')) {
            $author = User::firstWhere('username', $request->author);
            if ($author) {
                $title = 'Postingan oleh: ' . $author->name;
            }
        }

        // ✅ PERUBAIKAN: Logika diubah untuk menangani sorting
        $query = Post::query()->where('status', 'published'); // Mulai query dan pastikan hanya post yang 'published'

        // Terapkan filter yang sudah ada
        $query->filter($request->only(['search', 'category', 'author']));

        // Terapkan sorting berdasarkan input dari dropdown
        if ($request->input('sort') === 'oldest') {
            $query->orderBy('published_at', 'asc');
        } else {
            $query->latest('published_at'); // Default: 'latest' atau terbaru
        }

        $posts = $query->paginate(9)->withQueryString(); // withQueryString() penting untuk menjaga semua filter

        return view('frontend.postingan.posts', [
            'title' => $title,
            'posts' => $posts
        ]);
    }

    /**
     * Menampilkan satu postingan.
     */
    public function show(Post $post)
    {
        return view('frontend.postingan.detail', [
            'title' => $post->title,
            'post' => $post
        ]);
    }
    
    // Menampilkan postingan berdasarkan kategori
    public function category(Category $category)
    {
        return view('frontend.postingan.kategori', [
            'title' => 'Postingan di Kategori: ' . $category->name,
            'posts' => $category->posts()->where('status', 'published')->latest()->paginate(6)
        ]);
    }

    // Menampilkan postingan berdasarkan penulis
    public function author(User $user)
    {
        return view('frontend.postingan.author', [
            'title' => 'Postingan oleh: ' . $user->name,
            'posts' => $user->posts()->where('status', 'published')->latest()->paginate(6)
        ]);
    }
}