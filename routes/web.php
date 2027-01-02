
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\PublicArtistController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\MemberDashboardController;

// Contrôleurs publics
use App\Http\Controllers\Community\CommunityController as PublicCommunityController;

// Participation des membres
use App\Http\Controllers\Community\PostController;
use App\Http\Controllers\Community\CommentController;
use App\Http\Controllers\Community\ReactionController;
use App\Http\Controllers\Community\ReportController;

// Administration
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ArticleRevisionController;
use App\Http\Controllers\Admin\FanzineController;
use App\Http\Controllers\Admin\CommunityController;
use App\Http\Controllers\Admin\CommunityReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ArtistController;
use App\Http\Controllers\Admin\ArtistMemberController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\RecordLabelController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\DirectoryEntryController;
use App\Http\Controllers\Admin\DirectoryCategoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventCategoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\FanzineIssueController;
use App\Http\Controllers\Admin\FanzineContributorController;
use App\Http\Controllers\Admin\CommunityPostController;
use App\Http\Controllers\Admin\CommunityCommentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\MemberController;

/*
|--------------------------------------------------------------------------
| FAÇADE PUBLIQUE — INDOCILE
|--------------------------------------------------------------------------
*/

Route::controller(PublicPageController::class)->group(function () {

    Route::get('/', 'home')->name('home');
    Route::get('/culture', 'culture')->name('culture');

    Route::get('/articles', [PublicArticleController::class, 'index'])
        ->name('articles.index');

    Route::get('/articles/{article:slug}', [PublicArticleController::class, 'show'])
        ->name('articles.show');

    Route::get('/musique', 'musique')->name('musique');
    Route::get('/artistes', 'artistes')->name('artistes');


    Route::get('/fanzines', 'fanzines')->name('fanzines');
    Route::get('/fanzines/{fanzine:slug}', [PublicPageController::class, 'showFanzine'])
        ->name('fanzines.show');
    Route::get('/fanzines/{fanzine:slug}/numero/{issue:slug}', [PublicPageController::class, 'showFanzineIssue'])
        ->name('fanzines.issues.show');

    Route::get('/repertoire', 'repertoire')->name('repertoire');

    Route::get('/recherche', 'search')->name('search');
});

Route::controller(PublicArtistController::class)->group(function () {
    Route::get('/artistes/tous', 'index')->name('artistes.index');

    Route::get('/artistes/{artist:slug}', 'show')
        ->name('artistes.show');
});

/*
|--------------------------------------------------------------------------
| Agenda public
|--------------------------------------------------------------------------
*/

Route::get('/agenda', [PublicEventController::class, 'index'])
    ->name('agenda.index');

Route::get('/agenda/{event:slug}', [PublicEventController::class, 'show'])
    ->name('agenda.show');

/*
|--------------------------------------------------------------------------
| COMMUNAUTÉ PUBLIQUE
|--------------------------------------------------------------------------
| Consultation accessible aux visiteurs.
*/

Route::get('/communaute', [PublicCommunityController::class, 'index'])
    ->name('communaute');

Route::get('/communaute/salon/{room:slug}', [PublicCommunityController::class, 'room'])
    ->name('communaute.rooms.show');

Route::get('/communaute/publication/{post}', [PublicCommunityController::class, 'show'])
    ->name('communaute.posts.show');


/*
|--------------------------------------------------------------------------
| SYSTÈME DE DESIGN
|--------------------------------------------------------------------------
*/

Route::view('/design', 'pages.design-system')
    ->name('design');

/*
|--------------------------------------------------------------------------
| ESPACE MEMBRE
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [MemberDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| NOTIFICATIONS DES MEMBRES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('notifications')
    ->name('notifications.')
    ->group(function () {

        Route::get('/', [NotificationController::class, 'index'])
            ->name('index');

        Route::patch('/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('read-all');

        Route::patch('/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('read');

        Route::delete('/{notification}', [NotificationController::class, 'destroy'])
            ->name('destroy');
    });
/*
|--------------------------------------------------------------------------
| PARTICIPATION À LA COMMUNAUTÉ
|--------------------------------------------------------------------------
| Les membres connectés peuvent publier, commenter, réagir et signaler.
*/

Route::middleware('auth')
    ->prefix('communaute')
    ->name('community.')
    ->group(function () {

        // PUBLICATIONS
        Route::get('/publications/create', [PostController::class, 'create'])
            ->name('posts.create');

        Route::get('/publications/{post}/edit', [PostController::class, 'edit'])
            ->name('posts.edit');

        Route::post('/publications', [PostController::class, 'store'])
            ->name('posts.store');

        Route::put('/publications/{post}', [PostController::class, 'update'])
            ->name('posts.update');

        Route::delete('/publications/{post}', [PostController::class, 'destroy'])
            ->name('posts.destroy');

        // COMMENTAIRES
        Route::post('/publications/{post}/commentaires', [CommentController::class, 'store'])
            ->name('comments.store');

        Route::delete('/commentaires/{comment}', [CommentController::class, 'destroy'])
            ->name('comments.destroy');

        // RÉACTIONS
        Route::post('/publications/{post}/reactions', [ReactionController::class, 'toggle'])
            ->name('reactions.toggle');

        // SIGNALEMENTS
        Route::post('/signalements', [ReportController::class, 'store'])
            ->name('reports.store');
    });

