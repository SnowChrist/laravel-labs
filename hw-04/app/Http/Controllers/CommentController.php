<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('hw4-create-comment');
        $data = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment = new Comment();
        $comment->article_id = $article->id;
        $comment->user_id = $request->user()->id;
        $comment->content = $data['content'];
        $comment->save();

        return redirect()->route('articles.show', ['article' => $article->id]);
    }

    public function edit(Comment $comment): View
    {
        $this->authorize('hw4-update-comment', $comment);
        return view('comments.homework-edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorize('hw4-update-comment', $comment);
        $data = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->content = $data['content'];
        $comment->save();

        return redirect()->route('articles.show', ['article' => $comment->article_id]);
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('hw4-delete-comment', $comment);
        $articleId = $comment->article_id;
        $comment->delete();

        return redirect()->route('articles.show', ['article' => $articleId]);
    }
}
