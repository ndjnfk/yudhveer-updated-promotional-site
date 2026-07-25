<?php

namespace App\Filament\Resources\Marquees\Pages;

use App\Filament\Resources\Marquees\MarqueeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMarquees extends ListRecords
{
    protected static string $resource = MarqueeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
