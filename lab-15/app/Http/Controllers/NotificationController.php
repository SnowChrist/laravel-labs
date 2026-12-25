<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function read(
        Request $request,
        string $notification
    ): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($notification);

        $articleId = $notification->data['article_id'] ?? null;

        abort_unless(
            is_int($articleId) && $articleId > 0,
            404
        );

        $notification->markAsRead();

        return redirect()->route('articles.show', [
            'article' => $articleId
        ]);
    }
}