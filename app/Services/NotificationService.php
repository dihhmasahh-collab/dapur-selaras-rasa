<?php

namespace App\Services;

use App\Models\Notification as AppNotification;
use App\Models\User;

class NotificationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function toUser(
        User|int $user,
        string $title,
        string $message,
        array $data = [],
        ?string $type = null
    ): AppNotification {
        $userId = $user instanceof User ? $user->id : $user;

        return AppNotification::query()->create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data === [] ? null : $data,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function toAdmins(
        string $title,
        string $message,
        array $data = [],
        ?string $type = null
    ): void {
        User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->select('id')
            ->chunkById(100, function ($admins) use ($title, $message, $data, $type) {
                foreach ($admins as $admin) {
                    $this->toUser($admin->id, $title, $message, $data, $type);
                }
            });
    }
}
