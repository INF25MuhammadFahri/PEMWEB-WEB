<?php

namespace App\Models\Concerns;

trait GeneratesPrefixedId
{
    protected static function bootGeneratesPrefixedId(): void
    {
        static::creating(function (self $model): void {
            if (! empty($model->{$model->getKeyName()})) {
                return;
            }

            $prefix = static::idPrefix();
            $padLength = static::idPadLength();
            $max = 0;

            foreach (static::query()->pluck($model->getKeyName()) as $existingId) {
                $idStr = (string) $existingId;
                if (str_starts_with($idStr, $prefix)) {
                    $num = (int) substr($idStr, strlen($prefix));
                    if ($num > $max) {
                        $max = $num;
                    }
                }
            }

            $model->{$model->getKeyName()} = $prefix.str_pad((string) ($max + 1), $padLength, '0', STR_PAD_LEFT);
        });
    }

    abstract protected static function idPrefix(): string;

    protected static function idPadLength(): int
    {
        return 2;
    }
}
