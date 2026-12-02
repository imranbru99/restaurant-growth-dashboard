<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantGrowthDashboardRecord;
use App\Models\RestaurantGrowthDashboardParty;
use App\Models\RestaurantGrowthDashboardCash;
use App\Models\RestaurantGrowthDashboardCrew;
use App\Models\RestaurantGrowthDashboardSupply;
use App\Models\RestaurantGrowthDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Growth Dashboard', (string) RestaurantGrowthDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Growth Dashboard', (string) RestaurantGrowthDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgedesk', (string) RestaurantGrowthDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) RestaurantGrowthDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Growth Dashboard', (string) RestaurantGrowthDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgedesk', (string) RestaurantGrowthDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
