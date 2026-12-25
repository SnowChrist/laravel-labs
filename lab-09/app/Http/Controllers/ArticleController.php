<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\mail\NewArticleMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::orderBy('id', 'desc')->paginate(5);

        return view('articles.index', [
            'articles' => $articles
        ]);
        $this->authorize('viewAny', Article::class);
    }
    public function create(): View
    {
        $this->authorize('create', Article::class);
        return view('articles.create');

    }
    public function store(Request $request)
    {
        $this->authorize('create', Article::class);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article = new Article();
        $article->title = $data['title'];
        $article->content = $data['content'];
        $article->save();
        $moderator = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->first();

        if ($moderator) {
            Mail::to($moderator->email)
                ->send(new NewArticleMail($article));
    }

    return redirect()->route('articles');
    }
    public function show(Article $article)
    {
        $this->authorize('view', $article);
        $article->load(['comments' => function ($query) {
            $query->where('is_approved', true) -> with('user');
        }]);
        return view('articles.show', compact('article'));
    }  
    public function edit(Article $article): View
    {
        return view('articles.edit', [
            'article' => $article
        ]);
        $this->authorize('update', $article);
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
        $this->authorize('update', $article);
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles');
        $this->authorize('delete', $article);
    }
}
