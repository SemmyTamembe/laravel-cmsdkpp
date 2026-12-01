<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\Page;
use App\Models\PageCategory;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use LogicException;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->maxLength(30)
                    ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                TextInput::make('slug')
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->maxLength(255)
                    ->unique(Page::class, 'slug', ignoreRecord: true),

                RichEditor::make('content')
                    ->required()
                    ->columnSpan('full'),

                Select::make('page_category_id')
                    ->relationship('pageCategory', 'name')
                    ->searchable()
                    ->preload()
                    ->manageOptionForm([
                        TextInput::make('name')
                            ->label('Nama Kategori Baru')
                            ->live(onBlur: true)
                            ->required()
                            ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug($state)))
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->dehydrated()
                            ->disabled()
                            ->unique(PageCategory::class, 'slug', ignoreRecord: true)
                            ->required(),
                    ])
                    ->manageOptionActions(fn (Action $action) => $action->extraModalFooterActions([
                        Action::make('delete')
                            ->color('danger')
                            ->requiresConfirmation()
                            ->action(function (Select $component): void {
                                $category = $component->getSelectedRecord()
                                    ?? throw new LogicException('Kategori yang dipilih tidak ditemukan.');

                                $category->delete();
                                $component->state(null);
                                $component->refreshSelectedOptionLabel();
                            }),
                    ]))
                    ->required(),

                DatePicker::make('published_at')
                    ->label('Publishing date'),
            ]);
    }
}
