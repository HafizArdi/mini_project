<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model): void {
            self::writeLog($model, 'created', null, self::filtered($model->getAttributes()));
        });

        static::updated(function (Model $model): void {
            $changes = $model->getChanges();
            $changes = self::filtered($changes);

            if ($changes === []) {
                return;
            }

            $original = Arr::only($model->getOriginal(), array_keys($changes));
            $original = self::filtered($original);

            self::writeLog($model, 'updated', $original, $changes);
        });

        static::deleted(function (Model $model): void {
            self::writeLog($model, 'deleted', self::filtered($model->getOriginal()), null);
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function (Model $model): void {
                self::writeLog($model, 'restored', null, self::filtered($model->getAttributes()));
            });
        }
    }

    private static function writeLog(Model $model, string $action, ?array $old, ?array $new): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        $request = request();

        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $model::class,
            'subject_id' => (string) $model->getKey(),

            'url' => $request?->fullUrl(),
            'method' => $request?->method(),
            'ip' => $request?->ip(),
            'user_agent' => substr((string) ($request?->userAgent() ?? ''), 0, 500),

            'old_values' => $old,
            'new_values' => $new,
        ]);
    }

    private static function filtered(array $data): array
    {
        $exclude = [
            'password',
            'remember_token',
            'created_at',
            'updated_at',
            'deleted_at',
        ];

        return Arr::except($data, $exclude);
    }
}
