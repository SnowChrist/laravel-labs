<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): JsonResponse
    {
        $this->authorize('create-comment', $article);
        $data = $request->validate(['content' => 'required|string|max:2000']);

        $comment = new Comment();
        $comment->article_id = $article->id;
        $comment->user_id = $request->user()->id;
        $comment->content = $data['content'];
        $comment->is_approved = false;
        $comment->save();

        Cache::forget("articles.show.{$article->id}");

        return response()->json([
            'message' => 'Комментарий отправлен на модерацию',
            'comment' => $this->commentData($comment),
        ], 201);
    }

    public function update(Request $request, Comment $comment): JsonResponse
    {
        $this->authorize('update-comment', $comment);
        $data = $request->validate(['content' => 'required|string|max:2000']);

        $comment->content = $data['content'];
        $comment->save();
        Cache::forget("articles.show.{$comment->article_id}");

        return response()->json(['comment' => $this->commentData($comment)]);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->authorize('delete-comment', $comment);
        $articleId = $comment->article_id;
        $comment->delete();
        Cache::forget("articles.show.{$articleId}");

        return response()->json(null, 204);
    }

    public function moderation(): JsonResponse
    {
        $this->authorize('moderate-comments');

        $comments = Comment::where('is_approved', false)
            ->orderBy('id', 'desc')->paginate(10)
            ->through(fn (Comment $comment) => $this->commentData($comment));

        return response()->json($comments);
    }

    public function approve(Comment $comment): JsonResponse
    {
        $this->authorize('moderate-comments');

        $comment->is_approved = true;
        $comment->save();
        Cache::forget("articles.show.{$comment->article_id}");

        return response()->json(['comment' => $this->commentData($comment)]);
    }

    public function reject(Comment $comment): JsonResponse
    {
        $this->authorize('moderate-comments');

        $articleId = $comment->article_id;
        $comment->delete();
        Cache::forget("articles.show.{$articleId}");

        return response()->json(null, 204);
    }

    private function commentData(Comment $comment): array
    {
        return [
            'id' => $comment->id,
            'article_id' => $comment->article_id,
            'user_id' => $comment->user_id,
            'content' => $comment->content,
            'is_approved' => (bool) $comment->is_approved,
        ];
    }
}
