<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiRequestLogResource\Pages;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiRequestLogResource;
use Filament\Resources\Pages\ListRecords;

class ListApiRequestLogs extends ListRecords
{
    protected static string $resource = ApiRequestLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
