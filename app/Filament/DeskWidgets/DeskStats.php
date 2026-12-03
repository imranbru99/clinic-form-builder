<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicFormBuilderRecord;
use App\Models\ClinicFormBuilderParty;
use App\Models\ClinicFormBuilderCash;
use App\Models\ClinicFormBuilderCrew;
use App\Models\ClinicFormBuilderSupply;
use App\Models\ClinicFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Form Builder', (string) ClinicFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Form Builder', (string) ClinicFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldandco', (string) ClinicFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) ClinicFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Form Builder', (string) ClinicFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldandco', (string) ClinicFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
