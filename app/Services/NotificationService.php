<?php

namespace App\Services;

use App\Models\User;
use App\Models\FanzineIssue;
use App\Models\Track;
use App\Notifications\GlobalCreationNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NotificationService
{
    public function notifyCreation(Model $model, ?User $creator = null): void
    {
        $creator = $creator ?? $this->resolveCreator($model);

        $label = $this->getModelLabel($model);
        $name = $this->getModelName($model);
        $description = $this->getModelDescription($model);
        $icon = $this->getModelIcon($model);

        $date = $model->created_at
            ? $model->created_at->format('d/m/Y à H:i')
            : now()->format('d/m/Y à H:i');

        $creatorName = $creator?->name ?? 'Utilisateur non identifié';

        // Notification personnelle
        if ($creator) {
            $creator->notify(new GlobalCreationNotification(
                title: "{$label} créé",
                message: $this->buildMessage(
                    $name,
                    $label,
                    $description,
                    $creatorName,
                    $date,
                    false
                ),
                icon: $icon,
                audience: 'member',
                context: $this->buildContext(
                    $model,
                    $creator,
                    $label,
                    $name,
                    $description,
                    $date
                ),
            ));
        }

        // Administrateurs actifs, sans doublon avec le créateur
        $admins = User::query()
            ->where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->when($creator, function ($query) use ($creator) {
                $query->where('id', '!=', $creator->id);
            })
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(new GlobalCreationNotification(
                title: "Nouvelle création : {$label}",
                message: $this->buildMessage(
                    $name,
                    $label,
                    $description,
                    $creatorName,
                    $date,
                    true
                ),
                icon: $icon,
                audience: 'admin',
                context: $this->buildContext(
                    $model,
                    $creator,
                    $label,
                    $name,
                    $description,
                    $date
                ),
            ));
        }
    }

    private function resolveCreator(Model $model): ?User
    {
        if ($model instanceof User) {
            return $model;
        }

        foreach (['author_id', 'user_id', 'uploaded_by', 'created_by'] as $field) {
            $userId = $model->getAttribute($field);

            if ($userId) {
                return User::find($userId);
            }
        }

        if ($model instanceof FanzineIssue) {
            return $model->fanzine?->author;
        }

        if ($model instanceof Track) {
            return $model->album?->author;
        }

        return auth()->user();
    }

    private function getModelLabel(Model $model): string
    {
        $labels = [
            'User' => 'Nouveau membre',
            'Article' => 'Article',
            'ArticleRevision' => 'Révision d’article',
            'Artist' => 'Artiste',
            'Album' => 'Album',
            'Track' => 'Morceau',
            'RecordLabel' => 'Maison de disques',
            'Fanzine' => 'Fanzine',
            'FanzineIssue' => 'Numéro de fanzine',
            'FanzineContributor' => 'Collaborateur',
            'Event' => 'Événement',
            'DirectoryEntry' => 'Entrée du répertoire',
            'Media' => 'Média',
            'CommunityPost' => 'Discussion communautaire',
            'CommunityComment' => 'Commentaire',
            'CommunityReaction' => 'Réaction',
            'CommunityReport' => 'Signalement',
            'CommunityRoom' => 'Salon communautaire',
            'Category' => 'Catégorie éditoriale',
            'Tag' => 'Étiquette',
            'Genre' => 'Genre musical',
            'DirectoryCategory' => 'Catégorie du répertoire',
            'EventCategory' => 'Catégorie événementielle',
            'MediaCategory' => 'Catégorie média',
        ];

        return $labels[class_basename($model)]
            ?? Str::headline(class_basename($model));
    }

    private function getModelName(Model $model): string
    {
        $fields = [
            'CommunityPost' => ['title', 'name'],
            'CommunityComment' => ['body', 'content', 'message'],
            'CommunityRoom' => ['name', 'title'],
            'Article' => ['title', 'name'],
            'Artist' => ['name', 'stage_name'],
            'Album' => ['title', 'name'],
            'Track' => ['title', 'name'],
            'RecordLabel' => ['name'],
            'Fanzine' => ['name', 'title'],
            'FanzineIssue' => ['title', 'name', 'number'],
            'Event' => ['title', 'name'],
            'DirectoryEntry' => ['name', 'title'],
            'Media' => ['title', 'name', 'original_name', 'file_name'],
            'Category' => ['name', 'title'],
            'Tag' => ['name', 'title'],
            'Genre' => ['name', 'title'],
        ];

        $class = class_basename($model);

        foreach ($fields[$class] ?? [] as $field) {
            $value = $model->getAttribute($field);

            if (is_scalar($value) && trim((string) $value) !== '') {
                return Str::limit((string) $value, 100);
            }
        }

        foreach (['title', 'name', 'label', 'original_name', 'file_name'] as $field) {
            $value = $model->getAttribute($field);

            if (is_scalar($value) && trim((string) $value) !== '') {
                return Str::limit((string) $value, 100);
            }
        }

        return $this->getModelLabel($model) . ' #' . $model->getKey();
    }

    private function getModelDescription(Model $model): ?string
    {
        foreach (
            [
                'subtitle',
                'excerpt',
                'description',
                'biography',
                'body',
                'content',
                'message',
            ] as $field
        ) {
            $value = $model->getAttribute($field);

            if (is_string($value) && trim(strip_tags($value)) !== '') {
                return Str::limit(
                    trim(strip_tags($value)),
                    180
                );
            }
        }

        return null;
    }

    private function buildMessage(
        string $name,
        string $label,
        ?string $description,
        string $creatorName,
        string $date,
        bool $isAdmin
    ): string {
        $message = $isAdmin
            ? "Un nouveau contenu a été créé sur INDOCILE.\n\n"
            : "Ta création a bien été enregistrée sur INDOCILE.\n\n";

        $message .= "Titre : {$name}\n";
        $message .= "Type : {$label}\n";

        if ($description) {
            $message .= "Description : {$description}\n";
        }

        if ($isAdmin) {
            $message .= "Créé par : {$creatorName}\n";
        }

        $message .= "Date : {$date}";

        return $message;
    }

    private function buildContext(
        Model $model,
        ?User $creator,
        string $label,
        string $name,
        ?string $description,
        string $date
    ): array {
        return [
            'model' => class_basename($model),
            'model_id' => $model->getKey(),
            'label' => $label,
            'name' => $name,
            'description' => $description,
            'creator_id' => $creator?->id,
            'creator_name' => $creator?->name,
            'created_at' => $date,
        ];
    }

    private function getModelIcon(Model $model): string
    {
        $icons = [
            'User' => 'bi-person-plus',
            'Article' => 'bi-file-earmark-text',
            'Artist' => 'bi-music-note-beamed',
            'Album' => 'bi-disc',
            'Track' => 'bi-music-note',
            'RecordLabel' => 'bi-vinyl',
            'Fanzine' => 'bi-journal-richtext',
            'FanzineIssue' => 'bi-book',
            'FanzineContributor' => 'bi-people',
            'Event' => 'bi-calendar-event',
            'DirectoryEntry' => 'bi-journal-bookmark',
            'Media' => 'bi-images',
            'CommunityPost' => 'bi-chat-square-text',
            'CommunityComment' => 'bi-chat-dots',
            'CommunityReaction' => 'bi-heart',
            'CommunityReport' => 'bi-flag',
            'CommunityRoom' => 'bi-people',
        ];

        return $icons[class_basename($model)] ?? 'bi-plus-circle';
    }
}
