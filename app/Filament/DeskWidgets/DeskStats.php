<?php

namespace App\Filament\DeskWidgets;

use App\Models\DiscountManagerFoodRecord;
use App\Models\DiscountManagerFoodParty;
use App\Models\DiscountManagerFoodCash;
use App\Models\DiscountManagerFoodCrew;
use App\Models\DiscountManagerFoodSupply;
use App\Models\DiscountManagerFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Discount Manager Food', (string) DiscountManagerFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Discount Manager Food', (string) DiscountManagerFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Ivorydesk', (string) DiscountManagerFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) DiscountManagerFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Discount Manager Food', (string) DiscountManagerFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ivorydesk', (string) DiscountManagerFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
