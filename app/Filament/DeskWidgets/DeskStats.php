<?php

namespace App\Filament\DeskWidgets;

use App\Models\Thanks;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Thanks', (string) Thanks::query()->count())
                ->description('Thankline records')
                ->color('primary'),
        ];
    }
}
