<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticlePublicController extends Controller
{
    /**
     * Display public listing of articles and stories.
     */
    public function index(Request $request)
    {
        $query = Article::published()->latest('published_at');

        $activeCategory = $request->query('kategori');
        if ($activeCategory && in_array($activeCategory, AdminArticleController::CATEGORIES)) {
            $query->where('category', $activeCategory);
        }

        $search = trim($request->query('q', ''));
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(6)->withQueryString();

        // Featured article (first item or most viewed of recent)
        $featuredArticle = null;
        if ($articles->currentPage() === 1 && empty($search) && empty($activeCategory)) {
            $featuredArticle = Article::published()->latest('published_at')->first();
        }

        // Category counts
        $categoriesWithCounts = [];
        foreach (AdminArticleController::CATEGORIES as $cat) {
            $categoriesWithCounts[$cat] = Article::published()->where('category', $cat)->count();
        }

        $totalPublished = Article::published()->count();

        return view('articles.index', compact(
            'articles', 
            'featuredArticle', 
            'categoriesWithCounts', 
            'activeCategory', 
            'search',
            'totalPublished'
        ));
    }

    /**
     * Display the specified article/story.
     */
    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        // Increment views count safely
        $article->recordView();

        // Related or latest articles
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
