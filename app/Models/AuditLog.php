<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'username',
        'department',
        'action',
        'module',
        'details',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper method to record audit logs.
     */
    public static function record(string $action, string $module, ?string $details = null): self
    {
        $user = auth()->user();

        return static::create([
            'user_id'    => $user?->id,
            'username'   => $user?->username ?? $user?->name ?? 'System',
            'department' => $user?->department ?? 'General',
            'action'     => $action,
            'module'     => $module,
            'details'    => $details,
            'ip_address' => request()->ip(),
        ]);
    }
}