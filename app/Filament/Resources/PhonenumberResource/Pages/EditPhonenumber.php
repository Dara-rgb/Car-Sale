<?php

namespace App\Filament\Resources\PhonenumberResource\Pages;

use App\Filament\Resources\PhonenumberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPhonenumber extends EditRecord
{
    protected static string $resource = PhonenumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
