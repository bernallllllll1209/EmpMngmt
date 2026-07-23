<?php

namespace App\Observers;

use App\Models\User;
use App\Models\AuditLog;

class UserObserver
{
    public function created(User $user): void
    {
        AuditLog::record(
            action: 'Created',
            module: 'User Management',
            details: "Created user account for {$user->name} ({$user->email})"
        );
    }

    public function updated(User $user): void
    {
        // Capture specific updated fields
        $changes = array_keys($user->getChanges());
        $fields = implode(', ', $changes);

        AuditLog::record(
            action: 'Edited',
            module: 'User Management',
            details: "Updated fields ({$fields}) for user {$user->name}"
        );
    }

    public function deleted(User $user): void
    {
        AuditLog::record(
            action: 'Deleted',
            module: 'User Management',
            details: "Deleted user account {$user->name}"
        );
    }
}