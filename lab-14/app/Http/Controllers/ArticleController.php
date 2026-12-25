<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Jobs\VeryLongJob;
use App\Events\NewArticleEvent;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    private const PER_PAGE = 5;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Article::class);

        $page = filter_var(
            $request->query('page', 1),
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 1000000
                ]
            ]
        );

        abort_if($page === false, 404);

        $articles = Cache::remember(
            "articles.page.{$page}",
            600,
            function () use ($page) {
                $articles = Article::orderBy('id', 'desc')
                    ->paginate(self::PER_PAGE, ['*'], 'page', $page);

                abort_if($page > $articles->lastPage(), 404);

                return $articles;
            }
        );

        return view('articles.index', [
            'articles' => $articles
        ]);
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

        $lastPage = max(
            1,
            (int) ceil(Article::count() / self::PER_PAGE)
        );

        for ($page = 1; $page <= $lastPage; $page++) {
            Cache::forget("articles.page.{$page}");
        }

        $readers = User::whereHas('role', function ($query) {
        $query->where('name', 'reader');
        })
            ->where('id', '!=', auth()->id())
            ->get();

        Notification::send(
            $readers,
            new NewArticleNotification($article)
        );

        NewArticleEvent::dispatch($article);

        VeryLongJob::dispatch($article);

        return redirect()->route('articles');
    }

    public function show(Article $article): View
    {
        $this->authorize('view', $article);

        $article = Cache::rememberForever(
            "articles.show.{$article->id}",
            function () use ($article) {
                return $article->load([
                    'comments' => function ($query) {
                        $query->where('is_approved', true)
                            ->with('user');
                    }
                ]);
            }
        );

        return view('articles.show', [
            'article' => $article
        ]);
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

       Cache::flush();

        return redirect()->route('articles.show', $article->id);
        $this->authorize('update', $article);
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        Cache::flush();

        return redirect()->route('articles');
        $this->authorize('delete', $article);
    }
}
