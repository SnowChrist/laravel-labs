<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;
use App\Models\Article;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            if ($user->isModerator()) {
                return true;
            }

            return null;
        });
        Gate::define('create-comment', function (User $user) {
            return $user->role?->name === 'reader'
                ? Response::allow()
                : Response::deny('У вас нет права добавлять комментарии.');
        });

        Gate::define('update-comment', function (User $user) {
            return Response::deny(
                'Редактировать комментарии может только модератор.'
            );
        });

        Gate::define('delete-comment', function (User $user) {
            return Response::deny(
                'Удалять комментарии может только модератор.'
            );
        });

        Gate::define('moderate-comments', function (User $user) {
            return Response::deny(
                'Модерация комментариев доступна только модератору.'
            );
        });
    }
}
