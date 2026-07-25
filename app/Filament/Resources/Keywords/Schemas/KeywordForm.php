<?php

namespace App\Filament\Resources\Keywords\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KeywordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('text')
                    ->label('Keywords')
                    ->required()
                    ->rows(12)
                    ->columnSpanFull()
                    ->placeholder("Live Casino Games\nOnline Slots\nSports Betting\nEsports\nInstant Withdrawals")
                    ->helperText('Add one keyword per line — enter all of them here at once. Each line becomes its own point on the website.'),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Only active keywords show on the website.'),
            ]);
    }
}
