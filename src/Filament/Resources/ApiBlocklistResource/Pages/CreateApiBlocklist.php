<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource\Pages;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource;
use Filament\Resources\Pages\CreateRecord;

class CreateApiBlocklist extends CreateRecord
{
    protected static string $resource = ApiBlocklistResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}
