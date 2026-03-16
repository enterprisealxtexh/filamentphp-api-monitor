<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource\Pages;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListApiBlocklists extends ListRecords
{
    protected static string $resource = ApiBlocklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
