<?php

namespace App\Filament\Resources\PhonenumberResource\Pages;

use App\Filament\Resources\PhonenumberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPhonenumbers extends ListRecords
{
    protected static string $resource = PhonenumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
