<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('quick_publish')
                ->icon(Heroicon::RocketLaunch)
                ->color('info')
                ->keyBindings(['mod+shift+p'])
                ->visible(fn (Page $record): bool => ! $record->published_at?->isPast())
                ->action(function (Page $record): void {
                    $record->update(['published_at' => now()]);
                    $this->refreshFormData(['published_at']);

                    Notification::make()
                        ->title('Page published')
                        ->success()
                        ->send();
                }),
            Action::make('unpublish')
                ->icon(Heroicon::XCircle)
                ->color('warning')
                ->visible(fn (Page $record): bool => (bool) $record->published_at?->isPast())
                ->action(function (Page $record): void {
                    $record->update(['published_at' => null]);
                    $this->refreshFormData(['published_at']);

                    Notification::make()
                        ->title('Page unpublished')
                        ->warning()
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }
}
