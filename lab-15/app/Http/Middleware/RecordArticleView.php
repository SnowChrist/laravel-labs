<?php

namespace App\Http\Middleware;

use App\Models\Article;
use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordArticleView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $article = $request->route('article');

        if ($request->isMethod('GET') && $response->isSuccessful()
            && $request->route()->getActionMethod() === 'show'
            && $article instanceof Article) {
            ArticleView::create([
                'article_id' => $article->id,
                'url' => $request->url(),
            ]);
        }

        return $response;
    }
}
