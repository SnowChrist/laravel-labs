<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::orderBy('id', 'desc')->paginate(5);

        return view('articles.index', [
            'articles' => $articles
        ]);
    }
    public function create(): View
    {
        return view('articles.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article = new Article();
        $article->title = $validated['title'];
        $article->content = $validated['content'];
        $article->save();

        return redirect()->route('articles');
    }
    public function show(Article $article): View
    {
        $article->load('comments');
        return view('articles.show', [
            'article' => $article
        ]);
    }
    public function edit(Article $article): View
    {
        return view('articles.edit', [
            'article' => $article
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

       $article->title = $validated['title'];
       $article->content = $validated['content'];
       $article->save();

        return redirect()->route('articles.show', $article->id);
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles');
    }
}
