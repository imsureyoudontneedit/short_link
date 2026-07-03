<?php

namespace App\Filament\Concerns;

use Filament\Notifications\Notification;

trait NotifiesControllerResponses
{
    protected function notifyControllerResponse(array $response): mixed
    {
        $message = $response['message'] ?? null;

        if ($message) {
            $notification = Notification::make()
                ->title($message['title']);

            if (! empty($message['body'])) {
                $notification->body($message['body']);
            }

            match ($message['type'] ?? 'success') {
                'danger', 'error' => $notification->danger(),
                'warning' => $notification->warning(),
                'info' => $notification->info(),
                default => $notification->success(),
            };

            $notification->send();
        }

        return $response['data'] ?? null;
    }
}
