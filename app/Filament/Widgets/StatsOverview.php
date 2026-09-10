<?php

namespace App\Filament\Widgets;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Room;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Open applications', Application::query()->open()->count()),
            Stat::make(
                'Available rooms',
                Room::query()->published()->availableOn(now())->count(),
            ),
            Stat::make(
                'Accepted this month',
                Application::query()
                    ->where('status', ApplicationStatus::Accepted)
                    ->where('reviewed_at', '>=', now()->startOfMonth())
                    ->count(),
            ),
        ];
    }
}
