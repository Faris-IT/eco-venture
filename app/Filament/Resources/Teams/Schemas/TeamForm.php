<?php

namespace App\Filament\Resources\Teams\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Team Member Information')
                    ->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('position')
                            ->label('Position')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('bio')
                            ->label('Bio')
                            ->rows(5)
                            ->columnSpanFull(),

                        FileUpload::make('photo')
                            ->label('Photo')
                            ->image()
                            ->disk('public')
                            ->directory('team')
                            ->visibility('public')
                            ->imageEditor(),
                    ])
                    ->columns(2),
            ]);
    }
}