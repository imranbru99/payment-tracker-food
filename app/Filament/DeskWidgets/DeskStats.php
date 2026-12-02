<?php

namespace App\Filament\DeskWidgets;

use App\Models\PaymentTrackerFoodRecord;
use App\Models\PaymentTrackerFoodParty;
use App\Models\PaymentTrackerFoodCash;
use App\Models\PaymentTrackerFoodCrew;
use App\Models\PaymentTrackerFoodSupply;
use App\Models\PaymentTrackerFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payment Tracker Food', (string) PaymentTrackerFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payment Tracker Food', (string) PaymentTrackerFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanterndesk', (string) PaymentTrackerFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) PaymentTrackerFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payment Tracker Food', (string) PaymentTrackerFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanterndesk', (string) PaymentTrackerFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
