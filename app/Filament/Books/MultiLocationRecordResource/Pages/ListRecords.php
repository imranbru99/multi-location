<?php

namespace App\Filament\Books\MultiLocationRecordResource\Pages;

use App\Filament\Books\MultiLocationRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = MultiLocationRecordResource::class;
}
