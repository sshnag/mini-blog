<?php

namespace App\Providers;

use App\Livewire\Posts\PostFeed;
use App\Models\Comment;
use App\Models\Post;
use App\Policies\CommentPolicy;
use App\Policies\PostPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
                    Gate::policy(Post::class, PostPolicy::class);
                    Gate::policy(Comment::class,CommentPolicy::class);


    }
}
