<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\ManageDocuments;
use App\Models\Document;
use App\Models\DocumentCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use LogicException;


class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $modelLabel = 'Dokumen';

    protected static ?string $pluralModelLabel = 'Dokumen';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryFileUpload::make('file')
                        ->collection('document-files')
                        ->downloadable()
                        ->columnSpanFull()
                        ->live()
                        ->hiddenLabel(),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Select::make('document_category_id')
                    ->relationship('documentCategory', 'name')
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
                            ->unique(DocumentCategory::class, 'slug', ignoreRecord: true)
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
                Select::make('year')
                    ->label('Year')
                    ->options(function () {
                        $years = range(now()->year + 1, now()->year - 100);
                        $stringYears = array_map('strval', $years); // Ubah integer ke string
                        return array_combine($stringYears, $stringYears);
                    })
                    ->default(now()->year)
                    ->searchable()
                    ->required(),
                DatePicker::make('published_at')
                    ->label('Publishing date')
                    ->default(now()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('documentCategory.name')
                    ->label('Category')
                    ->searchable(),
                TextColumn::make('year')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('toggle_publish')
                        ->icon(fn (Document $record): string | BackedEnum | Htmlable => $record->published_at?->isPast()
                            ? (Heroicon::XCircle)
                            : (Heroicon::RocketLaunch))
                        ->label(fn (Document $record): string => $record->published_at?->isPast() ? 'Unpublish' : 'Publish')
                        ->color(fn (Document $record): string => $record->published_at?->isPast() ? 'warning' : 'info')
                        ->action(function (Document $record): void {
                            $record->update([
                                'published_at' => $record->published_at?->isPast() ? null : now(),
                            ]);

                            Notification::make()
                                ->title($record->published_at ? 'Post published' : 'Post unpublished')
                                ->success()
                                ->send();
                        }),
                Action::make('download')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (Document $record) {
                        $media = $record->getFirstMedia('document-files');

                        if ($media === null) {
                            Notification::make()
                                ->title('Dokumen belum memiliki file')
                                ->danger()
                                ->send();

                            return;
                        }

                        $disk = Storage::disk($media->disk);
                        $path = $media->getPathRelativeToRoot();

                        if (! $disk->exists($path)) {
                            Notification::make()
                                ->title('File tidak ditemukan di storage')
                                ->danger()
                                ->send();

                            return;
                        }

                        return $disk->download($path, $media->file_name);
                    }),
                ActionGroup::make([
                    EditAction::make()->color('warning'),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDocuments::route('/'),
        ];
    }
}
