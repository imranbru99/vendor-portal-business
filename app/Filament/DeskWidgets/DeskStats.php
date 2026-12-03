<?php

namespace App\Filament\DeskWidgets;

use App\Models\VendorPortalBusinessRecord;
use App\Models\VendorPortalBusinessParty;
use App\Models\VendorPortalBusinessCash;
use App\Models\VendorPortalBusinessCrew;
use App\Models\VendorPortalBusinessSupply;
use App\Models\VendorPortalBusinessDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Vendor Portal Business', (string) VendorPortalBusinessRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Vendor Portal Business', (string) VendorPortalBusinessParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldwest', (string) VendorPortalBusinessCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) VendorPortalBusinessCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Vendor Portal Business', (string) VendorPortalBusinessSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldwest', (string) VendorPortalBusinessDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
