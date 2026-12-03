<?php

namespace App\Filament\DeskWidgets;

use App\Models\SmallBusinessDashboardRecord;
use App\Models\SmallBusinessDashboardParty;
use App\Models\SmallBusinessDashboardCash;
use App\Models\SmallBusinessDashboardCrew;
use App\Models\SmallBusinessDashboardSupply;
use App\Models\SmallBusinessDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Small Business Dashboard', (string) SmallBusinessDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Small Business Dashboard', (string) SmallBusinessDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicpoint', (string) SmallBusinessDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) SmallBusinessDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Small Business Dashboard', (string) SmallBusinessDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicpoint', (string) SmallBusinessDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
