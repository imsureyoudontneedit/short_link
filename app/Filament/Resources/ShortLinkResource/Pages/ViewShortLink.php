<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Concerns\NotifiesControllerResponses;
use App\Filament\Resources\ShortLinkResource;
use App\Http\Controllers\ShortLinkController;
use App\Http\Requests\DeleteShortLinkRequest;
use App\Models\ShortLink;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewShortLink extends ViewRecord
{
    use NotifiesControllerResponses;

    protected static string $resource = ShortLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->action(function (ShortLink $record): void {
                    $user = auth()->user();
                    $response = app(ShortLinkController::class)->delete(
                        $user,
                        DeleteShortLinkRequest::make(['ids' => [$record->id]], $user),
                    );

                    $this->notifyControllerResponse($response);

                    if (($response['message']['type'] ?? '') === 'success') {
                        $this->redirect($this->getResource()::getUrl('index'));
                    }
                }),
        ];
    }
}
