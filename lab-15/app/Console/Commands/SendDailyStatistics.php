<?php

namespace App\Console\Commands;

use App\Mail\DailyStatisticsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStatistics extends Command
{
    protected $signature = 'newswire:daily-statistics';
    protected $description = 'Отправить модераторам статистику за текущий день';

    public function handle(): int
    {
        $now = now();
        $start = $now->copy()->startOfDay();

        $views = ArticleView::whereBetween('created_at', [$start, $now])->count();
        $comments = Comment::whereBetween('created_at', [$start, $now])->count();

        $moderators = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->get();

        if ($moderators->isEmpty()) {
            $this->warn('Модераторы не найдены.');
            return self::FAILURE;
        }

        $failed = 0;
        foreach ($moderators as $moderator) {
            if (!filter_var($moderator->email, FILTER_VALIDATE_EMAIL)) {
                $this->warn('Некорректный email модератора #' . $moderator->id);
                $failed++;
                continue;
            }

            try {
                Mail::to($moderator->email)->send(
                    new DailyStatisticsMail($now->format('d.m.Y'), $views, $comments)
                );
                $this->info('Отчёт отправлен модератору #' . $moderator->id);
            } catch (\Throwable $exception) {
                report($exception);
                $this->error('Не удалось отправить отчёт модератору #' . $moderator->id);
                $failed++;
            }
        }

        $this->info("Просмотры: {$views}; комментарии: {$comments}");
        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