/*
|--------------------------------------------------------------------------
| QUARTIER GÉNÉRAL — ADMINISTRATION
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // TABLEAU DE BORD
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // UTILISATEURS
        Route::resource('users', UserController::class)
            ->except(['create', 'store', 'destroy', 'show']);

        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.status');

        // Gestion des rôles
        Route::resource('roles', RoleController::class)
            ->only(['index', 'edit', 'update']);

        // ARTISTES
        Route::resource('artists', ArtistController::class)
            ->except(['show']);

        /*
        |--------------------------------------------------------------------------
        | Gestion des profils membres
        |--------------------------------------------------------------------------
        */

        Route::prefix('members')->name('members.')->controller(MemberController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{user}', 'show')->name('show');
            Route::get('/{user}/edit', 'edit')->name('edit');
            Route::put('/{user}', 'update')->name('update');
            Route::patch('/{user}/toggle-visibility', 'toggleVisibility')->name('toggleVisibility');
            Route::delete('/{user}', 'destroy')->name('destroy');
        });

        // ARTICLES
        Route::resource('articles', ArticleController::class);

        // CATÉGORIES
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // ÉTIQUETTES
        Route::resource('tags', TagController::class)
            ->except(['show']);

        // RÉVISIONS
        Route::get('/revisions', [ArticleRevisionController::class, 'index'])
            ->name('revisions.index');

        Route::get('/revisions/{revision}', [ArticleRevisionController::class, 'show'])
            ->name('revisions.show');

        // FANZINES
        Route::resource('fanzines', FanzineController::class);

        Route::patch('/fanzines/{fanzine}/featured', [FanzineController::class, 'toggleFeatured'])
            ->name('fanzines.featured');

        /*
        |--------------------------------------------------------------------------
        | MODÉRATION DE LA COMMUNAUTÉ
        |--------------------------------------------------------------------------
        */

        // PUBLICATIONS
        Route::get('/community', [CommunityController::class, 'index'])
            ->name('community.index');

        Route::patch('/community/{post}/visibility', [CommunityController::class, 'toggleVisibility'])
            ->name('community.visibility');

        Route::patch('/community/{post}/pin', [CommunityController::class, 'togglePin'])
            ->name('community.pin');

        Route::delete('/community/{post}', [CommunityController::class, 'destroy'])
            ->name('community.destroy');

        Route::resource('community-posts', CommunityPostController::class)
            ->parameters(['community-posts' => 'post']);


        Route::get('/reports', [CommunityReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [CommunityReportController::class, 'show'])
            ->name('reports.show');

        Route::patch('/reports/{report}', [CommunityReportController::class, 'update'])
            ->name('reports.update');

        // COMMENTAIRES
        // Route::get('/community/comments', [CommunityController::class, 'commentsIndex'])
        //     ->name('community.comments.index');

        // Route::patch('/community/comments/{comment}/visibility', [CommunityController::class, 'toggleCommentVisibility'])
        //     ->name('community.comments.visibility');

        // Route::delete('/community/comments/{comment}', [CommunityController::class, 'destroyComment'])
        //     ->name('community.comments.destroy');

        // Modération des commentaires
        Route::prefix('community/comments')->name('community.comments.')->group(function () {

            Route::get('/', [CommunityCommentController::class, 'index'])
                ->name('index');

            Route::patch('/{comment}/visibility', [CommunityCommentController::class, 'toggleVisibility'])
                ->name('visibility');

            Route::delete('/{comment}', [CommunityCommentController::class, 'destroy'])
                ->name('destroy');
        });

        // ARTISTE MEMBER
        Route::get('artists/{artist}/members', [ArtistMemberController::class, 'index'])
            ->name('artists.members.index');

        Route::get('artists/{artist}/members/create', [ArtistMemberController::class, 'create'])
            ->name('artists.members.create');

        Route::post('artists/{artist}/members', [ArtistMemberController::class, 'store'])
            ->name('artists.members.store');

        Route::get('artists/{artist}/members/{membership}/edit', [ArtistMemberController::class, 'edit'])
            ->name('artists.members.edit');

        Route::put('artists/{artist}/members/{membership}', [ArtistMemberController::class, 'update'])
            ->name('artists.members.update');

        Route::delete('artists/{artist}/members/{membership}', [ArtistMemberController::class, 'destroy'])
            ->name('artists.members.destroy');

        // GENRES MUSICAUX
        Route::resource('genres', GenreController::class)
            ->except(['show']);

        // MAISONS DE DISQUES
        Route::resource('record-labels', RecordLabelController::class)
            ->except(['show']);

        // ALBUMS
        Route::resource('albums', AlbumController::class)
            ->except(['show']);

        // Répertoire indépendant
        Route::resource('directory-entries', DirectoryEntryController::class);

        Route::resource('directory-categories', DirectoryCategoryController::class);

        // ÉVÉNEMENTS ET AGENDA CULTUREL
        Route::resource('events', EventController::class);
        Route::resource('event-categories', EventCategoryController::class);

        // MÉDIATHÈQUE
        Route::resource('media', MediaController::class)
            ->parameters(['media' => 'media'])
            ->except(['destroy']);

        Route::delete('media/{media}', [MediaController::class, 'destroy'])
            ->name('media.destroy');

        Route::patch('media/{media}/archive', [MediaController::class, 'toggleArchive'])
            ->name('media.archive');

        Route::resource('fanzine-issues', FanzineIssueController::class)
            ->parameters(['fanzine-issues' => 'issue']);

        Route::resource(
            'fanzine-contributors',
            FanzineContributorController::class
        );

        /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS ADMINISTRATEUR
    |--------------------------------------------------------------------------
    */

        Route::prefix('notifications')
            ->name('notifications.')
            ->group(function () {

                Route::get('/', [AdminNotificationController::class, 'index'])
                    ->name('index');

                Route::patch('/read-all', [AdminNotificationController::class, 'markAllAsRead'])
                    ->name('read-all');

                Route::patch('/{notification}/read', [AdminNotificationController::class, 'markAsRead'])
                    ->name('read');

                Route::delete('/{notification}', [AdminNotificationController::class, 'destroy'])
                    ->name('destroy');
            });
    });

/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
