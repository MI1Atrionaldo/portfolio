<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminArticleController extends Controller
{
    /**
     * Categories list used across views
     */
    public const CATEGORIES = [
        'Sejarah & Profil',
        'Kegiatan TPQ',
        'Prestasi Santri',
        'Kisah & Hikmah',
    ];

    /**
     * Display a listing of the resource for Admin.
     */
    public function index(Request $request)
    {
        $query = Article::query()->latest('id');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $articles = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => Article::count(),
            'published' => Article::where('is_published', true)->count(),
            'draft' => Article::where('is_published', false)->count(),
            'views' => (int) Article::sum('views_count'),
        ];

        $categories = self::CATEGORIES;

        return view('tpq.articles.index', compact('articles', 'stats', 'categories'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create()
    {
        $categories = self::CATEGORIES;
        return view('tpq.articles.create', compact('categories'));
    }

    /**
     * Store a newly created article in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:' . implode(',', self::CATEGORIES)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul cerita/artikel wajib diisi.',
            'category.required' => 'Pilih kategori cerita.',
            'content.required' => 'Isi cerita atau artikel wajib diisi.',
            'cover_image.image' => 'File foto sampul harus berupa gambar.',
            'cover_image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran foto maksimal 4MB.',
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug ?: 'cerita-' . time();
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $coverImagePath = null;
        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('articles', 'public');
        }

        $isPublished = $request->boolean('is_published', true);
        $user = Auth::user();

        Article::create([
            'title' => trim($validated['title']),
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => !empty($validated['excerpt']) ? trim($validated['excerpt']) : null,
            'content' => trim($validated['content']),
            'cover_image' => $coverImagePath,
            'author_id' => $user?->id,
            'author_name' => $user?->name ?? 'Ustadz Admin TPQ',
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'views_count' => 0,
        ]);

        return redirect()->route('tpq.articles.index')
            ->with('success', 'Alhamdulillah! Cerita/artikel "' . $validated['title'] . '" berhasil diterbitkan.');
    }

    /**
     * Show the form for editing the specified article.
     */
    public function edit(Article $article)
    {
        $categories = self::CATEGORIES;
        return view('tpq.articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified article in storage.
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:' . implode(',', self::CATEGORIES)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'remove_cover' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul cerita/artikel wajib diisi.',
            'category.required' => 'Pilih kategori cerita.',
            'content.required' => 'Isi cerita atau artikel wajib diisi.',
            'cover_image.image' => 'File foto sampul harus berupa gambar.',
            'cover_image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran foto maksimal 4MB.',
        ]);

        // Handle slug update if title changed
        $slug = $article->slug;
        if (trim($validated['title']) !== $article->title) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug ?: 'cerita-' . time();
            $counter = 1;
            while (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $coverImagePath = $article->cover_image;

        // Check if remove cover requested
        if ($request->boolean('remove_cover')) {
            if ($article->cover_image && Storage::disk('public')->exists($article->cover_image)) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $coverImagePath = null;
        }

        // Check if new cover uploaded
        if ($request->hasFile('cover_image')) {
            if ($article->cover_image && Storage::disk('public')->exists($article->cover_image)) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $coverImagePath = $request->file('cover_image')->store('articles', 'public');
        }

        $isPublished = $request->boolean('is_published');
        $publishedAt = $article->published_at;

        // If newly published, record timestamp
        if ($isPublished && !$article->is_published) {
            $publishedAt = now();
        }

        $article->update([
            'title' => trim($validated['title']),
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => !empty($validated['excerpt']) ? trim($validated['excerpt']) : null,
            'content' => trim($validated['content']),
            'cover_image' => $coverImagePath,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('tpq.articles.index')
            ->with('success', 'Cerita/artikel "' . $article->title . '" berhasil diperbarui.');
    }

    /**
     * Remove the specified article from storage.
     */
    public function destroy(Article $article)
    {
        $title = $article->title;

        if ($article->cover_image && Storage::disk('public')->exists($article->cover_image)) {
            Storage::disk('public')->delete($article->cover_image);
        }

        $article->delete();

        return redirect()->route('tpq.articles.index')
            ->with('success', 'Artikel "' . $title . '" telah dihapus dari sistem.');
    }

    /**
     * Toggle publication status quickly
     */
    public function togglePublish(Article $article)
    {
        $newStatus = !$article->is_published;
        $article->update([
            'is_published' => $newStatus,
            'published_at' => $newStatus ? ($article->published_at ?? now()) : $article->published_at,
        ]);

        $statusText = $newStatus ? 'diterbitkan ke publik' : 'dijadikan draf (disembunyikan)';
        return back()->with('success', "Status artikel '{$article->title}' berhasil diubah menjadi {$statusText}.");
    }
}
