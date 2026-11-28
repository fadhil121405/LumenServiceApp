<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\Post;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // admin & editor boleh create post
        Gate::define('create-post', function ($user) {
            return $user->role == 'editor' || $user->role == 'admin';
        });

        // read detail: admin semua, editor hanya miliknya
        Gate::define('show-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } else if ($user->role == 'editor') {
                return $post->user_id == $user->id;
            } else {
                return false;
            }
        });

        // delete: admin semua, editor hanya miliknya
        Gate::define('delete-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } else if ($user->role == 'editor') {
                return $post->user_id == $user->id;
            } else {
                return false;
            }
        });
    }

    /**
     * Boot the authentication services for the application.
     *
     * @return void
     */
    public function boot()
    {
        // Here you may define how you wish users to be authenticated for your Lumen
        // application. The callback which receives the incoming request instance
        // should return either a User instance or null. You're free to obtain
        // the User instance via an API token or any other method necessary.

        $this->app['auth']->viaRequest('api', function ($request) {
            if ($request->input('api_token')) {
                return User::where('api_token', $request->input('api_token'))->first();
            }
        });
    }
}
