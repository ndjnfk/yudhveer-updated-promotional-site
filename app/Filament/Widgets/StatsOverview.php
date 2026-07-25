<?php

namespace App\Filament\Widgets;

use App\Models\GameCategory;
use App\Models\Keyword;
use App\Models\Service;
use App\Models\Slide;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Slides', Slide::count())
                ->description('Hero slider images')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('warning'),

            Stat::make('Game Categories', GameCategory::count())
                ->description('Game cards on home')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('info'),

            Stat::make('Services', Service::count())
                ->description('Service cards')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('success'),

            Stat::make('Keywords', Keyword::count())
                ->description('Gallery images')
                ->descriptionIcon('heroicon-m-tag')
                ->color('primary'),
        ];
    }
}
