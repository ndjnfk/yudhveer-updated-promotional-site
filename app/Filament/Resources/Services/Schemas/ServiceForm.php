<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Service Image')
                    ->image()
                    ->disk('public')
                    ->directory('services')
                    ->imageEditor()
                    ->required()
                    ->columnSpanFull()
                    ->helperText('This full image is shown on the card.'),

                TextInput::make('link')
                    ->label('Link (URL)')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://example.com/service')
                    ->helperText('Opens when the image is clicked. Leave blank for none.'),

                TextInput::make('title')
                    ->label('Title (optional — for reference only)')
                    ->maxLength(255)
                    ->helperText('Not shown on the site; used as the image alt text.'),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first.'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Only active services show on the website.'),
            ]);
    }
}
