<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSetting as SettingsGeneralSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Settings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string $settings = SettingsGeneralSetting::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile')
                    ->schema([
                        FileUpload::make('logo')
                            ->image()
                            ->disk('public')
                            ->directory('settings')
                            ->visibility('public')
                            ->imageEditor()
                            ->required(),
                        Textarea::make('address')
                            ->required(),
                        Group::make()
                            ->columns(2)
                            ->schema([
                                TextInput::make('phone')
                                    ->prefix('+62')
                                    ->tel()
                                    ->required(),
                                TextInput::make('email')
                                    ->required()
                                    ->email(),
                            ]),
                        Fieldset::make('Operating Hours')
                            ->columns(2)
                            ->schema([
                                TextInput::make('day_of_week')
                                    ->columnSpanFull()
                                    ->required(),
                                TextInput::make('open_at')
                                    ->type('time')
                                    ->required(),
                                TextInput::make('close_at')
                                    ->type('time')
                                    ->required(),
                        ]),
                    ]),
                Section::make('Social Media Links')
                ->schema([
                    Repeater::make('links')
                        ->schema([
                            TextInput::make('label')->required(),
                            TextInput::make('url')
                                ->url()
                                ->required(),
                        ])
                        ->columns(2),
                ])
            ]);
    }
}
