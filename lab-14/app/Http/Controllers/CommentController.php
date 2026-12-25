<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $this->authorize('create-comment');

        $data = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = new Comment();
        $comment->content = $data['content'];
        $comment->user_id = Auth::id();
        $comment->article_id = $article->id;
        $comment->is_approved = false;
        $comment->save();

        Cache::forget("articles.show.{$comment->article_id}");

        return redirect()->route('articles.show', $article)->with('success', 'Комментарий ожидает модерации.');
    }

    public function edit(Comment $comment)
    {
        $this->authorize('update-comment');

        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update-comment');

        $data = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment->content = $data['content'];
        $comment->save();

        Cache::forget("articles.show.{$comment->article_id}");

        return redirect()->route('articles.show', $comment->article_id);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete-comment');

        $articleId = $comment->article_id;

        $comment->delete();

        Cache::forget("articles.show.{$articleId}");

        return redirect()->route('articles.show', $articleId);
    }
    
    public function moderation()
    {
        $this->authorize('moderate-comments');

        $comments = Comment::where('is_approved', false)
            ->with(['user', 'article'])
            ->get();

        return view('comments.moderation', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $this->authorize('moderate-comments');

        $comment->is_approved = true;
        $comment->save();

        Cache::forget("articles.show.{$comment->article_id}");

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий одобрен.');
    }

    public function reject(Comment $comment)
    {
        $this->authorize('moderate-comments');

        $comment->delete();

        Cache::forget("articles.show.{$articleId}");

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий отклонен и удален.');    
    }
}

