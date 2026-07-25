<?php

namespace App\Filament\Resources\Marquees\Pages;

use App\Filament\Resources\Marquees\MarqueeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMarquee extends EditRecord
{
    protected static string $resource = MarqueeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
