<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait HasAutoStringCode
{
    public function initializeHasAutoStringCode(): void
    {
        $this->incrementing = false;
        $this->keyType = 'string';
    }

    public function getIncrementing(): bool
    {
        return false;
    }

    public function getKeyType(): string
    {
        return 'string';
    }

    public static function bootHasAutoStringCode(): void
    {
        static::creating(function ($model) {
            $keyName = $model->getKeyName();
            if (!empty($model->{$keyName})) {
                return;
            }

            $prefix = defined('static::CODE_PREFIX') ? static::CODE_PREFIX : 'ID';
            $padLength = defined('static::CODE_PAD') ? (int) static::CODE_PAD : 2;
            $table = $model->getTable();

            $codes = DB::table($table)
                ->where($keyName, 'like', $prefix . '%')
                ->pluck($keyName);

            $maxNum = 0;
            $prefixLen = strlen($prefix);
            foreach ($codes as $code) {
                $suffix = substr((string) $code, $prefixLen);
                if (ctype_digit($suffix)) {
                    $num = (int) $suffix;
                    if ($num > $maxNum) {
                        $maxNum = $num;
                    }
                }
            }

            $next = $maxNum + 1;
            do {
                $candidate = $prefix . str_pad((string) $next, $padLength, '0', STR_PAD_LEFT);
                $exists = DB::table($table)->where($keyName, $candidate)->exists();
                if (!$exists) {
                    break;
                }
                $next++;
            } while (true);

            $model->{$keyName} = $candidate;
        });
    }
}
