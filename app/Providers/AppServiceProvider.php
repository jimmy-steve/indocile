<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Observers\GlobalCreationObserver;

// Modèles surveillés
use App\Models\User;
use App\Models\Article;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Track;
use App\Models\RecordLabel;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Genre;
use App\Models\Fanzine;
use App\Models\FanzineIssue;
use App\Models\FanzineContributor;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\DirectoryEntry;
use App\Models\DirectoryCategory;
use App\Models\Media;
use App\Models\MediaCategory;
use App\Models\CommunityPost;
use App\Models\CommunityComment;
use App\Models\CommunityReaction;
use App\Models\CommunityReport;
use App\Models\CommunityRoom;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $models = [
            User::class,
            Article::class,
            Artist::class,
            Album::class,
            Track::class,
            RecordLabel::class,
            Category::class,
            Tag::class,
            Genre::class,
            Fanzine::class,
            FanzineIssue::class,
            FanzineContributor::class,
            Event::class,
            EventCategory::class,
            DirectoryEntry::class,
            DirectoryCategory::class,
            Media::class,
            MediaCategory::class,
            CommunityPost::class,
            CommunityComment::class,
            CommunityReaction::class,
            CommunityReport::class,
            CommunityRoom::class,
        ];

        foreach ($models as $model) {
            $model::observe(GlobalCreationObserver::class);
        }
    }
}
