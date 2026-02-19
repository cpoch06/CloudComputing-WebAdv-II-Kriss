<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\Slide;
use App\Models\News;
use App\Models\Topic;
use App\Models\User;
use Spatie\Permission\Models\Role;

class FrontServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        if (!Schema::hasTable('slides') || !Schema::hasTable('news') || !Schema::hasTable('topics') || !Schema::hasTable('users') || !Schema::hasTable('roles')) {
            return;
        }

        $slides = Slide::get();
        $news = News::with('topic')->orderBy('id','desc')->take(3)->get();
        $topics = Topic::get();
        $wtopics = Topic::latest()->take(4)->get();
        $doctorRoleExists = Role::query()
            ->where('name', 'doctor')
            ->where('guard_name', config('auth.defaults.guard'))
            ->exists();
        $doctors = $doctorRoleExists
            ? User::with('speciality')->role('doctor')->take(4)->get()
            : collect();
        view()->share('slides',$slides);
        view()->share('news',$news);
        view()->share('topics',$topics);
        view()->share('doctors',$doctors);
        view()->share('wtopics',$wtopics);
    }
}
