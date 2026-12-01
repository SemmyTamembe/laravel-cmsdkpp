<?php

namespace App\Filament\Resources\Posts\Pages;

use Filament\Notifications\Notification;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('quick_publish')
                ->icon(Heroicon::RocketLaunch)
                ->color('info')
                ->keyBindings(['mod+shift+p'])
                ->visible(fn (Post $record): bool => ! $record->published_at?->isPast())
                ->action(function (Post $record): void {
                    $record->update(['published_at' => now()]);
                    $this->refreshFormData(['published_at']);

                    Notification::make()
                        ->title('Post published')
                        ->success()
                        ->send();
                }),
            Action::make('unpublish')
                ->icon(Heroicon::XCircle)
                ->color('warning')
                ->visible(fn (Post $record): bool => (bool) $record->published_at?->isPast())
                ->action(function (Post $record): void {
                    $record->update(['published_at' => null]);
                    $this->refreshFormData(['published_at']);

                    Notification::make()
                        ->title('Post unpublished')
                        ->warning()
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }
}
