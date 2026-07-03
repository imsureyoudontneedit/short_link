<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Concerns\NotifiesControllerResponses;
use App\Filament\Resources\ShortLinkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListShortLinks extends ListRecords
{
    use NotifiesControllerResponses;

    protected static string $resource = ShortLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Создать ссылку'),
        ];
    }
}
