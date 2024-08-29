<?php

namespace App\Filament\Resources\AccessorypictureResource\Pages;

use App\Filament\Resources\AccessorypictureResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAccessorypictures extends ListRecords
{
    protected static string $resource = AccessorypictureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
