<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource\Pages;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditApiBlocklist extends EditRecord
{
    protected static string $resource = ApiBlocklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
