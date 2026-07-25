<?php

namespace App\Filament\Resources\Slides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Slider Image')
                    ->image()
                    ->disk('public')
                    ->directory('slides')
                    ->imageEditor()
                    ->required()
                    ->columnSpanFull()
                    ->helperText('Recommended wide banner image (e.g. 1920×640).'),

                TextInput::make('link')
                    ->label('Link (URL)')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://example.com/offer')
                    ->helperText('Where the slide should go when clicked. Leave blank for no link.'),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Only active slides show on the website.'),
            ]);
    }
}
