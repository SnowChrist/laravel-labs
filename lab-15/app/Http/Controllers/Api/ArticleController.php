<?php

namespace App\Http\Controllers\Api;

use App\Events\NewArticleEvent;
use App\Http\Controllers\Controller;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    private const PER_PAGE = 5;

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Article::class);

        $data = $request->validate(['page' => 'sometimes|integer|min:1|max:1000000']);
        $page = (int) ($data['page'] ?? 1);

        $articles = Cache::remember("articles.page.{$page}", 600, function () use ($page) {
            $articles = Article::orderBy('id', 'desc')
                ->paginate(self::PER_PAGE, ['*'], 'page', $page);

            abort_if($page > $articles->lastPage(), 404);

            // Общий кеш веб-сайта и API, URL в кеше всегда веб-маршрут.
            return $articles->withPath(route('articles'));
        });

        $articles->withPath(url('/api/articles'));
        $articles->through(fn (Article $article) => $this->articleData($article));

        return response()->json($articles);
    }

    public function show(Article $article): JsonResponse
    {
        $this->authorize('view', $article);

        $article = Cache::rememberForever("articles.show.{$article->id}", function () use ($article) {
            return $article->load([
                'comments' => fn ($query) => $query->where('is_approved', true)->with('user'),
            ]);
        });

        return response()->json([
            'article' => $this->articleData($article),
            'comments' => $article->comments->map(fn ($comment) => [
                'id' => $comment->id,
                'content' => $comment->content,
                'author' => $comment->user?->name,
                'created_at' => $comment->created_at,
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Article::class);
        $data = $this->validateArticle($request);

        $article = new Article();
        $article->title = $data['title'];
        $article->content = $data['content'];
        $article->save();

        $lastPage = max(1, (int) ceil(Article::count() / self::PER_PAGE));
        for ($page = 1; $page <= $lastPage; $page++) {
            Cache::forget("articles.page.{$page}");
        }

        $readers = User::whereHas('role', fn ($query) => $query->where('name', 'reader'))
            ->where('id', '!=', $request->user()->id)
            ->get();

        Notification::send($readers, new NewArticleNotification($article));
        NewArticleEvent::dispatch($article);
        VeryLongJob::dispatch($article);

        return response()->json([
            'message' => 'Статья создана',
            'article' => $this->articleData($article),
        ], 201);
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        $this->authorize('update', $article);
        $data = $this->validateArticle($request);

        $article->title = $data['title'];
        $article->content = $data['content'];
        $article->save();

        Cache::flush();

        return response()->json([
            'message' => 'Статья обновлена',
            'article' => $this->articleData($article),
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);
        $article->delete();
        Cache::flush();

        return response()->json(null, 204);
    }

    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
    }

    private function articleData(Article $article): array
    {
        return [
            'id' => $article->id,
            'title' => $article->title,
            'content' => $article->content,
            'created_at' => $article->created_at,
            'updated_at' => $article->updated_at,
        ];
    }
}
