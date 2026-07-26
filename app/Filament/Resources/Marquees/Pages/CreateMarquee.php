<?php

namespace App\Filament\Resources\Marquees\Pages;

use App\Filament\Resources\Marquees\MarqueeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMarquee extends CreateRecord
{
    protected static string $resource = MarqueeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
