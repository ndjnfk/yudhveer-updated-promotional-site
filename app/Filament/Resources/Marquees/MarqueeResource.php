<?php

namespace App\Filament\Resources\Marquees;

use App\Filament\Resources\Marquees\Pages\CreateMarquee;
use App\Filament\Resources\Marquees\Pages\EditMarquee;
use App\Filament\Resources\Marquees\Pages\ListMarquees;
use App\Filament\Resources\Marquees\Schemas\MarqueeForm;
use App\Filament\Resources\Marquees\Tables\MarqueesTable;
use App\Models\Marquee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MarqueeResource extends Resource
{
    protected static ?string $model = Marquee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    public static function form(Schema $schema): Schema
    {
        return MarqueeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarqueesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMarquees::route('/'),
            'create' => CreateMarquee::route('/create'),
            'edit' => EditMarquee::route('/{record}/edit'),
        ];
    }
}
