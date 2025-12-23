<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemLog extends Model
{
    protected $fillable = [
        'level',
        'module',
        'action',
        'message',
        'metadata',
        'user_id',
        'ip_address',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(
        string $level,
        string $module,
        string $action,
        string $message,
        ?array $metadata = null,
        ?int $userId = null
    ): void {
        self::create([
            'level' => $level,
            'module' => $module,
            'action' => $action,
            'message' => $message,
            'metadata' => $metadata,
            'user_id' => $userId ?? auth()->id(),
            'ip_address' => request()->ip(),
        ]);
    }
}
