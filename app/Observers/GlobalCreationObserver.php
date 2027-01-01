<?php

namespace App\Observers;

use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Model;

class GlobalCreationObserver
{
    public function created(Model $model): void
    {
        app(NotificationService::class)->notifyCreation($model);
    }
}
