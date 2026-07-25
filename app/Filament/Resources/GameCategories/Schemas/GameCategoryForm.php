<?php

namespace App\Filament\Resources\GameCategories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GameCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Card Image')
                    ->image()
                    ->disk('public')
                    ->directory('game-categories')
                    ->imageEditor()
                    ->required()
                    ->columnSpanFull()
                    ->helperText('Recommended 400×300 (4:3) image.'),

                TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description (optional)')
                    ->rows(3)
                    ->maxLength(500),

                TextInput::make('link')
                    ->label('Play Button Link (URL)')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://example.com/play')
                    ->helperText('Where the PLAY NOW button goes. Leave blank for none.'),

                TextInput::make('tag')
                    ->label('Badge (optional)')
                    ->maxLength(50)
                    ->placeholder('e.g. Live')
                    ->helperText('Small badge shown on the card, like "Live". Leave blank for none.'),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Only active categories show on the website.'),
            ]);
    }
}
