<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShortLinkResource\Pages;
use App\Filament\Resources\ShortLinkResource\RelationManagers\ClicksRelationManager;
use App\Filament\Resources\ShortLinkResource\Pages\ListShortLinks;
use App\Http\Controllers\ShortLinkController;
use App\Http\Requests\DeleteShortLinkRequest;
use App\Models\ShortLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShortLinkResource extends Resource
{
    protected static ?string $model = ShortLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'Мои ссылки';

    protected static ?string $modelLabel = 'ссылка';

    protected static ?string $pluralModelLabel = 'ссылки';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('original_url')
                    ->label('Оригинальный URL')
                    ->required()
                    ->maxLength(2048)
                    ->placeholder('https://example.com/page'),
                Forms\Components\TextInput::make('code')
                    ->label('Свой код')
                    ->placeholder('my-promo')
                    ->helperText('Необязательно. От '.ShortLink::SLUG_MIN_LENGTH.' до '.ShortLink::SLUG_MAX_LENGTH.' символов: латиница, цифры, - и _')
                    ->maxLength(ShortLink::SLUG_MAX_LENGTH),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Информация о ссылке')
                    ->schema([
                        Infolists\Components\TextEntry::make('original_url')
                            ->label('Оригинальный URL')
                            ->url(fn (ShortLink $record): string => $record->original_url)
                            ->openUrlInNewTab(),
                        Infolists\Components\TextEntry::make('short_url')
                            ->label('Короткая ссылка')
                            ->copyable()
                            ->copyMessage('Скопировано'),
                        Infolists\Components\TextEntry::make('clicks_count')
                            ->label('Всего переходов')
                            ->state(fn (ShortLink $record): int => $record->clicks()->count()),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Создана')
                            ->dateTime('d.m.Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('original_url')
                    ->label('Оригинальный URL')
                    ->limit(50)
                    ->searchable()
                    ->tooltip(fn (ShortLink $record): string => $record->original_url),
                Tables\Columns\TextColumn::make('short_url')
                    ->label('Короткая ссылка')
                    ->copyable()
                    ->copyMessage('Скопировано'),
                Tables\Columns\TextColumn::make('clicks_count')
                    ->label('Переходы')
                    ->counts('clicks')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(10)
            ->paginationPageOptions([10, 25, 50])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->action(function (ShortLink $record, ListShortLinks $livewire): void {
                        $user = auth()->user();
                        $response = app(ShortLinkController::class)->delete(
                            $user,
                            DeleteShortLinkRequest::make(['ids' => [$record->id]], $user),
                        );
                        $livewire->notifyControllerResponse($response);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->action(function ($records, ListShortLinks $livewire): void {
                            $user = auth()->user();
                            $response = app(ShortLinkController::class)->delete(
                                $user,
                                DeleteShortLinkRequest::make(['ids' => $records->pluck('id')->all()], $user),
                            );
                            $livewire->notifyControllerResponse($response);
                        }),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ClicksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShortLinks::route('/'),
            'create' => Pages\CreateShortLink::route('/create'),
            'view' => Pages\ViewShortLink::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}
