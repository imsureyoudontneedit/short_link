<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Concerns\NotifiesControllerResponses;
use App\Filament\Resources\ShortLinkResource;
use App\Http\Controllers\ShortLinkController;
use App\Http\Requests\StoreShortLinkRequest;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateShortLink extends CreateRecord
{
    use NotifiesControllerResponses;

    protected static string $resource = ShortLinkResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $response = app(ShortLinkController::class)->create(
            auth()->user(),
            StoreShortLinkRequest::make($data),
        );

        return $this->notifyControllerResponse($response);
    }

    protected function getCreatedNotification(): ?Notification
    {
        return null;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
