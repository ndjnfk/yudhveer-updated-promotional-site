<?php

namespace App\Filament\Resources\Marquees\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MarqueeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('text')
                    ->label('Marquee Text')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull()
                    ->placeholder('Welcome to WINZONE! Play Big. Win Bigger.')
                    ->helperText('The scrolling message shown in the marquee on the home page.'),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Only active messages show on the website.'),
            ]);
    }
}
